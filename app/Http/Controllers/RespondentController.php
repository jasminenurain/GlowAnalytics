<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Respondent;

class RespondentController extends Controller
{
    // Menampilkan semua data responden
    public function index()
    {
        $respondents = Respondent::latest()->get();

        return view('respondents.index', compact('respondents'));
    }

    // Menampilkan formulir tambah
    public function create()
    {
        return view('respondents.create');
    }

    // Menyimpan responden baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:1',
            'gender' => 'required|string',
            'skin_type' => 'required|string',
            'occupation' => 'nullable|string|max:255',
        ]);

        Respondent::create($validated);

        return redirect()->route('respondents.index')
            ->with('success', 'Responden berhasil ditambahkan!');
    }

    // Menampilkan formulir edit
    public function edit($id)
    {
        $respondent = Respondent::findOrFail($id);

        return view('respondents.edit', compact('respondent'));
    }

    // Memperbarui data responden
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:1',
            'gender' => 'required|string',
            'skin_type' => 'required|string',
            'occupation' => 'nullable|string|max:255',
        ]);

        $respondent = Respondent::findOrFail($id);
        $respondent->update($validated);

        return redirect()->route('respondents.index')
            ->with('success', 'Responden berhasil diperbarui!');
    }

    // Menghapus data responden
    public function destroy($id)
    {
        $respondent = Respondent::findOrFail($id);
        $respondent->delete();

        return redirect()->route('respondents.index')
            ->with('success', 'Responden berhasil dihapus!');
    }
}