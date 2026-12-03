<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tanggal_buka', 'tanggal_tutup', 'batas_input', 'menu_makanan'])]
class PeriodeMakan extends Model
{
    protected $table = 'periode_makans';
    // Daftar pesanan yang masuk di periode ini
    public function pesananMakans(): HasMany
    {
        return $this->hasMany(PesananMakan::class);
    }
}

