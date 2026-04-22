<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- WELCOME CARD -->
            <div class="mb-8 bg-white shadow-md rounded-xl p-6">
                <h3 class="text-lg font-semibold mb-2">Selamat Datang kembali, {{ Auth::user()->name }}</h3>
                <p class="text-gray-600 mb-6">
                    Perwalian kamu telah disetujui oleh Dosen Wali. Apabila belum mendapat kelas, hubungi Bagian Akademik.
                </p>
                <button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Detail Lengkap
                </button>
            </div>


            <!-- GRID -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Mahasiswa -->
                <div class="bg-white shadow-md rounded-xl p-6">
                    <h3 class="text-gray-500 text-sm">Total Mahasiswa</h3>
                    <p class="text-3xl font-bold text-blue-600 mt-2">
                        {{ $totalMahasiswa }}
                    </p>
                </div>

                <!-- Jurusan -->
                <div class="bg-white shadow-md rounded-xl p-6">
                    <h3 class="text-gray-500 text-sm">Total Jurusan</h3>
                    <p class="text-3xl font-bold text-blue-600 mt-2">
                        {{ $totalJurusan }}
                    </p>
                </div>

                <!-- Matakuliah -->
                <div class="bg-white shadow-md rounded-xl p-6">
                    <h3 class="text-gray-500 text-sm">Total Matakuliah</h3>
                    <p class="text-3xl font-bold text-blue-600 mt-2">
                        {{ $totalMatakuliah }}
                    </p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
