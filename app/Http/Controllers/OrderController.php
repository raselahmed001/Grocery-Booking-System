<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orders,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $orders = $this->orders->historyFor($request->user());

        return ApiResponse::success('Order history retrieved.', OrderResource::collection($orders));
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $order = $this->orders->placeOrder(
            $request->user(),
            $request->validated('items'),
        );

        return ApiResponse::success('Order placed successfully.', new OrderResource($order), 201);
    }

    public function show(Request $request, int $order): JsonResponse
    {
        $record = $this->orders->findForUser($request->user(), $order);

        return ApiResponse::success('Order retrieved.', new OrderResource($record));
    }
}
