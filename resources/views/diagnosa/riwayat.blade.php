@extends('layouts.guest')
@section('title', 'Riwayat Diagnosa')
@section('page-title', 'Riwayat Diagnosa')
@section('page-subtitle', 'Riwayat diagnosa kerusakan laptop yang telah dilakukan')

@section('content')
<style>
    .riwayat-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 8px;
    }
    .riwayat-table th {
        color: #90a4ae;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 0.5rem 1rem;
        border: none;
    }
    .riwayat-table td {
        background: #fff;
        padding: 1rem;
        border: none;
        font-size: 0.9rem;
        color: #37474f;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s;
    }
    .riwayat-table td:first-child { border-radius: 14px 0 0 14px; }
    .riwayat-table td:last-child { border-radius: 0 14px 14px 0; }
    .riwayat-table tr:hover td {
        box-shadow: var(--shadow-md);
        transform: scale(1.005);
    }
    .riwayat-table .persentase-text {
        font-weight: 700;
        font-size: 1rem;
    }
    .progress-riwayat {
        height: 8px;
        border-radius: 10px;
        background: #e8eaf6;
        min-width: 120px;
    }
    .progress-riwayat .bar {
        height: 100%;
        border-radius: 10px;
        background: var(--gradient-2);
        transition: width 1s ease;
    }
</style>

<div class="card-modern">
    <div class="card-body">
        @if($diagnosa->count() > 0)
        <div class="table-responsive">
            <table class="riwayat-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Hasil Kerusakan</th>
                        <th>Persentase</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($diagnosa as $d)
                    <tr>
                        <td class="fw-bold" style="color:var(--primary);">{{ $loop->iteration }}</td>
                        <td>
                            <i class="bi bi-calendar3 me-1 text-muted"></i>
                            {{ $d->created_at->format('d/m/Y') }}
                            <small class="text-muted d-block">{{ $d->created_at->format('H:i') }}</small>
                        </td>
                        <td>
                            <span class="badge-gradient" style="font-size:0.75rem;">{{ $d->kerusakan->kode ?? '-' }}</span>
                            <span class="ms-2">{{ $d->kerusakan->nama_kerusakan ?? '-' }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="progress-riwayat flex-grow-1">
                                    <div class="bar" style="width: {{ $d->persentase }}%"></div>
                                </div>
                                <span class="persentase-text" style="color:var(--primary);">{{ number_format($d->persentase, 0) }}%</span>
                            </div>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('diagnosa.hasil', $d->id) }}" class="btn btn-sm" style="background:rgba(26,35,126,0.08);color:var(--primary);font-weight:600;border-radius:8px;">
                                <i class="bi bi-eye me-1"></i>Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($diagnosa->hasPages())
        <div class="mt-4">
            {{ $diagnosa->links() }}
        </div>
        @endif
        @else
        <div class="text-center py-5">
            <i class="bi bi-clock-history" style="font-size:3rem;color:#cfd8dc;"></i>
            <h5 class="mt-3 fw-bold" style="color:var(--primary-dark);">Belum Ada Riwayat Diagnosa</h5>
            <p class="text-muted">Anda belum melakukan diagnosa apapun. Mulai diagnosa sekarang!</p>
            <a href="{{ route('diagnosa.index') }}" class="btn btn-gradient mt-2">
                <i class="bi bi-search me-2"></i>Mulai Diagnosa
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
