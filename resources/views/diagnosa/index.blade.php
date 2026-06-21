@extends('layouts.guest')
@section('title', 'Diagnosa Kerusakan Laptop')
@section('page-title', 'Form Diagnosa')
@section('page-subtitle', 'Pilih gejala yang sedang Anda alami dan tentukan tingkat keyakinan Anda')

@section('content')
<style>
    .diagnosa-info-card {
        background: linear-gradient(135deg, #e8eaf6 0%, #c5cae9 100%);
        border: none;
        border-radius: 20px;
        padding: 1.5rem 2rem;
        margin-bottom: 2rem;
    }
    .diagnosa-info-card h6 { color: var(--primary-dark); font-weight: 700; }
    .diagnosa-info-card p { color: #5c6bc0; font-size: 0.9rem; margin-bottom: 0; }

    .gejala-group {
        margin-bottom: 2rem;
    }
    .gejala-group-title {
        font-weight: 700;
        color: var(--primary-dark);
        font-size: 1.1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e8eaf6;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .gejala-group-title .group-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1rem;
    }

    .gejala-item {
        background: #fff;
        border: 2px solid #e8eaf6;
        border-radius: 14px;
        padding: 1rem 1.25rem;
        transition: all 0.3s;
        height: 100%;
    }
    .gejala-item:hover {
        border-color: #c5cae9;
        box-shadow: var(--shadow-sm);
    }
    .gejala-item:focus-within {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(26,35,126,0.1);
    }
    .gejala-item .kode-label {
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--primary);
        background: rgba(26,35,126,0.08);
        padding: 0.15rem 0.5rem;
        border-radius: 4px;
        display: inline-block;
        margin-bottom: 0.5rem;
    }
    .gejala-item p {
        font-weight: 600;
        color: #37474f;
        font-size: 0.9rem;
        margin-bottom: 0.75rem;
        line-height: 1.4;
    }
    .gejala-item select {
        border: 1px solid #cfd8dc;
        border-radius: 8px;
        padding: 0.4rem 0.75rem;
        font-size: 0.85rem;
        color: #455a64;
        background: #fafafa;
        width: 100%;
        cursor: pointer;
    }
    .gejala-item select:focus {
        border-color: var(--primary);
        box-shadow: none;
        outline: none;
    }

    .btn-diagnosa {
        background: var(--gradient-1);
        color: #fff;
        font-weight: 700;
        padding: 1rem 3rem;
        border-radius: 14px;
        border: none;
        font-size: 1.1rem;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    .btn-diagnosa:hover {
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(26,35,126,0.35);
    }
    .btn-diagnosa::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
        transition: left 0.5s;
    }
    .btn-diagnosa:hover::before { left: 100%; }

    .cf-legend {
        background: #fff;
        border-radius: 14px;
        padding: 1rem;
        border: 1px solid #e8eaf6;
        margin-bottom: 2rem;
    }
    .cf-legend .legend-item {
        font-size: 0.8rem;
        color: #607d8b;
        padding: 0.25rem 0;
    }
    .cf-legend .legend-item .dot {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-right: 0.5rem;
    }

    .floating-submit {
        position: sticky;
        bottom: 0;
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(20px);
        padding: 1rem 0;
        border-top: 1px solid #e8eaf6;
        margin-top: 2rem;
        z-index: 100;
    }
</style>

<div class="diagnosa-info-card">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h6><i class="bi bi-info-circle-fill me-2"></i>Petunjuk Diagnosa</h6>
            <p>Pilih gejala yang sesuai dengan kondisi laptop Anda, lalu tentukan tingkat keyakinan Anda terhadap setiap gejala. Sistem akan menghitung kemungkinan kerusakan menggunakan metode Certainty Factor.</p>
        </div>
        <div class="col-md-4 text-md-end mt-2 mt-md-0">
            <span class="badge-gradient"><i class="bi bi-cpu me-1"></i> {{ count($gejala) }} Gejala Terdaftar</span>
        </div>
    </div>
</div>

<div class="cf-legend">
    <div class="row g-2">
        <div class="col-4 col-md-2 legend-item"><span class="dot" style="background:#ef5350;"></span>0 - Tidak Yakin</div>
        <div class="col-4 col-md-2 legend-item"><span class="dot" style="background:#ff7043;"></span>0.2 - Sedikit Yakin</div>
        <div class="col-4 col-md-2 legend-item"><span class="dot" style="background:#ffa726;"></span>0.4 - Cukup Yakin</div>
        <div class="col-4 col-md-2 legend-item"><span class="dot" style="background:#66bb6a;"></span>0.6 - Yakin</div>
        <div class="col-4 col-md-2 legend-item"><span class="dot" style="background:#26a69a;"></span>0.8 - Sangat Yakin</div>
        <div class="col-4 col-md-2 legend-item"><span class="dot" style="background:#1a237e;"></span>1 - Pasti</div>
    </div>
</div>

<form action="{{ route('diagnosa.proses') }}" method="POST" id="formDiagnosa">
    @csrf

    @php
        $groups = [
            'LCD & Tampilan' => ['icon' => 'display', 'color' => '#1a237e', 'range' => ['G01','G02','G03','G04']],
            'Keyboard' => ['icon' => 'keyboard', 'color' => '#00838f', 'range' => ['G05','G06','G07']],
            'Overheating & Daya' => ['icon' => 'thermometer-half', 'color' => '#e65100', 'range' => ['G08','G09','G10','G11']],
            'Performa Sistem' => ['icon' => 'speedometer2', 'color' => '#4a148c', 'range' => ['G12','G13','G14','G15','G16']],
            'Baterai' => ['icon' => 'battery', 'color' => '#2e7d32', 'range' => ['G17','G18','G19','G20']],
            'Touchpad' => ['icon' => 'mouse', 'color' => '#ad1457', 'range' => ['G21','G22','G23']],
            'Sistem Operasi' => ['icon' => 'window-stack', 'color' => '#c62828', 'range' => ['G24','G25','G26','G27']],
            'Speaker & Audio' => ['icon' => 'speaker', 'color' => '#283593', 'range' => ['G28','G29','G30','G31']],
        ];
    @endphp

    @foreach($groups as $groupName => $group)
    <div class="gejala-group">
        <div class="gejala-group-title">
            <span class="group-icon" style="background: {{ $group['color'] }};">
                <i class="bi bi-{{ $group['icon'] }}"></i>
            </span>
            {{ $groupName }}
        </div>
        <div class="row g-2">
            @foreach($gejala as $g)
                @if(in_array($g->kode, $group['range']))
                <div class="col-md-6 col-lg-4">
                    <div class="gejala-item">
                        <span class="kode-label">{{ $g->kode }}</span>
                        <p>{{ $g->nama_gejala }}</p>
                        <select name="gejala[{{ $g->id }}]" class="form-select">
                            <option value="">– Pilih Keyakinan –</option>
                            <option value="0">Tidak Yakin (0)</option>
                            <option value="0.2">Sedikit Yakin (0.2)</option>
                            <option value="0.4">Cukup Yakin (0.4)</option>
                            <option value="0.6">Yakin (0.6)</option>
                            <option value="0.8">Sangat Yakin (0.8)</option>
                            <option value="1">Pasti (1)</option>
                        </select>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    </div>
    @endforeach

    <div class="floating-submit">
        <div class="d-flex justify-content-center gap-3">
            <button type="submit" class="btn-diagnosa">
                <i class="bi bi-search me-2"></i>Diagnosa Sekarang
            </button>
            <button type="reset" class="btn btn-outline-gradient" onclick="this.form.reset()">
                <i class="bi bi-x-circle me-1"></i>Reset
            </button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.getElementById('formDiagnosa').addEventListener('submit', function(e) {
    const btn = this.querySelector('.btn-diagnosa');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menganalisis...';
});
</script>
@endpush
