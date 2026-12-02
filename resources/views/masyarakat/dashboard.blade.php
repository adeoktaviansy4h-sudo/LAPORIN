@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
    <div class="panel mb-3" style="background:var(--navy-800);color:#fff;border:0">
        <div class="panel-body d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="h5 fw-bold mb-1">Halo, {{ auth()->user()->name }}</h2>
                <div class="text-white-50">Anda sudah mengirim {{ $total }} laporan.</div>
            </div>
            <a href="{{ route('masyarakat.laporan.create') }}" class="btn btn-light fw-bold"><i class="bi bi-plus-circle"></i> Buat laporan baru</a>
        </div>
    </div>

    @include('partials.stat-status')

    <div class="panel mt-3">
        <div class="panel-head">
            <h2>Laporan terakhir</h2>
            <a href="{{ route('masyarakat.laporan.index') }}" class="btn btn-sm btn-outline-navy">Lihat semua</a>
        </div>
        @include('partials.tabel-laporan', ['laporans' => $terbaru, 'tableId' => 'tblTerbaru', 'linkRoute' => 'masyarakat.laporan.show'])
    </div>
@endsection
