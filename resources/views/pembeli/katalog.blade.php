@php
    $jumlahKeranjang = count(\App\Support\Keranjang::raw());
    $chipAktif = 'bg-brand-600 text-white';
    $chipPasif = 'bg-white text-gray-600 border border-gray-200';
@endphp
<x-app-layout>
    <div class="max-w-md sm:max-w-5xl mx-auto px-4 py-5 space-y-4">

        <div class="flex justify-between items-start">
            <div>
                <p class="text-xs text-gray-500">Langsung dari peternak lokal</p>
                <h1 class="text-2xl font-bold text-brand-900">Ikan segar untukmu</h1>
            </div>
            <a href="{{ route('pembeli.keranjang.index') }}" class="relative p-2 text-gray-600" aria-label="Keranjang">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.7 12.4a1 1 0 001 .8h9.6a1 1 0 001-.8L21 8H6"/></svg>
                @if ($jumlahKeranjang)
                    <span class="badge-pop absolute -top-0.5 -right-0.5 h-5 min-w-5 px-1 rounded-full bg-brand-600 text-white text-[11px] flex items-center justify-center">{{ $jumlahKeranjang }}</span>
                @endif
            </a>
        </div>

        {{-- Pencarian --}}
        <form method="GET" action="{{ route('pembeli.katalog') }}">
            @if ($kategoriId) <input type="hidden" name="kategori" value="{{ $kategoriId }}"> @endif
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari ikan..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border-gray-200 bg-white focus:border-brand-500 focus:ring-brand-500">
            </div>
        </form>

        {{-- Filter kategori --}}
        <div class="flex gap-2 overflow-x-auto pb-1">
            <a href="{{ route('pembeli.katalog', array_filter(['q' => $q])) }}"
               class="px-4 py-1.5 rounded-full text-sm whitespace-nowrap {{ $kategoriId ? $chipPasif : $chipAktif }}">Semua</a>
            @foreach ($kategoris as $k)
                <a href="{{ route('pembeli.katalog', array_filter(['q' => $q, 'kategori' => $k->id])) }}"
                   class="px-4 py-1.5 rounded-full text-sm whitespace-nowrap {{ (string) $kategoriId === (string) $k->id ? $chipAktif : $chipPasif }}">{{ $k->nama }}</a>
            @endforeach
        </div>

        <div class="flex justify-between items-baseline">
            <h2 class="font-semibold text-gray-900">Pilihan segar hari ini</h2>
            <span class="text-xs text-gray-500">{{ $produks->count() }} produk</span>
        </div>

        @if ($produks->isEmpty())
            <div class="bg-white rounded-2xl p-10 text-center text-gray-500 text-sm">
                Tidak ada ikan yang cocok. Coba kata kunci atau kategori lain.
            </div>
        @else
            <div class="anim-stagger grid grid-cols-2 sm:grid-cols-4 gap-3">
                @foreach ($produks as $p)
                    <a href="{{ route('pembeli.produk.show', $p) }}"
                       class="card-hover bg-white rounded-2xl shadow-sm overflow-hidden">
                        <x-foto-produk :produk="$p" class="zoom-img w-full h-32" />
                        <div class="p-3">
                            <p class="font-semibold text-gray-900 text-sm leading-snug">{{ $p->nama }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $p->peternak->name }} · Makassar</p>
                            <p class="mt-2 font-bold text-brand-700">
                                Rp {{ number_format($p->harga_per_kg, 0, ',', '.') }}
                                <span class="text-xs font-normal text-gray-500">/kg</span>
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
