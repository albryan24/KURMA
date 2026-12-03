<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'nis', 'kelas', 'role', 'rombel_id', 'jenis_kelamin', 'foto'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi ke tabel rombels (siswa milik satu rombel)
    public function rombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class);
    }

    // Relasi ke pesanan makan yang dibuat user
    public function pesananMakans(): HasMany
    {
        return $this->hasMany(PesananMakan::class);
    }

    // Relasi ke pertanyaan yang diajukan user
    public function pertanyaans(): HasMany
    {
        return $this->hasMany(Pertanyaan::class);
    }

    // Relasi ke catatan absensi user
    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    /**
     * Inisial nama unik santri (contoh: AF untuk Ahmad Fadhil)
     */
    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->name));
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($this->name, 0, 2));
    }

    /**
     * Palet warna pastel/modern yang konsisten berdasarkan nama
     */
    public function getAvatarColorAttribute(): string
    {
        $colors = [
            '#059669', // Emerald
            '#2563eb', // Blue
            '#7c3aed', // Violet
            '#d97706', // Amber
            '#dc2626', // Red
            '#0891b2', // Cyan
            '#db2777', // Pink
            '#4f46e5', // Indigo
            '#0d9488', // Teal
            '#ea580c', // Orange
        ];
        $index = abs(crc32($this->name)) % count($colors);
        return $colors[$index];
    }

    /**
     * URL Foto resmi atau null jika belum ada
     */
    public function getAvatarUrlAttribute(): ?string
    {
        if ($this->foto && file_exists(public_path($this->foto))) {
            return asset($this->foto);
        }
        if ($this->nis && file_exists(public_path('students/' . $this->nis . '.jpg'))) {
            return asset('students/' . $this->nis . '.jpg');
        }
        if ($this->nis && file_exists(public_path('students/' . $this->nis . '.png'))) {
            return asset('students/' . $this->nis . '.png');
        }
        return null;
    }
}
