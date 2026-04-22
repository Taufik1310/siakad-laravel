<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('matakuliah')->insert([
            [
                'nama_matakuliah' => 'Pemrograman Berorientasi Objek II',
                'sks' => 3,
                'id_jurusan' => 1,
            ],
            [
                'nama_matakuliah' => 'Analisa dan Perancangan Berorientasi Objek',
                'sks' => 3,
                'id_jurusan' => 1,
            ],
            [
                'nama_matakuliah' => 'Pemrograman Mobile I',
                'sks' => 3,
                'id_jurusan' => 1,
            ],
            [
                'nama_matakuliah' => 'Jaringan Komputer II',
                'sks' => 3,
                'id_jurusan' => 1,
            ],
            [
                'nama_matakuliah' => 'Digital Preneurship',
                'sks' => 3,
                'id_jurusan' => 1,
            ],
            [
                'nama_matakuliah' => 'Teknik Kompilasi',
                'sks' => 3,
                'id_jurusan' => 1,
            ],
            [
                'nama_matakuliah' => 'Manajemen Proyek Perangkat Lunak',
                'sks' => 3,
                'id_jurusan' => 1,
            ],
            [
                'nama_matakuliah' => 'Pemograman Web II',
                'sks' => 3,
                'id_jurusan' => 1,
            ],
        ]);
    }
}
