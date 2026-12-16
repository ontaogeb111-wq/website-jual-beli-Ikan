<x-app-layout>
    <div class="max-w-md sm:max-w-2xl mx-auto px-4 py-4 space-y-4"
         x-data="{ qty: 1, max: {{ $produk->stok_kg }}, harga: {{ $produk->harga_per_kg }} }">

        <div class="flex items-center gap-3">
            <a href="{{ route('pembeli.katalog') }}" class="p-1 text-gray-600" aria-label="Kembali">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg>
            </a>
            <h1 class="font-semibold text-gray-900">Detail produk</h1>
        </div>

        <x-foto-produk :produk="$produk" class="w-full h-60 rounded-2xl" />

        <div class="space-y-3">
            <span class="inline-block text-xs px-2.5 py-1 rounded-full bg-green-100 text-green-700">Segar dari kolam</span>
            <h2 class="text-2xl font-bold text-brand-900">{{ $produk->nama }}</h2>
            <p class="text-2xl font-bold text-brand-600">
                Rp {{ number_format($produk->harga_per_kg, 0, ',', '.') }}
                <span class="text-sm font-normal text-gray-500">/ kg</span>
            </p>

            <div class="grid grid-cols-2 gap-3 bg-white rounded-xl border border-gray-100 p-3 text-sm">
                <div>
                    <p class="text-xs text-gray-500">Stok tersedia</p>
                    <p class="font-semibold">{{ $produk->stok_kg }} kg</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Peternak</p>
                    <p class="font-semibold">{{ $produk->peternak->name }}</p>
                </div>
                @if ($produk->tanggal_panen)
                    <div>
                        <p class="text-xs text-gray-500">Tanggal panen</p>
                        <p class="font-semibold">{{ $produk->tanggal_panen->format('d M Y') }}</p>
                    </div>
                @endif
                @if ($produk->peternak->peternakProfile)
                    <div>
                        <p class="text-xs text-gray-500">Lokasi</p>
                        <p class="font-semibold">{{ $produk->peternak->peternakProfile->lokasi }}</p>
                    </div>
                @endif
            </div>

            <div>
                <p class="font-semibold text-gray-900">Tentang produk</p>
                <p class="text-sm text-gray-600 mt-1">{{ $produk->deskripsi ?: 'Belum ada deskripsi.' }}</p>
            </div>
        </div>

        @if ($produk->stok_kg > 0)
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-700">Jumlah (kg)</span>
                <div class="flex items-center gap-1 border border-gray-200 bg-white rounded-xl px-1 py-1">
                    <button type="button" class="h-8 w-8 text-lg text-brand-600" @click="if (qty > 1) qty--" aria-label="Kurangi">&minus;</button>
                    <span class="w-8 text-center font-semibold" x-text="qty"></span>
                    <button type="button" class="h-8 w-8 text-lg text-brand-600" @click="if (qty < max) qty++" aria-label="Tambah">+</button>
                </div>
            </div>
            <div class="flex justify-between text-lg font-bold">
                <span>Total</span>
                <span class="text-brand-700" x-text="'Rp ' + (qty * harga).toLocaleString('id-ID')"></span>
            </div>

            @if (session('success'))
                <div class="p-3 rounded-xl bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
            @endif
            <x-input-error :messages="$errors->get('jumlah')" />

            <form method="POST" action="{{ route('pembeli.keranjang.store') }}" class="flex gap-3">
                @csrf
                <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                <input type="hidden" name="jumlah" :value="qty">
                <button type="submit" class="flex-1 py-3 rounded-xl bg-brand-100 text-brand-700 font-semibold">+ Keranjang</button>
                <button type="submit" name="aksi" value="beli" class="flex-1 py-3 rounded-xl bg-brand-600 text-white font-semibold">Beli</button>
            </form>
        @else
            <p class="text-red-600 font-medium">Stok habis.</p>
        @endif
    </div>
</x-app-layout>
