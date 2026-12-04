<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category' => 'Skincare',
                'product_name' => 'Hydrating Serum',
                'brand' => 'Somethinc',
                'price' => 125000,
                'description' => 'Serum untuk menjaga kelembapan kulit',
            ],
            [
                'category' => 'Skincare',
                'product_name' => 'Niacinamide Serum',
                'brand' => 'The Originote',
                'price' => 85000,
                'description' => 'Serum untuk membantu merawat kulit',
            ],
            [
                'category' => 'Facial Care',
                'product_name' => 'Facial Wash',
                'brand' => 'Wardah',
                'price' => 35000,
                'description' => 'Pembersih wajah untuk penggunaan harian',
            ],
            [
                'category' => 'Facial Care',
                'product_name' => 'Gentle Cleanser',
                'brand' => 'Cetaphil',
                'price' => 95000,
                'description' => 'Pembersih wajah yang lembut',
            ],
            [
                'category' => 'Body Care',
                'product_name' => 'Body Lotion',
                'brand' => 'Vaseline',
                'price' => 45000,
                'description' => 'Lotion untuk menjaga kelembapan tubuh',
            ],
            [
                'category' => 'Body Care',
                'product_name' => 'Body Scrub',
                'brand' => 'Herborist',
                'price' => 30000,
                'description' => 'Scrub untuk perawatan kulit tubuh',
            ],
            [
                'category' => 'Sunscreen',
                'product_name' => 'UV Sunscreen',
                'brand' => 'Azarine',
                'price' => 65000,
                'description' => 'Perlindungan kulit dari sinar matahari',
            ],
            [
                'category' => 'Sunscreen',
                'product_name' => 'Sun Serum',
                'brand' => 'Skin Aqua',
                'price' => 55000,
                'description' => 'Sunscreen untuk penggunaan harian',
            ],
            [
                'category' => 'Beauty',
                'product_name' => 'Tinted Lip Balm',
                'brand' => 'Emina',
                'price' => 25000,
                'description' => 'Pelembap bibir dengan warna ringan',
            ],
            [
                'category' => 'Beauty',
                'product_name' => 'Cushion Foundation',
                'brand' => 'Make Over',
                'price' => 185000,
                'description' => 'Produk makeup untuk meratakan warna kulit',
            ],
        ];

        foreach ($products as $item) {
            $category = Category::where(
                'category_name',
                $item['category']
            )->firstOrFail();

            Product::updateOrCreate(
                ['product_name' => $item['product_name']],
                [
                    'category_id' => $category->id,
                    'brand' => $item['brand'],
                    'price' => $item['price'],
                    'description' => $item['description'],
                ]
            );
        }
    }
}