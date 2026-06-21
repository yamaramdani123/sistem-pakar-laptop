@extends('layouts.admin')
@section('title', 'Data Kerusakan')
@section('page-title', 'Data Kerusakan')

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('admin.kerusakan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Kerusakan
        </a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Kerusakan</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kerusakan as $k)
                <tr>
                    <td>{{ $k->kode }}</td>
                    <td>{{ $k->nama_kerusakan }}</td>
                    <td>{{ Str::limit($k->deskripsi, 50) }}</td>
                    <td>
                        <a href="{{ route('admin.kerusakan.edit', $k) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.kerusakan.destroy', $k) }}" method="POST" class="d-inline"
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
