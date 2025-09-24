<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProfilDesa;

class PengaturanController extends Controller
{
    public function index()
    {
        // Ambil profil desa pertama, buat jika belum ada
        $profil = ProfilDesa::first();
        return view('pengaturan.index', compact('profil'));
    }

    public function updateProfil(Request $request)
    {
        $validated = $request->validate([
            'nama_desa' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
        ]);

        $profil = ProfilDesa::first();

        if (!$profil) {
            ProfilDesa::create($validated);
        } else {
            $profil->update($validated);
        }

        return redirect()->route('pengaturan.index')->with('success', 'Profil desa berhasil diperbarui');
    }
}
