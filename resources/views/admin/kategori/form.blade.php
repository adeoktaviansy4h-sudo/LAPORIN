@extends('layouts.app')
@section('title', $kategori->exists ? 'Ubah Kategori' : 'Tambah Kategori')
@section('content')
    <div class="panel" style="max-width:640px">
        <div class="panel-body">
            <form method="POST" action="{{ $kategori->exists ? route('admin.kategori.update', $kategori) : route('admin.kategori.store') }}">
                @csrf
                @if ($kategori->exists) @method('PUT') @endif
                <div class="mb-3">
                    <label class="form-label" for="nama">Nama kategori</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $kategori->nama) }}" class="form-control @error('nama') is-invalid @enderror" required>
                    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="deskripsi">Deskripsi</label>
                    <input type="text" id="deskripsi" name="deskripsi" value="{{ old('deskripsi', $kategori->deskripsi) }}" class="form-control">
                </div>
                <button class="btn btn-navy">Simpan kategori</button>
                <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-navy">Batal</a>
            </form>
        </div>
    </div>
@endsection
