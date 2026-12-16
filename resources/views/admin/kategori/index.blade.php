<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kategori ikan</h2>
            <p class="text-sm text-gray-500">Jenis ikan yang tampil di filter katalog dan form produk</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            @if (session('success'))
                <div class="p-3 rounded-xl bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="p-3 rounded-xl bg-red-100 text-red-800 text-sm">{{ $errors->first() }}</div>
            @endif

            {{-- Tambah kategori --}}
            <form method="POST" action="{{ route('admin.kategori.store') }}" class="bg-white rounded-2xl border border-gray-100 p-4 flex gap-2">
                @csrf
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama kategori baru, mis. Patin" maxlength="50" required
                       class="flex-1 rounded-xl border-gray-200 bg-gray-50 focus:border-brand-500 focus:ring-brand-500">
                <button class="px-5 py-2 rounded-xl bg-brand-600 text-white font-semibold text-sm">+ Tambah</button>
            </form>

            {{-- Daftar kategori --}}
            <div class="bg-white rounded-2xl border border-gray-100 divide-y">
                @forelse ($kategoris as $k)
                    <div class="p-3 flex items-center gap-3">
                        <form method="POST" action="{{ route('admin.kategori.update', $k) }}" class="flex-1 flex items-center gap-2">
                            @csrf @method('PATCH')
                            <input type="text" name="nama" value="{{ $k->nama }}" maxlength="50" required
                                   class="flex-1 rounded-lg border-gray-200 py-1.5 text-sm focus:border-brand-500 focus:ring-brand-500">
                            <button class="text-sm font-semibold text-brand-600">Simpan</button>
                        </form>
                        <span class="text-xs text-gray-500 whitespace-nowrap">{{ $k->produks_count }} produk</span>
                        <form method="POST" action="{{ route('admin.kategori.destroy', $k) }}"
                              onsubmit="return confirm('Hapus kategori {{ $k->nama }}?')">
                            @csrf @method('DELETE')
                            <button class="text-sm font-semibold text-red-600">Hapus</button>
                        </form>
                    </div>
                @empty
                    <p class="p-8 text-center text-sm text-gray-500">Belum ada kategori.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
