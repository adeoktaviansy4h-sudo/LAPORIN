<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - LAPORIN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/laporin.css') }}" rel="stylesheet">
</head>
<body>
<div class="guest-split">
    <section class="guest-side">
        <a href="{{ route('home') }}" class="text-white text-decoration-none fw-bold fs-4">LAPORIN</a>
        <div>
            <h1>Lihat fasilitas umum rusak? Laporkan, kami tindaklanjuti.</h1>
            <p>Kirim foto dan lokasi kerusakan, lalu pantau sampai petugas selesai memperbaikinya.</p>
            <ul class="step-list">
                <li>Daftar dan kirim laporan beserta foto</li>
                <li>Admin memeriksa dan menugaskan petugas</li>
                <li>Pantau status sampai foto hasil perbaikan terbit</li>
            </ul>
        </div>
        <small class="text-white-50">&copy; {{ date('Y') }} LAPORIN</small>
    </section>
    <section class="guest-form">
        <div class="box">
            @include('partials.flash')
            @yield('content')
        </div>
    </section>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
