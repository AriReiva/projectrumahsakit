@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Tambah Ruangan</h2>

    <form action="{{ route('ruangan.store') }}" method="POST" class="card p-4 shadow-sm">
        @csrf
        <div class="mb-3">
            <label class="form-label">Kode Ruangan</label>
            <input type="text" 
                name="kodeRuangan" 
                class="form-control @error('kodeRuangan') is-invalid @enderror" 
                value="{{ old('kodeRuangan') }}" 
                required>

            @error('kodeRuangan')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>


        <div class="mb-3">
            <label class="form-label">Nama Ruangan</label>
            <input type="text" name="namaRuangan" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Daya Tampung</label>
            <input type="number" name="dayaTampung" class="form-control" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Lokasi</label>
            <select name="lokasi" class="form-select" required>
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

        <div class="d-flex justify-content-between">
            <a href="{{ route('ruangan.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="btn btn-success">
                <i class="bi bi-save"></i> Simpan
            </button>
        </div>
    </form>
</div>
@endsection
