<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->query('periode') === 'bulanan' ? 'bulanan' : 'harian';

        if ($periode === 'harian') {
            $mulai = now()->subDays(6)->startOfDay();
            $fmtSql = '%Y-%m-%d';
        } else {
            $mulai = now()->startOfMonth()->subMonths(5);
            $fmtSql = '%Y-%m';
        }

        $transaksi = DB::table('pesanans')
            ->where('created_at', '>=', $mulai)
            ->selectRaw("DATE_FORMAT(created_at, '{$fmtSql}') as p, COUNT(*) as transaksi, SUM(total) as nilai")
            ->groupBy('p')
            ->get()
            ->keyBy('p');

        $volume = DB::table('pesanan_items')
            ->join('pesanans', 'pesanans.id', '=', 'pesanan_items.pesanan_id')
            ->where('pesanans.created_at', '>=', $mulai)
            ->selectRaw("DATE_FORMAT(pesanans.created_at, '{$fmtSql}') as p, SUM(pesanan_items.jumlah_kg) as kg")
            ->groupBy('p')
            ->pluck('kg', 'p');

        $baris = [];
        if ($periode === 'harian') {
            for ($i = 6; $i >= 0; $i--) {
                $d = now()->subDays($i);
                $baris[] = $this->baris($d->copy()->locale('id')->translatedFormat('D, d M'), $d->format('Y-m-d'), $transaksi, $volume);
            }
        } else {
            for ($i = 5; $i >= 0; $i--) {
                $d = now()->startOfMonth()->subMonths($i);
                $baris[] = $this->baris($d->copy()->locale('id')->translatedFormat('M Y'), $d->format('Y-m'), $transaksi, $volume);
            }
        }

        $ringkasan = [
            'transaksi' => array_sum(array_column($baris, 'transaksi')),
            'kg'        => array_sum(array_column($baris, 'kg')),
            'nilai'     => array_sum(array_column($baris, 'nilai')),
        ];

        return view('admin.laporan.index', compact('periode', 'baris', 'ringkasan'));
    }

    private function baris(string $label, string $kunci, $transaksi, $volume): array
    {
        return [
            'label'     => $label,
            'transaksi' => (int) ($transaksi[$kunci]->transaksi ?? 0),
            'kg'        => (int) ($volume[$kunci] ?? 0),
            'nilai'     => (int) ($transaksi[$kunci]->nilai ?? 0),
        ];
    }
}
