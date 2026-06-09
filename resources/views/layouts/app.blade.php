<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SPK Pupuk Kedelai')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --navbar-height: 64px;
            --agri-green-900: #1b4332;
            --agri-green-800: #24553f;
            --agri-green-700: #2d6a4f;
            --agri-green-500: #52b788;
            --agri-cream: #f4f1e8;
            --agri-soil: #8f6b4d;
            --agri-card: #ffffff;
            --agri-text: #1f2a1f;
            --agri-muted: #5f6f5f;
            --agri-border: #dfe9df;
        }

        body {
            overflow-x: hidden;
            font-family: 'Manrope', sans-serif;
            color: var(--agri-text);
            background:
                radial-gradient(circle at 10% 10%, rgba(82, 183, 136, 0.12), transparent 42%),
                radial-gradient(circle at 90% 0%, rgba(143, 107, 77, 0.12), transparent 40%),
                linear-gradient(180deg, #f9fbf7 0%, #f4f1e8 100%);
            background-attachment: fixed;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .navbar-brand,
        .sidebar-section-title {
            font-family: 'Outfit', sans-serif;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            padding-top: calc(var(--navbar-height) + 16px);
            overflow-y: auto;
            background: linear-gradient(180deg, var(--agri-green-900) 0%, var(--agri-green-800) 100%);
            z-index: 1020;
            box-shadow: 10px 0 24px rgba(18, 43, 33, 0.2);
        }

        .sidebar::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(circle at 18px 18px, rgba(255, 255, 255, 0.07) 0, rgba(255, 255, 255, 0.07) 2px, transparent 2.2px),
                radial-gradient(circle at 2px 2px, rgba(82, 183, 136, 0.18) 0, rgba(82, 183, 136, 0.18) 1px, transparent 1.2px);
            background-size: 28px 28px;
            pointer-events: none;
        }

        .sidebar > .py-4 {
            position: relative;
            z-index: 1;
        }

        .sidebar-section-title {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin: 0 0 10px;
            color: rgba(245, 251, 245, 0.8);
            padding: 0 14px;
            font-weight: 700;
        }

        .sidebar .nav-link {
            color: #f4fbf4;
            padding: 12px 14px;
            margin: 6px 0;
            border-radius: 12px;
            transition: all 0.25s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            border: 1px solid transparent;
        }

        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
            color: #b7e4c7;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: linear-gradient(90deg, rgba(82, 183, 136, 0.28) 0%, rgba(82, 183, 136, 0.08) 100%);
            border-color: rgba(183, 228, 199, 0.3);
            color: white;
            transform: translateX(3px);
        }

        .sidebar .nav-link.active {
            box-shadow: inset 3px 0 0 #95d5b2;
        }

        .sidebar .nav-link.active i,
        .sidebar .nav-link:hover i {
            color: #ffffff;
        }

        .navbar-custom {
            background: linear-gradient(120deg, var(--agri-green-700) 0%, #6ea978 65%, #b6936f 100%);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            box-shadow: 0 8px 22px rgba(28, 73, 52, 0.22);
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.01em;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-brand .brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .navbar-custom .nav-link {
            color: #f6fff6;
            font-weight: 600;
        }

        .dropdown-menu {
            border: 1px solid var(--agri-border);
            border-radius: 12px;
            box-shadow: 0 14px 26px rgba(0, 0, 0, 0.12);
        }

        .card-custom {
            border-radius: 18px;
            border: 1px solid var(--agri-border);
            box-shadow: 0 10px 30px rgba(29, 54, 39, 0.08);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            background-color: var(--agri-card);
        }

        .card-custom:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 34px rgba(29, 54, 39, 0.14);
        }

        .layout-wrapper {
            margin-top: var(--navbar-height);
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: calc(100vh - var(--navbar-height));
            overflow: visible;
            padding-top: 1.25rem;
        }

        .main-content .alert {
            border-radius: 14px;
            border: 1px solid transparent;
        }

        .main-content .alert-success {
            border-color: #cce3cc;
            background-color: #edf9ed;
            color: #25593a;
        }

        .main-content .alert-danger {
            border-color: #f0d2ce;
            background-color: #fdf0ee;
            color: #7a3024;
        }

        @media (max-width: 991.98px) {
            .navbar-custom {
                position: static;
            }
            .layout-wrapper {
                margin-top: 0;
            }
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
                padding-top: 0;
                overflow: visible;
                border-radius: 0 0 16px 16px;
                box-shadow: none;
            }

            .sidebar::after {
                display: none;
            }

            .main-content {
                margin-left: 0;
                min-height: auto;
                padding-top: 1rem;
            }
        }
    </style>
    
    @yield('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <span class="brand-icon"><i class="fas fa-seedling"></i></span>
                <span>SPK Pupuk Kedelai</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#">
                                    <i class="fas fa-id-badge"></i> Role: <strong>{{ ucfirst(Auth::user()->role) }}</strong>
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-right-to-bracket"></i> Login
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid layout-wrapper">
            <!-- Sidebar -->
            <div class="sidebar">
                <div class="py-4">
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <!-- Menu Admin -->
                            <nav class="nav flex-column px-2">
                                <p class="sidebar-section-title">Panel Administrasi</p>
                                <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" 
                                   href="{{ route('admin.dashboard') }}">
                                    <i class="fas fa-tractor"></i> Dashboard
                                </a>
                                <a class="nav-link {{ request()->is('admin/fase*') ? 'active' : '' }}" 
                                   href="{{ route('fase.index') }}">
                                    <i class="fas fa-seedling"></i> Kelola Fase
                                </a>
                                <a class="nav-link {{ request()->is('admin/kriteria*') ? 'active' : '' }}" 
                                   href="{{ route('kriteria.index') }}">
                                    <i class="fas fa-list-check"></i> Kelola Kriteria
                                </a>
                            </nav>
                        @else
                            <!-- Menu User -->
                            <nav class="nav flex-column px-2">
                                <p class="sidebar-section-title">Menu Utama</p>
                                <a class="nav-link {{ request()->is('user/dashboard') ? 'active' : '' }}" 
                                   href="{{ route('user.dashboard') }}">
                                    <i class="fas fa-tractor"></i> Dashboard
                                </a>
                                <a class="nav-link {{ request()->is('user/pupuk*') ? 'active' : '' }}" 
                                   href="{{ route('pupuk.index') }}">
                                    <i class="fas fa-boxes-stacked"></i> Data Pupuk
                                </a>
                                <a class="nav-link {{ request()->is('user/nilai*') ? 'active' : '' }}" 
                                   href="{{ route('nilai.index') }}">
                                    <i class="fas fa-clipboard-check"></i> Nilai Pupuk
                                </a>
                                <a class="nav-link {{ request()->is('user/ranking*') ? 'active' : '' }}" 
                                   href="{{ route('ranking.index') }}">
                                    <i class="fas fa-trophy"></i> Hasil Ranking
                                </a>
                            </nav>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Main Content -->
            <div class="main-content px-4 py-4">
                @if(session('success') || session('error'))
                    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090; margin-top: 72px;">
                        <div class="toast align-items-center text-bg-{{ session('success') ? 'success' : 'danger' }} border-0" role="alert" aria-live="assertive" aria-atomic="true" id="sessionToast">
                            <div class="d-flex">
                                <div class="toast-body">
                                    <i class="fas {{ session('success') ? 'fa-circle-check' : 'fa-triangle-exclamation' }} me-2"></i>
                                    {{ session('success') ?? session('error') }}
                                </div>
                                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
                            </div>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Page Content -->
                @yield('content')
            </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @if(session('success') || session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toastElement = document.getElementById('sessionToast');
            if (toastElement) {
                const toast = new bootstrap.Toast(toastElement, { delay: 3200 });
                toast.show();
            }
        });
    </script>
    @endif
    
    @yield('scripts')
</body>
</html>
