@extends('layouts.guest')
@section('title', 'Hasil Diagnosa')
@section('page-title', 'Hasil Diagnosa')
@section('page-subtitle', 'Berikut adalah hasil analisis berdasarkan gejala yang Anda pilih')

@section('content')
<style>
    .result-card {
        background: #fff;
        border: none;
        border-radius: 24px;
        box-shadow: var(--shadow-md);
        overflow: hidden;
    }
    .result-header {
        background: var(--gradient-1);
        padding: 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .result-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.06) 0%, transparent 70%);
        border-radius: 50%;
    }
    .result-header h3 { color: #fff; font-weight: 700; margin-bottom: 0.25rem; position: relative; z-index: 1; }
    .result-header .kode-badge-result {
        display: inline-block;
        background: rgba(255,255,255,0.15);
        color: rgba(255,255,255,0.8);
        padding: 0.25rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        position: relative;
        z-index: 1;
    }
    .result-body { padding: 2.5rem 2rem; }

    .percentage-ring {
        position: relative;
        width: 180px;
        height: 180px;
        margin: 0 auto 1.5rem;
    }
    .percentage-ring .ring-value {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
    }
    .percentage-ring .ring-value h2 {
        font-size: 3rem;
        font-weight: 800;
        background: var(--gradient-2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1;
    }
    .percentage-ring .ring-value small {
        color: #90a4ae;
        font-weight: 500;
        font-size: 0.85rem;
    }

    .info-section {
        background: #f8f9fc;
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border-left: 4px solid var(--primary);
    }
    .info-section h6 {
        font-weight: 700;
        color: var(--primary-dark);
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .info-section p { color: #546e7a; margin-bottom: 0; line-height: 1.7; font-size: 0.95rem; }

    .gejala-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 6px;
    }
    .gejala-table th {
        color: #90a4ae;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 0.5rem 1rem;
        border: none;
    }
    .gejala-table td {
        background: #f8f9fc;
        padding: 0.75rem 1rem;
        border: none;
        font-size: 0.9rem;
        color: #37474f;
    }
    .gejala-table td:first-child { border-radius: 10px 0 0 10px; }
    .gejala-table td:last-child { border-radius: 0 10px 10px 0; }
    .gejala-table .cf-badge {
        display: inline-block;
        padding: 0.2rem 0.75rem;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .saran-card {
        background: linear-gradient(135deg, #e0f2f1 0%, #b2dfdb 100%);
        border: none;
        border-radius: 16px;
        padding: 1.5rem;
    }
    .saran-card h6 { color: #004d40; font-weight: 700; }
    .saran-card p { color: #00695c; font-size: 0.9rem; margin-bottom: 0; }

    .action-buttons .btn-action {
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s;
    }
    .action-buttons .btn-action:hover { transform: translateY(-2px); }

    .no-result-card {
        background: #fff;
        border: none;
        border-radius: 24px;
        padding: 3rem;
        text-align: center;
        box-shadow: var(--shadow-md);
    }
    .no-result-card .icon-warning {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: #fff3e0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2.5rem;
        color: #ff9800;
    }
</style>

@if($diagnosa->kerusakan)
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="result-card">
            <div class="result-header">
                <h3>{{ $diagnosa->kerusakan->nama_kerusakan }}</h3>
                <span class="kode-badge-result">{{ $diagnosa->kerusakan->kode }}</span>
            </div>
            <div class="result-body">
                <div class="percentage-ring">
                    <svg width="180" height="180" viewBox="0 0 180 180">
                        <circle cx="90" cy="90" r="75" fill="none" stroke="#e8eaf6" stroke-width="10"/>
                        <circle cx="90" cy="90" r="75" fill="none" stroke="url(#gradient)" stroke-width="10"
                            stroke-dasharray="471.24"
                            stroke-dashoffset="{{ 471.24 - (471.24 * $diagnosa->persentase / 100) }}"
                            stroke-linecap="round" transform="rotate(-90, 90, 90)"/>
                        <defs>
                            <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#00bcd4"/>
                                <stop offset="100%" stop-color="#26c6da"/>
                            </linearGradient>
                        </defs>
                    </svg>
                    <div class="ring-value">
                        <h2>{{ number_format($diagnosa->persentase, 0) }}%</h2>
                        <small>Tingkat Kepastian</small>
                    </div>
                </div>

                <div class="progress-gradient mb-4">
                    <div class="progress-bar" role="progressbar"
                        style="width: {{ $diagnosa->persentase }}%"></div>
                </div>

                <div class="info-section">
                    <h6><i class="bi bi-info-circle"></i>Deskripsi Kerusakan</h6>
                    <p>{{ $diagnosa->kerusakan->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                </div>

                <div class="info-section" style="border-left-color: #00bcd4;">
                    <h6><i class="bi bi-tools" style="color:#00bcd4;"></i>Solusi & Penanganan</h6>
                    <p>{{ $diagnosa->kerusakan->solusi ?? 'Tidak ada solusi.' }}</p>
                </div>

                <div class="card border-0 mb-4">
                    <div class="card-header bg-transparent border-0 px-0 pt-0">
                        <h6 class="fw-bold" style="color:var(--primary-dark);">
                            <i class="bi bi-list-check me-2"></i>Gejala yang Dipilih
                        </h6>
                    </div>
                    <div class="card-body px-0 pb-0">
                        <table class="gejala-table">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Gejala</th>
                                    <th class="text-center">CF User</th>
                                    <th class="text-center">CF Hasil</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($diagnosa->detail as $d)
                                <tr>
                                    <td><span class="badge-gradient" style="font-size:0.7rem;">{{ $d->gejala->kode ?? '-' }}</span></td>
                                    <td>{{ $d->gejala->nama_gejala ?? '-' }}</td>
                                    <td class="text-center">
                                        <span class="cf-badge" style="background:rgba(26,35,126,0.08);color:var(--primary);">
                                            {{ $d->cf_user }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="cf-badge" style="background:rgba(0,188,212,0.1);color:#00838f;">
                                            {{ $d->cf_hasil }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="saran-card mb-4">
                    <h6><i class="bi bi-lightbulb me-2"></i>Saran Perbaikan</h6>
                    <p>Segera bawa laptop Anda ke tempat servis terpercaya untuk penanganan lebih lanjut.
                        <a href="{{ route('tempat-servis') }}" class="fw-bold" style="color:#004d40;">
                            Lihat rekomendasi tempat servis <i class="bi bi-arrow-right"></i>
                        </a>
                    </p>
                </div>

                <div class="action-buttons text-center">
                    <a href="{{ route('diagnosa.index') }}" class="btn btn-gradient btn-action me-2">
                        <i class="bi bi-arrow-repeat me-1"></i>Diagnosa Ulang
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-outline-gradient btn-action">
                        <i class="bi bi-house-door me-1"></i>Ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@else
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="no-result-card">
            <div class="icon-warning">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <h4 class="fw-bold" style="color:var(--primary-dark);">Tidak Ada Hasil Diagnosa</h4>
            <p class="text-muted mb-4">Tidak ditemukan kerusakan yang cocok dengan gejala yang dipilih. Silakan coba kembali dengan gejala yang berbeda.</p>
            <a href="{{ route('diagnosa.index') }}" class="btn btn-gradient">
                <i class="bi bi-arrow-left me-2"></i>Coba Lagi
            </a>
        </div>
    </div>
</div>
@endif
@endsection
