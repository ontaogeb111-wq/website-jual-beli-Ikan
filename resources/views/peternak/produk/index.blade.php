<x-app-layout>
    <div class="max-w-md sm:max-w-3xl mx-auto px-4 py-5 space-y-4">

        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-brand-900">Produk &amp; stok</h1>
            <a href="{{ route('peternak.produk.create') }}" class="px-4 py-2 rounded-xl bg-brand-600 text-white text-sm font-semibold">+ Tambah</a>
        </div>

        @if (session('success'))
            <div class="p-3 rounded-xl bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
        @endif

        <div class="space-y-3">
            @forelse ($produks as $p)
                <div class="bg-white rounded-2xl border border-gray-100 p-3 flex gap-3">
                    <x-foto-produk :produk="$p" class="h-20 w-20 rounded-xl flex-none" />
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-start gap-2">
                            <p class="font-semibold text-gray-900 truncate">{{ $p->nama }}</p>
                            <span class="text-[11px] px-2 py-0.5 rounded-full whitespace-nowrap
                                {{ $p->status === 'aktif' ? 'bg-green-100 text-green-700' : ($p->status === 'perlu_review' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-200 text-gray-600') }}">
                                {{ ucfirst(str_replace('_', ' ', $p->status)) }}
                            </span>
                        </div>
                        <p class="text-sm font-bold text-brand-700">Rp {{ number_format($p->harga_per_kg, 0, ',', '.') }} <span class="text-xs font-normal text-gray-500">/kg</span></p>
                        <p class="text-xs text-gray-500">Stok {{ $p->stok_kg }} kg · {{ $p->kategori->nama }}
                            @if ($p->tanggal_panen) · Panen {{ $p->tanggal_panen->format('d M') }} @endif</p>
                        <div class="flex gap-4 mt-2 text-sm">
                            <a href="{{ route('peternak.produk.edit', $p) }}" class="font-semibold text-brand-600">Ubah</a>
                            <form method="POST" action="{{ route('peternak.produk.destroy', $p) }}"
                                  onsubmit="return confirm('Hapus produk {{ $p->nama }}?')">
                                @csrf @method('DELETE')
                                <button class="font-semibold text-red-600">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center text-sm text-gray-500">
                    Belum ada produk. Klik "+ Tambah" untuk mulai berjualan.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
