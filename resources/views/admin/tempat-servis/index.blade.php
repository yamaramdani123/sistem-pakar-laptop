@extends('layouts.admin')
@section('title', 'Tempat Servis')
@section('page-title', 'Tempat Servis')

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('admin.tempat-servis.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Tempat Servis
        </a>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Toko</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tempatServis as $ts)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $ts->nama_toko }}</td>
                    <td>{{ Str::limit($ts->alamat, 50) }}</td>
                    <td>{{ $ts->telepon }}</td>
                    <td>
                        <a href="{{ route('admin.tempat-servis.edit', $ts) }}" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.tempat-servis.destroy', $ts) }}" method="POST" class="d-inline"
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
