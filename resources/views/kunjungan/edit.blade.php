@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="bi bi-journal-medical"></i> Edit Kunjungan</h4>
                </div>
                <div class="card-body">

                    {{-- Error Alert --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li><i class="bi bi-exclamation-circle"></i> {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('kunjungan.update', $kunjungan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- ================= USER ================= --}}
                        @if(Auth::user()->role == 'user')
                            <div class="card mb-3 border-0 shadow-sm">
                                <div class="card-header bg-light">
                                    <strong>Data Pasien</strong>
                                </div>
                                <div class="card-body">
                                    @if($kunjungan->status == 'pending')
                                        <div class="mb-3">
                                            <label class="form-label">Keluhan Penyakit</label>
                                            <textarea name="keluhan" class="form-control" required>{{ old('keluhan', $kunjungan->keluhan) }}</textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Tanggal Request</label>
                                            <input type="date" name="request_tanggal" value="{{ old('request_tanggal', $kunjungan->request_tanggal) }}" class="form-control" required>
                                        </div>
                                    @else
                                        <p class="alert alert-warning mb-0">Kunjungan sudah diproses, tidak bisa diubah.</p>
                                    @endif
                                </div>
                            </div>
                        @endif

                        {{-- ================= OPERATOR ================= --}}
                        @if(Auth::user()->role == 'operator')
                            <div class="card mb-3 border-0 shadow-sm">
                                <div class="card-header bg-light">
                                    <strong>Data Operator</strong>
                                </div>
                                <div class="card-body">

                                    <div class="mb-3">
                                        <label class="form-label">Keluhan Penyakit</label>
                                        <textarea class="form-control" readonly>{{ $kunjungan->keluhan }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Penyakit / Poli</label>
                                        <select id="penyakit" name="penyakit" class="form-select" required>
                                            <option value="">-- Pilih Spesialisasi --</option>
                                            @foreach(['Poli Umum','Poli Gigi','Poli Anak','Poli Mata','Poli Kulit','Poli Penyakit Dalam','Poli Konseling','Poli THT'] as $sp)
                                                <option value="{{ $sp }}" {{ old('penyakit', $kunjungan->penyakit) == $sp ? 'selected' : '' }}>
                                                    {{ $sp }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Dokter</label>
                                        <select id="idDokter" name="dokter_id" class="form-select" required>
                                            <option value="">-- Pilih Dokter --</option>
                                            @foreach($dokters as $dokter)
                                                <option value="{{ $dokter->id }}" {{ old('dokter_id', $kunjungan->dokter_id) == $dokter->id ? 'selected' : '' }}>
                                                    {{ $dokter->namaDokter }} ({{ $dokter->spesialisasi }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- <div class="mb-3">
                                        <label class="form-label">Ruangan</label>
                                        <select name="ruangan_id" class="form-select">
                                            <option value="">-- Pilih Ruangan --</option>
                                            @foreach($ruangans as $ruangan)
                                                <option value="{{ $ruangan->id }}" {{ $kunjungan->ruangan_id == $ruangan->id ? 'selected' : '' }}>
                                                    {{ $ruangan->namaRuangan }} (Sisa: {{ $ruangan->dayaTampung }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div> --}}

                                    {{-- <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Tanggal Masuk</label>
                                            <input type="date" name="tanggal_masuk" class="form-control"
                                                value="{{ old('tanggal_masuk', $kunjungan->tanggal_masuk) }}">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-select">
                                                <option value="pending" {{ $kunjungan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="diterima" {{ $kunjungan->status == 'diterima' ? 'selected' : '' }}>Diterima</option>
                                                <option value="dibatalkan" {{ $kunjungan->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                            </select>
                                        </div>
                                    </div> --}}

                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="pending" {{ $kunjungan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="diterima" {{ $kunjungan->status == 'diterima' ? 'selected' : '' }}>Diterima</option>
                                            <option value="dibatalkan" {{ $kunjungan->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                        </select>
                                    </div>

                                </div>
                            </div>
                        @endif

                        {{-- ================= DOKTER ================= --}}
                        {{-- @if(Auth::user()->role == 'dokter')
                            <div class="card mb-3 border-0 shadow-sm">
                                <div class="card-header bg-light">
                                    <strong>Data Dokter</strong>
                                </div>
                                <div class="card-body">

                                    <div class="mb-3">
                                        <label class="form-label">Tanggal Keluar</label>
                                        <input type="date" name="tanggal_keluar" class="form-control"
                                            value="{{ old('tanggal_keluar', $kunjungan->tanggal_keluar) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option value="diterima" {{ $kunjungan->status == 'diterima' ? 'selected' : '' }}>Diterima</option>
                                            <option value="dirawat" {{ $kunjungan->status == 'dirawat' ? 'selected' : '' }}>Dirawat</option>
                                            <option value="selesai" {{ $kunjungan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                        </select>
                                    </div>

                                </div>
                            </div>
                        @endif --}}

                        {{-- ================= DOKTER ================= --}}
                        @if(Auth::user()->role == 'dokter')
                            <div class="card mb-3 border-0 shadow-sm">
                                <div class="card-header bg-light">
                                    <strong>Data Dokter</strong>
                                </div>
                                <div class="card-body">

                                    <div class="mb-3">
                                        <label class="form-label">Tanggal Keluar</label>
                                        <input type="date" name="tanggal_keluar" class="form-control"
                                            value="{{ old('tanggal_keluar', $kunjungan->tanggal_keluar) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select id="status" name="status" class="form-select">
                                            <option value="diterima" {{ $kunjungan->status == 'diterima' ? 'selected' : '' }}>Diterima</option>
                                            <option value="rawat_jalan" {{ $kunjungan->status == 'rawat_jalan' ? 'selected' : '' }}>Rawat Jalan</option>
                                            <option value="rawat_inap" {{ $kunjungan->status == 'rawat_inap' ? 'selected' : '' }}>Rawat Inap</option>
                                            <option value="selesai" {{ $kunjungan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                        </select>
                                    </div>

                                    {{-- Tambahan khusus Rawat Inap --}}
                                    <div id="rawatInapFields" style="display:none;">
                                        <div class="mb-3">
                                            <label class="form-label">Ruangan</label>
                                            <select name="ruangan_id" class="form-select">
                                                <option value="">-- Pilih Ruangan --</option>
                                                @foreach($ruangans as $ruangan)
                                                    <option value="{{ $ruangan->id }}" {{ $kunjungan->ruangan_id == $ruangan->id ? 'selected' : '' }}>
                                                        {{ $ruangan->namaRuangan }} (Sisa: {{ $ruangan->dayaTampung }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Tanggal Masuk</label>
                                            <input type="date" name="tanggal_masuk" class="form-control"
                                                value="{{ old('tanggal_masuk', $kunjungan->tanggal_masuk) }}">
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @endif


                        <div class="d-flex justify-content-end">
                            <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary me-2">
                                <i class="bi bi-arrow-left"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

{{-- Ajax Filter Dokter --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $('#penyakit').change(function(){
        var spesialisasi = $(this).val();
        if(spesialisasi){
            $.ajax({
                url: '{{ url('dokters/by-spesialisasi') }}/' + spesialisasi,
                type: 'GET',
                dataType: 'json',
                success: function(data){
                    $('#idDokter').empty().append('<option value="">-- Pilih Dokter --</option>');
                    $.each(data, function(key, dokter){
                        $('#idDokter').append('<option value="'+dokter.id+'">'+dokter.namaDokter+' ('+dokter.spesialisasi+')</option>');
                    });
                }
            });
        } else {
            $('#idDokter').empty().append('<option value="">-- Pilih Dokter --</option>');
        }
    });
});
</script>

<script>
$(document).ready(function(){
    function toggleRawatInap() {
        if ($('#status').val() === 'rawat_inap') {
            $('#rawatInapFields').show();
        } else {
            $('#rawatInapFields').hide();
        }
    }

    $('#status').change(toggleRawatInap);
    toggleRawatInap(); // panggil saat halaman pertama kali load
});
</script>

@endsection
