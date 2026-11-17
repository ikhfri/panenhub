<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Sayuran',
                'description' => 'Berbagai hasil pertanian sayuran segar.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Buah-buahan',
                'description' => 'Berbagai buah segar hasil pertanian lokal.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Umbi-umbian',
                'description' => 'Produk pertanian jenis umbi-umbian.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Biji-bijian',
                'description' => 'Hasil pertanian berupa biji-bijian.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Rempah',
                'description' => 'Berbagai rempah dan bumbu hasil pertanian.',
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    ...$category,
                    'slug' => Str::slug($category['name']),
                    'is_active' => true,
                ]
            );
        }
    }
}
