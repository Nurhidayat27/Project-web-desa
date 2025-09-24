<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratMenyuratController extends Controller
{
    public function create()
    {
        return view('surat_menyurat.create');
    }

    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nomor_surat' => 'required|string|max:255',
            'tanggal_surat' => 'required|date',
            'pengirim' => 'required|string|max:255',
            'perihal' => 'required|string|max:255',
            'isi_surat' => 'required|string',
            'file_surat' => 'nullable|file|mimes:pdf,doc,docx|max:2048', // max 2MB
        ]);

        // Simpan file jika ada
        if ($request->hasFile('file_surat')) {
            $filePath = $request->file('file_surat')->store('surat_menyurat_files', 'public');
            $validated['file_surat_path'] = $filePath;
        }

        // Simpan ke database
        // Asumsi kamu sudah punya model SuratMenyurat dan tabel surat_menyurats
        \App\Models\SuratMenyurat::create($validated);

        return redirect()->route('surat_menyurat.create')->with('success', 'Surat berhasil disimpan!');
    }

    public function index()
    {
        $surats = \App\Models\SuratMenyurat::latest()->paginate(10);
        return view('surat_menyurat.index', compact('surats'));
    }

    public function destroy($id)
{
    $surat = \App\Models\SuratMenyurat::findOrFail($id);

    $surat->delete();

    return redirect()->route('surat_menyurat.index')->with('success', 'Surat berhasil dihapus!');
}

}
