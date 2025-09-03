<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class PasienController extends Controller
{
    /**
     * Tampilkan semua pasien.
     */
    public function index()
    {
        $pasiens = Pasien::latest()->get();
        return view('pasiens.index', compact('pasiens'));
    }

    /**
     * Form tambah pasien.
     */
    public function create()
    {
        $users = User::where('role', 'user')->get();
        return view('pasiens.create',compact('users'));
    }

    /**
     * Simpan pasien baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'namaPasien'   => 'required',
            'tanggalLahir' => 'required|date',
            'jenisKelamin' => 'required|in:L,P',
            'alamat'       => 'required',
            'kota'         => 'required',
            'user_id'      => 'nullable|exists:users,id',
        ]);

        Pasien::create(array_merge(
            $request->all(),
            ['user_id' => Auth::id()]
        ));

        return redirect()->route('pasiens.index')
                         ->with('success', 'Pasien berhasil ditambahkan.');
    }

    /**
     * Detail pasien.
     */
    public function show(Pasien $pasien)
    {
        $users = User::where('role', 'user')->get();
        return view('pasiens.show', compact('pasien','users'));
    }

    /**
     * Form edit pasien.
     */
    public function edit(Pasien $pasien)
    {
        $users = User::where('role', 'user')->get();
        return view('pasiens.edit', compact('pasien','users'));
    }

    /**
     * Update data pasien.
     */
    public function update(Request $request, Pasien $pasien)
    {
        $request->validate([
            'namaPasien'   => 'required',
            'tanggalLahir' => 'required|date',
            'jenisKelamin' => 'required|in:L,P',
            'alamat'       => 'required',
            'kota'         => 'required',
            'user_id'      => 'nullable|exists:users,id',    
        ]);

        $pasien->update($request->all());

        return redirect()->route('pasiens.index')
                         ->with('success', 'Data pasien berhasil diperbarui.');
    }

    /**
     * Hapus pasien.
     */
    public function destroy(Pasien $pasien)
    {
        $pasien->delete();

        return redirect()->route('pasiens.index')
                         ->with('success', 'Pasien berhasil dihapus.');
    }
}
