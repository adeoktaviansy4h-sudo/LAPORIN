@extends('layouts.app')
@section('title', 'Buat Laporan')
@section('content')
    <div class="panel" style="max-width:760px">
        <div class="panel-body">
            <form method="POST" action="{{ route('masyarakat.laporan.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="judul">Judul laporan</label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Lubang besar di Jalan Melati" class="form-control @error('judul') is-invalid @enderror" required>
                    @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="kategori_id">Kategori kerusakan</label>
                    <select id="kategori_id" name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                        <option value="">- Pilih kategori -</option>
                        @foreach ($kategoris as $k)
                            <option value="{{ $k->id }}" @selected(old('kategori_id') == $k->id)>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                    @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="lokasi">Lokasi kerusakan</label>
                    <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi') }}" placeholder="Alamat atau patokan, misal: depan SD Negeri 2, Jl. Melati" class="form-control @error('lokasi') is-invalid @enderror" required>
                    @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Jelaskan kondisi kerusakan dan dampaknya" class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label">Foto kerusakan</label>
                    <label class="upload-drop" for="foto">
                        <i class="bi bi-cloud-arrow-up fs-2 text-primary"></i>
                        <div class="fw-semibold">Pilih foto dari perangkat</div>
                        <div class="small text-muted">JPG, PNG, atau WEBP, maksimal 3 MB</div>
                    </label>
                    <input type="file" id="foto" name="foto" accept="image/*" class="d-none" data-preview="#previewFoto" required>
                    <img id="previewFoto" class="preview-img" alt="Pratinjau foto">
                    @error('foto') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>
                <button class="btn btn-navy btn-lg">Kirim laporan</button>
                <a href="{{ route('masyarakat.dashboard') }}" class="btn btn-outline-navy btn-lg">Batal</a>
            </form>
        </div>
    </div>
@endsection
