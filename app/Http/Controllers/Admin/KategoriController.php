<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount('produks')->orderBy('nama')->get();

        return view('admin.kategori.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:50', 'unique:kategoris,nama'],
        ]);

        Kategori::create(['nama' => trim($data['nama'])]);

        return back()->with('success', 'Kategori "'.trim($data['nama']).'" ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:50', 'unique:kategoris,nama,'.$kategori->id],
        ]);

        $kategori->update(['nama' => trim($data['nama'])]);

        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        // Kategori yang masih dipakai produk tidak boleh dihapus
        $jumlah = $kategori->produks()->count();
        if ($jumlah > 0) {
            return back()->withErrors(['nama' => "Kategori {$kategori->nama} masih dipakai {$jumlah} produk, jadi tidak bisa dihapus."]);
        }

        $kategori->delete();

        return back()->with('success', 'Kategori dihapus.');
    }
}
