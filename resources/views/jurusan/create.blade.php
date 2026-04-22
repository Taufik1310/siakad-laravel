<x-app-layout>
    <x-slot name="header">
         <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Data Jurusan') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <form method="POST" action="{{ route('jurusan.store') }}">
                @csrf

                <input type="text" name="nama_jurusan"
                    class="w-full border p-2 rounded mb-4"
                    placeholder="Nama Jurusan">

                <select name="akreditasi" class="w-full border p-2 rounded mb-4">
                    <option value="">Pilih Akreditasi</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                </select>

                <button class="bg-blue-600 text-white px-4 py-2 rounded">
                    Simpan
                </button>
            </form>
        </div>
    </div>
</x-app-layout>