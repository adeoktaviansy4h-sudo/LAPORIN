<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;

class TugasController extends Controller
{
    public function index()
    {
        $laporans = Laporan::with(['kategori', 'penugasan'])
            ->whereHas('penugasan', fn ($q) => $q->where('petugas_id', auth()->id()))
            ->latest()
            ->get();

        return view('petugas.tugas.index', compact('laporans'));
    }

    public function show(Laporan $laporan)
    {
        $this->pastikanMilikPetugas($laporan);
        $laporan->load(['kategori', 'pelapor', 'penugasan.petugas', 'riwayats.user']);

        return view('petugas.tugas.show', compact('laporan'));
    }

    public function proses(Request $request, Laporan $laporan)
    {
        $this->pastikanMilikPetugas($laporan);
        abort_unless($laporan->status === 'ditugaskan', 422, 'Status laporan tidak sesuai.');

        $laporan->ubahStatus('diproses', 'Petugas mulai menangani laporan.', $request->user()->id);

        return back()->with('success', 'Status diubah menjadi Diproses.');
    }

    public function selesai(Request $request, Laporan $laporan)
    {
        $this->pastikanMilikPetugas($laporan);
        abort_unless($laporan->status === 'diproses', 422, 'Laporan harus berstatus Diproses.');

        $data = $request->validate([
            'keterangan'   => 'required|string|max:1000',
            'foto_selesai' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $laporan->penugasan->update([
            'keterangan'   => $data['keterangan'],
            'foto_selesai' => $request->file('foto_selesai')->store('perbaikan', 'public'),
            'selesai_at'   => now(),
        ]);

        $laporan->ubahStatus('selesai', $data['keterangan'], $request->user()->id);

        return redirect()->route('petugas.tugas.show', $laporan)->with('success', 'Laporan selesai ditangani. Terima kasih!');
    }

    // Petugas hanya boleh membuka laporan yang ditugaskan kepadanya
    private function pastikanMilikPetugas(Laporan $laporan): void
    {
        abort_unless(
            $laporan->penugasan && $laporan->penugasan->petugas_id === auth()->id(),
            403
        );
    }
}
