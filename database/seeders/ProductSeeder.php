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
    // database/seeders/ProductSeeder.php
public function run()
{
    $products = [
        [
            'product_id' => 'P001',
            'name' => 'Laptop',
            'description' => 'High-performance laptop',
            'price' => 999.99,
            'stock_quantity' => 15,
            'category' => 'Electronics',
            'status' => 'In Stock'
        ],
        [
            'product_id' => 'P002',
            'name' => 'T-Shirt',
            'description' => 'Cotton t-shirt',
            'price' => 19.99,
            'stock_quantity' => 0,
            'category' => 'Clothing',
            'status' => 'Out of Stock'
        ]
    ];

    foreach ($products as $product) {
        Product::create($product);
    }
}
}
