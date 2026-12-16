@php
    $metode = ['transfer_bank' => 'Transfer bank', 'cod' => 'COD', 'e_wallet' => 'E-wallet'];
    $tahap = ['menunggu', 'diproses', 'dikirim', 'selesai'];
    $posisi = array_search($pesanan->status, $tahap, true);
@endphp
<x-app-layout>
    <div class="max-w-md sm:max-w-2xl mx-auto px-4 py-4 space-y-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('pembeli.pesanan.index') }}" class="p-1 text-gray-600" aria-label="Kembali">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg>
            </a>
            <h1 class="font-semibold text-gray-900">Pesanan #{{ $pesanan->kode }}</h1>
        </div>

        @if (session('success'))
            <div class="p-3 rounded-xl bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
        @endif

        {{-- Tahap status --}}
        <div class="bg-white rounded-2xl border border-gray-100 p-4">
            <div class="flex items-center">
                @foreach ($tahap as $k => $t)
                    <div class="flex flex-col items-center w-16">
                        <div class="h-7 w-7 rounded-full flex items-center justify-center text-xs font-bold {{ $k <= $posisi ? 'bg-brand-600 text-white' : 'bg-gray-200 text-gray-500' }}">
                            {{ $k < $posisi || $pesanan->status === 'selesai' ? '✓' : $k + 1 }}
                        </div>
                        <span class="mt-1 text-[11px] {{ $k <= $posisi ? 'text-brand-700 font-semibold' : 'text-gray-400' }}">{{ ucfirst($t) }}</span>
                    </div>
                    @if (! $loop->last)
                        <div class="flex-1 h-0.5 -mt-4 {{ $k < $posisi ? 'bg-brand-600' : 'bg-gray-200' }}"></div>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-4 space-y-1 text-sm">
            <p class="text-gray-500">Dipesan {{ $pesanan->created_at->format('d M Y, H:i') }}</p>
            <p><span class="text-gray-500">Alamat kirim:</span> {{ $pesanan->alamat_kirim }}</p>
            <p><span class="text-gray-500">Metode bayar:</span> {{ $metode[$pesanan->metode_bayar] ?? $pesanan->metode_bayar }}</p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-4 space-y-3">
            @foreach ($pesanan->items as $it)
                <div class="flex items-center gap-3">
                    <x-foto-produk :produk="$it->produk" class="h-12 w-12 rounded-xl flex-none" />
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $it->produk->nama }}</p>
                        <p class="text-xs text-gray-500">{{ $it->jumlah_kg }} kg × Rp {{ number_format($it->harga_satuan, 0, ',', '.') }} · {{ $it->produk->peternak->name }}</p>
                    </div>
                    <span class="text-sm font-bold text-brand-700">Rp {{ number_format($it->jumlah_kg * $it->harga_satuan, 0, ',', '.') }}</span>
                </div>
            @endforeach
            <div class="flex justify-between text-sm text-gray-500 border-t pt-3">
                <span>Ongkir</span><span>Rp {{ number_format($pesanan->ongkir, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-lg font-bold text-brand-900">
                <span>Total</span><span>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</x-app-layout>
