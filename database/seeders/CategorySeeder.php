<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'category_name' => 'Skincare',
                'description' => 'Produk perawatan kulit',
            ],
            [
                'category_name' => 'Facial Care',
                'description' => 'Produk perawatan wajah',
            ],
            [
                'category_name' => 'Body Care',
                'description' => 'Produk perawatan tubuh',
            ],
            [
                'category_name' => 'Sunscreen',
                'description' => 'Produk perlindungan kulit dari matahari',
            ],
            [
                'category_name' => 'Beauty',
                'description' => 'Produk kecantikan',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}