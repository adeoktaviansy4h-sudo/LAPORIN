@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
    @include('partials.stat-status')

    <div class="row g-3 mt-1 mb-3">
        <div class="col-sm-4"><div class="stat"><div class="num">{{ $total }}</div><div class="lbl">Total laporan</div></div></div>
        <div class="col-sm-4"><div class="stat"><div class="num">{{ $pelapor }}</div><div class="lbl">Warga terdaftar</div></div></div>
        <div class="col-sm-4"><div class="stat"><div class="num">{{ $petugas }}</div><div class="lbl">Petugas aktif</div></div></div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h2>Laporan terbaru</h2>
            <a href="{{ route('admin.laporan.index') }}" class="btn btn-sm btn-outline-navy">Lihat semua</a>
        </div>
        @include('partials.tabel-laporan', ['laporans' => $terbaru, 'tableId' => 'tblTerbaru', 'linkRoute' => 'admin.laporan.show', 'showPelapor' => true])
    </div>
@endsection
