@extends('layouts.guest')
@section('title', 'Beranda - Sistem Pakar Diagnosa Kerusakan Laptop')
@section('page-title', 'Sistem Pakar Diagnosa Kerusakan Laptop')
@section('page-subtitle', 'Diagnosa kerusakan laptop Anda secara cepat dan akurat dengan metode Certainty Factor')

@section('content')
<style>
    .hero-section {
        background: var(--gradient-hero);
        margin: -1.5rem -1.5rem 2rem -1.5rem;
        padding: 5rem 1.5rem 6rem;
        position: relative;
        overflow: hidden;
        border-radius: 0 0 40px 40px;
    }
    .hero-section::before {
        content: '';
        position: absolute;
        top: -20%;
        right: -10%;
        width: 700px;
        height: 700px;
        background: radial-gradient(circle, rgba(0,188,212,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }
    .hero-section::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -5%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(0,188,212,0.06) 0%, transparent 70%);
        border-radius: 50%;
    }
    .hero-section .hero-content {
        position: relative;
        z-index: 1;
    }
    .hero-section h1 {
        font-size: 3rem;
        font-weight: 800;
        color: #fff;
        line-height: 1.15;
        letter-spacing: -1px;
    }
    .hero-section h1 span {
        background: var(--gradient-2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .hero-section p {
        color: rgba(255,255,255,0.7);
        font-size: 1.15rem;
        max-width: 600px;
        line-height: 1.7;
    }
    .hero-stats {
        display: flex;
        gap: 2.5rem;
        margin-top: 2.5rem;
    }
    .hero-stats .stat-item h3 {
        color: #fff;
        font-weight: 800;
        font-size: 2rem;
        margin-bottom: 0;
    }
    .hero-stats .stat-item p {
        color: rgba(255,255,255,0.5);
        font-size: 0.85rem;
        margin-bottom: 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .hero-image {
        position: relative;
        z-index: 1;
        text-align: center;
    }
    .hero-image .laptop-illustration {
        width: 100%;
        max-width: 450px;
        filter: drop-shadow(0 20px 40px rgba(0,0,0,0.3));
    }

    .feature-card {
        background: #fff;
        border: none;
        border-radius: 20px;
        padding: 2rem 1.5rem;
        text-align: center;
        box-shadow: var(--shadow-sm);
        transition: all 0.4s cubic-bezier(0.4,0,0.2,1);
        position: relative;
        overflow: hidden;
        height: 100%;
    }
    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-1);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s;
    }
    .feature-card:hover::before { transform: scaleX(1); }
    .feature-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-lg);
    }
    .feature-icon {
        width: 70px;
        height: 70px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.25rem;
        font-size: 1.75rem;
        color: #fff;
    }
    .feature-card h5 { font-weight: 700; margin-bottom: 0.75rem; color: var(--primary-dark); }
    .feature-card p { color: #607d8b; font-size: 0.9rem; line-height: 1.6; margin-bottom: 0; }

    .section-title {
        font-weight: 800;
        color: var(--primary-dark);
        margin-bottom: 0.5rem;
        letter-spacing: -0.5px;
    }
    .section-subtitle {
        color: #90a4ae;
        font-size: 0.95rem;
        max-width: 500px;
    }

    .kerusakan-card {
        background: #fff;
        border: none;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s;
        height: 100%;
    }
    .kerusakan-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }
    .kerusakan-card .kode-badge {
        display: inline-block;
        background: rgba(26,35,126,0.08);
        color: var(--primary);
        font-weight: 700;
        font-size: 0.75rem;
        padding: 0.25rem 0.75rem;
        border-radius: 6px;
        margin-bottom: 0.75rem;
    }
    .kerusakan-card h6 { font-weight: 700; color: var(--primary-dark); margin-bottom: 0.5rem; }
    .kerusakan-card p { color: #78909c; font-size: 0.85rem; line-height: 1.5; margin-bottom: 0; }

    .cta-section {
        background: var(--gradient-1);
        border-radius: 24px;
        padding: 3.5rem 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .cta-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
        border-radius: 50%;
    }
    .cta-section h2 { color: #fff; font-weight: 800; position: relative; z-index: 1; }
    .cta-section p { color: rgba(255,255,255,0.7); position: relative; z-index: 1; }

    @media (max-width: 768px) {
        .hero-section h1 { font-size: 2rem; }
        .hero-stats { flex-wrap: wrap; gap: 1rem; }
        .hero-stats .stat-item h3 { font-size: 1.5rem; }
    }
</style>

<div class="hero-section">
    <div class="row align-items-center hero-content">
        <div class="col-lg-7">
            <h1>Diagnosa Kerusakan <span>Laptop</span> Anda</h1>
            <p>Sistem pakar cerdas yang membantu Anda mendeteksi kerusakan laptop berdasarkan gejala yang dialami. Gunakan metode Certainty Factor untuk hasil yang akurat dan terpercaya.</p>
            <a href="{{ route('diagnosa.index') }}" class="btn btn-gradient-accent btn-lg me-2">
                <i class="bi bi-search me-2"></i>Mulai Diagnosa
            </a>
            <a href="{{ route('komponen') }}" class="btn btn-outline-light btn-lg">
                <i class="bi bi-info-circle me-2"></i>Pelajari Komponen
            </a>
            <div class="hero-stats">
                <div class="stat-item">
                    <h3>8</h3>
                    <p>Jenis Kerusakan</p>
                </div>
                <div class="stat-item">
                    <h3>31</h3>
                    <p>Gejala Terdaftar</p>
                </div>
                <div class="stat-item">
                    <h3>CF</h3>
                    <p>Metode Akurat</p>
                </div>
            </div>
        </div>
        <div class="col-lg-5 hero-image d-none d-lg-block">
            <svg class="laptop-illustration" viewBox="0 0 400 300" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="50" y="20" width="300" height="200" rx="12" fill="rgba(255,255,255,0.1)" stroke="rgba(255,255,255,0.2)" stroke-width="2"/>
                <rect x="70" y="40" width="260" height="160" rx="4" fill="rgba(255,255,255,0.05)"/>
                <circle cx="120" cy="80" r="8" fill="rgba(0,188,212,0.4)"/>
                <circle cx="150" cy="80" r="8" fill="rgba(0,188,212,0.3)"/>
                <circle cx="180" cy="80" r="8" fill="rgba(0,188,212,0.5)"/>
                <circle cx="210" cy="80" r="8" fill="rgba(0,188,212,0.2)"/>
                <rect x="120" y="100" width="180" height="6" rx="3" fill="rgba(255,255,255,0.15)"/>
                <rect x="120" y="115" width="150" height="6" rx="3" fill="rgba(255,255,255,0.1)"/>
                <rect x="120" y="130" width="160" height="6" rx="3" fill="rgba(255,255,255,0.1)"/>
                <rect x="120" y="145" width="120" height="6" rx="3" fill="rgba(255,255,255,0.1)"/>
                <rect x="50" y="220" width="300" height="10" rx="5" fill="rgba(255,255,255,0.15)"/>
                <rect x="100" y="235" width="200" height="8" rx="4" fill="rgba(255,255,255,0.1)"/>
                <rect x="130" y="250" width="140" height="30" rx="4" fill="rgba(255,255,255,0.08)"/>
            </svg>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="feature-card">
            <div class="feature-icon" style="background: linear-gradient(135deg, #1a237e, #3949ab);">
                <i class="bi bi-clipboard2-pulse"></i>
            </div>
            <h5>Diagnosa Cerdas</h5>
            <p>Pilih gejala yang dialami, sistem akan menghitung dan menganalisis kemungkinan kerusakan menggunakan metode Certainty Factor.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="feature-card">
            <div class="feature-icon" style="background: linear-gradient(135deg, #00838f, #00bcd4);">
                <i class="bi bi-motherboard"></i>
            </div>
            <h5>Basis Pengetahuan</h5>
            <p>Didukung oleh 31 gejala dan 8 jenis kerusakan yang telah divalidasi oleh pakar untuk hasil diagnosa yang akurat.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="feature-card">
            <div class="feature-icon" style="background: linear-gradient(135deg, #4a148c, #7b1fa2);">
                <i class="bi bi-geo-alt"></i>
            </div>
            <h5>Rekomendasi Servis</h5>
            <p>Dapatkan rekomendasi tempat servis laptop terpercaya untuk memperbaiki kerusakan yang terdeteksi.</p>
        </div>
    </div>
</div>

<div class="mb-5">
    <div class="d-flex align-items-end justify-content-between mb-4">
        <div>
            <h3 class="section-title">Jenis Kerusakan Laptop</h3>
            <p class="section-subtitle">Berbagai jenis kerusakan laptop yang dapat didiagnosa oleh sistem</p>
        </div>
        <a href="{{ route('komponen') }}" class="btn btn-outline-gradient d-none d-md-inline-flex">
            Lihat Semua <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>
    <div class="row g-3">
        @foreach($kerusakan as $k)
        <div class="col-md-3 col-6">
            <div class="kerusakan-card">
                <span class="kode-badge">{{ $k->kode }}</span>
                <h6>{{ $k->nama_kerusakan }}</h6>
                <p>{{ Str::limit($k->deskripsi, 80) }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="cta-section">
    <h2>Siap Melakukan Diagnosa?</h2>
    <p class="mb-4">Jangan biarkan laptop Anda bermasalah. Deteksi sejak dini dengan sistem pakar kami.</p>
    <a href="{{ route('diagnosa.index') }}" class="btn btn-gradient-accent btn-lg">
        <i class="bi bi-arrow-right me-2"></i>Mulai Diagnosa Sekarang
    </a>
</div>
@endsection
