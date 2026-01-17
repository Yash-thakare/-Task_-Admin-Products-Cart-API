<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 15; $i++) {
            Product::create([
                'name' => "Product $i",
                'sku' => "SKU-$i",
                'price' => rand(10, 100) + 0.99,
                'stock' => rand(5, 50),
                'is_active' => true,
            ]);
        }
    }
}
