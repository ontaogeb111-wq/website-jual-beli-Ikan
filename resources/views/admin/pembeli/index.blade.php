<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Manajemen pembeli</h2>
            <p class="text-sm text-gray-500">Kelola akun pengguna pembeli</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="p-4 rounded-md bg-green-100 text-green-800 text-sm">{{ session('success') }}</div>
            @endif

            <form method="GET" class="flex gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama atau email..." class="flex-1 border-gray-300 rounded-md shadow-sm">
                <button class="px-4 py-2 bg-brand-600 text-white rounded-md text-sm">Cari</button>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600 text-left">
                        <tr>
                            <th class="px-4 py-3">Nama</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">No. HP</th>
                            <th class="px-4 py-3">Pesanan</th><th class="px-4 py-3">Akun</th><th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($pembelis as $u)
                            <tr>
                                <td class="px-4 py-3">{{ $u->name }}</td>
                                <td class="px-4 py-3">{{ $u->email }}</td>
                                <td class="px-4 py-3">{{ $u->no_hp ?: '-' }}</td>
                                <td class="px-4 py-3">{{ $u->pesanans_count }}</td>
                                <td class="px-4 py-3">
                                    <span class="text-xs px-2 py-1 rounded-full {{ $u->aktif ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700' }}">
                                        {{ $u->aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-3 items-center">
                                        <form method="POST" action="{{ route('admin.pembeli.aktif', $u) }}"
                                              onsubmit="return confirm('{{ $u->aktif ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ $u->name }}?')">
                                            @csrf @method('PATCH')
                                            <button class="text-gray-700">{{ $u->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.pembeli.destroy', $u) }}"
                                              onsubmit="return confirm('Hapus akun {{ $u->name }}?')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-600">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Tidak ada pembeli.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
