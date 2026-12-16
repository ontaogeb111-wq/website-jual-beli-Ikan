<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $kategoriId = $request->query('kategori');

        $produks = Produk::with(['kategori', 'peternak'])
            ->where('status', 'aktif')
            ->where('stok_kg', '>', 0)
            ->when($kategoriId, fn ($query) => $query->where('kategori_id', $kategoriId))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nama', 'like', "%{$q}%")
                      ->orWhereHas('peternak', fn ($p) => $p->where('name', 'like', "%{$q}%"));
                });
            })
            ->latest()
            ->get();

        return view('pembeli.katalog', [
            'produks'    => $produks,
            'kategoris'  => Kategori::orderBy('nama')->get(),
            'q'          => $q,
            'kategoriId' => $kategoriId,
        ]);
    }

    public function show(Produk $produk)
    {
        abort_unless($produk->status === 'aktif', 404);

        $produk->load(['kategori', 'peternak.peternakProfile']);

        return view('pembeli.produk-detail', compact('produk'));
    }
}
