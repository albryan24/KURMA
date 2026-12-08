<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama'])]
class Rombel extends Model
{
    public const JURUSAN_OPTIONS = [
        'DKV 1', 'DKV 2', 'DKV 3', 'DKV 4',
        'Kuliner 1', 'Kuliner 2', 'Perhotelan 1', 'Perhotelan 2',
        'MPLB 1', 'MPLB 2', 'Pemasaran 1', 'Pemasaran 2',
        'PPLG 1', 'PPLG 2', 'PPLG 3', 'PPLG 4', 'PPLG 5',
        'TJKT 1', 'TJKT 2', 'TJKT 3', 'TJKT 4',
    ];

    // Siswa-siswa yang ada di rombel ini
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // Pesanan makan dari rombel ini
    public function pesananMakans(): HasMany
    {
        return $this->hasMany(PesananMakan::class);
    }
}

