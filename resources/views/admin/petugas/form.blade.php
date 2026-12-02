@extends('layouts.app')
@section('title', $petugas->exists ? 'Ubah Petugas' : 'Tambah Petugas')
@section('content')
    <div class="panel" style="max-width:640px">
        <div class="panel-body">
            <form method="POST" action="{{ $petugas->exists ? route('admin.petugas.update', $petugas) : route('admin.petugas.store') }}">
                @csrf
                @if ($petugas->exists) @method('PUT') @endif
                <div class="mb-3">
                    <label class="form-label" for="name">Nama lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $petugas->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $petugas->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="phone">No. HP</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $petugas->phone) }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password @if($petugas->exists)<span class="text-muted fw-normal">(kosongkan jika tidak diganti)</span>@endif</label>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" @required(! $petugas->exists)>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button class="btn btn-navy">Simpan petugas</button>
                <a href="{{ route('admin.petugas.index') }}" class="btn btn-outline-navy">Batal</a>
            </form>
        </div>
    </div>
@endsection
