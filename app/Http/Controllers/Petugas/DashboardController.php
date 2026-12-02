<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Laporan;

class DashboardController extends Controller
{
    public function index()
    {
        $milik = Laporan::whereHas('penugasan', fn ($q) => $q->where('petugas_id', auth()->id()));

        $hitung  = (clone $milik)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $total   = (clone $milik)->count();
        $terbaru = (clone $milik)->with('kategori')->whereIn('status', ['ditugaskan', 'diproses'])->latest()->take(5)->get();

        return view('petugas.dashboard', compact('hitung', 'total', 'terbaru'));
    }
}
