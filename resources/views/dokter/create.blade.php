@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4"> Tambah Dokter</h2>

    <form action="{{ route('dokter.store') }}" method="POST" class="card p-4 shadow-sm">
        @csrf

        <div class="mb-3">
            <label class="form-label">ID Dokter</label>
            <input type="text" name="idDokter" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Dokter</label>
            <input type="text" name="namaDokter" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" name="tanggalLahir" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Spesialisasi</label>
            <select name="spesialisasi" class="form-control" required>
                <option value="">-- Pilih Spesialisasi --</option>
                <option value="Poli Umum">Poli Umum</option>
                <option value="Poli Gigi">Poli Gigi</option>
                <option value="Poli Anak">Poli Anak</option>
                <option value="Poli Mata">Poli Mata</option>
                <option value="Poli Kulit">Poli Kulit</option>
                <option value="Poli Penyakit Dalam">Poli Penyakit Dalam</option>
                <option value="Poli Konseling">Poli Konseling</option>
                <option value="Poli THT">Poli THT</option>
            </select>
        </div>


        <div class="mb-3">
            <label class="form-label">Lokasi Praktik</label>
            <select name="lokasiPraktik" class="form-select" required>
                <option value="">-- Pilih Lokasi --</option>
                <option value="Jatiwaringin">Jatiwaringin</option>
                <option value="Pondok Bambu">Pondok Bambu</option>
                <option value="Duren Sawit">Duren Sawit</option>
                <option value="Cipinang">Cipinang</option>
                <option value="Pulo Gebang">Pulo Gebang</option>
                <option value="Klender">Klender</option>
                <option value="Cakung">Cakung</option>
                <option value="Rawamangun">Rawamangun</option>
                <option value="Cibubur">Cibubur</option>
                <option value="Kebon Jeruk">Kebon Jeruk</option>
                <option value="Matraman">Matraman</option>
                <option value="Munjul">Munjul</option>
                <option value="Tangerang">Tangerang</option>
                <option value="Bekasi">Bekasi</option>
                <option value="Depok">Depok</option>
                <option value="Tambun">Tambun</option>
                <option value="Ciracas">Ciracas</option>
                <option value="Cijantung">Cijantung</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label">Jam Praktik</label>
            <input type="time" name="jamPraktik" class="form-control" placeholder="Contoh: 08:00 - 14:00" required>
        </div>

        <div class="mb-3">
            <label for="user_id" class="form-label">User</label>
            <select class="form-select" id="user_id" name="user_id">
                <option value="">-- Pilih User --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id')==$user->id?'selected':'' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('dokter.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="btn btn-success">
                <i class="bi bi-save"></i> Simpan
            </button>
        </div>
    </form>
</div>
@endsection
