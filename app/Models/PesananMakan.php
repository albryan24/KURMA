<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'rombel_id', 'periode_makan_id', 'nama_makanan', 'nama_perwakilan', 'jumlah', 'catatan'])]
class PesananMakan extends Model
{
    protected $table = 'pesanan_makans';
    // User / perwakilan yang memesan
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Rombel yang memesan
    public function rombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class);
    }

    // Periode pemesanan makan
    public function periodeMakan(): BelongsTo
    {
        return $this->belongsTo(PeriodeMakan::class);
    }
}

