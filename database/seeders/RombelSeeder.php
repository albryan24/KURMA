<?php

namespace Database\Seeders;

use App\Models\Rombel;
use Illuminate\Database\Seeder;

class RombelSeeder extends Seeder
{
    // Menyiapkan rombel resmi tanpa menghapus data yang sudah ada.
    public function run(): void
    {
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
            Rombel::firstOrCreate(['nama' => $namaRombel]);
        }
    }
}
