@extends('layouts.app')

@section('content')
<div class="container my-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Daftar Akun</h4>
            <a href="{{ route('akun.create') }}" class="btn btn-light btn-sm">
                <i class="bi bi-plus-circle"></i> Tambah Akun
            </a>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($akuns as $akun)
                        <tr>
                            <td>{{ $akun->name }}</td>
                            <td>{{ $akun->email }}</td>
                            <td>
                                <span class="badge 
                                    @if($akun->role == 'admin') bg-warning
                                    @elseif($akun->role == 'dokter') bg-success 
                                    @elseif($akun->role == 'operator') bg-info 
                                    @else bg-secondary @endif
                                ">
                                    {{ ucfirst($akun->role) }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('akun.show',$akun->id) }}" class="btn btn-outline-info btn-sm">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                <a href="{{ route('akun.edit',$akun->id) }}" class="btn btn-outline-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <form action="{{ route('akun.destroy',$akun->id) }}" method="POST" 
                                      class="d-inline" onsubmit="return confirm('Yakin hapus akun ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach

                        @if($akuns->isEmpty())
                        <tr>
                            <td colspan="4" class="text-center text-muted">Belum ada akun.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
