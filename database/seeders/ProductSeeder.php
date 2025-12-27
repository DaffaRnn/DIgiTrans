<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Product 1',
                'desc' => 'Description for Product 1',
                'price' => 15000.00,
                'image' => 'product-1.jpg',
            ],
            [
                'name' => 'Product 2',
                'desc' => 'Description for Product 2',
                'price' => 20000.00,
                'image' => 'product-2.jpg',
            ],
            [
                'name' => 'Product 3',
                'desc' => 'Description for Product 3',
                'price' => 32000.00,
                'image' => 'product-3.jpg',
            ],
            [
                'name' => 'Product 4',
                'desc' => 'Description for Product 4',
                'price' => 45000.00,
                'image' => 'product-4.jpg',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
