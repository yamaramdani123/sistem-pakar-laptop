@extends('layouts.admin')
@section('title', 'Basis Pengetahuan')
@section('page-title', 'Basis Pengetahuan')

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('admin.basis-pengetahuan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Rule
        </a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kerusakan</th>
                    <th>Gejala</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($basisPengetahuan as $bp)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $bp->kerusakan->kode ?? '-' }} - {{ $bp->kerusakan->nama_kerusakan ?? '-' }}</td>
                    <td>{{ $bp->gejala->kode ?? '-' }} - {{ $bp->gejala->nama_gejala ?? '-' }}</td>
                    <td>
                        <form action="{{ route('admin.basis-pengetahuan.destroy', $bp) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
