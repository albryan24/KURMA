<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['jadwal_id', 'nama_ruang', 'rombel_1', 'rombel_2'])]
class PembagianRuangan extends Model
{
    protected $table = 'pembagian_ruangans';

    // Jadwal kajian yang memakai pembagian ruangan ini.
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class);
    }
}
