<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Support\Keranjang;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function index()
    {
        $items = Keranjang::items();

        return view('pembeli.keranjang', [
            'items'    => $items,
            'subtotal' => Keranjang::subtotal($items),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'produk_id' => ['required', 'exists:produks,id'],
            'jumlah'    => ['required', 'integer', 'min:1'],
        ]);

        $produk = Produk::findOrFail($data['produk_id']);
        if ($produk->status !== 'aktif' || $produk->stok_kg < 1) {
            return back()->withErrors(['jumlah' => 'Produk ini sedang tidak tersedia.']);
        }

        $sudahAda = Keranjang::raw()[$produk->id] ?? 0;
        Keranjang::set($produk->id, min($sudahAda + $data['jumlah'], $produk->stok_kg));

        if ($request->input('aksi') === 'beli') {
            return redirect()->route('pembeli.checkout.show');
        }

        return back()->with('success', 'Ditambahkan ke keranjang.');
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate(['jumlah' => ['required', 'integer', 'min:1']]);
        Keranjang::set($produk->id, min($data['jumlah'], max(1, $produk->stok_kg)));

        return redirect()->route('pembeli.keranjang.index')->with('success', 'Jumlah diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        Keranjang::hapus($produk->id);

        return redirect()->route('pembeli.keranjang.index')->with('success', 'Item dihapus dari keranjang.');
    }
}
