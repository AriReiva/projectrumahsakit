@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Daftar Kunjungan</h4>
            @if(auth()->user()->role == 'user')
                <a href="{{ route('kunjungan.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle"></i> Buat Kunjungan Baru
                </a>
            @endif
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Pasien</th>
                            <th>Keluhan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Dokter</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kunjungan as $k)
                        <tr>
                            <td>{{ $k->pasien?->namaPasien}}</td>
                            <td>{{ $k->keluhan}}</td>
                            <td>{{ $k->request_tanggal}}</td>
                            <td>
                                @if($k->status == 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($k->status == 'diterima')
                                    <span class="badge bg-info text-dark">Diterima</span>
                                @elseif($k->status == 'dirawat')
                                    <span class="badge bg-primary">Dirawat</span>
                                @elseif($k->status == 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-secondary">{{ $k->status }}</span>
                                @endif
                            </td>
                            <td>{{ $k->dokter?->namaDokter}}</td>
                            <td class="text-center">
                                <a href="{{ route('kunjungan.show', $k->id) }}" 
                                   class="btn btn-outline-info btn-sm me-1">
                                   <i class="bi bi-eye"></i> Detail
                                </a>
                                
                                {{-- User bisa batalkan kalau masih pending --}}
                                @if(auth()->user()->role == 'user' && $k->status == 'pending')
                                    <form action="{{ route('kunjungan.destroy', $k->id) }}" 
                                          method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-x-circle"></i> Batalkan
                                        </button>
                                    </form>
                                @endif

                                {{-- Operator bisa assign dokter --}}
                                @if(auth()->user()->role == 'operator' && $k->status == 'pending')
                                    <a href="{{ route('kunjungan.edit', $k->id) }}" 
                                       class="btn btn-outline-warning btn-sm">
                                       <i class="bi bi-person-check"></i> Proses
                                    </a>
                                @endif

                                {{-- Dokter bisa isi pemeriksaan --}}
                                @if(auth()->user()->role == 'dokter' && ($k->status == 'diterima' || $k->status == 'dirawat' || $k->status == 'rawat_jalan'|| $k->status == 'rawat_inap'))
                                    <a href="{{ route('pemeriksaan.create', ['kunjungan_id' => $k->id]) }}" 
                                       class="btn btn-outline-success btn-sm me-1">
                                       <i class="bi bi-journal-medical"></i> Isi Pemeriksaan
                                    </a>

                                    <a href="{{ route('kunjungan.edit', $k->id) }}" 
                                       class="btn btn-outline-warning btn-sm">
                                       <i class="bi bi-gear"></i> Proses
                                    </a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada data kunjungan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

