<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama', 'foto', 'bio'])]
class Ustadz extends Model
{
    protected $table = 'ustadzs';
    // Jadwal ceramah ustadz ini
    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }

    // Notulensi dari kajian ustadz ini
    public function notulensis(): HasMany
    {
        return $this->hasMany(Notulensi::class);
    }

    // Jawaban pertanyaan dari ustadz ini
    public function jawabans(): HasMany
    {
        return $this->hasMany(Jawaban::class);
    }
}

