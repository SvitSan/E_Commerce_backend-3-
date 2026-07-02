<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::query()->pluck('id', 'name');

        $products = [
            [
                'name' => 'MacBook Air M3',
                'brand' => 'Apple',
                'category' => 'Laptops',
                'description' => 'Lightweight laptop with excellent battery life and a sharp Retina display.',
                'price' => 1299.00,
                'stock' => 14,
            ],
            [
                'name' => 'ThinkPad X1 Carbon',
                'brand' => 'Lenovo',
                'category' => 'Laptops',
                'description' => 'Business-grade laptop with a premium keyboard and durable carbon fiber build.',
                'price' => 1499.00,
                'stock' => 9,
            ],
            [
                'name' => 'Galaxy S24 Ultra',
                'brand' => 'Samsung',
                'category' => 'Smartphones',
                'description' => 'Flagship Android phone with a bright display, versatile cameras, and stylus support.',
                'price' => 1199.00,
                'stock' => 18,
            ],
            [
                'name' => 'iPhone 15 Pro',
                'brand' => 'Apple',
                'category' => 'Smartphones',
                'description' => 'Powerful iPhone with titanium frame, fast chip, and pro-grade photography.',
                'price' => 1099.00,
                'stock' => 12,
            ],
            [
                'name' => 'Galaxy Watch6',
                'brand' => 'Samsung',
                'category' => 'Smart Watches',
                'description' => 'Fitness-focused smartwatch with health tracking and a bright AMOLED screen.',
                'price' => 329.00,
                'stock' => 25,
            ],
            [
                'name' => 'iPad Air',
                'brand' => 'Apple',
                'category' => 'Tablets',
                'description' => 'Slim tablet that balances performance, portability, and creative flexibility.',
                'price' => 599.00,
                'stock' => 16,
            ],
            [
                'name' => 'G Pro X Superlight',
                'brand' => 'Logitech',
                'category' => 'Gaming Accessories',
                'description' => 'Ultra-light wireless gaming mouse designed for speed and precision.',
                'price' => 149.00,
                'stock' => 30,
            ],
            [
                'name' => 'WH-1000XM5',
                'brand' => 'Sony',
                'category' => 'Headphones',
                'description' => 'Premium noise-canceling headphones with rich sound and all-day comfort.',
                'price' => 399.00,
                'stock' => 21,
            ],
            [
                'name' => 'SN850X 1TB',
                'brand' => 'WD Black',
                'category' => 'Storage Devices',
                'description' => 'High-speed NVMe SSD for quick game loading and heavy project files.',
                'price' => 109.00,
                'stock' => 40,
            ],
            [
                'name' => 'UltraGear 27"',
                'brand' => 'LG',
                'category' => 'Monitors',
                'description' => 'Sharp gaming monitor with fast refresh rate and vivid colors.',
                'price' => 279.00,
                'stock' => 11,
            ],
            [
                'name' => 'K8 Pro',
                'brand' => 'Keychron',
                'category' => 'Computer Accessories',
                'description' => 'Mechanical keyboard with wireless support and customizable keys.',
                'price' => 89.00,
                'stock' => 33,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                [
                    'brand' => $product['brand'],
                    'category_id' => $categories[$product['category']],
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'is_active' => true,
                ]
            );
        }
    }
}
