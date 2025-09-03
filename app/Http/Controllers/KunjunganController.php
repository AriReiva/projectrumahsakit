<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Ruangan;
use App\Models\User;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class KunjunganController extends Controller
{
    public function index()
    {
        // $kunjungan = Kunjungan::with('user', 'dokter', 'ruangan')->get();
        $user = Auth::user();
        $pasienId = \App\Models\Pasien::where('user_id', Auth::id())->value('id');
        $dokterId = Dokter::where('user_id', Auth::id())->value('id');

        if ($user->role === 'operator') {
            // Operator bisa lihat semua
            $kunjungan = Kunjungan::with(['pasien', 'dokter'])->get();
        } elseif ($user->role === 'user') {
            // User hanya lihat kunjungan pasiennya sendiri
            $kunjungan = Kunjungan::with(['pasien', 'dokter'])
                        ->where('pasien_id', $pasienId)
                        ->get();
        } elseif ($user->role === 'dokter') {
            // Dokter hanya lihat kunjungan yang ditugaskan ke dia
            $kunjungan = Kunjungan::with(['pasien', 'dokter'])
                        ->where('dokter_id', $dokterId)
                        ->get();
        } else {
            // Default: kosong
            $kunjungan = collect();
        }
        return view('kunjungan.index', compact('kunjungan'));
    }

    public function create()
    {
        $dokters = Dokter::all();
        $ruangans = Ruangan::where('dayaTampung', '>', 0)->get(); // hanya ruangan yang masih ada slot
        return view('kunjungan.create', compact('dokters', 'ruangans'));
    }

    public function store(Request $request)
    {
        $pasienId = \App\Models\Pasien::where('user_id', Auth::id())->value('id');

        $request->validate([
            'keluhan' => 'required|string',
            'request_tanggal' => 'required|date',
        ]);

        Kunjungan::create([
            'pasien_id' => $pasienId,
            'keluhan' => $request->keluhan,
            'request_tanggal' => $request->request_tanggal,
            'status' => 'pending',
        ]);

        return redirect()->route('kunjungan.index')->with('success','Kunjungan berhasil dibuat');
    }

    public function getDoktersBySpesialisasi($spesialisasi)
    {
        $dokters = Dokter::where('spesialisasi', $spesialisasi)->get();
        return response()->json($dokters); // kembalikan JSON
    }

    public function edit($id)
    {
        $kunjungan = Kunjungan::findOrFail($id);
        $dokters = Dokter::all(); // ambil dari tabel dokters
        $ruangans = Ruangan::all();
        $pasien = \App\Models\Pasien::all();
        return view('kunjungan.edit', compact('kunjungan','dokters','ruangans','pasien'));
    }

    public function update(Request $request, $id)
    {
        $kunjungan = Kunjungan::findOrFail($id);
        $dokters = Dokter::all();

        // USER
        if (Auth::user()->role == 'user') {
            if ($kunjungan->status != 'pending') {
                return back()->with('error','Kunjungan sudah diproses, tidak bisa diubah');
            }

            $request->validate([
                'keluhan' => 'required|string',
                'request_tanggal' => 'required|date',
            ]);

            $kunjungan->update([
                'keluhan' => $request->keluhan,
                'request_tanggal' => $request->request_tanggal,
            ]);
        }

        // OPERATOR
        if (Auth::user()->role == 'operator') {
            $request->validate([
                'dokter_id' => 'required|exists:dokters,id',
                // 'ruangan_id' => 'required|exists:ruangan,id',
                // 'tanggal_masuk' => 'required|date',
                'status' => 'required|in:pending,diterima,dibatalkan'
            ]);

            // jika pindah ruangan, kembalikan dayaTampung ruangan lama & kurangi ruangan baru
            // if ($kunjungan->ruangan_id != $request->ruangan_id) {
            //     $ruanganLama = Ruangan::find($kunjungan->ruangan_id);
            //     if ($ruanganLama) $ruanganLama->increment('dayaTampung');

            //     $ruanganBaru = Ruangan::find($request->ruangan_id);
            //     if ($ruanganBaru && $ruanganBaru->dayaTampung > 0) $ruanganBaru->decrement('dayaTampung');
            // }

            $kunjungan->update([
                'dokter_id' => $request->dokter_id,
                'ruangan_id' => $request->ruangan_id,
                'tanggal_masuk' => $request->tanggal_masuk,
                'status' => $request->status,
                'penyakit' => $request->penyakit
            ]);
        }

        // DOKTER
        // if (Auth::user()->role == 'dokter') {
        //     // tombol selesai otomatis tanggal_keluar = today
        //     if ($request->action == 'selesai') {
        //         $kunjungan->tanggal_keluar = now()->toDateString();
        //         $kunjungan->status = 'selesai';

        //         // tambahkan slot ruangan kembali
                // if ($kunjungan->ruangan_id) {
                //     $ruangan = Ruangan::find($kunjungan->ruangan_id);
                //     if ($ruangan) $ruangan->increment('dayaTampung');
                // }
        //     } else {
        //         $kunjungan->update([
        //             'tanggal_keluar' => $request->tanggal_keluar,
        //             'status' => $request->status,
        //         ]);

        //         // tambahkan slot ruangan kembali
        //         if ($kunjungan->ruangan_id) {
        //             $ruangan = Ruangan::find($kunjungan->ruangan_id);
        //             if ($ruangan) $ruangan->increment('dayaTampung');
        //         }
        //     }
        // }

        // DOKTER
        if (Auth::user()->role == 'dokter') {
            $request->validate([
                'status'         => 'required|in:diterima,rawat_jalan,rawat_inap,selesai',
                'tanggal_keluar' => 'nullable|date',
                'tanggal_masuk'  => 'nullable|date',
                'ruangan_id'     => [
                    'nullable',
                    'exists:ruangan,id',
                    function ($attribute, $value, $fail) use ($request) {
                        if ($request->status === 'rawat_inap' && !$value) {
                            $fail('Ruangan wajib dipilih jika status rawat inap.');
                        }
                    }
                ]
            ]);

            // Jika dokter menekan tombol "Selesai"
           if ($request->status == 'selesai') {
                $kunjungan->tanggal_keluar = now()->toDateString();
                $kunjungan->status = 'selesai';

                // kembalikan slot ruangan
                if ($kunjungan->ruangan_id) {
                    $ruangan = Ruangan::find($kunjungan->ruangan_id);
                    if ($ruangan) $ruangan->increment('dayaTampung');
                }

                $kunjungan->save();
            }
            else {
                // kalau status rawat_inap wajib ruangan + tanggal masuk
                if ($request->status === 'rawat_inap') {
                    $request->validate([
                        'ruangan_id' => 'required|exists:ruangan,id',
                        'tanggal_masuk' => 'required|date'
                    ]);

                    // jika pindah ruangan
                    if ($kunjungan->ruangan_id != $request->ruangan_id) {
                        $ruanganLama = Ruangan::find($kunjungan->ruangan_id);
                        if ($ruanganLama) $ruanganLama->increment('dayaTampung');

                        $ruanganBaru = Ruangan::find($request->ruangan_id);
                        if ($ruanganBaru && $ruanganBaru->dayaTampung > 0) $ruanganBaru->decrement('dayaTampung');
                    }
                }

                $kunjungan->update([
                    'tanggal_keluar' => $request->tanggal_keluar,
                    'tanggal_masuk'  => $request->tanggal_masuk,
                    'ruangan_id'     => $request->ruangan_id,
                    'status'         => $request->status,
                ]);
            }
        }

        return redirect()->route('kunjungan.index')->with('success','Kunjungan berhasil diperbarui');
    }


    public function destroy($id)
    {
        $pasien = Kunjungan::findOrFail($id);

        // Kembalikan slot ruangan jika pasien masih diterima
        if($pasien->ruangan_id && $pasien->status == 'diterima'){
            $ruangan = Ruangan::find($pasien->ruangan_id);
            if($ruangan){
                $ruangan->increment('dayaTampung');
            }
        }

        $pasien->delete();

        return redirect()->route('kunjungan.index')->with('success','Kunjungan berhasil dihapus');
    }

    public function show($id)
    {
        $kunjungan = Kunjungan::with(['pasien', 'dokter', 'ruangan', 'pemeriksaan'])->findOrFail($id);
        return view('kunjungan.show', compact('kunjungan'));
    }
}
