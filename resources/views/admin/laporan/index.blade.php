@extends('layouts.admin')
@section('title', 'Laporan PDF')
@section('page-title', 'Laporan PDF')

@section('content')
<style>
    .laporan-card {
        background: #fff;
        border: none;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        transition: all 0.3s;
        height: 100%;
        overflow: hidden;
    }
    .laporan-card:hover { transform: translateY(-4px); box-shadow: 0 8px 30px rgba(0,0,0,0.1); }
    .laporan-card .laporan-top {
        padding: 2rem 1.5rem;
        text-align: center;
        background: linear-gradient(135deg, #f8f9fc, #e8eaf6);
    }
    .laporan-card .laporan-top .icon-wrap {
        width: 72px;
        height: 72px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 2rem;
        color: #fff;
    }
    .laporan-card .laporan-body { padding: 1.5rem; text-align: center; }
    .laporan-card .laporan-body h5 { font-weight: 700; color: #1a237e; margin-bottom: 0.5rem; }
    .laporan-card .laporan-body p { color: #90a4ae; font-size: 0.9rem; margin-bottom: 1.25rem; }
</style>

<div class="row g-4">
    <div class="col-md-6">
        <div class="laporan-card">
            <div class="laporan-top">
                <div class="icon-wrap" style="background: linear-gradient(135deg, #c62828, #ef5350);">
                    <i class="bi bi-file-earmark-pdf"></i>
                </div>
            </div>
            <div class="laporan-body">
                <h5>Laporan Diagnosa</h5>
                <p>Cetak laporan seluruh riwayat diagnosa kerusakan laptop dalam format PDF.</p>
                <a href="{{ route('admin.laporan.diagnosa-pdf') }}" class="btn btn-primary" target="_blank">
                    <i class="bi bi-download me-2"></i>Cetak PDF
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="laporan-card">
            <div class="laporan-top">
                <div class="icon-wrap" style="background: linear-gradient(135deg, #1a237e, #3949ab);">
                    <i class="bi bi-file-earmark-pdf"></i>
                </div>
            </div>
            <div class="laporan-body">
                <h5>Laporan Kerusakan & Gejala</h5>
                <p>Cetak laporan data kerusakan beserta gejala terkait dalam format PDF.</p>
                <a href="{{ route('admin.laporan.kerusakan-pdf') }}" class="btn btn-primary" target="_blank">
                    <i class="bi bi-download me-2"></i>Cetak PDF
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
