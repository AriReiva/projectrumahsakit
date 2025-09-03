@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Buat Kunjungan</h5>
                </div>
                <div class="card-body">
                    
                    {{-- Tampilkan error jika ada --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('kunjungan.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="keluhan" class="form-label fw-bold">Keluhan Penyakit</label>
                            <textarea name="keluhan" id="keluhan" class="form-control" rows="4" placeholder="Tuliskan keluhan Anda..." required>{{ old('keluhan') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="request_tanggal" class="form-label fw-bold">Tanggal Request</label>
                            <input type="date" name="request_tanggal" id="request_tanggal" 
                                class="form-control" 
                                value="{{ old('request_tanggal') }}" 
                                required>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('kunjungan.index') }}" class="btn btn-light me-2">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send-fill me-1"></i> Kirim
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
