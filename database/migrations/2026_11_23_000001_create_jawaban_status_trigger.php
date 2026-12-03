<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Trigger MySQL: setiap jawaban baru otomatis menandai pertanyaannya "dijawab".
     */
    public function up(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_jawaban_set_pertanyaan_dijawab');
        DB::unprepared("CREATE TRIGGER trg_jawaban_set_pertanyaan_dijawab
            AFTER INSERT ON jawabans
            FOR EACH ROW
            UPDATE pertanyaans
            SET status = 'dijawab', updated_at = NOW()
            WHERE id = NEW.pertanyaan_id");
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_jawaban_set_pertanyaan_dijawab');
    }
};
