@extends('layouts.app')
@section('title', 'Kategori Kerusakan')
@section('content')
    <div class="panel">
        <div class="panel-head">
            <h2>Daftar kategori</h2>
            <a href="{{ route('admin.kategori.create') }}" class="btn btn-navy btn-sm"><i class="bi bi-plus-lg"></i> Tambah kategori</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-laporin">
                <thead><tr><th>Nama</th><th>Deskripsi</th><th>Jumlah laporan</th><th></th></tr></thead>
                <tbody>
                @forelse ($kategoris as $k)
                    <tr>
                        <td class="fw-semibold">{{ $k->nama }}</td>
                        <td>{{ $k->deskripsi }}</td>
                        <td>{{ $k->laporans_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.kategori.edit', $k) }}" class="btn btn-sm btn-outline-navy">Ubah</a>
                            <form action="{{ route('admin.kategori.destroy', $k) }}" method="POST" class="d-inline" data-confirm="Hapus kategori ini?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4"><div class="empty">Belum ada kategori. Tambahkan kategori pertama.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
