<?php

namespace Tests\Feature;

use App\Exceptions\InsufficientStockException;
use App\Models\GroceryItem;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockDeductionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRoles();
    }

    public function test_insufficient_stock_is_rejected_and_stock_is_unchanged(): void
    {
        [, $token] = $this->createUserWithRole('user');
        $item = GroceryItem::factory()->create(['name' => 'Rice', 'stock_quantity' => 2, 'price' => 80]);

        $this->api('POST', '/api/orders', [
            'items' => [
                ['grocery_item_id' => $item->id, 'quantity' => 5],
            ],
        ], $token)->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonFragment(['message' => 'Insufficient stock for "Rice". Requested 5, available 2.']);

        $this->assertDatabaseHas('grocery_items', [
            'id' => $item->id,
            'stock_quantity' => 2,
        ]);
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('order_items', 0);
    }

    public function test_stock_is_deducted_and_never_becomes_negative(): void
    {
        [, $token] = $this->createUserWithRole('user');
        $item = GroceryItem::factory()->create(['stock_quantity' => 5, 'price' => 10]);

        $this->api('POST', '/api/orders', [
            'items' => [['grocery_item_id' => $item->id, 'quantity' => 5]],
        ], $token)->assertCreated();

        $this->assertDatabaseHas('grocery_items', [
            'id' => $item->id,
            'stock_quantity' => 0,
        ]);

        $this->api('POST', '/api/orders', [
            'items' => [['grocery_item_id' => $item->id, 'quantity' => 1]],
        ], $token)->assertStatus(422);

        $this->assertGreaterThanOrEqual(0, (int) $item->fresh()->stock_quantity);
        $this->assertDatabaseCount('orders', 1);
    }

    public function test_second_order_cannot_oversell_remaining_stock(): void
    {
        [, $firstToken] = $this->createUserWithRole('user');
        [, $secondToken] = $this->createUserWithRole('user');
        $item = GroceryItem::factory()->create(['stock_quantity' => 5, 'price' => 20]);

        $this->api('POST', '/api/orders', [
            'items' => [['grocery_item_id' => $item->id, 'quantity' => 3]],
        ], $firstToken)->assertCreated();

        $this->api('POST', '/api/orders', [
            'items' => [['grocery_item_id' => $item->id, 'quantity' => 3]],
        ], $secondToken)->assertStatus(422)
            ->assertJsonPath('success', false);

        $this->assertSame(2, (int) $item->fresh()->stock_quantity);
        $this->assertDatabaseCount('orders', 1);
    }

    public function test_partial_failure_rolls_back_the_entire_order(): void
    {
        [$user] = $this->createUserWithRole('user');
        $rice = GroceryItem::factory()->create(['name' => 'Rice', 'stock_quantity' => 5, 'price' => 10]);
        $oil = GroceryItem::factory()->create(['name' => 'Oil', 'stock_quantity' => 1, 'price' => 50]);

        $this->expectException(InsufficientStockException::class);

        try {
            app(OrderService::class)->placeOrder($user, [
                ['grocery_item_id' => $rice->id, 'quantity' => 2],
                ['grocery_item_id' => $oil->id, 'quantity' => 4],
            ]);
        } finally {
            $this->assertSame(5, (int) $rice->fresh()->stock_quantity);
            $this->assertSame(1, (int) $oil->fresh()->stock_quantity);
            $this->assertDatabaseCount('orders', 0);
            $this->assertDatabaseCount('order_items', 0);
        }
    }

    public function test_users_cannot_order_more_stock_than_exists_through_the_service(): void
    {
        [$user] = $this->createUserWithRole('user');
        $item = GroceryItem::factory()->create(['stock_quantity' => 3, 'price' => 15]);

        app(OrderService::class)->placeOrder($user, [
            ['grocery_item_id' => $item->id, 'quantity' => 3],
        ]);

        $this->assertSame(0, (int) $item->fresh()->stock_quantity);

        $this->expectException(InsufficientStockException::class);
        app(OrderService::class)->placeOrder($user, [
            ['grocery_item_id' => $item->id, 'quantity' => 1],
        ]);
    }
}
