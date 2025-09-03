@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Data Dokter</h2>

    <form action="{{ route('dokter.update', $dokter->id) }}" method="POST" class="card p-4 shadow-sm">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">ID Dokter</label>
            <input type="text" name="idDokter" class="form-control" value="{{ $dokter->idDokter }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Dokter</label>
            <input type="text" name="namaDokter" class="form-control" value="{{ $dokter->namaDokter }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" name="tanggalLahir" class="form-control" value="{{ $dokter->tanggalLahir }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Spesialisasi</label>
            <select name="spesialisasi" class="form-control" required>
                <option value="Poli Umum" {{ $dokter->spesialisasi == 'Poli Umum' ? 'selected' : '' }}>Poli Umum</option>
                <option value="Poli Gigi" {{ $dokter->spesialisasi == 'Poli Gigi' ? 'selected' : '' }}>Poli Gigi</option>
                <option value="Poli Anak" {{ $dokter->spesialisasi == 'Poli Anak' ? 'selected' : '' }}>Poli Anak</option>
                <option value="Poli Mata" {{ $dokter->spesialisasi == 'Poli Mata' ? 'selected' : '' }}>Poli Mata</option>
                <option value="Poli Kulit" {{ $dokter->spesialisasi == 'Poli Kulit' ? 'selected' : '' }}>Poli Kulit</option>
                <option value="Poli Penyakit Dalam" {{ $dokter->spesialisasi == 'Poli Penyakit Dalam' ? 'selected' : '' }}>Poli Penyakit Dalam</option>
                <option value="Poli Konseling" {{ $dokter->spesialisasi == 'Poli Konseling' ? 'selected' : '' }}>Poli Konseling</option>
                <option value="Poli THT" {{ $dokter->spesialisasi == 'Poli THT' ? 'selected' : '' }}>Poli THT</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Lokasi Praktik</label>
            <select name="lokasiPraktik" class="form-select" required>
                <option value="">-- Pilih Lokasi --</option>
                <option value="Jatiwaringin" {{ $dokter->lokasiPraktik == 'Jatiwaringin' ? 'selected' : '' }}>Jatiwaringin</option>
                <option value="Pondok Bambu" {{ $dokter->lokasiPraktik == 'Pondok Bambu' ? 'selected' : '' }}>Pondok Bambu</option>
                <option value="Duren Sawit" {{ $dokter->lokasiPraktik == 'Duren Sawit' ? 'selected' : '' }}>Duren Sawit</option>
                <option value="Cipinang" {{ $dokter->lokasiPraktik == 'Cipinang' ? 'selected' : '' }}>Cipinang</option>
                <option value="Pulo Gebang" {{ $dokter->lokasiPraktik == 'Pulo Gebang' ? 'selected' : '' }}>Pulo Gebang</option>
                <option value="Klender" {{ $dokter->lokasiPraktik == 'Klender' ? 'selected' : '' }}>Klender</option>
                <option value="Cakung" {{ $dokter->lokasiPraktik == 'Cakung' ? 'selected' : '' }}>Cakung</option>
                <option value="Rawamangun" {{ $dokter->lokasiPraktik == 'Rawamangun' ? 'selected' : '' }}>Rawamangun</option>
                <option value="Cibubur" {{ $dokter->lokasiPraktik == 'Cibubur' ? 'selected' : '' }}>Cibubur</option>
                <option value="Kebon Jeruk" {{ $dokter->lokasiPraktik == 'Kebon Jeruk' ? 'selected' : '' }}>Kebon Jeruk</option>
                <option value="Matraman" {{ $dokter->lokasiPraktik == 'Matraman' ? 'selected' : '' }}>Matraman</option>
                <option value="Munjul" {{ $dokter->lokasiPraktik == 'Munjul' ? 'selected' : '' }}>Munjul</option>
                <option value="Tangerang" {{ $dokter->lokasiPraktik == 'Tangerang' ? 'selected' : '' }}>Tangerang</option>
                <option value="Bekasi" {{ $dokter->lokasiPraktik == 'Bekasi' ? 'selected' : '' }}>Bekasi</option>
                <option value="Depok" {{ $dokter->lokasiPraktik == 'Depok' ? 'selected' : '' }}>Depok</option>
                <option value="Tambun" {{ $dokter->lokasiPraktik == 'Tambun' ? 'selected' : '' }}>Tambun</option>
                <option value="Ciracas" {{ $dokter->lokasiPraktik == 'Ciracas' ? 'selected' : '' }}>Ciracas</option>
                <option value="Cijantung" {{ $dokter->lokasiPraktik == 'Cijantung' ? 'selected' : '' }}>Cijantung</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label">Jam Praktik</label>
            <input type="time" name="jamPraktik" class="form-control" value="{{ $dokter->jamPraktik }}" required>
        </div>

        <div class="mb-3">
            <label for="user_id" class="form-label">User</label>
            <select class="form-select" id="user_id" name="user_id">
                <option value="">-- Pilih User --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}"
                        {{ old('user_id', isset($dokter) ? $dokter->user_id : '') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
        </div>


        <div class="d-flex justify-content-between">
            <a href="{{ route('dokter.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save2"></i> Update
            </button>
        </div>
    </form>
</div>
@endsection
