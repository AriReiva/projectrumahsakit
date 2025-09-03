@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-person-vcard"></i> Detail Dokter
            </h5>
            <a href="{{ route('dokter.index') }}" class="btn btn-light btn-sm">
                <i class="bi bi-arrow-left-circle"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                <li class="list-group-item">
                    <strong>ID Dokter:</strong> {{ $dokter->idDokter }}
                </li>
                <li class="list-group-item">
                    <strong>Nama:</strong> {{ $dokter->namaDokter }}
                </li>
                <li class="list-group-item">
                    <strong>Tanggal Lahir:</strong> {{ \Carbon\Carbon::parse($dokter->tanggalLahir)->format('d M Y') }}
                </li>
                <li class="list-group-item">
                    <strong>Spesialisasi:</strong> {{ $dokter->spesialisasi }}
                </li>
                <li class="list-group-item">
                    <strong>Lokasi Praktik:</strong> {{ $dokter->lokasiPraktik }}
                </li>
                <li class="list-group-item">
                    <strong>Jam Praktik:</strong> {{ $dokter->jamPraktik }}
                </li>
                <li class="list-group-item">
                    <strong>Ruangan:</strong> 
                    {{ $dokter->ruangan ? $dokter->ruangan->namaRuangan : '-' }}
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
