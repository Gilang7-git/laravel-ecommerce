<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Gorpcore Jacket',
                'color' => 'White pearl',
                'price' => 529.99,
                'image' => 'jacket1.jpg',
                'description' => 'Modern urban outdoor jacket with white pearl finish',
                'stock' => 10
            ],
            [
                'name' => 'Puffer Jacket',
                'color' => 'Dark green',
                'price' => 39.99,
                'image' => 'jacket2.jpg',
                'description' => 'Warm insulated dark green puffer jacket',
                'stock' => 15
            ],
            [
                'name' => 'Parka Jacket',
                'color' => 'Olive green',
                'price' => 619.99,
                'image' => 'jacket3.jpg',
                'description' => 'Military style olive parka jacket',
                'stock' => 8
            ],
            [
                'name' => 'Puffer Jacket',
                'color' => 'Cherry red',
                'price' => 619.99,
                'image' => 'jacket4.jpg',
                'description' => 'Bold cherry red winter puffer jacket',
                'stock' => 12
            ],
            [
                'name' => 'Puffer Jacket',
                'color' => 'Black',
                'price' => 3249.99,
                'image' => 'jacket5.jpg',
                'description' => 'Premium black puffer jacket with mountain backdrop',
                'stock' => 5
            ],
            [
                'name' => 'Outdorr Jacket',
                'color' => 'Dark grey',
                'price' => 619.99,
                'image' => 'jacket6.jpg',
                'description' => 'Technical dark grey outdoor jacket',
                'stock' => 20
            ],
            [
                'name' => 'Parka Jacket',
                'color' => 'Olive green',
                'price' => 619.99,
                'image' => 'jacket7.jpg',
                'description' => 'Stylish olive green parka for outdoor adventures',
                'stock' => 7
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}