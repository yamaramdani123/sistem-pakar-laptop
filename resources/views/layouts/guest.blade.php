<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Sistem Pakar Laptop'))</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1a237e;
            --primary-light: #283593;
            --primary-dark: #0d1452;
            --accent: #00bcd4;
            --accent-light: #4dd0e1;
            --gradient-1: linear-gradient(135deg, #1a237e 0%, #283593 50%, #3949ab 100%);
            --gradient-2: linear-gradient(135deg, #00bcd4 0%, #26c6da 100%);
            --gradient-hero: linear-gradient(135deg, #0d1452 0%, #1a237e 40%, #283593 70%, #3949ab 100%);
            --shadow-sm: 0 2px 8px rgba(26,35,126,0.08);
            --shadow-md: 0 8px 30px rgba(26,35,126,0.12);
            --shadow-lg: 0 20px 60px rgba(26,35,126,0.15);
            --radius: 16px;
            --radius-sm: 10px;
        }

        * { font-family: 'Inter', sans-serif; }

        body {
            background: #f8f9fc;
            overflow-x: hidden;
        }

        /* ── Navigation ── */
        .navbar-main {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            box-shadow: 0 1px 20px rgba(26,35,126,0.08);
            padding: 0.75rem 0;
            transition: all 0.3s;
        }
        .navbar-main .navbar-brand {
            font-weight: 800;
            font-size: 1.25rem;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
        }
        .navbar-main .navbar-brand i {
            -webkit-text-fill-color: initial;
            color: var(--primary);
        }
        .navbar-main .nav-link {
            font-weight: 500;
            color: #455a64 !important;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            transition: all 0.2s;
            position: relative;
        }
        .navbar-main .nav-link:hover,
        .navbar-main .nav-link.active {
            color: var(--primary) !important;
            background: rgba(26,35,126,0.06);
        }
        .navbar-main .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 3px;
            background: var(--gradient-1);
            border-radius: 10px;
        }
        .btn-login {
            background: var(--gradient-1);
            color: #fff !important;
            border-radius: 8px;
            padding: 0.5rem 1.25rem !important;
            font-weight: 600;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(26,35,126,0.3);
        }

        /* ── Page Header ── */
        .page-header {
            background: var(--gradient-hero);
            padding: 2.5rem 0 3.5rem;
            margin-top: -1.5rem;
            position: relative;
            overflow: hidden;
        }
        .page-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(0,188,212,0.08) 0%, transparent 70%);
            border-radius: 50%;
        }
        .page-header::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(0,188,212,0.05) 0%, transparent 70%);
            border-radius: 50%;
        }
        .page-header h1 {
            color: #fff;
            font-weight: 800;
            font-size: 2rem;
            position: relative;
            z-index: 1;
        }
        .page-header p {
            color: rgba(255,255,255,0.7);
            max-width: 600px;
            position: relative;
            z-index: 1;
        }

        /* ── Cards ── */
        .card-modern {
            border: none;
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
            background: #fff;
            overflow: hidden;
        }
        .card-modern:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
        }
        .card-modern .card-header-custom {
            padding: 1.25rem 1.5rem;
            background: var(--gradient-1);
            color: #fff;
            font-weight: 600;
        }
        .card-modern .card-body { padding: 1.5rem; }

        /* ── Gradient Buttons ── */
        .btn-gradient {
            background: var(--gradient-1);
            color: #fff;
            border: none;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: var(--radius-sm);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        .btn-gradient:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(26,35,126,0.3);
        }
        .btn-gradient-accent {
            background: var(--gradient-2);
            color: #fff;
            border: none;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: var(--radius-sm);
            transition: all 0.3s;
        }
        .btn-gradient-accent:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,188,212,0.35);
        }
        .btn-outline-gradient {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
            font-weight: 600;
            padding: 0.65rem 2rem;
            border-radius: var(--radius-sm);
            transition: all 0.3s;
        }
        .btn-outline-gradient:hover {
            background: var(--gradient-1);
            color: #fff;
            border-color: transparent;
            transform: translateY(-2px);
        }

        /* ── Alert ── */
        .alert-modern {
            border: none;
            border-radius: var(--radius-sm);
            border-left: 4px solid;
        }

        /* ── Badge ── */
        .badge-gradient {
            background: var(--gradient-1);
            color: #fff;
            font-weight: 600;
            padding: 0.35rem 0.75rem;
            border-radius: 6px;
        }

        /* ── Footer ── */
        .footer-main {
            background: var(--primary-dark);
            color: rgba(255,255,255,0.7);
            padding: 3rem 0 1.5rem;
            margin-top: 4rem;
        }
        .footer-main h5 {
            color: #fff;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .footer-main a { color: rgba(255,255,255,0.6); text-decoration: none; transition: color 0.2s; }
        .footer-main a:hover { color: var(--accent-light); }
        .footer-divider {
            border-color: rgba(255,255,255,0.1);
            margin: 1.5rem 0;
        }

        /* ── Animations ── */
        .fade-up {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeUp 0.6s ease forwards;
        }
        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-up:nth-child(2) { animation-delay: 0.1s; }
        .fade-up:nth-child(3) { animation-delay: 0.2s; }
        .fade-up:nth-child(4) { animation-delay: 0.3s; }

        /* ── Progress ── */
        .progress-gradient {
            height: 12px;
            border-radius: 10px;
            background: #e8eaf6;
            overflow: hidden;
        }
        .progress-gradient .progress-bar {
            background: var(--gradient-2);
            border-radius: 10px;
            transition: width 1s ease;
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .page-header { padding: 2rem 0 2.5rem; }
            .page-header h1 { font-size: 1.5rem; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-main sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-laptop-fill me-2"></i>Sistem Pakar
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('diagnosa.*') ? 'active' : '' }}" href="{{ route('diagnosa.index') }}">Diagnosa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('komponen') ? 'active' : '' }}" href="{{ route('komponen') }}">Komponen</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tempat-servis') ? 'active' : '' }}" href="{{ route('tempat-servis') }}">Servis</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('diagnosa.riwayat') ? 'active' : '' }}" href="{{ route('diagnosa.riwayat') }}">Riwayat</a>
                    </li>
                </ul>
                <ul class="navbar-nav align-items-center gap-2">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                                <span class="avatar-circle">{{ substr(Auth::user()->name, 0, 1) }}</span>
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Admin Panel</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link btn-login" href="{{ route('login') }}"><i class="bi bi-shield-lock me-1"></i>Admin</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @if(!request()->routeIs('home'))
        <div class="page-header">
            <div class="container">
                <h1 class="fade-up">@yield('page-title', 'Sistem Pakar Laptop')</h1>
                <p class="fade-up">@yield('page-subtitle', 'Sistem diagnosa kerusakan laptop berbasis Certainty Factor')</p>
            </div>
        </div>
        @endif

        <div class="container py-4">
            @if(session('success'))
                <div class="alert alert-success alert-modern border-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-modern border-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </main>

    <footer class="footer-main">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5><i class="bi bi-laptop-fill me-2"></i>Sistem Pakar Laptop</h5>
                    <p>Sistem pakar diagnosa kerusakan laptop menggunakan metode Certainty Factor (CF). Dikembangkan untuk membantu pengguna mendeteksi kerusakan laptop secara cepat dan akurat.</p>
                </div>
                <div class="col-md-2">
                    <h5>Navigasi</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('home') }}">Beranda</a></li>
                        <li class="mb-2"><a href="{{ route('diagnosa.index') }}">Diagnosa</a></li>
                        <li class="mb-2"><a href="{{ route('komponen') }}">Komponen</a></li>
                        <li class="mb-2"><a href="{{ route('tempat-servis') }}">Tempat Servis</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Metode</h5>
                    <p class="small">Certainty Factor (CF) adalah metode untuk mengukur tingkat kepastian dalam sistem pakar, menggabungkan nilai CF dari pakar dengan nilai CF dari pengguna.</p>
                </div>
                <div class="col-md-3">
                    <h5>Kontak</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i>support@sistempakar.com</li>
                        <li class="mb-2"><i class="bi bi-telephone me-2"></i>(021) 1234-5678</li>
                    </ul>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="text-center">
                <p class="mb-0 small">&copy; {{ date('Y') }} Sistem Pakar Diagnosa Kerusakan Laptop. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
