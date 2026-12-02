@extends('layouts.app')
@section('title', 'Detail Tugas')
@section('content')
    <a href="{{ route('petugas.tugas.index') }}" class="btn btn-sm btn-outline-navy mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>

    @if ($laporan->status === 'ditugaskan')
        <div class="panel mb-3">
            <div class="panel-body d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div><strong>Tugas baru.</strong> Cek lokasi, lalu mulai proses perbaikan.</div>
                <form method="POST" action="{{ route('petugas.tugas.proses', $laporan) }}">
                    @csrf
                    <button class="btn btn-navy"><i class="bi bi-play-circle"></i> Mulai proses</button>
                </form>
            </div>
        </div>
    @elseif ($laporan->status === 'diproses')
        <div class="panel mb-3">
            <div class="panel-head"><h2>Selesaikan tugas</h2></div>
            <div class="panel-body">
                <form method="POST" action="{{ route('petugas.tugas.selesai', $laporan) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="keterangan">Keterangan pengerjaan</label>
                        <textarea id="keterangan" name="keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror" placeholder="Apa yang sudah diperbaiki?" required>{{ old('keterangan') }}</textarea>
                        @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto setelah perbaikan</label>
                        <label class="upload-drop" for="foto_selesai">
                            <i class="bi bi-camera fs-2 text-primary"></i>
                            <div class="fw-semibold">Pilih foto hasil perbaikan</div>
                            <div class="small text-muted">JPG, PNG, atau WEBP, maksimal 3 MB</div>
                        </label>
                        <input type="file" id="foto_selesai" name="foto_selesai" accept="image/*" class="d-none" data-preview="#previewSelesai" required>
                        <img id="previewSelesai" class="preview-img" alt="Pratinjau foto">
                        @error('foto_selesai') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                    <button class="btn btn-navy">Tandai selesai</button>
                </form>
            </div>
        </div>
    @endif

    @include('partials.detail-laporan')
@endsection
