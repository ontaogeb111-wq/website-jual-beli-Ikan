@php
    $maks = max(1, collect($grafik)->max('kg'));
    $omzetJt = $omzet >= 1000000;
    $omzetTarget = $omzetJt ? round($omzet / 1000000, 1) : $omzet;
    $omzetTampil = $omzetJt ? number_format($omzet / 1000000, 1, ',', '.').' jt' : number_format($omzet, 0, ',', '.');
    $sufiks = $omzetJt ? ' jt' : '';
    // Animasi angka menghitung naik dari 0 selama 1 detik
    $hitungNaik = 'const s = performance.now(); const f = (now) => { const p = Math.min((now - s) / 1000, 1); n = t * (1 - Math.pow(1 - p, 3)); if (p < 1) requestAnimationFrame(f); }; requestAnimationFrame(f)';
@endphp
<x-app-layout>
    <div class="max-w-md sm:max-w-3xl mx-auto px-4 py-5 space-y-4">

        <div>
            <p class="text-xs text-gray-500">Selamat datang, {{ auth()->user()->name }}</p>
            <h1 class="text-2xl font-bold text-brand-900">Dashboard</h1>
        </div>

        {{-- Kartu metrik --}}
        <div class="anim-stagger stagger-pop grid grid-cols-3 gap-3">
            <div class="kartu-metrik relative overflow-hidden bg-white rounded-2xl border border-gray-100 p-3">
                <svg class="ikon-ambang absolute right-2 top-2 h-5 w-5 text-brand-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7l9-4 9 4v10l-9 4-9-4z"/><path d="M3 7l9 4 9-4M12 11v10"/></svg>
                <p class="text-xs text-gray-500">Stok</p>
                <p class="text-2xl font-bold text-brand-900 mt-1"
                   x-data="{ n: 0, t: {{ (int) $totalStok }} }" x-init="{{ $hitungNaik }}"
                   x-text="Math.round(n).toLocaleString('id-ID')">{{ number_format($totalStok, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-400">kg</p>
            </div>

            <div class="kartu-metrik relative overflow-hidden bg-white rounded-2xl border border-gray-100 p-3">
                <svg class="ikon-ambang absolute right-2 top-2 h-5 w-5 text-brand-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/></svg>
                <p class="text-xs text-gray-500">Pesanan</p>
                <p class="text-2xl font-bold text-brand-900 mt-1"
                   x-data="{ n: 0, t: {{ (int) $totalPesanan }} }" x-init="{{ $hitungNaik }}"
                   x-text="Math.round(n).toLocaleString('id-ID')">{{ $totalPesanan }}</p>
                <p class="text-xs text-gray-400">{{ $perluDiproses }} menunggu</p>
            </div>

            <div class="kartu-metrik kartu-omzet relative overflow-hidden bg-brand-600 rounded-2xl p-3 text-white">
                <svg class="ikon-ambang absolute right-2 top-2 h-5 w-5 text-white/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17l6-6 4 4 7-8"/><path d="M14 7h6v6"/></svg>
                <p class="text-xs text-brand-100">Omzet</p>
                <p class="text-2xl font-bold mt-1"
                   x-data="{ n: 0, t: {{ $omzetTarget }} }" x-init="{{ $hitungNaik }}"
                   x-text="(@json($omzetJt) ? n : Math.round(n)).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + '{{ $sufiks }}'">{{ $omzetTampil }}</p>
                <p class="text-xs text-brand-100">rupiah</p>
            </div>
        </div>

        {{-- Grafik --}}
        <div class="kartu-grafik bg-white rounded-2xl border border-gray-100 p-4">
            <div class="flex justify-between mb-3">
                <p class="font-semibold text-gray-900">Penjualan</p>
                <p class="text-xs text-gray-500">7 hari terakhir (kg)</p>
            </div>
            <div class="flex items-end justify-between gap-2" style="height: 140px;">
                @foreach ($grafik as $g)
                    <div class="flex-1 flex flex-col items-center justify-end h-full">
                        <span class="text-[10px] text-gray-500 mb-1">{{ $g['kg'] ?: '' }}</span>
                        <div class="bar-grow w-full rounded-t-lg bg-brand-500"
                             style="height: {{ $g['kg'] > 0 ? max(4, round($g['kg'] / $maks * 100)) : 2 }}%; {{ $g['kg'] > 0 ? '' : 'background:#e5e7eb;' }}"></div>
                    </div>
                @endforeach
            </div>
            <div class="flex justify-between gap-2 mt-2">
                @foreach ($grafik as $g)
                    <span class="flex-1 text-center text-[10px] text-gray-500">{{ $g['label'] }}</span>
                @endforeach
            </div>
        </div>

        {{-- Pesanan terbaru --}}
        <div>
            <div class="flex justify-between items-baseline mb-2">
                <h2 class="font-semibold text-gray-900">Pesanan terbaru</h2>
                <a href="{{ route('peternak.pesanan.index') }}" class="group text-xs font-semibold text-brand-600">
                    Lihat semua <span class="inline-block transition-transform group-hover:translate-x-1">&rarr;</span>
                </a>
            </div>
            <div class="anim-stagger stagger-kiri space-y-2">
                @forelse ($terbaru as $p)
                    @php $it = $p->items->first(); @endphp
                    <div class="item-pesanan bg-white rounded-2xl border border-gray-100 p-3 flex items-center gap-3">
                        @if ($it)
                            <div class="h-12 w-12 rounded-xl overflow-hidden flex-none">
                                <x-foto-produk :produk="$it->produk" class="zoom-img h-12 w-12" />
                            </div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-900 truncate">
                                {{ $it?->produk->nama }} · {{ $it?->jumlah_kg }} kg
                                @if ($p->items->count() > 1) <span class="text-gray-400 font-normal">+{{ $p->items->count() - 1 }}</span> @endif
                            </p>
                            <p class="text-xs text-gray-500">Rp {{ number_format($p->items->sum(fn ($i) => $i->jumlah_kg * $i->harga_satuan), 0, ',', '.') }} · {{ $p->pembeli->name }}</p>
                        </div>
                        <x-status-badge :status="$p->status" />
                    </div>
                @empty
                    <p class="text-sm text-gray-500 text-center py-6 bg-white rounded-2xl border border-gray-100">Belum ada pesanan masuk.</p>
                @endforelse
            </div>
        </div>

        <a href="{{ route('peternak.produk.create') }}"
           class="block text-center py-3 rounded-xl bg-brand-50 text-brand-700 font-semibold">+ Tambah produk</a>
    </div>
</x-app-layout>