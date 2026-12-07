<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    public $categories = [
        ['name' => 'Electronics', 'icon' => '📱'],
        ['name' => 'Clothing', 'icon' => '👕'],
        ['name' => 'Books', 'icon' => '📚'],
        ['name' => 'Home & Kitchen', 'icon' => '🏠'],
        ['name' => 'Sports & Outdoors', 'icon' => '⚽'],
        ['name' => 'Beauty & Personal Care', 'icon' => '💄'],
        ['name' => 'Toys & Games', 'icon' => '🎮'],
        ['name' => 'Health & Wellness', 'icon' => '💊'],
        ['name' => 'Automotive', 'icon' => '🚗'],
        ['name' => 'Pet Supplies', 'icon' => '🐶'],
    ];

    public function run(): void
    {
        foreach ($this->categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                ['icon' => $category['icon']]
            );
        }
    }
}