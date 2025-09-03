@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Data Pasien</h2>
        <a href="{{ route('pasiens.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Pasien
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="table-responsive shadow-sm">
        <table class="table table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Tanggal Lahir</th>
                    <th>Umur</th>
                    <th>Jenis Kelamin</th>
                    <th>Alamat</th>
                    <th>Kota</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pasiens as $pasien)
                    <tr>
                        <td>{{ $pasien->id}}</td>
                        <td>{{ $pasien->namaPasien }}</td>
                        <td>{{ $pasien->tanggalLahir }}</td>
                        <td>{{ \Carbon\Carbon::parse($pasien->tanggalLahir)->age }} tahun</td>
                        <td>{{ $pasien->jenisKelamin=='L'?'Laki-laki':'Perempuan' }}</td>
                        <td>{{ $pasien->alamat }}</td>
                        <td>{{ $pasien->kota }}</td>
                        <td class="text-center">
                            <a href="{{ route('pasiens.show', $pasien) }}" class="btn btn-sm btn-info me-1">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('pasiens.edit', $pasien) }}" class="btn btn-sm btn-warning me-1">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('pasiens.destroy', $pasien) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data pasien ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data pasien.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
