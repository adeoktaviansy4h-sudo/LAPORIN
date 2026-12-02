<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function index()
    {
        $petugas = User::where('role', 'petugas')->withCount('penugasans')->orderBy('name')->get();
        return view('admin.petugas.index', compact('petugas'));
    }

    public function create()
    {
        return view('admin.petugas.form', ['petugas' => new User()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'nullable|string|max:20',
            'password' => 'required|min:6',
        ]);
        $data['role'] = 'petugas';

        User::create($data);
        return redirect()->route('admin.petugas.index')->with('success', 'Akun petugas dibuat.');
    }

    public function edit(User $petugas)
    {
        abort_unless($petugas->role === 'petugas', 404);
        return view('admin.petugas.form', compact('petugas'));
    }

    public function update(Request $request, User $petugas)
    {
        abort_unless($petugas->role === 'petugas', 404);

        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email,'.$petugas->id,
            'phone'    => 'nullable|string|max:20',
            'password' => 'nullable|min:6',
        ]);

        // Password dikosongkan = tidak diganti
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $petugas->update($data);
        return redirect()->route('admin.petugas.index')->with('success', 'Data petugas diperbarui.');
    }

    public function destroy(User $petugas)
    {
        abort_unless($petugas->role === 'petugas', 404);

        if ($petugas->penugasans()->exists()) {
            return back()->with('error', 'Petugas tidak bisa dihapus karena memiliki riwayat penugasan.');
        }

        $petugas->delete();
        return back()->with('success', 'Petugas dihapus.');
    }
}
