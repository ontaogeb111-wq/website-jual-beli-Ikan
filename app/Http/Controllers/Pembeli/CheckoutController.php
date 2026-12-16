<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\PesananItem;
use App\Models\Produk;
use App\Support\Keranjang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    private const ONGKIR = 10000; // tetap, cukup untuk tugas kuliah

    public function show()
    {
        $items = Keranjang::items();
        if (! $items) {
            return redirect()->route('pembeli.keranjang.index')->withErrors(['stok' => 'Keranjang masih kosong.']);
        }

        $subtotal = Keranjang::subtotal($items);

        return view('pembeli.checkout', [
            'items'    => $items,
            'subtotal' => $subtotal,
            'ongkir'   => self::ONGKIR,
            'total'    => $subtotal + self::ONGKIR,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'alamat_kirim' => ['required', 'string', 'max:500'],
            'metode_bayar' => ['required', 'in:transfer_bank,cod,e_wallet'],
        ]);

        $items = Keranjang::items();
        if (! $items) {
            return redirect()->route('pembeli.keranjang.index')->withErrors(['stok' => 'Keranjang masih kosong.']);
        }

        // Semua langkah di bawah berhasil bersama-sama, atau dibatalkan semuanya.
        $pesanan = DB::transaction(function () use ($items, $data) {
            $ids = array_map(fn ($i) => $i['produk']->id, $items);

            // Kunci baris produk agar pembeli lain menunggu sampai transaksi ini selesai
            $produks = Produk::whereIn('id', $ids)->lockForUpdate()->get()->keyBy('id');

            $subtotal = 0;
            foreach ($items as $i) {
                $p = $produks[$i['produk']->id];
                if ($p->status !== 'aktif' || $p->stok_kg < $i['jumlah']) {
                    throw ValidationException::withMessages([
                        'stok' => "Stok {$p->nama} tidak cukup (tersisa {$p->stok_kg} kg). Ubah jumlahnya di keranjang.",
                    ]);
                }
                $subtotal += $i['jumlah'] * $p->harga_per_kg; // pakai harga terbaru dari database
            }

            $pesanan = Pesanan::create([
                'kode'         => 'TMP-'.Str::random(10),
                'pembeli_id'   => auth()->id(),
                'alamat_kirim' => $data['alamat_kirim'],
                'metode_bayar' => $data['metode_bayar'],
                'ongkir'       => self::ONGKIR,
                'total'        => $subtotal + self::ONGKIR,
                'status'       => 'menunggu',
            ]);
            $pesanan->update(['kode' => 'FSH-'.str_pad($pesanan->id, 4, '0', STR_PAD_LEFT)]);

            foreach ($items as $i) {
                $p = $produks[$i['produk']->id];
                PesananItem::create([
                    'pesanan_id'   => $pesanan->id,
                    'produk_id'    => $p->id,
                    'jumlah_kg'    => $i['jumlah'],
                    'harga_satuan' => $p->harga_per_kg,
                ]);
                $p->decrement('stok_kg', $i['jumlah']);
            }

            return $pesanan;
        });

        Keranjang::kosongkan();

        return redirect()->route('pembeli.pesanan.show', $pesanan)->with('success', 'Pesanan berhasil dibuat.');
    }
}
