<?php

namespace Database\Seeders;

use App\Models\CategoryProduct;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'category_name' => 'Makanan US',
                'description' => 'Berisikan list makanan sedap khas Amerika',
            ],
            [
                'category_name' => 'Makanan Asia',
                'description' => 'Berisikan list makanan sedap khas Asia',
            ],
            [
                'category_name' => 'Makanan Ringan',
                'description' => 'Berisikan list makanan ringan',
            ],
        ];

        foreach ($categories as $category) {
            CategoryProduct::firstOrCreate(
                ['category_name' => $category['category_name']],
                ['description' => $category['description']]
            );
        }
    }
}
