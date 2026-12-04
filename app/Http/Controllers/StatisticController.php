<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StatisticController extends Controller
{
    private function productNameColumn()
    {
        $columns = Schema::getColumnListing('products');

        foreach (['product_name', 'nama_produk', 'nama', 'name', 'title'] as $column) {
            if (in_array($column, $columns)) {
                return $column;
            }
        }

        abort(500, 'Kolom nama produk tidak ditemukan.');
    }

    public function index()
    {
        $productColumn = $this->productNameColumn();

        // Ringkasan data
        $totalRespondents = DB::table('respondents')->count();
        $totalProducts = DB::table('products')->count();
        $totalUsage = DB::table('usage_records')->count();

        $totalExpense = DB::table('usage_records')
            ->sum('monthly_expense');

        // Statistik penggunaan berdasarkan produk
        $productStats = DB::table('usage_records')
            ->join(
                'products',
                'usage_records.product_id',
                '=',
                'products.id'
            )
            ->select(
                DB::raw("products.`{$productColumn}` as product_name"),
                DB::raw('COUNT(usage_records.id) as total_usage'),
                DB::raw('SUM(usage_records.monthly_expense) as total_expense')
            )
            ->groupBy('products.id', "products.{$productColumn}")
            ->orderByDesc('total_usage')
            ->get();

        // Produk paling banyak digunakan
        $mostUsedProduct = $productStats->first();

        // Statistik frekuensi penggunaan
        $frequencyStats = DB::table('usage_records')
            ->select(
                'usage_frequency',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('usage_frequency')
            ->orderByDesc('total')
            ->get();

        // Statistik penggunaan per bulan
        $monthlyStats = DB::table('usage_records')
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw('COUNT(*) as total')
            )
            ->whereNotNull('created_at')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $chartLabels = $productStats
            ->pluck('product_name')
            ->values();

        $chartValues = $productStats
            ->pluck('total_usage')
            ->values();

        $monthlyLabels = $monthlyStats
            ->pluck('month')
            ->values();

        $monthlyValues = $monthlyStats
            ->pluck('total')
            ->values();

        return view('statistics.index', compact(
            'totalRespondents',
            'totalProducts',
            'totalUsage',
            'totalExpense',
            'productStats',
            'mostUsedProduct',
            'frequencyStats',
            'chartLabels',
            'chartValues',
            'monthlyLabels',
            'monthlyValues'
        ));
    }
}