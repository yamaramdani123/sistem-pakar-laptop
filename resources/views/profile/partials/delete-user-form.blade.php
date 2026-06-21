<div class="card border-danger">
    <div class="card-header bg-danger text-white">
        <h5>Hapus Akun</h5>
    </div>
    <div class="card-body">
        <p class="text-muted">Setelah akun Anda dihapus, semua data akan dihapus permanen.</p>
        <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Yakin ingin menghapus akun?')">
            @csrf
            @method('DELETE')
            <div class="mb-3">
                <label for="password" class="form-label">Masukkan Password untuk konfirmasi</label>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                    name="password" required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-danger">Hapus Akun</button>
        </form>
    </div>
</div>
