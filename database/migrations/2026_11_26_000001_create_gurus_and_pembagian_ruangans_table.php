<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tabel master guru pendamping.
        Schema::create('gurus', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->timestamps();
        });

        // Tambahkan pengaturan peserta dan pendamping pada jadwal.
        Schema::table('jadwals', function (Blueprint $table) {
            $table->string('peserta')->nullable()->default('Putra XI')->after('tema');
            $table->string('penanggung_jawab')->nullable()->default('Koordinator Putra')->after('peserta');
            $table->text('pendamping')->nullable()->after('penanggung_jawab');
            $table->string('tahun_pelajaran')->nullable()->default('2026/2027')->after('pendamping');
        });

        // Simpan pembagian ruang untuk rombel pengajian.
        Schema::create('pembagian_ruangans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_id')->nullable()->constrained('jadwals')->nullOnDelete();
            $table->string('nama_ruang');
            $table->string('rombel_1')->nullable();
            $table->string('rombel_2')->nullable();
            $table->string('guru_pendamping')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembagian_ruangans');
        Schema::table('jadwals', function (Blueprint $table) {
            $table->dropColumn(['peserta', 'penanggung_jawab', 'pendamping', 'tahun_pelajaran']);
        });
        Schema::dropIfExists('gurus');
    }
};
