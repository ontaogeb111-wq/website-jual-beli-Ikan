<x-guest-layout>
    {{-- Kepala berwarna biru muda --}}
    <div class="relative overflow-hidden bg-brand-50 px-8 pt-8 pb-10">
        <svg class="ikan-renang absolute right-6 top-8 h-16 w-16 text-brand-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M2 12c3-5 8-7 13-5l4 5-4 5c-5 2-10 0-13-5z"/><path d="M19 12l3-3v6z"/><circle cx="9" cy="11" r="0.8" fill="currentColor"/>
        </svg>
        <x-application-logo />
        <h1 class="mt-6 text-3xl font-bold leading-tight text-brand-900">Dari kolam,<br>untuk semua.</h1>
        <p class="mt-2 text-sm text-gray-500">Ikan segar. Harga bersahabat.</p>
    </div>

    <div class="px-8 py-8">
        <h2 class="text-xl font-bold text-brand-900">Masuk ke akun</h2>
        <p class="text-sm text-gray-500 mt-1">Selamat datang kembali di Panenikan.</p>

        <x-auth-session-status class="mt-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <x-input-label for="email" value="Email" />
                <div class="relative mt-1">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                    <x-text-input id="email" class="block w-full pl-10" type="email" name="email" :value="old('email')" placeholder="nama@email.com" required autofocus autocomplete="username" />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" value="Kata sandi" />
                <div class="relative mt-1">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/></svg>
                    <x-text-input id="password" class="block w-full pl-10" type="password" name="password" placeholder="Masukkan kata sandi" required autocomplete="current-password" />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label value="Masuk sebagai" />
                <div class="mt-1 grid grid-cols-2 gap-1 p-1 bg-gray-100 rounded-xl">
                    @foreach (['peternak' => 'Peternak', 'pembeli' => 'Pembeli'] as $v => $l)
                        <label class="cursor-pointer">
                            <input type="radio" name="peran" value="{{ $v }}" class="peer sr-only" @checked(old('peran', 'pembeli') === $v)>
                            <span class="block text-center py-2 rounded-lg text-sm font-medium text-gray-500 peer-checked:bg-white peer-checked:text-brand-600 peer-checked:shadow">{{ $l }}</span>
                        </label>
                    @endforeach
                </div>
                <p class="text-xs text-gray-400 mt-1">Admin cukup masuk dengan email dan kata sandi.</p>
            </div>

            <x-primary-button class="w-full">Masuk</x-primary-button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-500">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-brand-600 hover:underline">Daftar</a>
        </p>
        <p class="mt-8 text-center text-[10px] tracking-widest text-gray-400">SEGAR DARI SUMBERNYA</p>
    </div>
</x-guest-layout>
