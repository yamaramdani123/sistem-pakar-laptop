@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')
<style>
    .stat-card {
        background: #fff;
        border: none;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    .stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 30px rgba(0,0,0,0.1); }
    .stat-card .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: #fff;
        margin-bottom: 1rem;
    }
    .stat-card .stat-number {
        font-size: 2rem;
        font-weight: 800;
        letter-spacing: -1px;
        margin-bottom: 0.15rem;
    }
    .stat-card .stat-label {
        color: #90a4ae;
        font-weight: 500;
        font-size: 0.85rem;
        margin-bottom: 0;
    }
    .stat-card .stat-link {
        position: absolute;
        bottom: 1rem;
        right: 1.5rem;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        opacity: 0;
        transition: all 0.3s;
    }
    .stat-card:hover .stat-link { opacity: 1; }
</style>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #1a237e, #3949ab);">
                <i class="bi bi-clipboard2-pulse"></i>
            </div>
            <div class="stat-number" style="color:#1a237e;">{{ $totalDiagnosa }}</div>
            <p class="stat-label">Total Diagnosa</p>
            <a href="{{ route('admin.diagnosa.index') }}" class="stat-link" style="color:#1a237e;">Lihat <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #00838f, #26c6da);">
                <i class="bi bi-motherboard"></i>
            </div>
            <div class="stat-number" style="color:#00838f;">{{ $totalKerusakan }}</div>
            <p class="stat-label">Total Kerusakan</p>
            <a href="{{ route('admin.kerusakan.index') }}" class="stat-link" style="color:#00838f;">Lihat <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="stat-card">
            <div class="stat-icon" style="background: linear-gradient(135deg, #e65100, #ff9800);">
                <i class="bi bi-clipboard2-pulse"></i>
            </div>
            <div class="stat-number" style="color:#e65100;">{{ $totalGejala }}</div>
            <p class="stat-label">Total Gejala</p>
            <a href="{{ route('admin.gejala.index') }}" class="stat-link" style="color:#e65100;">Lihat <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-bar-chart-fill" style="color:#1a237e;"></i> Kerusakan Terbanyak
            </div>
            <div class="card-body">
                <canvas id="kerusakanChart" style="min-height: 250px;"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-graph-up" style="color:#00bcd4;"></i> Diagnosa Bulanan {{ date('Y') }}
            </div>
            <div class="card-body">
                <canvas id="bulananChart" style="min-height: 250px;"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const bulanNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const kerusakanData = @json($kerusakanTerbanyak);
const bulananData = @json($diagnosaBulanan);

new Chart(document.getElementById('kerusakanChart'), {
    type: 'bar',
    data: {
        labels: kerusakanData.map(d => d.kerusakan ? d.kerusakan.nama_kerusakan : 'Unknown'),
        datasets: [{
            label: 'Diagnosa',
            data: kerusakanData.map(d => d.total),
            backgroundColor: ['rgba(26,35,126,0.7)', 'rgba(0,188,212,0.7)', 'rgba(0,131,143,0.7)', 'rgba(230,81,0,0.7)', 'rgba(74,20,140,0.7)'],
            borderColor: ['#1a237e', '#00bcd4', '#00838f', '#e65100', '#4a148c'],
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 } }
        }
    }
});

new Chart(document.getElementById('bulananChart'), {
    type: 'line',
    data: {
        labels: bulananData.map(d => bulanNames[d.bulan - 1]),
        datasets: [{
            label: 'Diagnosa',
            data: bulananData.map(d => d.total),
            fill: true,
            backgroundColor: 'rgba(0,188,212,0.1)',
            borderColor: '#00bcd4',
            borderWidth: 3,
            tension: 0.4,
            pointBackgroundColor: '#fff',
            pointBorderColor: '#00bcd4',
            pointBorderWidth: 3,
            pointRadius: 5,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1 } }
        }
    }
});
</script>
@endpush
