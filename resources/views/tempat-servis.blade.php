@extends('layouts.guest')
@section('title', 'Tempat Servis Laptop')
@section('page-title', 'Tempat Servis')
@section('page-subtitle', 'Rekomendasi tempat servis laptop terpercaya untuk memperbaiki kerusakan Anda')

@section('content')
<style>
    .servis-card {
        background: #fff;
        border: none;
        border-radius: 20px;
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        transition: all 0.3s;
        height: 100%;
        position: relative;
    }
    .servis-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }
    .servis-card .card-top {
        background: linear-gradient(135deg, #1a237e 0%, #283593 100%);
        padding: 1.5rem;
        position: relative;
        overflow: hidden;
    }
    .servis-card .card-top::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -30%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
        border-radius: 50%;
    }
    .servis-card .card-top h5 {
        color: #fff;
        font-weight: 700;
        margin-bottom: 0.25rem;
        position: relative;
        z-index: 1;
    }
    .servis-card .card-top .store-icon {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        background: rgba(255,255,255,0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: #fff;
        margin-bottom: 1rem;
        position: relative;
        z-index: 1;
    }
    .servis-card .card-body {
        padding: 1.5rem;
    }
    .servis-card .info-row {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    .servis-card .info-row i {
        font-size: 1.1rem;
        color: var(--primary);
        margin-top: 0.15rem;
        flex-shrink: 0;
    }
    .servis-card .info-row .info-text {
        color: #546e7a;
        font-size: 0.9rem;
        line-height: 1.5;
    }
    .servis-card .info-row .info-text strong {
        display: block;
        color: #37474f;
        font-weight: 600;
        font-size: 0.85rem;
        margin-bottom: 0.15rem;
    }
</style>

<div class="row g-4">
    @forelse($tempatServis as $ts)
    <div class="col-lg-6">
        <div class="servis-card">
            <div class="card-top">
                <div class="store-icon">
                    <i class="bi bi-shop"></i>
                </div>
                <h5>{{ $ts->nama_toko }}</h5>
            </div>
            <div class="card-body">
                <div class="info-row">
                    <i class="bi bi-geo-alt-fill"></i>
                    <div class="info-text">
                        <strong>Alamat</strong>
                        {{ $ts->alamat }}
                    </div>
                </div>
                <div class="info-row">
                    <i class="bi bi-telephone-fill"></i>
                    <div class="info-text">
                        <strong>Telepon</strong>
                        {{ $ts->telepon }}
                    </div>
                </div>
                @if($ts->maps_url)
                <div class="mt-3">
                    <a href="{{ $ts->maps_url }}" target="_blank" class="btn btn-sm btn-outline-gradient w-100">
                        <i class="bi bi-map me-2"></i>Buka di Google Maps
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="text-center py-5">
            <i class="bi bi-geo-alt" style="font-size:3rem;color:#cfd8dc;"></i>
            <h5 class="mt-3 fw-bold" style="color:var(--primary-dark);">Belum Ada Data Tempat Servis</h5>
            <p class="text-muted">Saat ini belum tersedia informasi tempat servis.</p>
        </div>
    </div>
    @endforelse
</div>
@endsection
