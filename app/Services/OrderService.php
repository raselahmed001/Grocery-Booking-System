<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\GroceryItem;
use App\Models\Order;
use App\Models\User;
use App\Repositories\Interfaces\GroceryItemRepositoryInterface;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class OrderService
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
        private readonly GroceryItemRepositoryInterface $groceryItems,
    ) {}

    /**
     * Place a multi-item order with transaction-safe stock deduction.
     *
     * @param  array<int, array{grocery_item_id: int, quantity: int}>  $items
     */
    public function placeOrder(User $user, array $items): Order
    {
        try {
            return DB::transaction(function () use ($user, $items) {
                $ids = collect($items)
                    ->pluck('grocery_item_id')
                    ->map(fn ($id) => (int) $id)
                    ->unique()
                    ->sort()
                    ->values()
                    ->all();

                $lockedItems = $this->groceryItems->lockByIds($ids);

                $orderLines = [];
                $total = '0.00';

                foreach ($items as $line) {
                    $itemId = (int) $line['grocery_item_id'];
                    $quantity = (int) $line['quantity'];

                    /** @var GroceryItem|null $groceryItem */
                    $groceryItem = $lockedItems->get($itemId);

                    if (! $groceryItem) {
                        throw (new ModelNotFoundException)->setModel(GroceryItem::class, [$itemId]);
                    }

                    if ($quantity < 1) {
                        throw new \InvalidArgumentException('Order item quantity must be at least 1.');
                    }

                    if (! $groceryItem->hasSufficientStock($quantity)) {
                        throw new InsufficientStockException($groceryItem, $quantity);
                    }

                    $subtotal = bcmul((string) $groceryItem->price, (string) $quantity, 2);
                    $total = bcadd($total, $subtotal, 2);

                    $orderLines[] = [
                        'grocery_item_id' => $groceryItem->id,
                        'quantity' => $quantity,
                        'unit_price' => $groceryItem->price,
                        'subtotal' => $subtotal,
                    ];
                }

                $order = $this->orders->create([
                    'user_id' => $user->id,
                    'total_amount' => $total,
                    'status' => 'confirmed',
                ]);

                $this->orders->createItems($order, $orderLines);

                foreach ($orderLines as $line) {
                    /** @var GroceryItem $groceryItem */
                    $groceryItem = $lockedItems->get($line['grocery_item_id']);
                    $this->groceryItems->decrementStock($groceryItem, $line['quantity']);
                }

                return $this->orders->findForUser($user, $order->id) ?? $order;
            }, 3);
        } catch (InsufficientStockException|ModelNotFoundException|\InvalidArgumentException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('Order transaction failed.', [
                'user_id' => $user->id,
                'exception' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    public function historyFor(User $user): Collection
    {
        return $this->orders->getHistoryForUser($user);
    }

    public function findForUser(User $user, int $orderId): Order
    {
        $order = $this->orders->findForUser($user, $orderId);

        if (! $order) {
            throw (new ModelNotFoundException)->setModel(Order::class, [$orderId]);
        }

        return $order;
    }
}
