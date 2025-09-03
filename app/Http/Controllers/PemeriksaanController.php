<?php

namespace App\Http\Controllers;

use App\Models\Pemeriksaan;
use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PemeriksaanController extends Controller
{
    public function create($kunjungan_id)
    {
        $kunjungan = Kunjungan::with('pasien')->findOrFail($kunjungan_id);

        if ($kunjungan->status != 'diterima' && $kunjungan->status != 'dirawat') {
            return redirect()->back()->with('error', 'Kunjungan belum bisa diperiksa.');
        }

        return view('pemeriksaan.create', compact('kunjungan'));
    }

    public function store(Request $request)
    {
        $dokterId = \App\Models\Dokter::where('user_id', Auth::id())->value('id');

        $request->validate([
            'kunjungan_id' => 'required|exists:kunjungan,id',
            'diagnosa' => 'required|string',
            'tindakan' => 'required|string',
            'obat' => 'nullable|string|max:255',
            'dosis' => 'nullable|string|max:255',
            'catatan' => 'nullable|string',
        ]);

        // cek apakah kunjungan ini sudah punya pemeriksaan
        $pemeriksaan = Pemeriksaan::where('kunjungan_id', $request->kunjungan_id)->first();

        if ($pemeriksaan) {
            // update
            $pemeriksaan->update([
                'dokter_id' => $dokterId,
                'diagnosa' => $request->diagnosa,
                'tindakan' => $request->tindakan,
                'obat' => $request->obat,
                'dosis' => $request->dosis,
                'catatan' => $request->catatan,
            ]);
        } else {
            // create baru
            Pemeriksaan::create([
                'kunjungan_id' => $request->kunjungan_id,
                'dokter_id' => $dokterId,
                'diagnosa' => $request->diagnosa,
                'tindakan' => $request->tindakan,
                'obat' => $request->obat,
                'dosis' => $request->dosis,
                'catatan' => $request->catatan,
            ]);
        }

        return redirect()->route('kunjungan.index')->with('success', 'Pemeriksaan berhasil disimpan.');
    }

}
