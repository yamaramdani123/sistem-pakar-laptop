@extends('layouts.admin')
@section('title', 'Riwayat Diagnosa')
@section('page-title', 'Riwayat Diagnosa')

@section('content')
<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Hasil Kerusakan</th>
                    <th>Nilai CF</th>
                    <th>Persentase</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($diagnosa as $d)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $d->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $d->kerusakan->nama_kerusakan ?? '-' }}</td>
                    <td>{{ $d->nilai_cf }}</td>
                    <td>{{ $d->persentase }}%</td>
                    <td>
                        <a href="{{ route('admin.diagnosa.show', $d) }}" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i>
                        </a>
                        <form action="{{ route('admin.diagnosa.destroy', $d) }}" method="POST" class="d-inline"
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
    @if($diagnosa->hasPages())
    <div class="card-footer">
        {{ $diagnosa->links() }}
    </div>
    @endif
</div>
@endsection
