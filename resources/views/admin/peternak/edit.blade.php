<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Ubah peternak</h2></x-slot>
    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.peternak.update', $peternak) }}" class="bg-white shadow-sm sm:rounded-lg p-6 space-y-5">
                @csrf @method('PUT')
                @include('admin.peternak._form')
                <div class="flex gap-3">
                    <x-primary-button>Simpan perubahan</x-primary-button>
                    <a href="{{ route('admin.peternak.index') }}" class="px-4 py-2 text-sm text-gray-600">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
