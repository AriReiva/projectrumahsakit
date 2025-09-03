<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AkunController extends Controller
{
    // Tampilkan daftar akun
    public function index()
    {
        $akuns = User::latest()->get();
        return view('akun.index', compact('akuns'));
    }

    // Form tambah
    public function create()
    {
        return view('akun.create');
    }

    // Simpan akun baru
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'nohp'     => 'nullable|string|max:20',
            'alamat'   => 'nullable|string|max:255',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role ?? 'user',
            'nohp'     => $request->nohp,
            'alamat'   => $request->alamat,
            'email_verified_at' => now(),
        ]);

        return redirect()->route('akun.index')->with('success','Akun berhasil dibuat!');
    }

    // Detail akun
    public function show(User $akun)
    {
        return view('akun.show', compact('akun'));
    }

    // Form edit
    public function edit(User $akun)
    {
        return view('akun.edit', compact('akun'));
    }

    // Update akun
    public function update(Request $request, User $akun)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email,'.$akun->id,
            'password' => 'nullable|string|min:8|confirmed',
            'nohp'     => 'nullable|string|max:20',
            'alamat'   => 'nullable|string|max:255',
        ]);

        $akun->update([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $akun->password,
            'role'     => $request->role,
            // 'nohp'     => $request->nohp,
            // 'alamat'   => $request->alamat,
        ]);

        return redirect()->route('akun.index')->with('success','Akun berhasil diupdate!');
    }

    // Hapus akun
    public function destroy(User $akun)
    {
        $akun->delete();
        return redirect()->route('akun.index')->with('success','Akun berhasil dihapus!');
    }
}
