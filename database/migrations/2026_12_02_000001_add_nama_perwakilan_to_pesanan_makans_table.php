<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanan_makans', function (Blueprint $table) {
            // Nama perwakilan disimpan per pesanan, terpisah dari nama akun.
            $table->string('nama_perwakilan')->nullable()->after('periode_makan_id');
        });
    }

    public function down(): void
    {
        Schema::table('pesanan_makans', function (Blueprint $table) {
            $table->dropColumn('nama_perwakilan');
        });
    }
};
