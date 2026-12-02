@extends('layouts.app')
@section('title', 'Detail Laporan')
@section('content')
    <a href="{{ route('masyarakat.laporan.index') }}" class="btn btn-sm btn-outline-navy mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
    @include('partials.detail-laporan')
@endsection
