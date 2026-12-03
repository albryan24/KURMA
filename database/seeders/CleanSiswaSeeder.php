<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Absensi;
use App\Models\PesananMakan;
use App\Models\Pertanyaan;
use App\Models\Jawaban;
use Illuminate\Database\Seeder;

class CleanSiswaSeeder extends Seeder
{
    /**
     * Hapus semua data siswa dummy (bukan admin).
     * Rombel, Jadwal, Ustadz, Notulensi, Pengumuman tetap dipertahankan.
     */
    public function run(): void
    {
        // Ambil semua user bukan admin
        $siswaIds = User::where('role', '!=', 'admin')->pluck('id');

        // 1. Hapus jawaban dari pertanyaan siswa tersebut dulu
        $pertanyaanIds = Pertanyaan::whereIn('user_id', $siswaIds)->pluck('id');
        Jawaban::whereIn('pertanyaan_id', $pertanyaanIds)->delete();

        // 2. Hapus pertanyaan siswa
        Pertanyaan::whereIn('user_id', $siswaIds)->delete();

        // 3. Hapus absensi siswa
        Absensi::whereIn('user_id', $siswaIds)->delete();

        // 4. Hapus pesanan makan siswa
        PesananMakan::whereIn('user_id', $siswaIds)->delete();

        // 5. Hapus semua user siswa & perwakilan (bukan admin)
        User::where('role', '!=', 'admin')->delete();

        $this->command->info('✅ Semua data siswa dummy berhasil dihapus.');
        $this->command->info('✅ Akun admin tetap aman.');
        $this->command->info('✅ Data rombel, jadwal, ustadz, dan notulensi tetap ada.');
    }
}
