<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['judul', 'foto_path'])]
class DokumentasiHalaqah extends Model
{
    protected $table = 'dokumentasi_halaqahs';
}
