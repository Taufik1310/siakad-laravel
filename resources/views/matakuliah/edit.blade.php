<x-app-layout>
    <x-slot name="header">
         <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ubah Data Mata Kuliah') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('matakuliah.update', $matakuliah) }}">
                @csrf
                @method('PUT')

                <input type="text" name="nama_matakuliah" value="{{ $matakuliah->nama_matakuliah }}" class="border p-2 w-full rounded mb-4">

                <input type="number" name="sks" value="{{ $matakuliah->sks }}" class="border p-2 w-full rounded mb-4">

                <select name="id_jurusan" class="border p-2 w-full rounded mb-4">
                    @foreach($jurusan as $j)
                        <option value="{{ $j->id_jurusan }}" {{ $j->id_jurusan == $matakuliah->id_jurusan ? 'selected' : '' }}>
                            {{ $j->nama_jurusan }}
                        </option>
                    @endforeach
                </select>

                <button class="bg-blue-600 text-white px-4 py-2 rounded">
                    Update
                </button>
            </form>
        </div>
    </div>
</x-app-layout>