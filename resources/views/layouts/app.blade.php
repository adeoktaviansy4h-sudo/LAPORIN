<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - LAPORIN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/laporin.css') }}" rel="stylesheet">
</head>
<body>
@php
    $user = auth()->user();

    // Menu hanya sesuai role masing-masing
    $menus = match ($user->role) {
        'admin' => [
            ['admin.dashboard', 'bi-speedometer2', 'Dashboard', 'admin.dashboard'],
            ['admin.laporan.index', 'bi-clipboard-check', 'Laporan Masuk', 'admin.laporan.*'],
            ['admin.kategori.index', 'bi-tags', 'Kategori', 'admin.kategori.*'],
            ['admin.petugas.index', 'bi-person-gear', 'Data Petugas', 'admin.petugas.*'],
            ['admin.riwayat', 'bi-clock-history', 'Riwayat', 'admin.riwayat'],
        ],
        'petugas' => [
            ['petugas.dashboard', 'bi-speedometer2', 'Dashboard', 'petugas.dashboard'],
            ['petugas.tugas.index', 'bi-tools', 'Tugas Saya', 'petugas.tugas.*'],
        ],
        default => [
            ['masyarakat.dashboard', 'bi-speedometer2', 'Dashboard', 'masyarakat.dashboard'],
            ['masyarakat.laporan.create', 'bi-plus-circle', 'Buat Laporan', 'masyarakat.laporan.create'],
            ['masyarakat.laporan.index', 'bi-journal-text', 'Riwayat Laporan', ['masyarakat.laporan.index', 'masyarakat.laporan.show']],
        ],
    };
    $roleLabel = ['admin' => 'Administrator', 'petugas' => 'Petugas Lapangan', 'masyarakat' => 'Masyarakat'][$user->role];
@endphp

<aside class="sidebar" id="sidebar">
    <a href="{{ route('dashboard') }}" class="brand">LAPORIN<small>Lapor kerusakan fasilitas umum</small></a>
    <nav class="menu">
        <div class="menu-title">Menu {{ $roleLabel }}</div>
        @foreach ($menus as [$route, $icon, $label, $pattern])
            <a href="{{ route($route) }}" class="{{ request()->routeIs($pattern) ? 'active' : '' }}">
                <i class="bi {{ $icon }}"></i> {{ $label }}
            </a>
        @endforeach
    </nav>
    <div class="user-box">
        <strong>{{ $user->name }}</strong>
        <span>{{ $roleLabel }}</span>
        <form action="{{ route('logout') }}" method="POST" class="mt-2">
            @csrf
            <button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-right"></i> Keluar</button>
        </form>
    </div>
</aside>
<div class="sidebar-backdrop"></div>

<div class="main">
    <header class="topbar">
        <button class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu"><i class="bi bi-list"></i></button>
        <h1 class="page-title">@yield('title', 'Dashboard')</h1>
        <div class="ms-auto d-none d-sm-block text-muted small">{{ now()->translatedFormat('l, d F Y') }}</div>
    </header>

    <main class="content">
        @include('partials.flash')
        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/laporin.js') }}"></script>
</body>
</html>
