<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['judul', 'ustadz_id', 'jadwal_id', 'kategori', 'tanggal', 'ringkasan', 'poin_penting', 'file_path'])]
class Notulensi extends Model
{
    protected $table = 'notulensis';
    // Ustadz pemateri kajian yang dinotulensikan
    public function ustadz(): BelongsTo
    {
        return $this->belongsTo(Ustadz::class);
    }

    // Sesi pengajian tempat notulensi ini dibuat
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class);
    }
}

