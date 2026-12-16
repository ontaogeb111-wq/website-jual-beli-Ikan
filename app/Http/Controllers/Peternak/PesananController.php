<?php

namespace App\Http\Controllers\Peternak;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    // Urutan status: hanya boleh maju satu tahap
    private const LANJUT = [
        'menunggu' => 'diproses',
        'diproses' => 'dikirim',
        'dikirim'  => 'selesai',
    ];

    public function index(Request $request)
    {
        $status = $request->query('status');
        $milikku = fn ($p) => $p->where('peternak_id', auth()->id());

        $pesanans = Pesanan::with([
                'pembeli',
                // tampilkan hanya item milik peternak ini
                'items' => fn ($q) => $q->whereHas('produk', $milikku)->with('produk'),
            ])
            ->whereHas('items.produk', $milikku)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        return view('peternak.pesanan.index', [
            'pesanans' => $pesanans,
            'status'   => $status,
            'lanjut'   => self::LANJUT,
        ]);
    }

    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        // Peternak hanya boleh mengubah pesanan yang berisi produknya
        $punya = $pesanan->items()
            ->whereHas('produk', fn ($p) => $p->where('peternak_id', auth()->id()))
            ->exists();
        abort_unless($punya, 403);

        $request->validate(['status' => ['required', 'in:diproses,dikirim,selesai']]);

        $berikut = self::LANJUT[$pesanan->status] ?? null;
        if ($berikut === null || $request->status !== $berikut) {
            return back()->withErrors(['status' => 'Perubahan status tidak valid atau pesanan sudah selesai.']);
        }

        $pesanan->update(['status' => $berikut]);

        return back()->with('success', "Pesanan {$pesanan->kode} sekarang berstatus ".ucfirst($berikut).'.');
    }
}
