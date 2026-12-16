<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Produk &amp; katalog</h2>
            <p class="text-sm text-gray-500">Pantau dan moderasi seluruh produk ikan yang terdaftar</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="p-4 rounded-md bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
            @endif

            <form method="GET" class="flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari produk atau peternak..."
                       class="flex-1 min-w-[200px] border-gray-300 rounded-md shadow-sm">
                <select name="status" class="border-gray-300 rounded-md shadow-sm">
                    <option value="">Semua status</option>
                    @foreach (['aktif' => 'Aktif', 'perlu_review' => 'Perlu review', 'nonaktif' => 'Nonaktif'] as $v => $l)
                        <option value="{{ $v }}" @selected($status === $v)>{{ $l }}</option>
                    @endforeach
                </select>
                <button class="px-4 py-2 bg-brand-600 text-white rounded-md text-sm">Cari</button>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600 text-left">
                        <tr>
                            <th class="px-4 py-3">Produk</th><th class="px-4 py-3">Peternak</th><th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Harga</th><th class="px-4 py-3">Stok</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($produks as $p)
                            <tr>
                                <td class="px-4 py-3">{{ $p->nama }}</td>
                                <td class="px-4 py-3">{{ $p->peternak->name }}</td>
                                <td class="px-4 py-3">{{ $p->kategori->nama }}</td>
                                <td class="px-4 py-3">Rp {{ number_format($p->harga_per_kg, 0, ',', '.') }}/kg</td>
                                <td class="px-4 py-3">{{ $p->stok_kg }} kg</td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('admin.produk.status', $p) }}">
                                        @csrf @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="text-sm border-gray-300 rounded-md py-1">
                                            @foreach (['aktif' => 'Aktif', 'perlu_review' => 'Perlu review', 'nonaktif' => 'Nonaktif'] as $v => $l)
                                                <option value="{{ $v }}" @selected($p->status === $v)>{{ $l }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('admin.produk.destroy', $p) }}"
                                          onsubmit="return confirm('Hapus produk {{ $p->nama }}?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">Tidak ada produk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
