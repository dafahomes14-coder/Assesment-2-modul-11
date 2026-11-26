<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Product::query()->exists()) {
            return;
        }

        $foods = [
            'Cheese Pizza',
            'Veggie Sandwich',
            'Cheeseburger',
            'Little Hamburger',
            'Bacon Burger',
            'Hamburger',
            'Bacon Dog',
            'Pasta Alfredo',
            'Grilled Cheese',
            'Little Cheeseburger',
            'Chicken Burger',
            'Beef Taco',
            'Fish Fillet',
            'Crispy Fries',
            'Onion Rings',
            'Hot Dog',
            'Mushroom Burger',
            'BBQ Wings',
            'Chicken Nuggets',
            'Caesar Salad',
            'Spicy Ramen',
            'Nasi Goreng',
            'Mie Goreng',
            'Chicken Katsu',
            'Beef Teriyaki',
            'Potato Wedges',
            'Garlic Bread',
        ];

        $sauces = [
            'Mayonnaise sauce',
            'BBQ sauce',
            'Chili sauce',
            'Garlic sauce',
            'Tomato paste',
        ];

        foreach ($foods as $index => $food) {
            Product::create([
                'name_product' => $food,
                'stock_product' => fake()->numberBetween(5, 50),
                'price_product' => fake()->numberBetween(15000, 99000),
                'desc_product' => $sauces[$index % count($sauces)],
                'id_category' => ($index % 3) + 1,
            ]);
        }
    }
}
