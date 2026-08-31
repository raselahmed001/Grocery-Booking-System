<?php

namespace Tests\Feature;

use App\Models\GroceryItem;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRoles();
    }

    public function test_user_can_list_available_grocery_items(): void
    {
        [, $token] = $this->createUserWithRole('user');
        GroceryItem::factory()->create(['name' => 'Potatoes', 'price' => 32, 'stock_quantity' => 12]);

        $this->api('GET', '/api/grocery-items', [], $token)
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonFragment(['name' => 'Potatoes']);
    }

    public function test_user_can_place_an_order_with_multiple_items(): void
    {
        [$user, $token] = $this->createUserWithRole('user');
        $rice = GroceryItem::factory()->create(['name' => 'Rice', 'price' => 80, 'stock_quantity' => 10]);
        $oil = GroceryItem::factory()->create(['name' => 'Oil', 'price' => 200, 'stock_quantity' => 5]);

        $response = $this->api('POST', '/api/orders', [
            'items' => [
                ['grocery_item_id' => $rice->id, 'quantity' => 2],
                ['grocery_item_id' => $oil->id, 'quantity' => 1],
            ],
        ], $token);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Order placed successfully.')
            ->assertJsonPath('data.total_amount', '360.00')
            ->assertJsonCount(2, 'data.items');

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'total_amount' => 360.00,
            'status' => 'confirmed',
        ]);
        $this->assertDatabaseHas('order_items', [
            'grocery_item_id' => $rice->id,
            'quantity' => 2,
            'unit_price' => 80,
            'subtotal' => 160,
        ]);
        $this->assertDatabaseHas('grocery_items', ['id' => $rice->id, 'stock_quantity' => 8]);
        $this->assertDatabaseHas('grocery_items', ['id' => $oil->id, 'stock_quantity' => 4]);
    }

    public function test_order_requires_at_least_one_item_and_valid_quantities(): void
    {
        [, $token] = $this->createUserWithRole('user');

        $this->api('POST', '/api/orders', ['items' => []], $token)
            ->assertStatus(422);

        $item = GroceryItem::factory()->create();

        $this->api('POST', '/api/orders', [
            'items' => [
                ['grocery_item_id' => $item->id, 'quantity' => 0],
            ],
        ], $token)->assertStatus(422);
    }

    public function test_user_can_view_own_order_history(): void
    {
        [$user, $token] = $this->createUserWithRole('user');
        $item = GroceryItem::factory()->create(['price' => 50, 'stock_quantity' => 5]);

        $this->api('POST', '/api/orders', [
            'items' => [['grocery_item_id' => $item->id, 'quantity' => 1]],
        ], $token)->assertCreated();

        $this->api('GET', '/api/orders', [], $token)
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.total_amount', '50.00');

        $orderId = Order::query()->where('user_id', $user->id)->value('id');

        $this->api('GET', '/api/orders/'.$orderId, [], $token)
            ->assertOk()
            ->assertJsonPath('data.id', $orderId);
    }

    public function test_user_cannot_view_another_users_orders(): void
    {
        [$owner] = $this->createUserWithRole('user');
        [, $otherToken] = $this->createUserWithRole('user');
        $item = GroceryItem::factory()->create(['stock_quantity' => 5, 'price' => 10]);

        $order = Order::factory()->create([
            'user_id' => $owner->id,
            'total_amount' => 10,
        ]);
        $order->items()->create([
            'grocery_item_id' => $item->id,
            'quantity' => 1,
            'unit_price' => 10,
            'subtotal' => 10,
        ]);

        $this->api('GET', '/api/orders', [], $otherToken)
            ->assertOk()
            ->assertJsonCount(0, 'data');

        $this->api('GET', '/api/orders/'.$order->id, [], $otherToken)
            ->assertNotFound()
            ->assertJsonPath('message', 'Order not found.');
    }

    public function test_unknown_grocery_item_is_rejected(): void
    {
        [, $token] = $this->createUserWithRole('user');

        $this->api('POST', '/api/orders', [
            'items' => [
                ['grocery_item_id' => 9999, 'quantity' => 1],
            ],
        ], $token)->assertStatus(422);
    }
}
