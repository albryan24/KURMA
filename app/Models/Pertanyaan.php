<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'kategori', 'isi', 'is_anonim', 'status'])]
class Pertanyaan extends Model
{
    protected $table = 'pertanyaans';
    // Siswa yang bertanya
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Jawaban dari ustadz/admin untuk pertanyaan ini
    public function jawabans(): HasMany
    {
        return $this->hasMany(Jawaban::class);
    }
}

