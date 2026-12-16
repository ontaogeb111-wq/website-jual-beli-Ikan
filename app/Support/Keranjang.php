<?php

namespace App\Support;

use App\Models\Produk;

/**
 * Keranjang belanja yang disimpan di session: [produk_id => jumlah_kg].
 */
class Keranjang
{
    private const KEY = 'keranjang';

    public static function raw(): array
    {
        return session(self::KEY, []);
    }

    public static function set(int $produkId, int $jumlah): void
    {
        $k = self::raw();
        $k[$produkId] = $jumlah;
        session([self::KEY => $k]);
    }

    public static function hapus(int $produkId): void
    {
        $k = self::raw();
        unset($k[$produkId]);
        session([self::KEY => $k]);
    }

    public static function kosongkan(): void
    {
        session()->forget(self::KEY);
    }

    /**
     * Daftar item siap tampil. Produk yang sudah tidak aktif/habis otomatis dibuang,
     * dan jumlah dibatasi sesuai stok terbaru.
     * @return array<int, array{produk: Produk, jumlah: int, subtotal: int}>
     */
    public static function items(): array
    {
        $raw = self::raw();
        if (! $raw) {
            return [];
        }

        $produks = Produk::with('peternak')
            ->whereIn('id', array_keys($raw))
            ->where('status', 'aktif')
            ->where('stok_kg', '>', 0)
            ->get()
            ->keyBy('id');

        $items = [];
        $bersih = [];
        foreach ($raw as $id => $jumlah) {
            $p = $produks->get($id);
            if (! $p) {
                continue;
            }
            $jumlah = max(1, min((int) $jumlah, $p->stok_kg));
            $bersih[$id] = $jumlah;
            $items[] = ['produk' => $p, 'jumlah' => $jumlah, 'subtotal' => $jumlah * $p->harga_per_kg];
        }
        session([self::KEY => $bersih]);

        return $items;
    }

    public static function subtotal(array $items): int
    {
        return array_sum(array_column($items, 'subtotal'));
    }
}
