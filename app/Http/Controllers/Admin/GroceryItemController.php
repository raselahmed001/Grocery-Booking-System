<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGroceryItemRequest;
use App\Http\Requests\UpdateGroceryItemRequest;
use App\Http\Resources\GroceryItemResource;
use App\Services\GroceryItemService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GroceryItemController extends Controller
{
    public function __construct(
        private readonly GroceryItemService $groceryItems,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $items = $this->groceryItems->listForAdmin((int) $request->integer('per_page', 15));

        return ApiResponse::success('Grocery items retrieved.', [
            'items' => GroceryItemResource::collection($items)->resolve(),
            'meta' => [
                'current_page' => $items->currentPage(),
                'last_page' => $items->lastPage(),
                'per_page' => $items->perPage(),
                'total' => $items->total(),
            ],
        ]);
    }

    public function store(StoreGroceryItemRequest $request): JsonResponse
    {
        $item = $this->groceryItems->create($request->validated());

        return ApiResponse::success('Grocery item created.', new GroceryItemResource($item), 201);
    }

    public function show(int $groceryItem): JsonResponse
    {
        $item = $this->groceryItems->find($groceryItem);

        return ApiResponse::success('Grocery item retrieved.', new GroceryItemResource($item));
    }

    public function update(UpdateGroceryItemRequest $request, int $groceryItem): JsonResponse
    {
        $item = $this->groceryItems->update($groceryItem, $request->validated());

        return ApiResponse::success('Grocery item updated.', new GroceryItemResource($item));
    }

    public function destroy(int $groceryItem): JsonResponse
    {
        $this->groceryItems->delete($groceryItem);

        return ApiResponse::success('Grocery item removed.');
    }
}
