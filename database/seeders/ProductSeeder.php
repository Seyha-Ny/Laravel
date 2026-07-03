<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Banana',
            'price' => 10.00,
            'qty' => 10,
            'category_id' => 1,
        ]);

        Product::create([
            'name' => 'Apple',
            'price' => 15.00,
            'qty' => 20,
            'category_id' => 1,
        ]);

        Product::create([
            'name' => 'Carrot',
            'price' => 8.00,
            'qty' => 15,
            'category_id' => 2,
        ]);
    }
}
