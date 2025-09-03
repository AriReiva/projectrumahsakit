@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Data Ruangan</h2>
        <a href="{{ route('ruangan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Ruangan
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
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Daya Tampung</th>
                    <th>Lokasi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ruangan as $r)
                    <tr>
                        <td>{{ $r->kodeRuangan }}</td>
                        <td>{{ $r->namaRuangan }}</td>
                        <td>{{ $r->dayaTampung }}</td>
                        <td>{{ $r->lokasi }}</td>
                        <td class="text-center">
                            <a href="{{ route('ruangan.show', $r->id) }}" class="btn btn-sm btn-info me-1">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('ruangan.edit', $r->id) }}" class="btn btn-sm btn-warning me-1">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('ruangan.destroy', $r->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data ruangan ini?')">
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
                        <td colspan="6" class="text-center text-muted">Belum ada data ruangan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
