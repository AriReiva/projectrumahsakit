@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Data Dokter</h2>
        <a href="{{ route('dokter.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Dokter
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="table-responsive shadow-sm">
        <table class="table table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>ID Dokter</th>
                    <th>Nama</th>
                    <th>tanggalLahir</th>
                    <th>Spesialisasi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dokters as $dokter)
                    <tr>
                        <td>{{ $dokter->idDokter }}</td>
                        <td>{{ $dokter->namaDokter }}</td>
                        <td>{{ $dokter->tanggalLahir }}</td>
                        <td>{{ $dokter->spesialisasi }}</td>
                        <td class="text-center">
                            <a href="{{ route('dokter.show', $dokter->id) }}" class="btn btn-sm btn-info me-1">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('dokter.edit', $dokter->id) }}" class="btn btn-sm btn-warning me-1">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('dokter.destroy', $dokter->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data dokter ini?')">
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
                        <td colspan="4" class="text-center text-muted">Belum ada data dokter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
