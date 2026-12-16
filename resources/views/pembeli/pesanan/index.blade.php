<x-app-layout>
    <div class="max-w-md sm:max-w-2xl mx-auto px-4 py-5 space-y-4">
        <h1 class="text-2xl font-bold text-brand-900">Pesanan saya</h1>

        @forelse ($pesanans as $p)
            <a href="{{ route('pembeli.pesanan.show', $p) }}" class="block bg-white rounded-2xl border border-gray-100 p-4 hover:shadow-md transition">
                <div class="flex justify-between items-center">
                    <span class="font-semibold text-gray-900">#{{ $p->kode }}</span>
                    <x-status-badge :status="$p->status" />
                </div>
                <p class="text-sm text-gray-500 mt-1">{{ $p->items_count }} produk · {{ $p->created_at->format('d M Y, H:i') }}</p>
                <p class="font-bold text-brand-700 mt-1">Rp {{ number_format($p->total, 0, ',', '.') }}</p>
            </a>
        @empty
            <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center text-sm text-gray-500">
                Belum ada pesanan.
                <a href="{{ route('pembeli.katalog') }}" class="block mt-2 font-semibold text-brand-600">Mulai belanja</a>
            </div>
        @endforelse
    </div>
</x-app-layout>
