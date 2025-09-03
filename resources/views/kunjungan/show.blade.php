@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Detail Kunjungan</h5>
            <a href="{{ route('kunjungan.index') }}" class="btn btn-light btn-sm">
                <i class="bi bi-arrow-left-circle"></i> Kembali
            </a>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <p><strong>Pasien:</strong> {{ $kunjungan->pasien->namaPasien }}</p>
                    <p><strong>Keluhan:</strong> {{ $kunjungan->keluhan }}</p>
                    <p><strong>Tanggal Kunjungan:</strong> {{ $kunjungan->request_tanggal }}</p>
                    <p><strong>Status:</strong> 
                        <span class="badge 
                            @if($kunjungan->status == 'selesai') bg-success 
                            @elseif($kunjungan->status == 'proses') bg-warning text-dark 
                            @else bg-secondary @endif">
                            {{ ucfirst($kunjungan->status) }}
                        </span>
                    </p>
                </div>
                <div class="col-md-6">
                    <p><strong>Dokter:</strong> {{ $kunjungan->dokter?->namaDokter ?? '-' }}</p>
                    <p><strong>Ruangan:</strong> {{ $kunjungan->ruangan->namaRuangan }}</p>
                    <p><strong>Tanggal Masuk:</strong> {{ $kunjungan->tanggal_masuk ?? '-' }}</p>
                    <p><strong>Tanggal Keluar:</strong> {{ $kunjungan->tanggal_keluar ?? '-' }}</p>
                </div>
            </div>

            {{-- Pemeriksaan --}}
            <hr class="my-4">
            <h5 class="mb-3">Hasil Pemeriksaan</h5>
            @if($kunjungan->pemeriksaan)
                <table class="table table-striped table-bordered">
                    <tbody>
                        <tr>
                            <th style="width: 25%">Diagnosa</th>
                            <td>{{ $kunjungan->pemeriksaan->diagnosa }}</td>
                        </tr>
                        <tr>
                            <th>Tindakan</th>
                            <td>{{ $kunjungan->pemeriksaan->tindakan }}</td>
                        </tr>
                        <tr>
                            <th>Obat</th>
                            <td>{{ $kunjungan->pemeriksaan->obat ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Dosis</th>
                            <td>{{ $kunjungan->pemeriksaan->dosis ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Catatan</th>
                            <td>{{ $kunjungan->pemeriksaan->catatan ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            @else
                <p class="text-muted">Belum ada pemeriksaan untuk kunjungan ini.</p>
            @endif
        </div>
    </div>
</div>
@endsection
