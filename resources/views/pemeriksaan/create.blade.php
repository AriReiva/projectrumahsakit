@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="bi bi-clipboard-heart"></i> Isi Pemeriksaan</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('pemeriksaan.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="kunjungan_id" value="{{ $kunjungan->id }}">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Diagnosa</label>
                            <textarea name="diagnosa" class="form-control" rows="3" required>{{ old('diagnosa', $kunjungan->pemeriksaan->diagnosa ?? '') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Tindakan</label>
                            <textarea name="tindakan" class="form-control" rows="3" required>{{ old('tindakan', $kunjungan->pemeriksaan->tindakan ?? '') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Obat</label>
                                <input type="text" name="obat" class="form-control"
                                    value="{{ old('obat', $kunjungan->pemeriksaan->obat ?? '') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Dosis</label>
                                <input type="text" name="dosis" class="form-control"
                                    value="{{ old('dosis', $kunjungan->pemeriksaan->dosis ?? '') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Catatan</label>
                            <textarea name="catatan" class="form-control" rows="3">{{ old('catatan', $kunjungan->pemeriksaan->catatan ?? '') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save"></i> Simpan Pemeriksaan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection
