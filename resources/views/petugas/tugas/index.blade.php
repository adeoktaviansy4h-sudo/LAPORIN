@extends('layouts.app')
@section('title', 'Tugas Saya')
@section('content')
    <div class="panel">
        <div class="panel-head">
            <h2>Laporan yang ditugaskan</h2>
            <input type="search" class="form-control form-control-sm search-box" placeholder="Cari tugas..." data-search="#tblTugas">
        </div>
        @include('partials.tabel-laporan', ['tableId' => 'tblTugas', 'linkRoute' => 'petugas.tugas.show'])
    </div>
@endsection
