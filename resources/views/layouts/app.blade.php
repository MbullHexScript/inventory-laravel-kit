<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LuxePOS') — Sistem Kasir Modern</title>
    <meta name="description" content="LuxePOS — Sistem manajemen kasir modern yang efisien dan andal.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>

<div class="app-wrapper">
    {{-- Sidebar --}}
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="brand">
                <i class="fas fa-cash-register brand-icon"></i>
                <div>
                    <span class="brand-name">LuxePOS</span>
                    <span class="brand-sub">Flagship Store</span>
                </div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <ul class="nav-list">
                <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}" class="nav-link">
                        <i class="fas fa-chart-pie nav-icon"></i>
                        <span>Dasbor</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('kasir.*') ? 'active' : '' }}">
                    <a href="{{ route('kasir.index') }}" class="nav-link">
                        <i class="fas fa-cash-register nav-icon"></i>
                        <span>Kasir</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('produk.*') ? 'active' : '' }}">
                    <a href="{{ route('produk.index') }}" class="nav-link">
                        <i class="fas fa-boxes-stacked nav-icon"></i>
                        <span>Inventaris</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                    <a href="{{ route('kategori.index') }}" class="nav-link">
                        <i class="fas fa-tags nav-icon"></i>
                        <span>Kategori</span>
                    </a>
                </li>
                <li class="nav-item {{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                    <a href="{{ route('transaksi.index') }}" class="nav-link">
                        <i class="fas fa-receipt nav-icon"></i>
                        <span>Transaksi</span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
                <div class="user-detail">
                    <span class="user-name">{{ Auth::user()->name }}</span>
                    <span class="user-role">{{ Auth::user()->role === 'admin' ? 'Administrator' : 'Kasir' }}</span>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="logout-btn" title="Keluar">
                    <i class="fas fa-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="main-content">
        {{-- Top Bar --}}
        <header class="topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="page-title-wrap">
                    <h1 class="page-title">@yield('page-title', 'Dasbor')</h1>
                    <p class="page-sub">@yield('page-sub', '')</p>
                </div>
            </div>
            <div class="topbar-right">
                @yield('topbar-actions')
            </div>
        </header>

        {{-- Alerts --}}
        <div class="alerts-container">
            @if(session('success'))
                <div class="alert alert-success" id="alertSuccess">
                    <i class="fas fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                    <button class="alert-close" onclick="this.parentElement.remove()"><i class="fas fa-xmark"></i></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-error" id="alertError">
                    <i class="fas fa-circle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                    <button class="alert-close" onclick="this.parentElement.remove()"><i class="fas fa-xmark"></i></button>
                </div>
            @endif
        </div>

        {{-- Page Content --}}
        <div class="content-area">
            @yield('content')
        </div>
    </main>
</div>

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
