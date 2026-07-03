<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create([
            'name' => 'Fruit',
            'description' => 'Fresh fruits and related products',
        ]);

        Category::create([
            'name' => 'Vegetable',
            'description' => 'Fresh vegetables and greens',
        ]);

        Category::create([
            'name' => 'Dairy',
            'description' => 'Milk, cheese, and dairy products',
        ]);
    }
}
