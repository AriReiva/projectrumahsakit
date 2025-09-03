<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Ruangan;
use App\Models\Kunjungan;
use DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Total count
        $totalPasien = Pasien::count();
        $totalDokter = Dokter::count();
        $totalKunjungan = Kunjungan::count();
        $totalRuangan = Ruangan::count();

        // Chart 1: Pasien berdasarkan jenis kelamin
        $genderStats = Pasien::select('jenisKelamin')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('jenisKelamin')
            ->get();
        $labelsGender = $genderStats->pluck('jenisKelamin')->toArray();
        $dataGender   = $genderStats->pluck('total')->toArray();

        // Chart 2: Kunjungan per dokter
        $dokterStats = Dokter::withCount('kunjungan')->get();
        $labelsDokter = $dokterStats->pluck('namaDokter')->toArray(); // pastikan kolom nama dokter itu "nama"
        $dataDokter   = $dokterStats->pluck('kunjungan_count')->toArray();

        // Chart 3: Pasien per ruangan
        $ruanganStats = Ruangan::withCount('kunjungan')->get();
        $labelsKamar = $ruanganStats->pluck('namaRuangan')->toArray();
        $dataKamar   = $ruanganStats->pluck('kunjungan_count')->toArray();
        // $ruanganStats = Ruangan::withCount(['kunjungan as kunjungan_count' => function ($q) {
        //         $q->where('status', '!=', 'selesai');
        //     }])
        //     ->get();
        // $labelsKamar = $ruanganStats->pluck('namaRuangan')->toArray();
        // $dataKamar   = $ruanganStats->pluck('kunjungan_count')->toArray();


        // Chart 4: Kunjungan per penyakit
        $penyakitStats = Kunjungan::select('penyakit', DB::raw('count(*) as total'))
            ->groupBy('penyakit')
            ->get();

        $labelsPenyakit = $penyakitStats->pluck('penyakit')->toArray();
        $dataPenyakit   = $penyakitStats->pluck('total')->toArray();

        return view('dashboard.index', compact(
            'totalPasien','totalDokter','totalKunjungan','totalRuangan',
            'labelsGender','dataGender',
            'labelsDokter', 'dataDokter',
            'labelsKamar','dataKamar',
            'labelsPenyakit', 'dataPenyakit'
        ));
    }
}
