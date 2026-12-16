@php
    $menu = [
        ['Dashboard',        'admin.dashboard',       'admin.dashboard'],
        ['Produk & Katalog', 'admin.produk.index',    'admin.produk.*'],
        ['Kategori',         'admin.kategori.index',  'admin.kategori.*'],
        ['Peternak',         'admin.peternak.index',  'admin.peternak.*'],
        ['Pembeli',          'admin.pembeli.index',   'admin.pembeli.*'],
        ['Laporan',          'admin.laporan',         'admin.laporan'],
        ['Pengaturan',       'admin.pengaturan.edit', 'admin.pengaturan.*'],
    ];
@endphp

{{-- Sidebar (layar lebar) --}}
<aside class="hidden lg:flex lg:flex-col w-64 shrink-0 bg-white border-r border-gray-100 sticky top-0 h-screen px-4 py-6">
    <div class="px-2 mb-8"><x-application-logo /></div>

    <nav class="flex-1 space-y-1">
        @foreach ($menu as [$label, $route, $pola])
            @php $aktif = request()->routeIs($pola); @endphp
            <a href="{{ route($route) }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ $aktif ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:bg-gray-50' }}">
                <span class="h-2 w-2 rounded-full {{ $aktif ? 'bg-brand-600' : 'bg-gray-300' }}"></span>
                {{ $label }}
            </a>
        @endforeach
    </nav>

    <div class="border-t border-gray-100 pt-4">
        <p class="px-3 text-xs text-gray-400">Masuk sebagai</p>
        <p class="px-3 text-sm font-semibold text-gray-800 mb-2">{{ auth()->user()->name }}</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left px-3 py-2.5 rounded-xl text-sm font-medium text-red-600 hover:bg-red-50">Logout</button>
        </form>
    </div>
</aside>

{{-- Menu geser (layar kecil) --}}
<div class="lg:hidden bg-white border-b border-gray-100">
    <div class="flex items-center justify-between px-4 pt-3"><x-application-logo />
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button class="text-sm text-red-600">Logout</button>
        </form>
    </div>
    <div class="flex gap-2 overflow-x-auto px-4 py-3">
        @foreach ($menu as [$label, $route, $pola])
            <a href="{{ route($route) }}"
               class="whitespace-nowrap px-3 py-1.5 rounded-full text-sm {{ request()->routeIs($pola) ? 'bg-brand-600 text-white' : 'bg-gray-100 text-gray-600' }}">{{ $label }}</a>
        @endforeach
    </div>
</div>
