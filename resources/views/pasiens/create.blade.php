@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Pasien</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pasiens.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="namaPasien" class="form-label">Nama Pasien</label>
            <input type="text" class="form-control" id="namaPasien" name="namaPasien" value="{{ old('namaPasien') }}" required>
        </div>

        <div class="mb-3">
            <label for="tanggalLahir" class="form-label">Tanggal Lahir</label>
            <input type="date" class="form-control" id="tanggalLahir" name="tanggalLahir" value="{{ old('tanggalLahir') }}" required>
        </div>

        <div class="mb-3">
            <label for="jenisKelamin" class="form-label">Jenis Kelamin</label>
            <select class="form-select" id="jenisKelamin" name="jenisKelamin" required>
                <option value="L" {{ old('jenisKelamin')=='L'?'selected':'' }}>Laki-laki</option>
                <option value="P" {{ old('jenisKelamin')=='P'?'selected':'' }}>Perempuan</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea class="form-control" id="alamat" name="alamat" rows="3" required>{{ old('alamat') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="kota" class="form-label">Kota</label>
            <input type="text" class="form-control" id="kota" name="kota" value="{{ old('kota') }}" required>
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

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('pasiens.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
