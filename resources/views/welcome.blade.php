@extends('layouts.guest')
@section('title', 'Selamat Datang')
@section('content')
    <h2 class="fw-bold mb-1">Selamat datang</h2>
    <p class="text-muted mb-4">Masuk untuk melihat laporan Anda, atau daftar sebagai warga untuk membuat laporan baru.</p>
    <div class="d-grid gap-2">
        <a href="{{ route('login') }}" class="btn btn-navy btn-lg">Masuk</a>
        <a href="{{ route('register') }}" class="btn btn-outline-navy btn-lg">Daftar sebagai warga</a>
    </div>
@endsection
