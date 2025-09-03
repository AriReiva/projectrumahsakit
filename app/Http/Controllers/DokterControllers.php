<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DokterControllers extends Controller
{
    /**
     * Tampilkan semua data dokter.
     */
    public function index()
    {
        $dokters = Dokter::with('ruangan')->get();
        if(Auth::check()){
            return view('dokter.index', compact('dokters'));
        }else{
            return view('login');
        }
    }

    /**
     * Tampilkan form tambah dokter.
     */
    public function create()
    {
        $ruangans = Ruangan::all();
        $users = User::where('role', 'dokter')->get();
        return view('dokter.create', compact('ruangans', 'users'));
    }

    /**
     * Simpan data dokter baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'idDokter' => 'required|string|max:255|unique:dokters,idDokter',
            'namaDokter' => 'required|string',
            'tanggalLahir' => 'required|string',
            'spesialisasi' => 'required|string',
            'lokasiPraktik' => 'required|string',
            'jamPraktik' => 'required|string',
            'ruangan_id' => 'nullable|exists:ruangan,id',
            'user_id' => 'nullable|exists:users,id',
        ], [
            'idDokter.unique' => 'ID Dokter sudah digunakan, silakan pakai ID lain.',
        ]);

        Dokter::create($validated);

        return redirect()->route('dokter.index')->with('success', 'Data dokter berhasil ditambahkan.');
    }


    /**
     * Tampilkan detail data dokter berdasarkan ID.
     */
    public function show($id)
    {
        $users = User::where('role', 'dokter')->get();
        $dokter = Dokter::with('ruangan')->findOrFail($id);
        return view('dokter.show', compact('dokter','users'));
    }

    /**
     * Tampilkan form edit dokter.
     */
    public function edit($id)
    {
        $users = User::where('role', 'dokter')->get();
        $dokter = Dokter::findOrFail($id);
        $ruangans = Ruangan::all();
        return view('dokter.edit', compact('dokter', 'ruangans', 'users'));
    }

    /**
     * Update data dokter.
     */
    public function update(Request $request, $id)
    {
        $dokter = Dokter::findOrFail($id);

        $validated = $request->validate([
            'idDokter' => 'required|string|max:255|unique:dokters,idDokter,' . $dokter->id,
            'namaDokter' => 'required|string',
            'tanggalLahir' => 'required|string',
            'spesialisasi' => 'required|string',
            'lokasiPraktik' => 'required|string',
            'jamPraktik' => 'required|string',
            'ruangan_id' => 'nullable|exists:ruangan,id',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $dokter->update($validated);

        return redirect()->route('dokter.index')->with('success', 'Data dokter berhasil diperbarui.');
    }

    /**
     * Hapus data dokter.
     */
    public function destroy($id)
    {
        $dokter = Dokter::findOrFail($id);
        $dokter->delete();

        return redirect()->route('dokter.index')->with('success', 'Data dokter berhasil dihapus.');
    }
}
