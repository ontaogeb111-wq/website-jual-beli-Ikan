<x-app-layout>
    <div class="max-w-md sm:max-w-2xl mx-auto px-4 py-4">
        <div class="flex items-center gap-3 mb-4">
            <a href="{{ route('pembeli.keranjang.index') }}" class="p-1 text-gray-600" aria-label="Kembali">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg>
            </a>
            <h1 class="font-semibold text-gray-900">Checkout</h1>
        </div>

        <form method="POST" action="{{ route('pembeli.checkout.store') }}" class="space-y-4">
            @csrf

            @if ($errors->has('stok'))
                <div class="p-3 rounded-xl bg-red-100 text-red-800 text-sm">{{ $errors->first('stok') }}</div>
            @endif

            {{-- Alamat kirim --}}
            <div class="bg-white rounded-2xl border border-gray-100 p-4">
                <label for="alamat_kirim" class="text-xs text-gray-500">Alamat kirim</label>
                <textarea id="alamat_kirim" name="alamat_kirim" rows="2" required
                    class="mt-1 block w-full rounded-xl border-gray-200 bg-gray-50 focus:border-brand-500 focus:ring-brand-500 text-sm"
                    placeholder="Jl. ... Makassar">{{ old('alamat_kirim', auth()->user()->alamat) }}</textarea>
                <x-input-error :messages="$errors->get('alamat_kirim')" class="mt-2" />
            </div>

            {{-- Pesananmu --}}
            <div>
                <h2 class="font-semibold text-gray-900 mb-2">Pesananmu</h2>
                <div class="space-y-2">
                    @foreach ($items as $i)
                        <div class="bg-white rounded-2xl border border-gray-100 p-3 flex items-center gap-3">
                            <x-foto-produk :produk="$i['produk']" class="h-14 w-14 rounded-xl flex-none" />
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-900">{{ $i['produk']->nama }}</p>
                                <p class="text-xs text-gray-500">{{ $i['jumlah'] }} kg × Rp {{ number_format($i['produk']->harga_per_kg, 0, ',', '.') }}</p>
                                <p class="text-sm font-bold text-brand-700">Rp {{ number_format($i['subtotal'], 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach
                    <div class="flex justify-between text-sm text-gray-500 px-1">
                        <span>Ongkir</span><span>Rp {{ number_format($ongkir, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Metode bayar --}}
            <div>
                <h2 class="font-semibold text-gray-900 mb-2">Metode bayar</h2>
                <div class="space-y-2">
                    @foreach (['transfer_bank' => 'Transfer bank', 'cod' => 'COD', 'e_wallet' => 'E-wallet'] as $val => $label)
                        <label class="relative block cursor-pointer">
                            <input type="radio" name="metode_bayar" value="{{ $val }}" class="peer sr-only" @checked(old('metode_bayar', 'transfer_bank') === $val)>
                            <div class="rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm font-medium text-gray-800 peer-checked:border-brand-600 peer-checked:bg-brand-50">
                                {{ $label }}
                            </div>
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 hidden peer-checked:block text-brand-600 font-bold">&#10003;</span>
                        </label>
                    @endforeach
                    <x-input-error :messages="$errors->get('metode_bayar')" class="mt-1" />
                </div>
            </div>

            <div class="flex justify-between items-center bg-white rounded-2xl border border-gray-100 p-4">
                <span class="text-sm text-gray-600">Total pembayaran</span>
                <span class="text-xl font-bold text-brand-900">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>

            <p class="text-center text-xs text-gray-400">Transaksi aman, ikan terjaga segar.</p>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-brand-600 text-white font-semibold">&#10003; Bayar sekarang</button>
        </form>
    </div>
</x-app-layout>
