@php $u = $peternak ?? null; $pr = $u?->peternakProfile; @endphp

<div>
    <x-input-label for="name" value="Nama peternak" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $u?->name)" required />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>
<div>
    <x-input-label for="email" value="Email" />
    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $u?->email)" required />
    <x-input-error :messages="$errors->get('email')" class="mt-2" />
</div>
<div>
    <x-input-label for="password" :value="$u ? 'Kata sandi baru (kosongkan jika tidak diubah)' : 'Kata sandi'" />
    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" :required="! $u" />
    <x-input-error :messages="$errors->get('password')" class="mt-2" />
</div>
<div>
    <x-input-label for="no_hp" value="No. HP" />
    <x-text-input id="no_hp" name="no_hp" type="text" class="mt-1 block w-full" :value="old('no_hp', $u?->no_hp)" />
    <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
</div>
<div class="grid grid-cols-2 gap-4">
    <div>
        <x-input-label for="nama_kolam" value="Nama kolam" />
        <x-text-input id="nama_kolam" name="nama_kolam" type="text" class="mt-1 block w-full" :value="old('nama_kolam', $pr?->nama_kolam)" required />
        <x-input-error :messages="$errors->get('nama_kolam')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="lokasi" value="Lokasi" />
        <x-text-input id="lokasi" name="lokasi" type="text" class="mt-1 block w-full" :value="old('lokasi', $pr?->lokasi)" required />
        <x-input-error :messages="$errors->get('lokasi')" class="mt-2" />
    </div>
</div>
<div>
    <x-input-label for="komoditas" value="Komoditas (contoh: Lele, Gurame)" />
    <x-text-input id="komoditas" name="komoditas" type="text" class="mt-1 block w-full" :value="old('komoditas', $pr?->komoditas)" />
    <x-input-error :messages="$errors->get('komoditas')" class="mt-2" />
</div>
