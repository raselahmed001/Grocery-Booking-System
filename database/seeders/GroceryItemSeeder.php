<?php

namespace Database\Seeders;

use App\Models\GroceryItem;
use Illuminate\Database\Seeder;

class GroceryItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Miniket Rice',
                'description' => 'Premium aromatic rice, ideal for everyday meals.',
                'price' => 78.00,
                'stock_quantity' => 40,
                'unit' => 'kg',
            ],
            [
                'name' => 'Red Lentils',
                'description' => 'Split masoor dal, cooks quickly and pairs well with rice.',
                'price' => 125.50,
                'stock_quantity' => 25,
                'unit' => 'kg',
            ],
            [
                'name' => 'Soybean Oil',
                'description' => 'Refined cooking oil for frying and everyday kitchen use.',
                'price' => 185.00,
                'stock_quantity' => 18,
                'unit' => 'liter',
            ],
            [
                'name' => 'Fresh Eggs',
                'description' => 'Farm eggs sold by the dozen.',
                'price' => 145.00,
                'stock_quantity' => 30,
                'unit' => 'dozen',
            ],
            [
                'name' => 'Potatoes',
                'description' => 'Locally sourced potatoes for curries, fries, and mash.',
                'price' => 32.00,
                'stock_quantity' => 50,
                'unit' => 'kg',
            ],
            [
                'name' => 'Onions',
                'description' => 'Fresh onions with a balanced flavor for cooking.',
                'price' => 55.00,
                'stock_quantity' => 35,
                'unit' => 'kg',
            ],
            [
                'name' => 'Whole Milk',
                'description' => 'Pasteurized full-cream milk.',
                'price' => 90.00,
                'stock_quantity' => 20,
                'unit' => 'liter',
            ],
            [
                'name' => 'White Sugar',
                'description' => 'Fine granulated sugar for tea, desserts, and baking.',
                'price' => 110.00,
                'stock_quantity' => 22,
                'unit' => 'kg',
            ],
            [
                'name' => 'Turmeric Powder',
                'description' => 'Bright, aromatic turmeric for curries and marinades.',
                'price' => 60.00,
                'stock_quantity' => 15,
                'unit' => 'pack',
            ],
            [
                'name' => 'Green Tea',
                'description' => 'Light and refreshing tea bags for daily use.',
                'price' => 220.00,
                'stock_quantity' => 5,
                'unit' => 'box',
            ],
        ];

        foreach ($items as $item) {
            GroceryItem::query()->firstOrCreate(
                ['name' => $item['name']],
                $item,
            );
        }
    }
}
