<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JurusanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jurusan')->insert([
            [
                'nama_jurusan' => 'Teknik Informatika',
                'akreditasi' => 'A',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_jurusan' => 'Teknik Industri',
                'akreditasi' => 'A',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_jurusan' => 'Desain Komunikasi Visual',
                'akreditasi' => 'B',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_jurusan' => 'Bisnis Digital',
                'akreditasi' => 'B',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_jurusan' => 'Manajemen Retail',
                'akreditasi' => 'C',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
