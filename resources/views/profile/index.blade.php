@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4 fw-bold text-center">
        <i class="bi bi-person-circle"></i> Profil Saya
    </h3>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">

            {{-- Data Akun --}}
            <h5 class="mb-3"><i class="bi bi-person-badge"></i> Data Akun</h5>
            <div class="row mb-2">
                <div class="col-md-6">
                    <p><strong>Nama Akun:</strong> {{ $user->name }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                </div>
            </div>
            <p><strong>Role:</strong> 
                <span class="badge px-3 py-2
                    @if($user->role === 'user') bg-primary 
                    @elseif($user->role === 'dokter') bg-success 
                    @else bg-secondary @endif">
                    {{ ucfirst($user->role) }}
                </span>
            </p>

            <hr>

            {{-- Detail Role --}}
            @if($user->role === 'user' && $detail)
                <h5 class="mt-3"><i class="bi bi-heart-pulse"></i> Detail Pasien</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><strong>Nama Pasien:</strong> {{ $detail->namaPasien }}</li>
                    <li class="list-group-item"><strong>Tanggal Lahir:</strong> {{ $detail->tanggalLahir }}</li>
                    <li class="list-group-item"><strong>Jenis Kelamin:</strong> 
                        {{ $detail->jenisKelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </li>
                    <li class="list-group-item"><strong>Alamat:</strong> {{ $detail->alamat }}</li>
                    <li class="list-group-item"><strong>Kota:</strong> {{ $detail->kota }}</li>
                </ul>

            @elseif($user->role === 'dokter' && $detail)
                <h5 class="mt-3"><i class="bi bi-stethoscope"></i> Detail Dokter</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><strong>ID Dokter:</strong> {{ $detail->idDokter }}</li>
                    <li class="list-group-item"><strong>Nama Dokter:</strong> {{ $detail->namaDokter }}</li>
                    <li class="list-group-item"><strong>Tanggal Lahir:</strong> {{ $detail->tanggalLahir }}</li>
                    <li class="list-group-item"><strong>Spesialisasi:</strong> {{ $detail->spesialisasi }}</li>
                    <li class="list-group-item"><strong>Lokasi Praktik:</strong> {{ $detail->lokasiPraktik }}</li>
                    <li class="list-group-item"><strong>Jam Praktik:</strong> {{ $detail->jamPraktik }}</li>
                </ul>

            @else
                <h5 class="mt-3"><i class="bi bi-gear"></i> Detail Operator</h5>
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle"></i> Operator tidak memiliki data tambahan selain akun.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
