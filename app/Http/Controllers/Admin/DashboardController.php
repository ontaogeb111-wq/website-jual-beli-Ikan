<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $mulai = now()->subDays(6)->startOfDay();
        $perHari = Pesanan::where('created_at', '>=', $mulai)
            ->selectRaw('DATE(created_at) as tgl, SUM(total) as nilai')
            ->groupBy('tgl')
            ->pluck('nilai', 'tgl');

        $grafik = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i);
            $grafik[] = [
                'label' => $d->copy()->locale('id')->translatedFormat('D'),
                'nilai' => (int) ($perHari[$d->toDateString()] ?? 0),
            ];
        }

        return view('admin.dashboard', [
            'totalStok'      => (int) Produk::where('status', 'aktif')->sum('stok_kg'),
            'totalPesanan'   => Pesanan::count(),
            'omzet'          => (int) Pesanan::where('status', 'selesai')->sum('total'),
            'jumlahPeternak' => User::where('role', 'peternak')->count(),
            'jumlahPembeli'  => User::where('role', 'pembeli')->count(),
            'grafik'         => $grafik,
            'terbaru'        => Pesanan::with('pembeli')->withCount('items')->latest()->take(5)->get(),
        ]);
    }
}
