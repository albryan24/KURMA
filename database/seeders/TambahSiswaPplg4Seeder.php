<?php

namespace Database\Seeders;

use App\Models\Rombel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TambahSiswaPplg4Seeder extends Seeder
{
    /**
     * Menambahkan 36 siswa baru ke rombel PPLG 4 dengan NIS berbeda.
     */
    public function run(): void
    {
        $rombel = Rombel::firstOrCreate(['nama' => 'PPLG 4']);

        $namaLakiLaki = [
            'Rizky Aditya Pratama',
            'Daffa Alfarizi',
            'Farhan Maulana',
            'Ilham Nur Hidayat',
            'Bagas Saputra',
            'Aditya Ramadhan',
            'Reza Fauzan',
            'Yusuf Hakim',
            'Gilang Permana',
            'Rian Setiawan',
            'Bayu Kurniawan',
            'Rafi Firmansyah',
            'Arif Wibowo',
            'Naufal Arkan',
            'Zaki Maulana',
            'Danang Prasetyo',
            'Fikri Ali',
            'Hafizh Suryadi',
        ];

        $namaPerempuan = [
            'Aisyah Nur Fadilah',
            'Nabila Putri Maharani',
            'Zahra Amelia',
            'Salsabila Kirana',
            'Anisa Rahmawati',
            'Salma Fitriani',
            'Dinda Lestari',
            'Tiara Wulandari',
            'Intan Permata',
            'Syifa Nadya',
            'Hana Salsabila',
            'Rina Amalia',
            'Cinta Karina',
            'Maya Khadijah',
            'Vina Aulia',
            'Dewi Yulianti',
            'Aulia Rahma',
            'Siti Nurhaliza',
        ];

                $santri = [];
        foreach ($namaLakiLaki as $nama) {
            $santri[] = ['name' => $nama, 'jenis_kelamin' => 'Laki-laki'];
        }
        foreach ($namaPerempuan as $nama) {
            $santri[] = ['name' => $nama, 'jenis_kelamin' => 'Perempuan'];
        }

        $password = Hash::make('siswa123');

        foreach ($santri as $index => $s) {
            $nis = (string) (12309901 + $index);

            User::updateOrCreate(
                ['nis' => $nis],
                [
                    'name' => $s['name'],
                    'email' => $nis.'@smkwikrama.sch.id',
                    'kelas' => '11',
                    'rombel_id' => $rombel->id,
                    'jenis_kelamin' => $s['jenis_kelamin'],
                    'role' => 'siswa',
                    'password' => $password,
                ]
            );
        }

        $this->command->info('Berhasil menambahkan 36 siswa baru ke rombel PPLG 4.');
    }
}
