@extends('layouts.app')
@section('title', 'Data Petugas')
@section('content')
    <div class="panel">
        <div class="panel-head">
            <h2>Daftar petugas</h2>
            <a href="{{ route('admin.petugas.create') }}" class="btn btn-navy btn-sm"><i class="bi bi-plus-lg"></i> Tambah petugas</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-laporin">
                <thead><tr><th>Nama</th><th>Email</th><th>No. HP</th><th>Jumlah tugas</th><th></th></tr></thead>
                <tbody>
                @forelse ($petugas as $p)
                    <tr>
                        <td class="fw-semibold">{{ $p->name }}</td>
                        <td>{{ $p->email }}</td>
                        <td>{{ $p->phone ?: '-' }}</td>
                        <td>{{ $p->penugasans_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.petugas.edit', $p) }}" class="btn btn-sm btn-outline-navy">Ubah</a>
                            <form action="{{ route('admin.petugas.destroy', $p) }}" method="POST" class="d-inline" data-confirm="Hapus akun petugas ini?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="empty">Belum ada petugas. Tambahkan akun petugas pertama.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
