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
        Schema::create('notulensis', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->foreignId('ustadz_id')->constrained('ustadzs')->cascadeOnDelete();
            $table->string('kategori');
            $table->date('tanggal');
            $table->text('ringkasan');
            $table->text('poin_penting')->nullable();
            $table->string('file_path')->nullable(); // path file PDF
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notulensis');
    }
};

