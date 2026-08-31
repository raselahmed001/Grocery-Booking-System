<?php

namespace App\Repositories\Eloquent;

use App\Models\Order;
use App\Models\User;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use Illuminate\Support\Collection;

class OrderRepository implements OrderRepositoryInterface
{
    public function create(array $data): Order
    {
        return Order::query()->create($data);
    }

    public function createItems(Order $order, array $items): void
    {
        $order->items()->createMany($items);
    }

    public function findForUser(User $user, int $orderId): ?Order
    {
        return Order::query()
            ->with(['items.groceryItem'])
            ->where('user_id', $user->id)
            ->find($orderId);
    }

    public function getHistoryForUser(User $user): Collection
    {
        return Order::query()
            ->with(['items.groceryItem'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();
    }
}
