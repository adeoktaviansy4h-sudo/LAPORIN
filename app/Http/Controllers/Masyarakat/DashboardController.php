<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\Laporan;

class DashboardController extends Controller
{
    public function index()
    {
        $milik = Laporan::where('user_id', auth()->id());

        $hitung  = (clone $milik)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $total   = (clone $milik)->count();
        $terbaru = (clone $milik)->with('kategori')->latest()->take(5)->get();

        return view('masyarakat.dashboard', compact('hitung', 'total', 'terbaru'));
    }
}
