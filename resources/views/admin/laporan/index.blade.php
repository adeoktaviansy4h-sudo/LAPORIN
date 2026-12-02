@extends('layouts.app')
@section('title', 'Laporan Masuk')
@section('content')
    <div class="panel">
        <div class="panel-head">
            <h2>Semua laporan</h2>
            <div class="d-flex gap-2 flex-wrap">
                <form method="GET">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua status</option>
                        @foreach (\App\Models\Laporan::STATUS as $k => $s)
                            <option value="{{ $k }}" @selected(request('status') === $k)>{{ $s['label'] }}</option>
                        @endforeach
                    </select>
                </form>
                <input type="search" class="form-control form-control-sm search-box" placeholder="Cari laporan..." data-search="#tblLaporan">
            </div>
        </div>
        @include('partials.tabel-laporan', ['tableId' => 'tblLaporan', 'linkRoute' => 'admin.laporan.show', 'showPelapor' => true, 'showPetugas' => true])
    </div>
@endsection
