<x-app-layout>
    <div class="max-w-md sm:max-w-2xl mx-auto px-4 py-5 space-y-4">
        <h1 class="text-2xl font-bold text-brand-900">Keranjang</h1>

        @if (session('success'))
            <div class="p-3 rounded-xl bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
        @endif
        @if ($errors->has('stok'))
            <div class="p-3 rounded-xl bg-red-100 text-red-800 text-sm">{{ $errors->first('stok') }}</div>
        @endif

        @forelse ($items as $i)
            @php $p = $i['produk']; @endphp
            <div class="bg-white rounded-2xl border border-gray-100 p-3 flex gap-3">
                <x-foto-produk :produk="$p" class="h-20 w-20 rounded-xl flex-none" />
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-gray-900 truncate">{{ $p->nama }}</p>
                    <p class="text-xs text-gray-500">{{ $p->peternak->name }} · Rp {{ number_format($p->harga_per_kg, 0, ',', '.') }}/kg · stok {{ $p->stok_kg }} kg</p>
                    <p class="font-bold text-brand-700 mt-0.5">Rp {{ number_format($i['subtotal'], 0, ',', '.') }}</p>

                    <div class="flex items-center gap-3 mt-2">
                        <form method="POST" action="{{ route('pembeli.keranjang.update', $p) }}" class="flex items-center gap-2">
                            @csrf @method('PATCH')
                            <input type="number" name="jumlah" value="{{ $i['jumlah'] }}" min="1" max="{{ $p->stok_kg }}"
                                   class="w-16 rounded-lg border-gray-200 text-sm py-1 focus:border-brand-500 focus:ring-brand-500">
                            <span class="text-xs text-gray-500">kg</span>
                            <button class="text-sm font-semibold text-brand-600">Ubah</button>
                        </form>
                        <form method="POST" action="{{ route('pembeli.keranjang.destroy', $p) }}"
                              onsubmit="return confirm('Hapus {{ $p->nama }} dari keranjang?')">
                            @csrf @method('DELETE')
                            <button class="text-sm font-semibold text-red-600">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center text-sm text-gray-500">
                Keranjang masih kosong.
                <a href="{{ route('pembeli.katalog') }}" class="block mt-2 font-semibold text-brand-600">Lihat katalog</a>
            </div>
        @endforelse

        @if ($items)
            <div class="bg-white rounded-2xl border border-gray-100 p-4 space-y-3">
                <div class="flex justify-between items-baseline">
                    <span class="text-sm text-gray-500">Subtotal (belum termasuk ongkir)</span>
                    <span class="text-xl font-bold text-brand-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('pembeli.checkout.show') }}" class="block text-center py-3 rounded-xl bg-brand-600 text-white font-semibold">Checkout</a>
            </div>
        @endif
    </div>
</x-app-layout>
