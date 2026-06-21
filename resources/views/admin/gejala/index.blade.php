@extends('layouts.admin')
@section('title', 'Data Gejala')
@section('page-title', 'Data Gejala')

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('admin.gejala.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Gejala
        </a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Gejala</th>
                    <th>CF Pakar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($gejala as $g)
                <tr>
                    <td>{{ $g->kode }}</td>
                    <td>{{ $g->nama_gejala }}</td>
                    <td>{{ $g->cf_pakar }}</td>
                    <td>
                        <a href="{{ route('admin.gejala.edit', $g) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.gejala.destroy', $g) }}" method="POST" class="d-inline"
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
