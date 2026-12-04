<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UsageRecordController extends Controller
{
    // Mencari kolom nama produk yang benar
    private function productNameColumn()
    {
        $columns = Schema::getColumnListing('products');

        $candidates = [
            'product_name',
            'nama_produk',
            'nama',
            'name',
            'title'
        ];

        foreach ($candidates as $column) {
            if (in_array($column, $columns)) {
                return $column;
            }
        }

        abort(500, 'Kolom nama produk tidak ditemukan. Periksa migration tabel products.');
    }

    // Menampilkan data penggunaan
    public function index()
    {
        $column = $this->productNameColumn();

        $usageRecords = DB::table('usage_records')
            ->join(
                'respondents',
                'usage_records.respondent_id',
                '=',
                'respondents.id'
            )
            ->join(
                'products',
                'usage_records.product_id',
                '=',
                'products.id'
            )
            ->select(
                'usage_records.*',
                'respondents.name as respondent_name',
                DB::raw("products.`{$column}` as product_name")
            )
            ->orderByDesc('usage_records.id')
            ->get();

        return view('usage_records.index', compact('usageRecords'));
    }

    // Menampilkan formulir tambah
    public function create()
    {
        $column = $this->productNameColumn();

        $respondents = DB::table('respondents')
            ->orderBy('name')
            ->get();

        $products = DB::table('products')
            ->select('id', DB::raw("`{$column}` as display_name"))
            ->orderBy('display_name')
            ->get();

        return view('usage_records.create', compact(
            'respondents',
            'products'
        ));
    }

    // Menyimpan data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'respondent_id' => 'required|exists:respondents,id',
            'product_id' => 'required|exists:products,id',
            'usage_frequency' => 'required|string|max:255',
            'monthly_expense' => 'required|numeric|min:0',
            'usage_date' => 'required|date',
        ]);

        DB::table('usage_records')->insert([
            'respondent_id' => $validated['respondent_id'],
            'product_id' => $validated['product_id'],
            'usage_frequency' => $validated['usage_frequency'],
            'monthly_expense' => $validated['monthly_expense'],
            'usage_date' => $validated['usage_date'],
        ]);

        return redirect()
            ->route('usage-records.index')
            ->with('success', 'Data penggunaan berhasil ditambahkan!');
    }

    // Menampilkan formulir edit
    public function edit($id)
    {
        $usage = DB::table('usage_records')
            ->where('id', $id)
            ->first();

        abort_if(!$usage, 404);

        $column = $this->productNameColumn();

        $respondents = DB::table('respondents')
            ->orderBy('name')
            ->get();

        $products = DB::table('products')
            ->select('id', DB::raw("`{$column}` as display_name"))
            ->orderBy('display_name')
            ->get();

        return view('usage_records.edit', compact(
            'usage',
            'respondents',
            'products'
        ));
    }

    // Memperbarui data
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'respondent_id' => 'required|exists:respondents,id',
            'product_id' => 'required|exists:products,id',
            'usage_frequency' => 'required|string|max:255',
            'monthly_expense' => 'required|numeric|min:0',
        ]);

        $updated = DB::table('usage_records')
            ->where('id', $id)
            ->update([
                'respondent_id' => $validated['respondent_id'],
                'product_id' => $validated['product_id'],
                'usage_frequency' => $validated['usage_frequency'],
                'monthly_expense' => $validated['monthly_expense'],
            ]);

        return redirect()
            ->route('usage-records.index')
            ->with('success', 'Data penggunaan berhasil diperbarui!');
    }

    // Menghapus data
    public function destroy($id)
    {
        DB::table('usage_records')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('usage-records.index')
            ->with('success', 'Data penggunaan berhasil dihapus!');
    }
}