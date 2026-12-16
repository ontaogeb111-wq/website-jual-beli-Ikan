@props(['status'])
@php
    $warna = [
        'menunggu' => 'bg-yellow-100 text-yellow-800',
        'diproses' => 'bg-blue-100 text-blue-800',
        'dikirim'  => 'bg-cyan-100 text-cyan-800',
        'selesai'  => 'bg-green-100 text-green-800',
    ][$status] ?? 'bg-gray-100 text-gray-700';
    $kedip = $status === 'menunggu' ? 'badge-kedip' : '';
@endphp
<span {{ $attributes->merge(['class' => "inline-block text-xs px-2 py-1 rounded-full $warna $kedip"]) }}>{{ ucfirst($status) }}</span>