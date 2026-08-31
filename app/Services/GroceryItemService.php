<?php

namespace App\Services;

use App\Models\GroceryItem;
use App\Repositories\Interfaces\GroceryItemRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class GroceryItemService
{
    public function __construct(
        private readonly GroceryItemRepositoryInterface $groceryItems,
    ) {}

    public function listForAdmin(int $perPage = 15): LengthAwarePaginator
    {
        return $this->groceryItems->paginate($perPage);
    }

    public function listAvailable(): Collection
    {
        return $this->groceryItems->allAvailable();
    }

    public function find(int $id): GroceryItem
    {
        return $this->groceryItems->findOrFail($id);
    }

    public function create(array $data): GroceryItem
    {
        return $this->groceryItems->create($data);
    }

    public function update(int $id, array $data): GroceryItem
    {
        $item = $this->groceryItems->findOrFail($id);

        return $this->groceryItems->update($item, $data);
    }

    public function delete(int $id): void
    {
        $item = $this->groceryItems->findOrFail($id);

        $this->groceryItems->delete($item);
    }
}
