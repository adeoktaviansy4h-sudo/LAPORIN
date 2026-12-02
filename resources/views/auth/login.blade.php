@extends('layouts.guest')
@section('title', 'Masuk')
@section('content')
    <h2 class="fw-bold mb-1">Masuk ke akun</h2>
    <p class="text-muted mb-4">Gunakan email dan password yang sudah terdaftar.</p>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control form-control-lg" required>
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>
        <button class="btn btn-navy btn-lg w-100">Masuk</button>
    </form>
    <p class="text-center mt-4 mb-0">Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold">Daftar sebagai warga</a></p>
@endsection
