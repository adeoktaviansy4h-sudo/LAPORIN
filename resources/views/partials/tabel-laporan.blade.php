{{-- Butuh: $laporans, $tableId, $linkRoute, $showPelapor (opsional), $showPetugas (opsional) --}}
<div class="table-responsive">
    <table class="table table-hover table-laporin" id="{{ $tableId }}">
        <thead>
            <tr>
                <th>Foto</th><th>Judul</th><th>Kategori</th>
                @if (!empty($showPelapor)) <th>Pelapor</th> @endif
                @if (!empty($showPetugas)) <th>Petugas</th> @endif
                <th>Tanggal</th><th>Status</th><th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporans as $l)
                <tr>
                    <td><img src="{{ asset('storage/'.$l->foto) }}" class="thumb" alt=""></td>
                    <td class="fw-semibold">{{ $l->judul }}<div class="small text-muted fw-normal">{{ \Illuminate\Support\Str::limit($l->lokasi, 40) }}</div></td>
                    <td>{{ $l->kategori->nama }}</td>
                    @if (!empty($showPelapor)) <td>{{ $l->pelapor->name }}</td> @endif
                    @if (!empty($showPetugas)) <td>{{ $l->penugasan?->petugas?->name ?? '-' }}</td> @endif
                    <td class="text-nowrap">{{ $l->created_at->format('d/m/Y') }}</td>
                    <td><span class="status {{ $l->status_class }}">{{ $l->status_label }}</span></td>
                    <td class="text-end"><a href="{{ route($linkRoute, $l) }}" class="btn btn-sm btn-outline-navy">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="9"><div class="empty">Belum ada laporan.</div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
