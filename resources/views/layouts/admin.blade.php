<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - Sistem Pakar Laptop')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800&display=swap" rel="stylesheet">
    <style>
        :root {
            --admin-primary: #1a237e;
            --admin-primary-light: #283593;
            --admin-accent: #00bcd4;
        }
        * { font-family: 'Inter', sans-serif; }
        .main-header {
            background: linear-gradient(135deg, #1a237e, #283593) !important;
            border: none !important;
            box-shadow: 0 2px 15px rgba(26,35,126,0.15);
        }
        .main-header .nav-link { color: rgba(255,255,255,0.85) !important; }
        .main-header .nav-link:hover { color: #fff !important; }
        .brand-link {
            background: linear-gradient(135deg, #0d1452, #1a237e) !important;
            font-weight: 800 !important;
            font-size: 1.1rem !important;
            letter-spacing: -0.5px;
        }
        .main-sidebar { background: linear-gradient(180deg, #1a237e, #0d1452) !important; }
        .nav-sidebar .nav-link {
            color: rgba(255,255,255,0.7) !important;
            border-radius: 10px !important;
            margin: 2px 8px;
            transition: all 0.2s;
        }
        .nav-sidebar .nav-link:hover {
            color: #fff !important;
            background: rgba(255,255,255,0.1) !important;
        }
        .nav-sidebar .nav-link.active {
            background: linear-gradient(135deg, #00bcd4, #26c6da) !important;
            color: #fff !important;
            box-shadow: 0 4px 15px rgba(0,188,212,0.3);
        }
        .nav-sidebar .nav-link i { color: inherit !important; }
        .content-wrapper {
            background: #f4f6f9;
            min-height: calc(100vh - 57px);
        }
        .content-header h1 {
            font-weight: 800;
            color: #1a237e;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid #e8eaf6;
            padding: 1.25rem 1.5rem;
            font-weight: 700;
            color: #1a237e;
        }
        .card-body { padding: 1.5rem; }
        .table th {
            border-top: none;
            color: #90a4ae;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .table td { vertical-align: middle; color: #37474f; }
        .small-box {
            border-radius: 16px !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08) !important;
            transition: all 0.3s;
        }
        .small-box:hover { transform: translateY(-4px); box-shadow: 0 8px 30px rgba(0,0,0,0.12) !important; }
        .small-box>.inner h3 { font-weight: 800; }
        .small-box .icon { font-size: 4rem; top: 10px; }
        .btn-primary {
            background: linear-gradient(135deg, #1a237e, #283593);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            padding: 0.5rem 1.25rem;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(26,35,126,0.3);
        }
        .btn-warning, .btn-danger, .btn-info {
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-warning:hover, .btn-danger:hover, .btn-info:hover { transform: translateY(-1px); }
        .pagination .page-link {
            border: none;
            border-radius: 8px !important;
            margin: 0 2px;
            color: #1a237e;
            font-weight: 500;
        }
        .pagination .active .page-link {
            background: linear-gradient(135deg, #1a237e, #283593);
            border: none;
        }
        .main-footer {
            background: #fff !important;
            border-top: 1px solid #e8eaf6 !important;
            color: #78909c !important;
            font-size: 0.9rem;
        }
        .alert-dismissible .btn-close { padding: 1rem; }
        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #cfd8dc;
            padding: 0.5rem 0.75rem;
            font-size: 0.9rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #1a237e;
            box-shadow: 0 0 0 3px rgba(26,35,126,0.1);
        }
        label { font-weight: 600; color: #37474f; font-size: 0.85rem; margin-bottom: 0.4rem; }
    </style>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="bi bi-list fs-5"></i></a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-white text-dark fw-bold" style="width:32px;height:32px;font-size:0.85rem;">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </span>
                        {{ Auth::user()->name }}
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                        <a class="dropdown-item py-2" href="{{ route('home') }}">
                            <i class="bi bi-house-door me-2"></i>Ke Beranda
                        </a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item py-2">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                    </div>
                </li>
            </ul>
        </nav>

        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <a href="{{ route('admin.dashboard') }}" class="brand-link text-center">
                <span class="brand-text font-weight-light"><i class="bi bi-laptop-fill me-2"></i>Sistem Pakar</span>
            </a>
            <div class="sidebar">
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-speedometer2"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.kerusakan.index') }}" class="nav-link {{ request()->routeIs('admin.kerusakan.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-motherboard"></i>
                                <p>Kerusakan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.gejala.index') }}" class="nav-link {{ request()->routeIs('admin.gejala.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-clipboard2-pulse"></i>
                                <p>Gejala</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.basis-pengetahuan.index') }}" class="nav-link {{ request()->routeIs('admin.basis-pengetahuan.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-diagram-3"></i>
                                <p>Basis Pengetahuan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.tempat-servis.index') }}" class="nav-link {{ request()->routeIs('admin.tempat-servis.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-geo-alt"></i>
                                <p>Tempat Servis</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.diagnosa.index') }}" class="nav-link {{ request()->routeIs('admin.diagnosa.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-clock-history"></i>
                                <p>Riwayat Diagnosa</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.laporan.index') }}" class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-file-earmark-pdf"></i>
                                <p>Laporan PDF</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>@yield('page-title', 'Dashboard')</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-start border-success border-4" style="border-radius:12px;">
                            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show border-start border-danger border-4" style="border-radius:12px;">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @yield('content')
                </div>
            </section>
        </div>

        <footer class="main-footer">
            <div class="float-right d-none d-sm-block">
                <b>Version</b> 1.0
            </div>
            <strong>&copy; {{ date('Y') }} Sistem Pakar Diagnosa Kerusakan Laptop</strong>
        </footer>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    @stack('scripts')
</body>
</html>
