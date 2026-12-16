<?php

namespace App\Http\Controllers\Peternak;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    private function aturan(): array
    {
        return [
            'nama'          => ['required', 'string', 'max:100'],
            'kategori_id'   => ['required', 'exists:kategoris,id'],
            'harga_per_kg'  => ['required', 'integer', 'min:1000', 'max:10000000'],
            'stok_kg'       => ['required', 'integer', 'min:0', 'max:100000'],
            'deskripsi'     => ['nullable', 'string', 'max:1000'],
            'tanggal_panen' => ['nullable', 'date'],
            'foto'          => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'], // maks 5 MB
        ];
    }

    // Peternak hanya boleh mengubah/menghapus produk miliknya sendiri
    private function pastikanMilikSendiri(Produk $produk): void
    {
        abort_if($produk->peternak_id !== auth()->id(), 403);
    }

    public function index()
    {
        $produks = Produk::with('kategori')
            ->where('peternak_id', auth()->id())
            ->latest()
            ->get();

        return view('peternak.produk.index', compact('produks'));
    }

    public function create()
    {
        return view('peternak.produk.create', ['kategoris' => Kategori::orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('produk', 'public');
        }
        $data['peternak_id'] = auth()->id();
        $data['status'] = 'aktif';

        Produk::create($data);

        return redirect()->route('peternak.produk.index')->with('success', 'Produk berhasil disimpan.');
    }

    public function edit(Produk $produk)
    {
        $this->pastikanMilikSendiri($produk);

        return view('peternak.produk.edit', [
            'produk' => $produk,
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Produk $produk)
    {
        $this->pastikanMilikSendiri($produk);
        $data = $request->validate($this->aturan());

        if ($request->hasFile('foto')) {
            if ($produk->foto) {
                Storage::disk('public')->delete($produk->foto);
            }
            $data['foto'] = $request->file('foto')->store('produk', 'public');
        } else {
            unset($data['foto']); // tidak unggah foto baru: pertahankan yang lama
        }

        $produk->update($data);

        return redirect()->route('peternak.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        $this->pastikanMilikSendiri($produk);

        // Produk yang pernah dipesan tidak boleh dihapus (riwayat pesanan harus utuh)
        if ($produk->items()->exists()) {
            $produk->update(['status' => 'nonaktif']);
            return redirect()->route('peternak.produk.index')
                ->with('success', 'Produk sudah pernah dipesan, jadi dinonaktifkan (tidak dihapus).');
        }

        if ($produk->foto) {
            Storage::disk('public')->delete($produk->foto);
        }
        $produk->delete();

        return redirect()->route('peternak.produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
