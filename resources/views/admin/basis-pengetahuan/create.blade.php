@extends('layouts.admin')
@section('title', 'Tambah Basis Pengetahuan')
@section('page-title', 'Tambah Basis Pengetahuan')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.basis-pengetahuan.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Kerusakan</label>
                <select name="kerusakan_id" class="form-select @error('kerusakan_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Kerusakan --</option>
                    @foreach($kerusakan as $k)
                    <option value="{{ $k->id }}" {{ old('kerusakan_id') == $k->id ? 'selected' : '' }}>
                        {{ $k->kode }} - {{ $k->nama_kerusakan }}
                    </option>
                    @endforeach
                </select>
                @error('kerusakan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Gejala</label>
                <select name="gejala_id" class="form-select @error('gejala_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Gejala --</option>
                    @foreach($gejala as $g)
                    <option value="{{ $g->id }}" {{ old('gejala_id') == $g->id ? 'selected' : '' }}>
                        {{ $g->kode }} - {{ $g->nama_gejala }}
                    </option>
                    @endforeach
                </select>
                @error('gejala_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.basis-pengetahuan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
