@extends('layouts.admin')
@section('title', 'Tambah Gejala')
@section('page-title', 'Tambah Gejala')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.gejala.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Kode</label>
                <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror"
                    value="{{ old('kode') }}" placeholder="Contoh: G32" required>
                @error('kode') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Gejala</label>
                <input type="text" name="nama_gejala" class="form-control @error('nama_gejala') is-invalid @enderror"
                    value="{{ old('nama_gejala') }}" required>
                @error('nama_gejala') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">CF Pakar (0 - 1)</label>
                <input type="number" name="cf_pakar" class="form-control @error('cf_pakar') is-invalid @enderror"
                    value="{{ old('cf_pakar') }}" step="0.01" min="0" max="1" required>
                @error('cf_pakar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.gejala.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
