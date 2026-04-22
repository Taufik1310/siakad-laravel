<x-app-layout>
    <x-slot name="header">
         <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Data Mata Kuliah') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <form method="POST" action="{{ route('matakuliah.store') }}">
                @csrf

                <input type="text" name="nama_matakuliah"
                    class="w-full border p-2 rounded mb-4"
                    placeholder="Nama Mata Kuliah">

                <input type="number" name="sks" placeholder="SKS" class="border p-2 w-full rounded mb-4">

                <select name="id_jurusan" class="border p-2 w-full rounded mb-4">
                    <option value="">Pilih Jurusan</option>
                    @foreach($jurusan as $j)
                        <option value="{{ $j->id_jurusan }}">{{ $j->nama_jurusan }}</option>
                    @endforeach
                </select>

                <button class="bg-blue-600 text-white px-4 py-2 rounded">
                    Simpan
                </button>
            </form>
        </div>
    </div>
</x-app-layout>