<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $status = $request->query('status');

        $produks = Produk::with(['peternak', 'kategori'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nama', 'like', "%{$q}%")
                      ->orWhereHas('peternak', fn ($p) => $p->where('name', 'like', "%{$q}%"));
                });
            })
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->get();

        return view('admin.produk.index', compact('produks', 'q', 'status'));
    }

    public function updateStatus(Request $request, Produk $produk)
    {
        $data = $request->validate(['status' => ['required', 'in:aktif,perlu_review,nonaktif']]);
        $produk->update($data);

        return back()->with('success', "Status produk {$produk->nama} diubah.");
    }

    public function destroy(Produk $produk)
    {
        // Produk yang pernah dipesan tidak boleh dihapus agar riwayat pesanan utuh
        if ($produk->items()->exists()) {
            $produk->update(['status' => 'nonaktif']);
            return back()->with('success', 'Produk sudah pernah dipesan, jadi dinonaktifkan (tidak dihapus).');
        }

        if ($produk->foto) {
            Storage::disk('public')->delete($produk->foto);
        }
        $produk->delete();

        return back()->with('success', 'Produk dihapus.');
    }
}
