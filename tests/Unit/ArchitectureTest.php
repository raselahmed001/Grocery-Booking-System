<?php

namespace Tests\Unit;

use App\Models\GroceryItem;
use App\Repositories\Eloquent\GroceryItemRepository;
use App\Repositories\Eloquent\OrderRepository;
use App\Repositories\Eloquent\UserRepository;
use App\Repositories\Interfaces\GroceryItemRepositoryInterface;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Tests\TestCase;

class ArchitectureTest extends TestCase
{
    public function test_repository_interfaces_are_bound_to_eloquent_implementations(): void
    {
        $this->assertInstanceOf(
            GroceryItemRepository::class,
            $this->app->make(GroceryItemRepositoryInterface::class),
        );

        $this->assertInstanceOf(
            OrderRepository::class,
            $this->app->make(OrderRepositoryInterface::class),
        );

        $this->assertInstanceOf(
            UserRepository::class,
            $this->app->make(UserRepositoryInterface::class),
        );
    }

    public function test_grocery_item_stock_helper_does_not_allow_overselling(): void
    {
        $item = new GroceryItem(['stock_quantity' => 3]);

        $this->assertTrue($item->hasSufficientStock(1));
        $this->assertTrue($item->hasSufficientStock(3));
        $this->assertFalse($item->hasSufficientStock(4));
    }
}
