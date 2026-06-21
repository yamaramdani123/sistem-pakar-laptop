@extends('layouts.admin')
@section('title', 'Edit Gejala')
@section('page-title', 'Edit Gejala')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.gejala.update', $gejala) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Kode</label>
                <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror"
                    value="{{ old('kode', $gejala->kode) }}" required>
                @error('kode') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Gejala</label>
                <input type="text" name="nama_gejala" class="form-control @error('nama_gejala') is-invalid @enderror"
                    value="{{ old('nama_gejala', $gejala->nama_gejala) }}" required>
                @error('nama_gejala') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">CF Pakar (0 - 1)</label>
                <input type="number" name="cf_pakar" class="form-control @error('cf_pakar') is-invalid @enderror"
                    value="{{ old('cf_pakar', $gejala->cf_pakar) }}" step="0.01" min="0" max="1" required>
                @error('cf_pakar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.gejala.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
