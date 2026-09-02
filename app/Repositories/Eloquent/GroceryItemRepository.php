<?php

namespace App\Repositories\Eloquent;

use App\Models\GroceryItem;
use App\Repositories\Interfaces\GroceryItemRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class GroceryItemRepository implements GroceryItemRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return GroceryItem::query()
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function allAvailable(): Collection
    {
        return GroceryItem::query()
            ->orderBy('name')
            ->get();
    }

    public function findById(int $id): ?GroceryItem
    {
        return GroceryItem::query()->find($id);
    }

    public function findOrFail(int $id): GroceryItem
    {
        return GroceryItem::query()->findOrFail($id);
    }

    public function create(array $data): GroceryItem
    {
        return GroceryItem::query()->create($data);
    }

    public function update(GroceryItem $item, array $data): GroceryItem
    {
        $item->update($data);

        return $item->refresh();
        
    }

    public function delete(GroceryItem $item): bool
    {
        return (bool) $item->delete();
    }

    public function lockByIds(array $ids): Collection
    {
        $ids = array_values(array_unique($ids));
        sort($ids);

        return GroceryItem::query()
            ->whereIn('id', $ids)
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');
    }

    public function decrementStock(GroceryItem $item, int $quantity): void
    {
        $item->decrement('stock_quantity', $quantity);
    }
}
