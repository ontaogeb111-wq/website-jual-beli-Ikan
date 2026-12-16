@php
    $u = auth()->user();
    $labelAlamat = $u->role === 'peternak' ? 'Alamat kolam' : ($u->role === 'pembeli' ? 'Alamat pengiriman' : 'Alamat');
    $labelPeran = ['pembeli' => 'Pembeli', 'peternak' => 'Peternak', 'admin' => 'Admin'][$u->role] ?? $u->role;
@endphp
<x-app-layout>
    <div class="max-w-md sm:max-w-2xl mx-auto px-4 py-5 space-y-4">
        <h1 class="text-2xl font-bold text-brand-900">Profil</h1>

        <div class="flex items-center gap-4">
            <div class="h-16 w-16 rounded-full bg-brand-600 text-white flex items-center justify-center text-2xl font-bold">
                {{ strtoupper(mb_substr($u->name, 0, 1)) }}
            </div>
            <div>
                <p class="text-lg font-bold text-gray-900">{{ $u->name }}</p>
                <span class="text-xs px-2 py-0.5 rounded-full bg-brand-100 text-brand-700">{{ $labelPeran }}</span>
            </div>
        </div>

        @if (session('status') === 'profile-updated')
            <div class="p-3 rounded-xl bg-green-100 text-green-800 text-sm">Profil berhasil diperbarui.</div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" class="bg-white rounded-2xl border border-gray-100 p-4 space-y-4">
            @csrf
            @method('PATCH')
            <h2 class="font-semibold text-gray-900">Informasi akun</h2>

            <div>
                <x-input-label for="name" value="Nama" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $u->name)" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $u->email)" required />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="no_hp" value="No. HP" />
                <x-text-input id="no_hp" name="no_hp" type="text" class="mt-1 block w-full" :value="old('no_hp', $u->no_hp)" placeholder="0812 3456 7890" />
                <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="alamat" :value="$labelAlamat" />
                <textarea id="alamat" name="alamat" rows="3"
                    class="mt-1 block w-full rounded-xl border-gray-200 bg-gray-50 focus:border-brand-500 focus:ring-brand-500"
                    placeholder="Jl. ... Makassar">{{ old('alamat', $u->alamat) }}</textarea>
                <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-brand-600 text-white font-semibold">Simpan perubahan</button>
        </form>

        <div class="bg-white rounded-2xl border border-gray-100 p-4">
            @include('profile.partials.update-password-form')
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full py-3 rounded-xl bg-red-50 text-red-600 font-semibold">Logout</button>
        </form>
    </div>
</x-app-layout>
