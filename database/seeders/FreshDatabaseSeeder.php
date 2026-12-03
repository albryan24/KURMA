<?php

namespace Database\Seeders;

use App\Models\Rombel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class FreshDatabaseSeeder extends Seeder
{
    /**
     * Mengosongkan seluruh data dummy dan menyiapkan database bersih sebagai website baru.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        // 1. Hapus transaksi & data dummy child-first
        DB::table('jawabans')->delete();
        DB::table('pertanyaans')->delete();
        DB::table('absensis')->delete();
        DB::table('pesanan_makans')->delete();
        DB::table('periode_makans')->delete();
        DB::table('notulensis')->delete();
        DB::table('pembagian_ruangans')->delete();
        DB::table('jadwals')->delete();
        DB::table('ustadzs')->delete();
        DB::table('dokumentasi_halaqahs')->delete();
        DB::table('pengumumans')->delete();

        // 2. Bersihkan users selain Admin (atau reset Admin agar kredensial pasti aktif)
        DB::table('users')->delete();

        User::create([
            'name'          => 'Administrator KURMA',
            'email'         => 'admin@gmail.com',
            'nis'           => 'ADMIN01',
            'kelas'         => 'Pengurus DKM',
            'role'          => 'admin',
            'jenis_kelamin' => 'Laki-laki',
            'password'      => Hash::make('admin123'),
        ]);

        // 3. Pastikan 21 Rombel resmi SMK Wikrama tersedia
        DB::table('rombels')->delete();

        $daftarRombel = [
            'PPLG 1', 'PPLG 2', 'PPLG 3', 'PPLG 4', 'PPLG 5',
            'TJKT 1', 'TJKT 2', 'TJKT 3', 'TJKT 4',
            'DKV 1', 'DKV 2', 'DKV 3', 'DKV 4',
            'MPLB 1', 'MPLB 2',
            'Pemasaran 1', 'Pemasaran 2',
            'Kuliner 1', 'Kuliner 2',
            'Perhotelan 1', 'Perhotelan 2',
        ];

        foreach ($daftarRombel as $namaRombel) {
            Rombel::create(['nama' => $namaRombel]);
        }

        Schema::enableForeignKeyConstraints();

        $this->command?->info('Semua data dummy berhasil dibersihkan.');
        $this->command?->info('Akun Admin: admin@gmail.com (Password: admin123)');
        $this->command?->info('Master Rombel: 21 rombel resmi SMK Wikrama aktif.');
    }
}
