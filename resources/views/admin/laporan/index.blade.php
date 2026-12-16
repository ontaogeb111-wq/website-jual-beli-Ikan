@php
    $maks = max(1, collect($baris)->max('nilai'));
    $aktif = 'bg-gray-800 text-white'; $pasif = 'bg-white text-gray-700 border border-gray-300';
@endphp
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan perikanan</h2>
            <p class="text-sm text-gray-500">Penjualan, volume, dan transaksi</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-5">
            <div class="flex gap-2">
                <a href="{{ route('admin.laporan', ['periode' => 'harian']) }}" class="px-4 py-1.5 rounded-full text-sm {{ $periode === 'harian' ? $aktif : $pasif }}">Harian</a>
                <a href="{{ route('admin.laporan', ['periode' => 'bulanan']) }}" class="px-4 py-1.5 rounded-full text-sm {{ $periode === 'bulanan' ? $aktif : $pasif }}">Bulanan</a>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div class="bg-white shadow-sm rounded-xl p-4">
                    <p class="text-xs text-gray-500">Transaksi</p><p class="text-2xl font-bold">{{ $ringkasan['transaksi'] }}</p>
                </div>
                <div class="bg-white shadow-sm rounded-xl p-4">
                    <p class="text-xs text-gray-500">Volume terjual</p><p class="text-2xl font-bold">{{ number_format($ringkasan['kg'], 0, ',', '.') }} kg</p>
                </div>
                <div class="bg-white shadow-sm rounded-xl p-4">
                    <p class="text-xs text-gray-500">Nilai pesanan</p><p class="text-2xl font-bold">Rp {{ number_format($ringkasan['nilai'], 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="bg-white shadow-sm rounded-xl p-5">
                <p class="font-semibold text-gray-900 mb-4">Nilai pesanan ({{ $periode === 'harian' ? '7 hari terakhir' : '6 bulan terakhir' }}, Rp ribu)</p>
                <div class="flex items-end justify-between gap-2" style="height: 160px;">
                    @foreach ($baris as $b)
                        <div class="flex-1 flex flex-col items-center justify-end h-full">
                            <span class="text-xs text-gray-500 mb-1">{{ $b['nilai'] ? round($b['nilai'] / 1000) : '' }}</span>
                            <div class="bar-grow w-full rounded-t-md bg-brand-500"
                                 style="height: {{ $b['nilai'] > 0 ? max(4, round($b['nilai'] / $maks * 100)) : 2 }}%; {{ $b['nilai'] > 0 ? '' : 'background:#e5e7eb;' }}"></div>
                        </div>
                    @endforeach
                </div>
                <div class="flex justify-between gap-2 mt-2">
                    @foreach ($baris as $b)
                        <span class="flex-1 text-center text-xs text-gray-500">{{ $b['label'] }}</span>
                    @endforeach
                </div>
            </div>

            <div class="bg-white shadow-sm rounded-xl overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600 text-left">
                        <tr><th class="px-5 py-3">Periode</th><th class="px-5 py-3">Transaksi</th><th class="px-5 py-3">Volume (kg)</th><th class="px-5 py-3">Nilai pesanan</th></tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($baris as $b)
                            <tr>
                                <td class="px-5 py-3">{{ $b['label'] }}</td>
                                <td class="px-5 py-3">{{ $b['transaksi'] }}</td>
                                <td class="px-5 py-3">{{ $b['kg'] }}</td>
                                <td class="px-5 py-3">Rp {{ number_format($b['nilai'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
