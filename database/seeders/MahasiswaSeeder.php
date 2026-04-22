<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['24612091190', 'Adinda Zahra S'],
            ['24552011294', 'Adrian'],
            ['232101007', 'Rindyyani Dwi H'],
            ['24262011292', 'Afrin Desti Fauziyah'],
            ['23552011412', 'Cindy Claudia Septiani'],
            ['24262011151', 'Rayhan Eri Putra'],
            ['24612161013', 'Nopa Aprianti'],
            ['24552011141', 'Siti Wahyuni'],
            ['24262011089', 'Muhammad Fadlan Arya Maulana'],
            ['24552011244', 'Petrus Sililin Turnip'],
            ['24262011148', 'Putri Adelia Solehah'],
            ['24552011311', 'Dhenia Putri Nuraini'],
            ['24612091160', 'Nida Amalia Fitriyyah'],
            ['24262011309', 'Segi Ramdan'],
            ['232101355', 'Kausal Dwi Untari'],
            ['24552011302', 'Ariq Naufal Rabbani'],
            ['24612091153', 'Mutiara Banowati'],
            ['232101015', 'Nisa Nur Liah'],
            ['24262011293', 'Aldi Moehamad Fahmi'],
            ['232101259', 'Haudi Agusti Hauzinabila'],
            ['24262011308', 'Nadial Huda Asipa'],
            ['24262011335', 'Desty Hayati'],
            ['24552011305', 'Bintang Dwi R'],
            ['24612091092', 'Sylvi Amalia Rahmah'],
            ['24552011330', 'Muhammad Ihsanuddin'],
            ['24552011346', 'Rival Rizqi Sulaeman'],
            ['232101218', 'M. Fakhri Muzaki'],
            ['232101114', 'Fitriyani'],
            ['232101116', 'Danu Muhammad Ramdan'],
            ['24262011287', 'Iqbal Firjatulloh Syahdan'],
            ['24552011355', 'Taufik Ismail'],
            ['23262011384', 'Muhammad Azlla Akmal Karim'],
            ['24552011075', 'Muhammad Ridho Firdaus'],
            ['24552011104', 'Nisa Apriliani'],
            ['24612091173', 'Sevtiani Nur Hayati'],
            ['24552011342', 'Reva Syifa Tamara'],
            ['24552011263', 'Fatih Ahmad Hosam Abiyasa'],
            ['232101134', 'Pitri Aulia'],
            ['24552011044', 'Nadia Salma N'],
            ['232101207', 'Syaema Nurul Faridah'],
            ['24262011300', 'Fanisa Shofia'],
            ['24262011295', 'Aulia Nandita Firdaus'],
            ['24552011351', 'Annida Nur Zahra'],
            ['24552011352', 'Salsabila Aprilyanti'],
            ['24262011307', 'Nur Halimah'],
            ['232101019', 'Ratna Komala Dewi'],
            ['232101046', 'Silviani'],
            ['232101004', 'Jenny'],
            ['232101329', 'Ilham Nurcahya'],
            ['24552011331', 'Muhammad Nazriel Zildjian'],
        ];

        $insert = [];

        foreach ($data as $i => $mhs) {
            $insert[] = [
                'nim' => $mhs[0],
                'nama' => $mhs[1],
                'id_jurusan' => ($i % 5) + 1
            ];
        }

        DB::table('mahasiswa')->insert($insert);
    }
}
