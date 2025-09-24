<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keuangan;

class KeuanganController extends Controller
{
    public function index()
    {
        $data = Keuangan::orderBy('tanggal', 'desc')->paginate(10);
        $saldo = Keuangan::selectRaw("SUM(CASE WHEN jenis='pemasukan' THEN nominal ELSE -nominal END) as saldo")->first()->saldo ?? 0;

        return view('keuangan.index', compact('data', 'saldo'));
    }

    public function create()
    {
        return view('keuangan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'keterangan' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:1',
        ]);

        Keuangan::create($validated);

        return redirect()->route('keuangan.index')->with('success', 'Data keuangan berhasil disimpan');
    }

    public function edit($id)
    {
        $item = \App\Models\Keuangan::findOrFail($id);
        return view('keuangan.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = \App\Models\Keuangan::findOrFail($id);

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'keterangan' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:1',
        ]);

        $item->update($validated);

        return redirect()->route('keuangan.index')->with('success', 'Data keuangan berhasil diperbarui');
    }

}
