{{-- Butuh variabel: $laporan (sudah di-load relasinya) --}}
<div class="row g-3">
    <div class="col-lg-7">
        <div class="panel mb-3">
            <div class="panel-head">
                <h2>{{ $laporan->judul }}</h2>
                <span class="status {{ $laporan->status_class }}">{{ $laporan->status_label }}</span>
            </div>
            <div class="panel-body">
                <img src="{{ asset('storage/'.$laporan->foto) }}" alt="Foto kerusakan" class="photo mb-3">
                <div class="info-row"><div class="k">Kategori</div><div>{{ $laporan->kategori->nama }}</div></div>
                <div class="info-row"><div class="k">Lokasi</div><div>{{ $laporan->lokasi }}</div></div>
                <div class="info-row"><div class="k">Pelapor</div><div>{{ $laporan->pelapor->name }}</div></div>
                <div class="info-row"><div class="k">Dikirim</div><div>{{ $laporan->created_at->translatedFormat('d F Y, H:i') }}</div></div>
                <div class="info-row"><div class="k">Deskripsi</div><div>{!! nl2br(e($laporan->deskripsi)) !!}</div></div>
                @if ($laporan->status === 'ditolak')
                    <div class="alert alert-danger mt-3 mb-0"><strong>Alasan penolakan:</strong> {{ $laporan->alasan_penolakan }}</div>
                @endif
            </div>
        </div>

        @if ($laporan->penugasan)
            <div class="panel">
                <div class="panel-head"><h2>Penanganan</h2></div>
                <div class="panel-body">
                    <div class="info-row"><div class="k">Petugas</div><div>{{ $laporan->penugasan->petugas->name }}</div></div>
                    @if ($laporan->penugasan->catatan_admin)
                        <div class="info-row"><div class="k">Catatan admin</div><div>{{ $laporan->penugasan->catatan_admin }}</div></div>
                    @endif
                    @if ($laporan->status === 'selesai')
                        <div class="info-row"><div class="k">Selesai</div><div>{{ $laporan->penugasan->selesai_at?->translatedFormat('d F Y, H:i') }}</div></div>
                        <div class="info-row"><div class="k">Keterangan</div><div>{!! nl2br(e($laporan->penugasan->keterangan)) !!}</div></div>
                        <p class="fw-semibold mt-3 mb-2">Foto setelah perbaikan</p>
                        <img src="{{ asset('storage/'.$laporan->penugasan->foto_selesai) }}" alt="Foto hasil perbaikan" class="photo">
                    @endif
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        <div class="panel">
            <div class="panel-head"><h2>Riwayat status</h2></div>
            <div class="panel-body">
                <ul class="timeline">
                    @foreach ($laporan->riwayats as $r)
                        <li>
                            <span class="status {{ \App\Models\Laporan::STATUS[$r->status]['class'] }}">{{ \App\Models\Laporan::STATUS[$r->status]['label'] }}</span>
                            <div class="when">{{ $r->created_at->translatedFormat('d M Y, H:i') }}@if($r->user) &middot; {{ $r->user->name }}@endif</div>
                            @if ($r->keterangan) <div class="small mt-1">{{ $r->keterangan }}</div> @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
