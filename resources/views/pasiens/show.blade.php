@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detail Pasien</h2>
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $pasien->id}}</p>
            <p><strong>Nama:</strong> {{ $pasien->namaPasien }}</p>
            <p><strong>Tanggal Lahir:</strong> {{ $pasien->tanggalLahir }}</p>
            <p><strong>Umur:</strong> {{ \Carbon\Carbon::parse($pasien->tanggalLahir)->age }} tahun</p>
            <p><strong>Jenis Kelamin:</strong> {{ $pasien->jenisKelamin=='L'?'Laki-laki':'Perempuan' }}</p>
            <p><strong>Alamat:</strong> {{ $pasien->alamat }}</p>
            <p><strong>Kota:</strong> {{ $pasien->kota }}</p>
        </div>
    </div>
    <a href="{{ route('pasiens.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
