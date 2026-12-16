<?php

namespace App\Http\Controllers\Peternak;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $id = auth()->id();
        $milikku = fn ($q) => $q->where('peternak_id', $id);

        // Baris item pesanan milik peternak ini (dipakai untuk omzet dan grafik)
        $itemMilikku = fn () => DB::table('pesanan_items')
            ->join('produks', 'produks.id', '=', 'pesanan_items.produk_id')
            ->join('pesanans', 'pesanans.id', '=', 'pesanan_items.pesanan_id')
            ->where('produks.peternak_id', $id);

        $totalStok = (int) Produk::where('peternak_id', $id)->where('status', 'aktif')->sum('stok_kg');

        $totalPesanan = Pesanan::whereHas('items.produk', $milikku)->count();
        $perluDiproses = Pesanan::whereHas('items.produk', $milikku)->where('status', 'menunggu')->count();

        // Omzet dihitung dari pesanan yang sudah selesai
        $omzet = (int) $itemMilikku()
            ->where('pesanans.status', 'selesai')
            ->sum(DB::raw('pesanan_items.jumlah_kg * pesanan_items.harga_satuan'));

        // Grafik: kg terjual per hari selama 7 hari terakhir
        $mulai = now()->subDays(6)->startOfDay();
        $perHari = $itemMilikku()
            ->where('pesanans.created_at', '>=', $mulai)
            ->selectRaw('DATE(pesanans.created_at) as tgl, SUM(pesanan_items.jumlah_kg) as kg')
            ->groupBy('tgl')
            ->pluck('kg', 'tgl');

        $grafik = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i);
            $grafik[] = [
                'label' => $d->copy()->locale('id')->translatedFormat('D'),
                'kg'    => (int) ($perHari[$d->toDateString()] ?? 0),
            ];
        }

        $terbaru = Pesanan::with([
                'pembeli',
                'items' => fn ($q) => $q->whereHas('produk', $milikku)->with('produk'),
            ])
            ->whereHas('items.produk', $milikku)
            ->latest()
            ->take(5)
            ->get();

        return view('peternak.dashboard', compact(
            'totalStok', 'totalPesanan', 'perluDiproses', 'omzet', 'grafik', 'terbaru'
        ));
    }
}
