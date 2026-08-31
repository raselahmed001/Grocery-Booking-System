<?php

namespace Tests\Feature;

use App\Models\GroceryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRoles();
    }

    public function test_admin_routes_are_protected_by_jwt_and_role_middleware(): void
    {
        $route = Route::getRoutes()->getByName('grocery-items.index')
            ?? collect(Route::getRoutes())->first(
                fn ($route) => $route->uri() === 'api/admin/grocery-items' && in_array('GET', $route->methods(), true)
            );

        $this->assertNotNull($route);
        $this->assertContains('auth:api', $route->gatherMiddleware());
        $this->assertContains('role:admin', $route->gatherMiddleware());
    }

    public function test_user_cannot_access_admin_grocery_item_apis(): void
    {
        [, $token] = $this->createUserWithRole('user');

        $this->api('GET', '/api/admin/grocery-items', [], $token)
            ->assertForbidden()
            ->assertJsonPath('success', false);

        $this->api('POST', '/api/admin/grocery-items', [
            'name' => 'Rice',
            'price' => 80,
            'stock_quantity' => 10,
        ], $token)->assertForbidden();
    }

    public function test_admin_cannot_access_user_booking_apis(): void
    {
        [, $token] = $this->createUserWithRole('admin');
        $item = GroceryItem::factory()->create();

        $this->api('GET', '/api/grocery-items', [], $token)
            ->assertForbidden();

        $this->api('POST', '/api/orders', [
            'items' => [
                ['grocery_item_id' => $item->id, 'quantity' => 1],
            ],
        ], $token)->assertForbidden();
    }

    public function test_admin_can_access_admin_routes(): void
    {
        [, $token] = $this->createUserWithRole('admin');

        $this->api('GET', '/api/admin/grocery-items', [], $token)
            ->assertOk()
            ->assertJsonPath('success', true);
    }

    public function test_unauthenticated_requests_cannot_reach_admin_or_user_apis(): void
    {
        $this->api('GET', '/api/admin/grocery-items')->assertStatus(401);
        $this->api('GET', '/api/grocery-items')->assertStatus(401);
        $this->api('GET', '/api/orders')->assertStatus(401);
    }
}
