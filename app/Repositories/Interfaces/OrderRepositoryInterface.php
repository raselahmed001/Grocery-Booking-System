<?php

namespace App\Repositories\Interfaces;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Collection;

interface OrderRepositoryInterface
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Order;

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    public function createItems(Order $order, array $items): void;

    public function findForUser(User $user, int $orderId): ?Order;

    /**
     * @return Collection<int, Order>
     */
    public function getHistoryForUser(User $user): Collection;
}
