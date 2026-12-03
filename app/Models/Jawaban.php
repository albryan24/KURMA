<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['pertanyaan_id', 'ustadz_id', 'isi'])]
class Jawaban extends Model
{
    protected $table = 'jawabans';
    // Pertanyaan yang dijawab
    public function pertanyaan(): BelongsTo
    {
        return $this->belongsTo(Pertanyaan::class);
    }

    // Ustadz yang menjawab
    public function ustadz(): BelongsTo
    {
        return $this->belongsTo(Ustadz::class);
    }
}

