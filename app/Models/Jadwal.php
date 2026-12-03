<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tanggal', 'waktu_mulai', 'waktu_selesai', 'tema', 'ustadz_id', 'tempat', 'status', 'peserta', 'penanggung_jawab', 'tahun_pelajaran'])]
class Jadwal extends Model
{
    // Ustadz yang mengisi jadwal ini
    public function ustadz(): BelongsTo
    {
        return $this->belongsTo(Ustadz::class);
    }

    // Catatan absensi pada jadwal ini
    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    // Guru pendamping yang bertugas pada sesi ini
    public function pendampingGurus(): BelongsToMany
    {
        return $this->belongsToMany(Guru::class, 'jadwal_pendamping');
    }

    // Daftar nama pendamping untuk kebutuhan tampilan
    protected function pendamping(): Attribute
    {
        return Attribute::get(fn () => $this->pendampingGurus->pluck('nama')->all());
    }
}

