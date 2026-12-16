@php
    $label = ['menunggu' => 'Proses pesanan', 'diproses' => 'Kirim pesanan', 'dikirim' => 'Tandai selesai'];
    $metode = ['transfer_bank' => 'Transfer bank', 'cod' => 'COD', 'e_wallet' => 'E-wallet'];
    $aktif = 'bg-brand-600 text-white';
    $pasif = 'bg-white text-gray-600 border border-gray-200';
@endphp
<x-app-layout>
    <div class="max-w-md sm:max-w-3xl mx-auto px-4 py-5 space-y-4">
        <h1 class="text-2xl font-bold text-brand-900">Pesanan masuk</h1>

        @if (session('success'))
            <div class="p-3 rounded-xl bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
        @endif
        @if ($errors->has('status'))
            <div class="p-3 rounded-xl bg-red-100 text-red-800 text-sm">{{ $errors->first('status') }}</div>
        @endif

        <div class="flex gap-2 overflow-x-auto pb-1">
            <a href="{{ route('peternak.pesanan.index') }}" class="px-4 py-1.5 rounded-full text-sm whitespace-nowrap {{ $status ? $pasif : $aktif }}">Semua</a>
            @foreach (['menunggu', 'diproses', 'dikirim', 'selesai'] as $s)
                <a href="{{ route('peternak.pesanan.index', ['status' => $s]) }}"
                   class="px-4 py-1.5 rounded-full text-sm whitespace-nowrap {{ $status === $s ? $aktif : $pasif }}">{{ ucfirst($s) }}</a>
            @endforeach
        </div>

        @forelse ($pesanans as $p)
            <div class="bg-white rounded-2xl border border-gray-100 p-4 space-y-3">
                <div class="flex justify-between items-center">
                    <span class="font-semibold text-gray-900">#{{ $p->kode }}</span>
                    <x-status-badge :status="$p->status" />
                </div>
                <p class="text-sm text-gray-600">
                    <span class="font-medium">{{ $p->pembeli->name }}</span> · {{ $metode[$p->metode_bayar] ?? $p->metode_bayar }}
                </p>
                <p class="text-xs text-gray-500">{{ $p->alamat_kirim }}</p>

                <div class="border-t pt-3 space-y-2">
                    @foreach ($p->items as $it)
                        <div class="flex items-center gap-3">
                            <x-foto-produk :produk="$it->produk" class="h-10 w-10 rounded-lg flex-none" />
                            <span class="flex-1 text-sm text-gray-800">{{ $it->produk->nama }} · {{ $it->jumlah_kg }} kg</span>
                            <span class="text-sm font-semibold text-brand-700">Rp {{ number_format($it->jumlah_kg * $it->harga_satuan, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                    <div class="flex justify-between text-sm font-bold text-brand-900">
                        <span>Total produk Anda</span>
                        <span>Rp {{ number_format($p->items->sum(fn ($i) => $i->jumlah_kg * $i->harga_satuan), 0, ',', '.') }}</span>
                    </div>
                </div>

                @if (isset($lanjut[$p->status]))
                    <form method="POST" action="{{ route('peternak.pesanan.status', $p) }}"
                          onsubmit="return confirm('{{ $label[$p->status] }} untuk pesanan {{ $p->kode }}?')">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="{{ $lanjut[$p->status] }}">
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-brand-600 text-white text-sm font-semibold">{{ $label[$p->status] }}</button>
                    </form>
                @else
                    <p class="text-sm text-green-700 font-medium">Pesanan selesai.</p>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center text-sm text-gray-500">Belum ada pesanan masuk.</div>
        @endforelse
    </div>
</x-app-layout>
