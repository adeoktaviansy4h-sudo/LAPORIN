<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\Penugasan;
use App\Models\Riwayat;
use App\Models\User;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $laporans = Laporan::with(['pelapor', 'kategori', 'penugasan.petugas'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->get();

        return view('admin.laporan.index', compact('laporans'));
    }

    public function show(Laporan $laporan)
    {
        $laporan->load(['pelapor', 'kategori', 'penugasan.petugas', 'riwayats.user']);
        $petugasList = User::where('role', 'petugas')->orderBy('name')->get();

        return view('admin.laporan.show', compact('laporan', 'petugasList'));
    }

    public function setujui(Request $request, Laporan $laporan)
    {
        abort_unless($laporan->status === 'menunggu', 422, 'Laporan ini sudah diperiksa.');

        $laporan->ubahStatus('disetujui', 'Laporan dinyatakan valid oleh admin.', $request->user()->id);

        return back()->with('success', 'Laporan disetujui. Silakan tentukan petugas.');
    }

    public function tolak(Request $request, Laporan $laporan)
    {
        abort_unless($laporan->status === 'menunggu', 422, 'Laporan ini sudah diperiksa.');

        $data = $request->validate(['alasan_penolakan' => 'required|string|max:500']);

        $laporan->update(['alasan_penolakan' => $data['alasan_penolakan']]);
        $laporan->ubahStatus('ditolak', $data['alasan_penolakan'], $request->user()->id);

        return back()->with('success', 'Laporan ditolak.');
    }

    public function tugaskan(Request $request, Laporan $laporan)
    {
        abort_unless($laporan->status === 'disetujui', 422, 'Laporan harus disetujui dulu.');

        $data = $request->validate([
            'petugas_id'    => 'required|exists:users,id,role,petugas',
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        Penugasan::create([
            'laporan_id'    => $laporan->id,
            'petugas_id'    => $data['petugas_id'],
            'admin_id'      => $request->user()->id,
            'catatan_admin' => $data['catatan_admin'] ?? null,
        ]);

        $petugas = User::find($data['petugas_id']);
        $laporan->ubahStatus('ditugaskan', 'Ditugaskan kepada '.$petugas->name.'.', $request->user()->id);

        return back()->with('success', 'Petugas berhasil ditentukan.');
    }

    // Riwayat seluruh aktivitas laporan
    public function riwayat()
    {
        $riwayats = Riwayat::with(['laporan', 'user'])->latest()->take(200)->get();

        return view('admin.riwayat', compact('riwayats'));
    }
}
