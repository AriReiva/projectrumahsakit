@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Akun</h2>
    <form action="{{ route('akun.update',$akun->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ $akun->name }}" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $akun->email }}" required>
        </div>
        <div class="mb-3">
            <label>Password (kosongkan jika tidak diubah)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>
        {{-- <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="nohp" class="form-control" value="{{ $akun->nohp }}">
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control">{{ $akun->alamat }}</textarea>
        </div> --}}
        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control" required>
                <option value="user" {{ $akun->role=='user'?'selected':'' }}>User</option>
                <option value="admin" {{ $akun->role=='operator'?'selected':'' }}>Operator</option>
                <option value="admin" {{ $akun->role=='dokter'?'selected':'' }}>Dokter</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('akun.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
