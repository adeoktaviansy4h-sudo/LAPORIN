@extends('layouts.app')
@section('title', 'Riwayat Laporan')
@section('content')
    <div class="panel">
        <div class="panel-head">
            <h2>Laporan saya</h2>
            <div class="d-flex gap-2">
                <input type="search" class="form-control form-control-sm search-box" placeholder="Cari laporan..." data-search="#tblLaporan">
                <a href="{{ route('masyarakat.laporan.create') }}" class="btn btn-navy btn-sm text-nowrap">Buat laporan</a>
            </div>
        </div>
        @include('partials.tabel-laporan', ['tableId' => 'tblLaporan', 'linkRoute' => 'masyarakat.laporan.show'])
    </div>
@endsection
