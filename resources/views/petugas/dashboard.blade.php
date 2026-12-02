@extends('layouts.app')
@section('title', 'Dashboard Petugas')
@section('content')
    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3"><div class="stat"><div class="num">{{ $total }}</div><div class="lbl">Total tugas</div></div></div>
        <div class="col-6 col-md-3"><div class="stat st-b-ditugaskan"><div class="num">{{ $hitung['ditugaskan'] ?? 0 }}</div><div class="lbl">Belum dikerjakan</div></div></div>
        <div class="col-6 col-md-3"><div class="stat st-b-diproses"><div class="num">{{ $hitung['diproses'] ?? 0 }}</div><div class="lbl">Sedang diproses</div></div></div>
        <div class="col-6 col-md-3"><div class="stat st-b-selesai"><div class="num">{{ $hitung['selesai'] ?? 0 }}</div><div class="lbl">Selesai</div></div></div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h2>Tugas yang perlu dikerjakan</h2>
            <a href="{{ route('petugas.tugas.index') }}" class="btn btn-sm btn-outline-navy">Semua tugas</a>
        </div>
        @include('partials.tabel-laporan', ['laporans' => $terbaru, 'tableId' => 'tblTugas', 'linkRoute' => 'petugas.tugas.show'])
    </div>
@endsection
