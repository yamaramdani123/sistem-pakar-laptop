@extends('layouts.admin')
@section('title', 'Tambah Kerusakan')
@section('page-title', 'Tambah Kerusakan')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.kerusakan.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Kode</label>
                <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror"
                    value="{{ old('kode') }}" placeholder="Contoh: K09" required>
                @error('kode') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Kerusakan</label>
                <input type="text" name="nama_kerusakan" class="form-control @error('nama_kerusakan') is-invalid @enderror"
                    value="{{ old('nama_kerusakan') }}" required>
                @error('nama_kerusakan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="3">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Solusi</label>
                <textarea name="solusi" class="form-control @error('solusi') is-invalid @enderror" rows="3">{{ old('solusi') }}</textarea>
                @error('solusi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.kerusakan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
