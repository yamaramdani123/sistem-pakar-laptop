@extends('layouts.guest')
@section('title', 'Informasi Komponen Laptop')
@section('page-title', 'Komponen Laptop')
@section('page-subtitle', 'Informasi lengkap mengenai komponen laptop dan kerusakan yang umum terjadi')

@section('content')
<style>
    .komponen-card {
        background: #fff;
        border: none;
        border-radius: 20px;
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        transition: all 0.3s;
        height: 100%;
    }
    .komponen-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }
    .komponen-card .komponen-header {
        padding: 1.25rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .komponen-card .komponen-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        color: #fff;
        flex-shrink: 0;
    }
    .komponen-card .komponen-header h5 {
        font-weight: 700;
        margin-bottom: 0.15rem;
    }
    .komponen-card .komponen-body {
        padding: 0 1.5rem 1.5rem;
    }
    .komponen-card .komponen-body p {
        color: #607d8b;
        font-size: 0.9rem;
        line-height: 1.6;
    }
    .gejala-tag {
        display: inline-block;
        background: rgba(26,35,126,0.06);
        color: var(--primary);
        padding: 0.3rem 0.75rem;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 500;
        margin: 0.2rem;
        transition: all 0.2s;
    }
    .gejala-tag:hover {
        background: rgba(26,35,126,0.12);
    }
    .gejala-tag .cf {
        color: #90a4ae;
        font-size: 0.7rem;
    }
</style>

<div class="row g-4">
    @foreach($kerusakan as $k)
    @php
        $icons = ['bi-display','bi-keyboard','bi-thermometer-half','bi-speedometer2','bi-battery-full','bi-mouse','bi-window-stack','bi-speaker'];
        $colors = ['#1a237e','#00838f','#e65100','#4a148c','#2e7d32','#ad1457','#c62828','#283593'];
        $idx = $loop->index % 8;
    @endphp
    <div class="col-lg-6">
        <div class="komponen-card">
            <div class="komponen-header" style="background: linear-gradient(135deg, {{ $colors[$idx] }}11, {{ $colors[$idx] }}04);">
                <div class="komponen-icon" style="background: {{ $colors[$idx] }};">
                    <i class="bi {{ $icons[$idx] }}"></i>
                </div>
                <div>
                    <h5 style="color:{{ $colors[$idx] }};">{{ $k->nama_kerusakan }}</h5>
                    <span class="badge-gradient" style="background:{{ $colors[$idx] }}20;color:{{ $colors[$idx] }};">{{ $k->kode }}</span>
                </div>
            </div>
            <div class="komponen-body">
                @if($k->deskripsi)
                <p>{{ $k->deskripsi }}</p>
                @endif
                @if($k->solusi)
                <div style="background:#f8f9fc;border-radius:12px;padding:1rem;margin-bottom:1rem;">
                    <small class="fw-bold" style="color:var(--primary-dark);"><i class="bi bi-tools me-1"></i>Solusi:</small>
                    <p class="mb-0 mt-1" style="font-size:0.85rem;">{{ $k->solusi }}</p>
                </div>
                @endif
                @if($k->gejala->count() > 0)
                <div>
                    <small class="fw-bold" style="color:#90a4ae;text-transform:uppercase;letter-spacing:0.5px;font-size:0.7rem;">Gejala Terkait</small>
                    <div class="mt-2">
                        @foreach($k->gejala as $g)
                        <span class="gejala-tag">
                            {{ $g->kode }} - {{ $g->nama_gejala }}
                            <span class="cf">(CF: {{ $g->cf_pakar }})</span>
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
