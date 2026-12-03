<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'jadwal_id', 'waktu', 'status'])]
class Absensi extends Model
{
    protected $table = 'absensis';
    // Siswa yang diabsen
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Jadwal pengajian
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class);
    }
}

