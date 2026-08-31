<?php

namespace App\Http\Controllers;

use App\Http\Resources\GroceryItemResource;
use App\Services\GroceryItemService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class GroceryItemController extends Controller
{
    public function __construct(
        private readonly GroceryItemService $groceryItems,
    ) {}

    public function index(): JsonResponse
    {
        $items = $this->groceryItems->listAvailable();

        return ApiResponse::success('Available grocery items retrieved.', GroceryItemResource::collection($items));
    }

    public function show(int $groceryItem): JsonResponse
    {
        $item = $this->groceryItems->find($groceryItem);

        return ApiResponse::success('Grocery item retrieved.', new GroceryItemResource($item));
    }
}
