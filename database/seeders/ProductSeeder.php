<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Domains\Product\Models\Product;
use App\Domains\Product\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $electronics = Category::where('slug', 'electronics')->first();
        $accessories = Category::where('slug', 'accessories')->first();
        $computers = Category::where('slug', 'computers')->first();

        $products = [
            [
                'name' => 'iPhone 11 Pro',
                'description' => 'Latest iPhone with new features',
                'category_id' => $electronics?->id,
                'barcode' => '1234567890123',
                'price' => 999.99,
                'stock' => 10,
                'supplier' => 'Apple Inc.',
                'status' => 'active',
            ],
            [
                'name' => 'Samsung Galaxy S22',
                'description' => 'Premium Android smartphone',
                'category_id' => $electronics?->id,
                'barcode' => '1234567890613',
                'price' => 799.99,
                'stock' => 15,
                'supplier' => 'Samsung',
                'status' => 'active',
            ],
            [
                'name' => 'AirPods Pro',
                'description' => 'Wireless earbuds with noise cancellation',
                'category_id' => $accessories?->id,
                'barcode' => '1234567890614',
                'price' => 249.99,
                'stock' => 25,
                'supplier' => 'Apple Inc.',
                'status' => 'active',
            ],
            [
                'name' => 'MacBook Air M2',
                'description' => 'New thin laptop with M2 chip',
                'category_id' => $computers?->id,
                'barcode' => '1234567890615',
                'price' => 1199.99,
                'stock' => 8,
                'supplier' => 'Apple Inc.',
                'status' => 'active',
            ],
        ];

        foreach ($products as $productData) {
            Product::firstOrCreate(
                ['barcode' => $productData['barcode']],
                $productData
            );
        }
    }
}
