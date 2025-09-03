@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Data Ruangan</h2>

    <form action="{{ route('ruangan.update', $ruangan->id) }}" method="POST" class="card p-4 shadow-sm">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Kode Ruangan</label>
            <input type="text" name="kodeRuangan" class="form-control" value="{{ $ruangan->kodeRuangan }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Ruangan</label>
            <input type="text" name="namaRuangan" class="form-control" value="{{ $ruangan->namaRuangan }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Daya Tampung</label>
            <input type="number" name="dayaTampung" class="form-control" value="{{ $ruangan->dayaTampung }}" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Lokasi</label>
            <select name="lokasi" class="form-select" required>
                <option value="">-- Pilih Lokasi --</option>
                <option value="Jatiwaringin" {{ $ruangan->lokasi == 'Jatiwaringin' ? 'selected' : '' }}>Jatiwaringin</option>
                <option value="Pondok Bambu" {{ $ruangan->lokasi == 'Pondok Bambu' ? 'selected' : '' }}>Pondok Bambu</option>
                <option value="Duren Sawit" {{ $ruangan->lokasi == 'Duren Sawit' ? 'selected' : '' }}>Duren Sawit</option>
                <option value="Cipinang" {{ $ruangan->lokasi == 'Cipinang' ? 'selected' : '' }}>Cipinang</option>
                <option value="Pulo Gebang" {{ $ruangan->lokasi == 'Pulo Gebang' ? 'selected' : '' }}>Pulo Gebang</option>
                <option value="Klender" {{ $ruangan->lokasi == 'Klender' ? 'selected' : '' }}>Klender</option>
                <option value="Cakung" {{ $ruangan->lokasi == 'Cakung' ? 'selected' : '' }}>Cakung</option>
                <option value="Rawamangun" {{ $ruangan->lokasi == 'Rawamangun' ? 'selected' : '' }}>Rawamangun</option>
                <option value="Cibubur" {{ $ruangan->lokasi == 'Cibubur' ? 'selected' : '' }}>Cibubur</option>
                <option value="Kebon Jeruk" {{ $ruangan->lokasi == 'Kebon Jeruk' ? 'selected' : '' }}>Kebon Jeruk</option>
                <option value="Matraman" {{ $ruangan->lokasi == 'Matraman' ? 'selected' : '' }}>Matraman</option>
                <option value="Munjul" {{ $ruangan->lokasi == 'Munjul' ? 'selected' : '' }}>Munjul</option>
                <option value="Tangerang" {{ $ruangan->lokasi == 'Tangerang' ? 'selected' : '' }}>Tangerang</option>
                <option value="Bekasi" {{ $ruangan->lokasi == 'Bekasi' ? 'selected' : '' }}>Bekasi</option>
                <option value="Depok" {{ $ruangan->lokasi == 'Depok' ? 'selected' : '' }}>Depok</option>
                <option value="Tambun" {{ $ruangan->lokasi == 'Tambun' ? 'selected' : '' }}>Tambun</option>
                <option value="Ciracas" {{ $ruangan->lokasi == 'Ciracas' ? 'selected' : '' }}>Ciracas</option>
                <option value="Cijantung" {{ $ruangan->lokasi == 'Cijantung' ? 'selected' : '' }}>Cijantung</option>
            </select>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('ruangan.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save2"></i> Update
            </button>
        </div>
    </form>
</div>
@endsection
