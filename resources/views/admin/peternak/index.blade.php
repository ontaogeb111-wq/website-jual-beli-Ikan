<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen peternak</h2>
                <p class="text-sm text-gray-500">{{ $peternaks->count() }} peternak terdaftar</p>
            </div>
            <a href="{{ route('admin.peternak.create') }}" class="px-4 py-2 bg-brand-600 text-white rounded-md text-sm">+ Tambah peternak</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="p-4 rounded-md bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600 text-left">
                        <tr>
                            <th class="px-4 py-3">Nama</th><th class="px-4 py-3">Kolam / lokasi</th><th class="px-4 py-3">Komoditas</th>
                            <th class="px-4 py-3">No. HP</th><th class="px-4 py-3">Produk</th><th class="px-4 py-3">Akun</th><th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($peternaks as $p)
                            <tr>
                                <td class="px-4 py-3">{{ $p->name }}<div class="text-xs text-gray-400">{{ $p->email }}</div></td>
                                <td class="px-4 py-3">{{ $p->peternakProfile?->nama_kolam }}<div class="text-xs text-gray-400">{{ $p->peternakProfile?->lokasi }}</div></td>
                                <td class="px-4 py-3">{{ $p->peternakProfile?->komoditas ?: '-' }}</td>
                                <td class="px-4 py-3">{{ $p->no_hp ?: '-' }}</td>
                                <td class="px-4 py-3">{{ $p->produks_count }}</td>
                                <td class="px-4 py-3">
                                    <span class="text-xs px-2 py-1 rounded-full {{ $p->aktif ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' }}">
                                        {{ $p->aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-3 items-center">
                                        <a href="{{ route('admin.peternak.edit', $p) }}" class="text-blue-700">Ubah</a>
                                        <form method="POST" action="{{ route('admin.peternak.aktif', $p) }}"
                                              onsubmit="return confirm('{{ $p->aktif ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ $p->name }}?')">
                                            @csrf @method('PATCH')
                                            <button class="text-gray-700">{{ $p->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.peternak.destroy', $p) }}"
                                              onsubmit="return confirm('Hapus peternak {{ $p->name }}?')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-600">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">Belum ada peternak.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
