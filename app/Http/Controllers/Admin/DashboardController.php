<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung jumlah laporan per status
        $hitung  = Laporan::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
        $total   = Laporan::count();
        $petugas = User::where('role', 'petugas')->count();
        $pelapor = User::where('role', 'masyarakat')->count();
        $terbaru = Laporan::with(['pelapor', 'kategori'])->latest()->take(6)->get();

        return view('admin.dashboard', compact('hitung', 'total', 'petugas', 'pelapor', 'terbaru'));
    }
}
