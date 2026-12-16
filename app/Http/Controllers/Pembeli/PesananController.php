<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::withCount('items')
            ->where('pembeli_id', auth()->id())
            ->latest()
            ->get();

        return view('pembeli.pesanan.index', compact('pesanans'));
    }

    public function show(Pesanan $pesanan)
    {
        abort_if($pesanan->pembeli_id !== auth()->id(), 403);

        $pesanan->load('items.produk.peternak');

        return view('pembeli.pesanan.show', compact('pesanan'));
    }
}
