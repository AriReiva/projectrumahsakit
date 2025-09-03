@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 fw-bold text-center">👤 Detail Akun</h2>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">
            <h5 class="card-title mb-3">📌 Informasi Akun</h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Nama:</strong> {{ $akun->name }}</li>
                <li class="list-group-item"><strong>Email:</strong> {{ $akun->email }}</li>
                <li class="list-group-item">
                    <strong>Role:</strong>
                    <span class="badge 
                        @if($akun->role === 'user') bg-primary 
                        @elseif($akun->role === 'dokter') bg-success 
                        @else bg-secondary @endif">
                        {{ ucfirst($akun->role) }}
                    </span>
                </li>
            </ul>
        </div>

        <div class="card-footer text-end">
            <a href="{{ route('akun.index') }}" class="btn btn-outline-secondary">
                ⬅️ Kembali
            </a>
        </div>
    </div>
</div>
@endsection
