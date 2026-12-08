<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanan_makans', function (Blueprint $table) {
            $table->string('nama_makanan')->nullable()->after('periode_makan_id');
        });

        DB::table('pesanan_makans')
            ->join('periode_makans', 'periode_makans.id', '=', 'pesanan_makans.periode_makan_id')
            ->whereNull('pesanan_makans.nama_makanan')
            ->update(['pesanan_makans.nama_makanan' => DB::raw('periode_makans.menu_makanan')]);
    }

    public function down(): void
    {
        Schema::table('pesanan_makans', function (Blueprint $table) {
            $table->dropColumn('nama_makanan');
        });
    }
};
