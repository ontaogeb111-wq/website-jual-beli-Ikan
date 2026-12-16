@php
    $role = auth()->user()->role;

    $items = $role === 'pembeli' ? [
        ['Beranda',   'pembeli.katalog',        ['pembeli.katalog', 'pembeli.produk.show'],          'home'],
        ['Keranjang', 'pembeli.keranjang.index', ['pembeli.keranjang.*', 'pembeli.checkout.*'],       'cart'],
        ['Pesanan',   'pembeli.pesanan.index',   ['pembeli.pesanan.*'],                               'receipt'],
        ['Profil',    'profile.edit',            ['profile.*'],                                       'user'],
    ] : [
        ['Beranda', 'peternak.dashboard',     ['peternak.dashboard'],      'home'],
        ['Produk',  'peternak.produk.index',  ['peternak.produk.*'],       'box'],
        ['Pesanan', 'peternak.pesanan.index', ['peternak.pesanan.*'],      'receipt'],
        ['Profil',  'profile.edit',           ['profile.*'],               'user'],
    ];

    $ikon = [
        'home'    => '<path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/>',
        'cart'    => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.7 12.4a1 1 0 001 .8h9.6a1 1 0 001-.8L21 8H6"/>',
        'receipt' => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/>',
        'user'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
        'box'     => '<path d="M3 7l9-4 9 4v10l-9 4-9-4z"/><path d="M3 7l9 4 9-4M12 11v10"/>',
    ];
@endphp

<nav class="fixed bottom-0 inset-x-0 z-40 bg-white border-t border-gray-200 sm:hidden">
    <div class="max-w-md mx-auto flex justify-around py-2">
        @foreach ($items as [$label, $route, $pola, $nama])
            @php $aktif = request()->routeIs(...$pola); @endphp
            <a href="{{ route($route) }}"
               class="flex flex-col items-center gap-0.5 px-3 py-1 text-xs {{ $aktif ? 'text-brand-600 font-semibold nav-aktif' : 'text-gray-500' }}">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $ikon[$nama] !!}</svg>
                {{ $label }}
            </a>
        @endforeach
    </div>
</nav>
