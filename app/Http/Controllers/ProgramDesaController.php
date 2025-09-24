<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProgramDesa;

class ProgramDesaController extends Controller
{
    public function index()
    {
        $programs = ProgramDesa::orderBy('tanggal_mulai', 'desc')->paginate(10);
        return view('program_desa.index', compact('programs'));
    }

    public function create()
    {
        return view('program_desa.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_program' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'status' => 'required|in:berjalan,selesai,tertunda',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        ProgramDesa::create($validated);

        return redirect()->route('program_desa.index')->with('success', 'Program desa berhasil ditambahkan');
    }

    public function edit($id)
    {
        $program = ProgramDesa::findOrFail($id);
        return view('program_desa.edit', compact('program'));
    }

    public function update(Request $request, $id)
    {
        $program = ProgramDesa::findOrFail($id);

        $validated = $request->validate([
            'nama_program' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'status' => 'required|in:berjalan,selesai,tertunda',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $program->update($validated);

        return redirect()->route('program_desa.index')->with('success', 'Program desa berhasil diperbarui');
    }

    public function destroy($id)
    {
        $program = ProgramDesa::findOrFail($id);
        $program->delete();

        return redirect()->route('program_desa.index')->with('success', 'Program desa berhasil dihapus');
    }
}
