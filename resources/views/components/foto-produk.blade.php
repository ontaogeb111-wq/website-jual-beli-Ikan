@props(['produk'])

{{-- Lebar dan tinggi ditentukan pemanggil lewat class, mis. class="h-20 w-20" atau class="w-full h-32" --}}
@if ($produk->foto)
    <img src="{{ asset('storage/'.$produk->foto) }}" alt="{{ $produk->nama }}"
         {{ $attributes->merge(['class' => 'object-cover']) }}>
@else
    <div {{ $attributes->merge(['class' => 'bg-brand-100 flex items-center justify-center text-brand-500']) }}>
        <svg class="h-1/2 w-1/2 max-h-12 max-w-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M2 12c3-5 8-7 13-5l4 5-4 5c-5 2-10 0-13-5z"/><path d="M19 12l3-3v6z"/><circle cx="9" cy="11" r="0.8" fill="currentColor"/>
        </svg>
    </div>
@endif
