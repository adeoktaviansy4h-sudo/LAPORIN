<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount('laporans')->orderBy('nama')->get();
        return view('admin.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('admin.kategori.form', ['kategori' => new Kategori()]);
    }

    public function store(Request $request)
    {
        Kategori::create($this->validated($request));
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.form', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $kategori->update($this->validated($request));
        return redirect()->route('admin.kategori.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->laporans()->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena sudah dipakai laporan.');
        }

        $kategori->delete();
        return back()->with('success', 'Kategori dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama'      => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:255',
        ]);
    }
}
