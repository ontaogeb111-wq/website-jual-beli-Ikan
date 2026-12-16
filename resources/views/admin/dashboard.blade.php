@php
    $maks = max(1, collect($grafik)->max('nilai'));
    $omzetJt = $omzet >= 1000000;
    $omzetTarget = $omzetJt ? round($omzet / 1000000, 1) : $omzet;
    $omzetTampil = 'Rp '.($omzetJt ? number_format($omzet / 1000000, 1, ',', '.').' jt' : number_format($omzet, 0, ',', '.'));
    $sufiks = $omzetJt ? ' jt' : '';
    // Angka menghitung naik dari 0 selama 1 detik
    $hitungNaik = 'const s = performance.now(); const f = (now) => { const p = Math.min((now - s) / 1000, 1); n = t * (1 - Math.pow(1 - p, 3)); if (p < 1) requestAnimationFrame(f); }; requestAnimationFrame(f)';

    $kartu = [
        ['Total stok ikan', (int) $totalStok, ' kg',
         '<path d="M3 7l9-4 9 4v10l-9 4-9-4z"/><path d="M3 7l9 4 9-4M12 11v10"/>'],
        ['Total pesanan', (int) $totalPesanan, '',
         '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/>'],
        ['Peternak', (int) $jumlahPeternak, '',
         '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>'],
        ['Pembeli', (int) $jumlahPembeli, '',
         '<circle cx="9" cy="8" r="3.5"/><path d="M2 20c0-3.5 3-5.5 7-5.5s7 2 7 5.5"/><path d="M17 5a3.5 3.5 0 010 7M19 15c2 .7 3 2.2 3 5"/>'],
    ];
@endphp
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Admin</h2>
            <p class="text-sm text-gray-500">Ringkasan seluruh aktivitas sistem perikanan</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            {{-- Kartu statistik --}}
            <div class="anim-stagger stagger-pop grid grid-cols-2 lg:grid-cols-5 gap-4">
                @foreach ($kartu as [$label, $nilai, $satuan, $ikon])
                    <div class="kartu-metrik relative overflow-hidden bg-white shadow-sm rounded-xl p-4">
                        <svg class="ikon-ambang absolute right-3 top-3 h-5 w-5 text-brand-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $ikon !!}</svg>
                        <p class="text-xs text-gray-500">{{ $label }}</p>
                        <p class="text-xl font-bold text-gray-900 mt-1"
                           x-data="{ n: 0, t: {{ $nilai }} }" x-init="{{ $hitungNaik }}"
                           x-text="Math.round(n).toLocaleString('id-ID') + '{{ $satuan }}'">{{ number_format($nilai, 0, ',', '.') }}{{ $satuan }}</p>
                    </div>
                @endforeach

                <div class="kartu-metrik kartu-omzet relative overflow-hidden bg-brand-600 rounded-xl p-4 text-white">
                    <svg class="ikon-ambang absolute right-3 top-3 h-5 w-5 text-white/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17l6-6 4 4 7-8"/><path d="M14 7h6v6"/></svg>
                    <p class="text-xs text-brand-100">Total omzet</p>
                    <p class="text-xl font-bold mt-1"
                       x-data="{ n: 0, t: {{ $omzetTarget }} }" x-init="{{ $hitungNaik }}"
                       x-text="'Rp ' + (@json($omzetJt) ? n : Math.round(n)).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + '{{ $sufiks }}'">{{ $omzetTampil }}</p>
                </div>
            </div>
            <p class="text-xs text-gray-500 -mt-3">Omzet dihitung dari pesanan berstatus Selesai.</p>

            {{-- Grafik --}}
            <div class="kartu-grafik bg-white shadow-sm rounded-xl p-5">
                <div class="flex justify-between mb-4">
                    <p class="font-semibold text-gray-900">Nilai pesanan 7 hari terakhir</p>
                    <p class="text-sm text-gray-500">Rp ribu</p>
                </div>
                <div class="flex items-end justify-between gap-2" style="height: 160px;">
                    @foreach ($grafik as $g)
                        <div class="flex-1 flex flex-col items-center justify-end h-full">
                            <span class="text-xs text-gray-500 mb-1">{{ $g['nilai'] ? round($g['nilai'] / 1000) : '' }}</span>
                            <div class="bar-grow w-full rounded-t-md bg-brand-500"
                                 style="height: {{ $g['nilai'] > 0 ? max(4, round($g['nilai'] / $maks * 100)) : 2 }}%; {{ $g['nilai'] > 0 ? '' : 'background:#e5e7eb;' }}"></div>
                        </div>
                    @endforeach
                </div>
                <div class="flex justify-between gap-2 mt-2">
                    @foreach ($grafik as $g)
                        <span class="flex-1 text-center text-xs text-gray-500">{{ $g['label'] }}</span>
                    @endforeach
                </div>
            </div>

            {{-- Transaksi terbaru --}}
            <div class="bg-white shadow-sm rounded-xl overflow-x-auto">
                <p class="font-semibold text-gray-900 p-5 pb-2">Transaksi terbaru</p>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600 text-left">
                        <tr><th class="px-5 py-2">Kode</th><th class="px-5 py-2">Pembeli</th><th class="px-5 py-2">Produk</th><th class="px-5 py-2">Total</th><th class="px-5 py-2">Status</th></tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($terbaru as $p)
                            <tr>
                                <td class="px-5 py-3 font-medium">#{{ $p->kode }}</td>
                                <td class="px-5 py-3">{{ $p->pembeli->name }}</td>
                                <td class="px-5 py-3">{{ $p->items_count }} item</td>
                                <td class="px-5 py-3 font-semibold text-brand-700">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                                <td class="px-5 py-3"><x-status-badge :status="$p->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-gray-500">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>