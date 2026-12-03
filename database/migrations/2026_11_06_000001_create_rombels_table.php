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
        Schema::create('rombels', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // contoh: PPLG X-1
            $table->foreignId('perwakilan_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // Hubungkan foreign key rombel_id di tabel users ke tabel rombels
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('rombel_id')->references('id')->on('rombels')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['rombel_id']);
        });

        Schema::dropIfExists('rombels');
    }
};

