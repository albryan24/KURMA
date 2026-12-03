<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_pendamping', function (Blueprint $table) {
            $table->foreignId('jadwal_id')->constrained('jadwals')->cascadeOnDelete();
            $table->foreignId('guru_id')->constrained('gurus')->cascadeOnDelete();
            $table->primary(['jadwal_id', 'guru_id']);
        });

        // Pindahkan daftar pendamping lama (JSON) ke tabel pivot.
        foreach (DB::table('jadwals')->whereNotNull('pendamping')->where('pendamping', '<>', '')->get(['id', 'pendamping']) as $row) {
            $names = json_decode($row->pendamping, true);
            if (! is_array($names)) {
                $names = array_map('trim', explode(',', $row->pendamping));
            }

            foreach (array_unique(array_filter($names)) as $nama) {
                $guruId = DB::table('gurus')->where('nama', $nama)->value('id');

                if (! $guruId) {
                    $guruId = DB::table('gurus')->insertGetId([
                        'nama' => $nama,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('jadwal_pendamping')->insertOrIgnore([
                    'jadwal_id' => $row->id,
                    'guru_id' => $guruId,
                ]);
            }
        }

        Schema::table('jadwals', function (Blueprint $table) {
            $table->dropColumn('pendamping');
        });

        Schema::table('notulensis', function (Blueprint $table) {
            $table->foreignId('jadwal_id')->nullable()->after('ustadz_id')->constrained('jadwals')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('notulensis', function (Blueprint $table) {
            $table->dropConstrainedForeignId('jadwal_id');
        });

        Schema::table('jadwals', function (Blueprint $table) {
            $table->text('pendamping')->nullable()->after('penanggung_jawab');
        });

        foreach (DB::table('jadwals')->pluck('id') as $jadwalId) {
            $names = DB::table('jadwal_pendamping')
                ->join('gurus', 'gurus.id', '=', 'jadwal_pendamping.guru_id')
                ->where('jadwal_id', $jadwalId)
                ->orderBy('gurus.nama')
                ->pluck('gurus.nama')
                ->all();

            DB::table('jadwals')->where('id', $jadwalId)->update([
                'pendamping' => json_encode($names, JSON_UNESCAPED_UNICODE),
            ]);
        }

        Schema::dropIfExists('jadwal_pendamping');
    }
};
