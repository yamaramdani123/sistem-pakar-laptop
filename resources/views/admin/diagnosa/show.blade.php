@extends('layouts.admin')
@section('title', 'Detail Diagnosa')
@section('page-title', 'Detail Diagnosa')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Informasi Diagnosa</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th style="width: 200px;">Tanggal</th>
                        <td>{{ $diagnosa->created_at->format('d/m/Y H:i:s') }}</td>
                    </tr>
                    <tr>
                        <th>Hasil Kerusakan</th>
                        <td>{{ $diagnosa->kerusakan->nama_kerusakan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Nilai CF</th>
                        <td>{{ $diagnosa->nilai_cf }}</td>
                    </tr>
                    <tr>
                        <th>Persentase</th>
                        <td>{{ $diagnosa->persentase }}%</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Detail Gejala</h5>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Gejala</th>
                            <th>CF User</th>
                            <th>CF Pakar</th>
                            <th>CF Hasil</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($diagnosa->detail as $d)
                        <tr>
                            <td>{{ $d->gejala->kode ?? '-' }}</td>
                            <td>{{ $d->gejala->nama_gejala ?? '-' }}</td>
                            <td>{{ $d->cf_user }}</td>
                            <td>{{ $d->gejala->cf_pakar ?? '-' }}</td>
                            <td>{{ $d->cf_hasil }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <a href="{{ route('admin.diagnosa.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>
@endsection
