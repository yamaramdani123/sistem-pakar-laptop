@extends('layouts.admin')
@section('title', 'Edit Tempat Servis')
@section('page-title', 'Edit Tempat Servis')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.tempat-servis.update', $tempatServis) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Toko</label>
                <input type="text" name="nama_toko" class="form-control @error('nama_toko') is-invalid @enderror"
                    value="{{ old('nama_toko', $tempatServis->nama_toko) }}" required>
                @error('nama_toko') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3" required>{{ old('alamat', $tempatServis->alamat) }}</textarea>
                @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Telepon</label>
                <input type="text" name="telepon" class="form-control @error('telepon') is-invalid @enderror"
                    value="{{ old('telepon', $tempatServis->telepon) }}" required>
                @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">URL Google Maps</label>
                <input type="url" name="maps_url" class="form-control @error('maps_url') is-invalid @enderror"
                    value="{{ old('maps_url', $tempatServis->maps_url) }}" placeholder="https://maps.google.com/...">
                @error('maps_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.tempat-servis.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
