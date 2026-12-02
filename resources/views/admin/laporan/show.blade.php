@extends('layouts.app')
@section('title', 'Detail Laporan')
@section('content')
    <a href="{{ route('admin.laporan.index') }}" class="btn btn-sm btn-outline-navy mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>

    {{-- Aksi admin sesuai status --}}
    @if ($laporan->status === 'menunggu')
        <div class="panel mb-3">
            <div class="panel-head"><h2>Periksa laporan</h2></div>
            <div class="panel-body">
                <div class="row g-3">
                    <div class="col-md-4 d-grid">
                        <form method="POST" action="{{ route('admin.laporan.setujui', $laporan) }}" class="d-grid">
                            @csrf
                            <button class="btn btn-navy"><i class="bi bi-check2-circle"></i> Setujui laporan</button>
                        </form>
                    </div>
                    <div class="col-md-8">
                        <form method="POST" action="{{ route('admin.laporan.tolak', $laporan) }}">
                            @csrf
                            <label class="form-label">Atau tolak dengan alasan</label>
                            <div class="input-group">
                                <input type="text" name="alasan_penolakan" class="form-control" placeholder="Contoh: foto tidak jelas / bukan fasilitas umum" required>
                                <button class="btn btn-danger">Tolak</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @elseif ($laporan->status === 'disetujui')
        <div class="panel mb-3">
            <div class="panel-head"><h2>Tentukan petugas</h2></div>
            <div class="panel-body">
                @if ($petugasList->isEmpty())
                    <div class="alert alert-warning mb-0">Belum ada petugas. <a href="{{ route('admin.petugas.create') }}">Tambah petugas</a> dulu.</div>
                @else
                    <form method="POST" action="{{ route('admin.laporan.tugaskan', $laporan) }}" class="row g-3">
                        @csrf
                        <div class="col-md-4">
                            <label class="form-label">Petugas</label>
                            <select name="petugas_id" class="form-select" required>
                                <option value="">- Pilih petugas -</option>
                                @foreach ($petugasList as $p) <option value="{{ $p->id }}">{{ $p->name }}</option> @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Catatan untuk petugas (opsional)</label>
                            <input type="text" name="catatan_admin" class="form-control">
                        </div>
                        <div class="col-md-2 d-grid align-items-end">
                            <button class="btn btn-navy mt-auto">Tugaskan</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endif

    @include('partials.detail-laporan')
@endsection
