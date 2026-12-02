@extends('layouts.app')
@section('title', 'Riwayat Laporan')
@section('content')
    <div class="panel">
        <div class="panel-head">
            <h2>Aktivitas terbaru</h2>
            <input type="search" class="form-control form-control-sm search-box" placeholder="Cari riwayat..." data-search="#tblRiwayat">
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-laporin" id="tblRiwayat">
                <thead><tr><th>Waktu</th><th>Laporan</th><th>Status</th><th>Oleh</th><th>Keterangan</th></tr></thead>
                <tbody>
                @forelse ($riwayats as $r)
                    <tr>
                        <td class="text-nowrap">{{ $r->created_at->format('d/m/Y H:i') }}</td>
                        <td><a href="{{ route('admin.laporan.show', $r->laporan_id) }}">{{ $r->laporan->judul }}</a></td>
                        <td><span class="status {{ \App\Models\Laporan::STATUS[$r->status]['class'] }}">{{ \App\Models\Laporan::STATUS[$r->status]['label'] }}</span></td>
                        <td>{{ $r->user?->name ?? '-' }}</td>
                        <td>{{ $r->keterangan }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="empty">Belum ada riwayat.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
