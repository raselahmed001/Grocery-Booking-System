<?php

namespace Tests\Feature;

use App\Models\GroceryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminGroceryItemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRoles();
    }

    public function test_admin_can_create_a_grocery_item(): void
    {
        [, $token] = $this->createUserWithRole('admin');

        $this->api('POST', '/api/admin/grocery-items', [
            'name' => 'Miniket Rice',
            'description' => 'Premium rice',
            'price' => 78.5,
            'stock_quantity' => 20,
            'unit' => 'kg',
        ], $token)->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Miniket Rice')
            ->assertJsonPath('data.stock_quantity', 20);

        $this->assertDatabaseHas('grocery_items', [
            'name' => 'Miniket Rice',
            'stock_quantity' => 20,
        ]);
    }

    public function test_admin_can_list_and_view_grocery_items(): void
    {
        [, $token] = $this->createUserWithRole('admin');
        $item = GroceryItem::factory()->create(['name' => 'Onions']);

        $this->api('GET', '/api/admin/grocery-items', [], $token)
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->api('GET', '/api/admin/grocery-items/'.$item->id, [], $token)
            ->assertOk()
            ->assertJsonPath('data.name', 'Onions');
    }

    public function test_admin_can_update_grocery_item_details(): void
    {
        [, $token] = $this->createUserWithRole('admin');
        $item = GroceryItem::factory()->create(['price' => 50]);

        $this->api('PUT', '/api/admin/grocery-items/'.$item->id, [
            'name' => 'Updated Onions',
            'price' => 62.25,
            'description' => 'Fresh local onions',
        ], $token)->assertOk()
            ->assertJsonPath('data.name', 'Updated Onions')
            ->assertJsonPath('data.price', '62.25');
    }

    public function test_admin_can_update_stock(): void
    {
        [, $token] = $this->createUserWithRole('admin');
        $item = GroceryItem::factory()->create(['stock_quantity' => 4]);

        $this->api('PUT', '/api/admin/grocery-items/'.$item->id, [
            'stock_quantity' => 18,
        ], $token)->assertOk()
            ->assertJsonPath('data.stock_quantity', 18);

        $this->assertDatabaseHas('grocery_items', [
            'id' => $item->id,
            'stock_quantity' => 18,
        ]);
    }

    public function test_admin_can_delete_a_grocery_item(): void
    {
        [, $token] = $this->createUserWithRole('admin');
        $item = GroceryItem::factory()->create();

        $this->api('DELETE', '/api/admin/grocery-items/'.$item->id, [], $token)
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertSoftDeleted('grocery_items', ['id' => $item->id]);
    }

    public function test_create_validates_price_and_stock(): void
    {
        [, $token] = $this->createUserWithRole('admin');

        $this->api('POST', '/api/admin/grocery-items', [
            'name' => 'Bad Item',
            'price' => -5,
            'stock_quantity' => -1,
        ], $token)->assertStatus(422)
            ->assertJsonPath('success', false);
    }

    public function test_missing_grocery_item_returns_not_found(): void
    {
        [, $token] = $this->createUserWithRole('admin');

        $this->api('GET', '/api/admin/grocery-items/9999', [], $token)
            ->assertNotFound()
            ->assertJsonPath('message', 'Grocery item not found.');
    }
}
