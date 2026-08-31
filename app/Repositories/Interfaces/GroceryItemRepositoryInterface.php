<?php

namespace App\Repositories\Interfaces;

use App\Models\GroceryItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface GroceryItemRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator;

    public function allAvailable(): Collection;

    public function findById(int $id): ?GroceryItem;

    public function findOrFail(int $id): GroceryItem;

    public function create(array $data): GroceryItem;

    public function update(GroceryItem $item, array $data): GroceryItem;

    public function delete(GroceryItem $item): bool;

    /**
     * Lock grocery item rows in a consistent id order for the current transaction.
     *
     * @param  array<int, int>  $ids
     * @return Collection<int, GroceryItem>
     */
    public function lockByIds(array $ids): Collection;

    public function decrementStock(GroceryItem $item, int $quantity): void;
}
