<?php

namespace Database\Seeders;

use App\Models\Rombel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MassSiswaSeeder extends Seeder
{
    /**
     * Membuat 1 rombel (10 PPLG 1) berisi tepat 36 santri (standar 1 kelas SMK Wikrama)
     */
    public function run(): void
    {
        // 1. Bersihkan semua user non-admin dan data relasinya
        $siswaIds = User::where('role', '!=', 'admin')->pluck('id');
        DB::table('absensis')->whereIn('user_id', $siswaIds)->delete();
        DB::table('pesanan_makans')->whereIn('user_id', $siswaIds)->delete();
        DB::table('pertanyaans')->whereIn('user_id', $siswaIds)->delete();
        User::where('role', '!=', 'admin')->delete();

        // 2. Buat Rombel PPLG 1 sebagai rombel utama (tanpa awalan angka kelas)
        $rombel = Rombel::firstOrCreate(['nama' => 'PPLG 1']);

        // Pastikan seluruh 21 rombel resmi Wikrama tersedia di database
        $daftarRombelLain = [
            'PPLG 2', 'PPLG 3', 'PPLG 4', 'PPLG 5',
            'TJKT 1', 'TJKT 2', 'TJKT 3', 'TJKT 4',
            'DKV 1', 'DKV 2', 'DKV 3', 'DKV 4',
            'MPLB 1', 'MPLB 2',
            'Pemasaran 1', 'Pemasaran 2',
            'Kuliner 1', 'Kuliner 2',
            'Perhotelan 1', 'Perhotelan 2'
        ];
        foreach ($daftarRombelLain as $rNama) {
            Rombel::firstOrCreate(['nama' => $rNama]);
        }

        // 3. Daftar 36 Santri Asli (18 Laki-laki & 18 Perempuan) untuk 1 Rombel (10 PPLG 1)
        $santriList = [
            // 18 Santri Laki-laki
            ['nis' => '12309801', 'name' => 'Ahmad Fadhil Pratama', 'jk' => 'Laki-laki'],
            ['nis' => '12309802', 'name' => 'Muhammad Albryen Putra Darmawan', 'jk' => 'Laki-laki'],
            ['nis' => '12309803', 'name' => 'Budi Santoso', 'jk' => 'Laki-laki'],
            ['nis' => '12309804', 'name' => 'Dimas Prasetya Nugraha', 'jk' => 'Laki-laki'],
            ['nis' => '12309805', 'name' => 'Fajar Setiawan', 'jk' => 'Laki-laki'],
            ['nis' => '12309806', 'name' => 'Aldo Pratama Kusuma', 'jk' => 'Laki-laki'],
            ['nis' => '12309807', 'name' => 'Raflisya Jeromiah Firmansyah', 'jk' => 'Laki-laki'],
            ['nis' => '12309808', 'name' => 'Reval Satyavanie Darmawan', 'jk' => 'Laki-laki'],
            ['nis' => '12309809', 'name' => 'Aditya Mahendra', 'jk' => 'Laki-laki'],
            ['nis' => '12309810', 'name' => 'Bagas Kurniawan', 'jk' => 'Laki-laki'],
            ['nis' => '12309811', 'name' => 'Ilham Wahyudi', 'jk' => 'Laki-laki'],
            ['nis' => '12309812', 'name' => 'Fikri Ramadhan', 'jk' => 'Laki-laki'],
            ['nis' => '12309813', 'name' => 'Hafizh Surya Permana', 'jk' => 'Laki-laki'],
            ['nis' => '12309814', 'name' => 'Farhan Hidayat', 'jk' => 'Laki-laki'],
            ['nis' => '12309815', 'name' => 'Bayu Wibowo', 'jk' => 'Laki-laki'],
            ['nis' => '12309816', 'name' => 'Gilang Danang Saputra', 'jk' => 'Laki-laki'],
            ['nis' => '12309817', 'name' => 'Rian Fauzan', 'jk' => 'Laki-laki'],
            ['nis' => '12309818', 'name' => 'Yusuf Raditya', 'jk' => 'Laki-laki'],

            // 18 Santri Perempuan
            ['nis' => '12309819', 'name' => 'Aisyah Putri Rahmawati', 'jk' => 'Perempuan'],
            ['nis' => '12309820', 'name' => 'Jessie Aulia Widjantoko', 'jk' => 'Perempuan'],
            ['nis' => '12309821', 'name' => 'Shafie Nabila Mahyudi', 'jk' => 'Perempuan'],
            ['nis' => '12309822', 'name' => 'Nabila Rahma Safira', 'jk' => 'Perempuan'],
            ['nis' => '12309823', 'name' => 'Siti Nurhaliza Ayu', 'jk' => 'Perempuan'],
            ['nis' => '12309824', 'name' => 'Zahra Amelia Putri', 'jk' => 'Perempuan'],
            ['nis' => '12309825', 'name' => 'Anisa Dewi Lestari', 'jk' => 'Perempuan'],
            ['nis' => '12309826', 'name' => 'Salma Kirana', 'jk' => 'Perempuan'],
            ['nis' => '12309827', 'name' => 'Dinda Fitriani', 'jk' => 'Perempuan'],
            ['nis' => '12309828', 'name' => 'Tiara Meisya Wulan', 'jk' => 'Perempuan'],
            ['nis' => '12309829', 'name' => 'Intan Salsabila', 'jk' => 'Perempuan'],
            ['nis' => '12309830', 'name' => 'Syifa Nadya Tasya', 'jk' => 'Perempuan'],
            ['nis' => '12309831', 'name' => 'Hana Fatimah', 'jk' => 'Perempuan'],
            ['nis' => '12309832', 'name' => 'Rina Amalia', 'jk' => 'Perempuan'],
            ['nis' => '12309833', 'name' => 'Cinta Gita Karina', 'jk' => 'Perempuan'],
            ['nis' => '12309834', 'name' => 'Maya Khadijah', 'jk' => 'Perempuan'],
            ['nis' => '12309835', 'name' => 'Vina Nur Aulia', 'jk' => 'Perempuan'],
            ['nis' => '12309836', 'name' => 'Dewi Yuliyanti', 'jk' => 'Perempuan'],
        ];

        $passwordHash = Hash::make('siswa123');
        $now = now();
        $records = [];

        foreach ($santriList as $s) {
            $fotoPath = null;
            if (file_exists(public_path('students/' . $s['nis'] . '.jpg'))) {
                $fotoPath = 'students/' . $s['nis'] . '.jpg';
            } elseif ($s['nis'] === '12309802' && file_exists(public_path('students/12301.jpg'))) {
                $fotoPath = 'students/12301.jpg';
            }

            $records[] = [
                'name' => $s['name'],
                'email' => $s['nis'] . '@smkwikrama.sch.id',
                'nis' => $s['nis'],
                'kelas' => '10',
                'rombel_id' => $rombel->id,
                'jenis_kelamin' => $s['jk'],
                'role' => 'siswa',
                'password' => $passwordHash,
                'foto' => $fotoPath,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('users')->insert($records);
        $this->command->info("ALHAMDULILLAH! Berhasil membuat 1 rombel (10 PPLG 1) berisi tepat 36 santri.");
    }
}
