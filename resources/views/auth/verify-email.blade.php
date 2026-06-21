@extends('layouts.guest')
@section('title', 'Verifikasi Email')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow">
            <div class="card-body p-4 text-center">
                <h4 class="mb-4">Verifikasi Email</h4>
                @if (session('status') == 'verification-link-sent')
                <div class="alert alert-success">
                    Link verifikasi baru telah dikirim ke email Anda.
                </div>
                @endif
                <p>Sebelum melanjutkan, silakan periksa email Anda untuk link verifikasi.</p>
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Kirim Ulang Email Verifikasi</button>
                    </div>
                </form>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-link">Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
