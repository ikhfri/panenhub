<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\FarmerProfile;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $farmerBudi = FarmerProfile::whereHas(
            'user',
            fn ($query) => $query->where('email', 'budi@panenhub.test')
        )->firstOrFail();

        $farmerAhmad = FarmerProfile::whereHas(
            'user',
            fn ($query) => $query->where('email', 'ahmad@panenhub.test')
        )->firstOrFail();

        $products = [
            [
                'name' => 'Tomat Segar',
                'category' => 'Sayuran',
                'farmer' => $farmerBudi,
                'price' => 12000,
                'unit' => 'kg',
                'stock' => 50,
                'description' => 'Tomat segar hasil panen lokal.',
                'image' => 'https://images.unsplash.com/photo-1546094096-0df4bcaaa337?w=700&q=85',
            ],
            [
                'name' => 'Wortel Segar',
                'category' => 'Sayuran',
                'farmer' => $farmerBudi,
                'price' => 14000,
                'unit' => 'kg',
                'stock' => 60,
                'description' => 'Wortel segar dengan kualitas pilihan.',
                'image' => 'https://images.unsplash.com/photo-1445282768818-728615cc910a?w=700&q=85',
            ],
            [
                'name' => 'Kentang Lokal',
                'category' => 'Umbi-umbian',
                'farmer' => $farmerBudi,
                'price' => 15000,
                'unit' => 'kg',
                'stock' => 80,
                'description' => 'Kentang lokal hasil pertanian Bogor.',
                'image' => 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=700&q=85',
            ],
            [
                'name' => 'Cabai Merah',
                'category' => 'Sayuran',
                'farmer' => $farmerAhmad,
                'price' => 28000,
                'unit' => 'kg',
                'stock' => 20,
                'description' => 'Cabai merah segar hasil panen Cianjur.',
                'image' => 'https://images.unsplash.com/photo-1588252303782-cb80119abd6d?w=700&q=85',
            ],
            [
                'name' => 'Alpukat Mentega',
                'category' => 'Buah-buahan',
                'farmer' => $farmerAhmad,
                'price' => 22000,
                'unit' => 'kg',
                'stock' => 35,
                'description' => 'Alpukat mentega dengan tekstur lembut.',
                'image' => 'https://images.unsplash.com/photo-1523049673857-eb18f1d7b578?w=700&q=85',
            ],
            [
                'name' => 'Jagung Manis',
                'category' => 'Biji-bijian',
                'farmer' => $farmerAhmad,
                'price' => 10000,
                'unit' => 'kg',
                'stock' => 100,
                'description' => 'Jagung manis segar hasil panen lokal.',
                'image' => 'https://images.unsplash.com/photo-1551754655-cd27e38d2076?w=700&q=85',
            ],
        ];

        foreach ($products as $item) {
            $category = Category::where('name', $item['category'])
                ->firstOrFail();

            $slug = Str::slug($item['name']);

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'farmer_id' => $item['farmer']->id,
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'unit' => $item['unit'],
                    'stock' => $item['stock'],
                    'status' => 'active',
                ]
            );

            ProductImage::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'is_primary' => true,
                ],
                [
                    'image_path' => $item['image'],
                    'sort_order' => 0,
                ]
            );
        }
    }
}
