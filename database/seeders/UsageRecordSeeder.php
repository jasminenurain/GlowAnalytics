<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UsageRecord;
use App\Models\Respondent;
use App\Models\Product;

class UsageRecordSeeder extends Seeder
{
    public function run(): void
    {
        $records = [
            [
                'respondent' => 'Alya Putri',
                'product' => 'Hydrating Serum',
                'frequency' => 'Harian',
                'expense' => 125000,
                'date' => '2026-01-10',
            ],
            [
                'respondent' => 'Nadia Safitri',
                'product' => 'Facial Wash',
                'frequency' => 'Harian',
                'expense' => 35000,
                'date' => '2026-01-12',
            ],
            [
                'respondent' => 'Dinda Maharani',
                'product' => 'UV Sunscreen',
                'frequency' => 'Harian',
                'expense' => 65000,
                'date' => '2026-01-15',
            ],
            [
                'respondent' => 'Siti Rahma',
                'product' => 'Gentle Cleanser',
                'frequency' => 'Harian',
                'expense' => 95000,
                'date' => '2026-01-18',
            ],
            [
                'respondent' => 'Citra Amelia',
                'product' => 'Body Lotion',
                'frequency' => 'Harian',
                'expense' => 45000,
                'date' => '2026-01-20',
            ],
            [
                'respondent' => 'Rani Oktavia',
                'product' => 'Niacinamide Serum',
                'frequency' => '2-3 kali seminggu',
                'expense' => 85000,
                'date' => '2026-02-02',
            ],
            [
                'respondent' => 'Maya Anggraini',
                'product' => 'Sun Serum',
                'frequency' => 'Harian',
                'expense' => 55000,
                'date' => '2026-02-05',
            ],
            [
                'respondent' => 'Intan Permata',
                'product' => 'Body Scrub',
                'frequency' => 'Mingguan',
                'expense' => 30000,
                'date' => '2026-02-08',
            ],
            [
                'respondent' => 'Bella Ananda',
                'product' => 'Tinted Lip Balm',
                'frequency' => 'Harian',
                'expense' => 25000,
                'date' => '2026-02-12',
            ],
            [
                'respondent' => 'Putri Lestari',
                'product' => 'Cushion Foundation',
                'frequency' => 'Harian',
                'expense' => 185000,
                'date' => '2026-02-15',
            ],
        ];

        foreach ($records as $item) {
            $respondent = Respondent::where(
                'name',
                $item['respondent']
            )->firstOrFail();

            $product = Product::where(
                'product_name',
                $item['product']
            )->firstOrFail();

            UsageRecord::updateOrCreate(
                [
                    'respondent_id' => $respondent->id,
                    'product_id' => $product->id,
                    'usage_date' => $item['date'],
                ],
                [
                    'usage_frequency' => $item['frequency'],
                    'monthly_expense' => $item['expense'],
                ]
            );
        }
    }
}