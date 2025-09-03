@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 fw-bold text-center">📊 Dashboard Rumah Sakit</h2>

    {{-- Statistik --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-3 text-center p-3 bg-primary text-white">
                <div class="fs-3 fw-bold">{{ $totalPasien }}</div>
                <div>Total Pasien</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-3 text-center p-3 bg-success text-white">
                <div class="fs-3 fw-bold">{{ $totalDokter }}</div>
                <div>Total Dokter</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-3 text-center p-3 bg-warning text-dark">
                <div class="fs-3 fw-bold">{{ $totalKunjungan }}</div>
                <div>Total Kunjungan</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-3 text-center p-3 bg-danger text-white">
                <div class="fs-3 fw-bold">{{ $totalRuangan }}</div>
                <div>Total Ruangan</div>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm rounded-3 p-3">
                <h5 class="text-center mb-3">📌 Statistik Penyakit</h5>
                <canvas id="chartPenyakit" height="200"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm rounded-3 p-3">
                <h5 class="text-center mb-3">👨‍⚕️ Kunjungan per Dokter</h5>
                <canvas id="chartDokter" height="200"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm rounded-3 p-3">
                <h5 class="text-center mb-3">🏥 Kunjungan Kamar</h5>
                <canvas id="chartKamar" height="200"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm rounded-3 p-3">
                <h5 class="text-center mb-3">🧑 vs 👩 Gender Pasien</h5>
                <canvas id="chartGender" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const chartGender = new Chart(document.getElementById('chartGender'), {
    type: 'pie',
    data: {
        labels: @json($labelsGender),
        datasets: [{
            data: @json($dataGender),
            backgroundColor:['#36A2EB','#FF6384']
        }]
    }
});

new Chart(document.getElementById('chartDokter'), {
    type: 'bar',
    data: {
        labels: @json($labelsDokter),
        datasets: [{
            label: 'Jumlah Kunjungan',
            data: @json($dataDokter),
            backgroundColor: '#198754'
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});

new Chart(document.getElementById('chartKamar'), {
    type: 'doughnut',
    data: {
        labels: @json($labelsKamar),
        datasets: [{
            data: @json($dataKamar),
            backgroundColor:['#FF9F40','#9966FF','#FFCD56','#36A2EB']
        }]
    }
});

new Chart(document.getElementById('chartPenyakit'), {
    type: 'bar',
    data: {
        labels: @json($labelsPenyakit),
        datasets: [{
            label: 'Jumlah Kunjungan',
            data: @json($dataPenyakit),
            backgroundColor: ['#dc3545', '#fd7e14', '#ffc107', '#0d6efd', '#6f42c1']
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});
</script>
@endsection
