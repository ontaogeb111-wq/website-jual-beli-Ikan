@php $p = $produk ?? null; @endphp

{{-- Unggah foto --}}
<div>
    @if ($p?->foto)
        <img src="{{ asset('storage/'.$p->foto) }}" alt="Foto {{ $p->nama }}" class="mb-2 h-36 w-full rounded-2xl object-cover">
    @endif
    <label x-data="{ nama: null }" class="block cursor-pointer rounded-2xl border-2 border-dashed border-brand-200 bg-brand-50 py-7 text-center">
        <svg class="mx-auto h-8 w-8 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3"/></svg>
        <p class="mt-2 text-sm font-semibold text-brand-700" x-text="nama ?? '{{ $p?->foto ? 'Ganti foto produk' : 'Unggah foto produk' }}'"></p>
        <p class="text-xs text-gray-500">JPG atau PNG · Maks. 5 MB</p>
        <input type="file" name="foto" accept="image/png,image/jpeg" class="sr-only"
               @change="nama = $event.target.files[0] ? $event.target.files[0].name : null">
    </label>
    <x-input-error :messages="$errors->get('foto')" class="mt-2" />
</div>

<div>
    <x-input-label for="nama" value="Nama ikan" />
    <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full"
        :value="old('nama', $p?->nama)" placeholder="Contoh: Ikan lele segar" required />
    <x-input-error :messages="$errors->get('nama')" class="mt-2" />
</div>

<div>
    <x-input-label for="kategori_id" value="Kategori" />
    <select id="kategori_id" name="kategori_id" class="mt-1 block w-full rounded-xl border-gray-200 bg-gray-50 focus:border-brand-500 focus:ring-brand-500" required>
        <option value="">Pilih kategori</option>
        @foreach ($kategoris as $k)
            <option value="{{ $k->id }}" @selected(old('kategori_id', $p?->kategori_id) == $k->id)>{{ $k->nama }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('kategori_id')" class="mt-2" />
</div>

<div class="grid grid-cols-2 gap-3">
    <div>
        <x-input-label for="harga_per_kg" value="Harga / kg" />
        <div class="relative mt-1">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-gray-400">Rp</span>
            <x-text-input id="harga_per_kg" name="harga_per_kg" type="number" class="block w-full pl-9"
                :value="old('harga_per_kg', $p?->harga_per_kg)" placeholder="25000" required />
        </div>
        <x-input-error :messages="$errors->get('harga_per_kg')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="stok_kg" value="Stok" />
        <div class="relative mt-1">
            <x-text-input id="stok_kg" name="stok_kg" type="number" class="block w-full pr-9"
                :value="old('stok_kg', $p?->stok_kg)" placeholder="40" required />
            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-gray-400">kg</span>
        </div>
        <x-input-error :messages="$errors->get('stok_kg')" class="mt-2" />
    </div>
</div>

<div>
    <x-input-label for="deskripsi" value="Deskripsi" />
    <textarea id="deskripsi" name="deskripsi" rows="4"
        class="mt-1 block w-full rounded-xl border-gray-200 bg-gray-50 focus:border-brand-500 focus:ring-brand-500"
        placeholder="Ceritakan kualitas, ukuran, dan kondisi ikan...">{{ old('deskripsi', $p?->deskripsi) }}</textarea>
    <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
</div>

<div>
    <x-input-label for="tanggal_panen" value="Tanggal panen" />
    <x-text-input id="tanggal_panen" name="tanggal_panen" type="date" class="mt-1 block w-full"
        :value="old('tanggal_panen', $p?->tanggal_panen?->format('Y-m-d'))" />
    <x-input-error :messages="$errors->get('tanggal_panen')" class="mt-2" />
</div>

<p class="text-xs text-gray-500">Pastikan informasi produk sesuai agar pembeli lebih mudah menemukan ikanmu.</p>
