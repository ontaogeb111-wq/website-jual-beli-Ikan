<x-app-layout>
    <div class="max-w-md sm:max-w-2xl mx-auto px-4 py-4">
        <div class="flex items-center gap-3 mb-4">
            <a href="{{ route('peternak.produk.index') }}" class="p-1 text-gray-600" aria-label="Kembali">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg>
            </a>
            <h1 class="font-semibold text-gray-900">Ubah produk</h1>
        </div>

        <form method="POST" action="{{ route('peternak.produk.update', $produk) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            @include('peternak.produk._form')

            <button type="submit" class="w-full py-3.5 rounded-xl bg-brand-600 text-white font-semibold">Simpan perubahan</button>
        </form>
    </div>
</x-app-layout>
