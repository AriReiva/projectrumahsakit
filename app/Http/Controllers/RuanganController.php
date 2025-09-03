<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    // Tampilkan semua data
    public function index()
    {
        $ruangan = Ruangan::all();
        return view('ruangan.index', compact('ruangan'));
    }

    // Form tambah
    public function create()
    {
        return view('ruangan.create');
    }

    // Simpan data
    public function store(Request $request)
    {
        $request->validate([
            'kodeRuangan' => 'required|unique:ruangan,kodeRuangan',
            'namaRuangan' => 'required',
            'dayaTampung' => 'required|integer',
            'lokasi' => 'required'
        ], [

            'kodeRuangan.unique'   => 'Kode Ruangan sudah digunakan, silakan pilih kode lain.',
        ]);

        Ruangan::create($request->all());

        return redirect()->route('ruangan.index')
                        ->with('success', 'Ruangan berhasil ditambahkan.');
    }


    // Form edit
    public function edit($id)
    {
        $ruangan = Ruangan::findOrFail($id);
        return view('ruangan.edit', compact('ruangan'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $ruangan = Ruangan::findOrFail($id);

        $request->validate([
            'kodeRuangan' => 'required|unique:ruangan,kodeRuangan,' . $ruangan->id,
            'namaRuangan' => 'required',
            'dayaTampung' => 'required|integer',
            'lokasi' => 'required'
        ]);

        $ruangan->update($request->all());

        return redirect()->route('ruangan.index')
                         ->with('success', 'Ruangan berhasil diperbarui.');
    }

    // Hapus data
    public function destroy($id)
    {
        $ruangan = Ruangan::findOrFail($id);
        $ruangan->delete();

        return redirect()->route('ruangan.index')
                         ->with('success', 'Ruangan berhasil dihapus.');
    }

    public function show($id)
    {
        $ruangan = Ruangan::findOrFail($id);
        return view('ruangan.show', compact('ruangan'));
    }
}
