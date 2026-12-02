<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $laporans = Laporan::with('kategori')->where('user_id', auth()->id())->latest()->get();
        return view('masyarakat.laporan.index', compact('laporans'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama')->get();
        return view('masyarakat.laporan.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'       => 'required|string|max:150',
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi'   => 'required|string|max:2000',
            'lokasi'      => 'required|string|max:255',
            'foto'        => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        // Foto disimpan di storage/app/public/laporan
        $data['foto']    = $request->file('foto')->store('laporan', 'public');
        $data['user_id'] = $request->user()->id;
        $data['status']  = 'menunggu';

        $laporan = Laporan::create($data);
        $laporan->riwayats()->create([
            'user_id'    => $request->user()->id,
            'status'     => 'menunggu',
            'keterangan' => 'Laporan dikirim oleh pelapor.',
        ]);

        return redirect()->route('masyarakat.laporan.show', $laporan)
            ->with('success', 'Laporan terkirim. Admin akan segera memeriksanya.');
    }

    public function show(Laporan $laporan)
    {
        // Warga hanya boleh melihat laporannya sendiri
        abort_unless($laporan->user_id === auth()->id(), 403);

        $laporan->load(['kategori', 'penugasan.petugas', 'riwayats.user']);
        return view('masyarakat.laporan.show', compact('laporan'));
    }
}
