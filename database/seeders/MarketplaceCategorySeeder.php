<?php

namespace Database\Seeders;

use App\Models\MarketplaceCategory;
use Illuminate\Database\Seeder;

class MarketplaceCategorySeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Books & Textbooks',
                'slug' => 'books-textbooks',
                'icon' => '📚',
                'description' => 'Academic books, textbooks, novels, and study materials',
                'status' => 1,
                'display_order' => 1,
            ],
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'icon' => '💻',
                'description' => 'Laptops, phones, tablets, and electronic gadgets',
                'status' => 1,
                'display_order' => 2,
            ],
            [
                'name' => 'Fashion & Clothing',
                'slug' => 'fashion-clothing',
                'icon' => '👕',
                'description' => 'Clothes, shoes, accessories, and fashion items',
                'status' => 1,
                'display_order' => 3,
            ],
            [
                'name' => 'Furniture',
                'slug' => 'furniture',
                'icon' => '🪑',
                'description' => 'Room furniture, desks, chairs, and storage',
                'status' => 1,
                'display_order' => 4,
            ],
            [
                'name' => 'Sports & Fitness',
                'slug' => 'sports-fitness',
                'icon' => '⚽',
                'description' => 'Sports equipment, fitness gear, and outdoor items',
                'status' => 1,
                'display_order' => 5,
            ],
            [
                'name' => 'Beauty & Health',
                'slug' => 'beauty-health',
                'icon' => '💄',
                'description' => 'Skincare, cosmetics, and health products',
                'status' => 1,
                'display_order' => 6,
            ],
            [
                'name' => 'Others',
                'slug' => 'others',
                'icon' => '📦',
                'description' => 'Miscellaneous items and general goods',
                'status' => 1,
                'display_order' => 7,
            ],
        ];

        foreach ($categories as $category) {
            MarketplaceCategory::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }

        $this->command->info('✅ Marketplace categories seeded successfully!');
        $this->command->info('Total categories: ' . count($categories));
    }
}
