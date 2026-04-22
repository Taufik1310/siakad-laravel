<x-app-layout>
    <x-slot name="header">
         <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ubah Data Jurusan') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('jurusan.update', $jurusan) }}">
                @csrf
                @method('PUT')

                <input type="text" name="nama_jurusan"
                    value="{{ $jurusan->nama_jurusan }}"
                    class="w-full border p-2 rounded mb-4">

                <select name="akreditasi" class="w-full border p-2 rounded mb-4">
                    <option value="">Pilih Akreditasi</option>

                    <option value="A" {{ $jurusan->akreditasi == 'A' ? 'selected' : '' }}>A</option>
                    <option value="B" {{ $jurusan->akreditasi == 'B' ? 'selected' : '' }}>B</option>
                    <option value="C" {{ $jurusan->akreditasi == 'C' ? 'selected' : '' }}>C</option>
                </select>

                <button class="bg-blue-600 text-white px-4 py-2 rounded">
                    Update
                </button>
            </form>
        </div>
    </div>
</x-app-layout>