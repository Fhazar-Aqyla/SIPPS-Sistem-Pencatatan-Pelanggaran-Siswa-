<?php

namespace App\Models;

use Database\Factories\SiswaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Siswa extends Model
{
    /** @use HasFactory<SiswaFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'siswa';

    protected $fillable = [
        'nis',
        'nisn',
        'nama',
        'kelas_id',
        'jenis_kelamin',
        'tahun_angkatan',
        'ttl',
        'alamat',
        'kontak_ortu',
        'status',
    ];

    /**
     * Class of the student.
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Violations recorded for the student.
     */
    public function pelanggaran(): HasMany
    {
        return $this->hasMany(Pelanggaran::class, 'siswa_id');
    }

    /**
     * Coaching sessions received by the student.
     */
    public function pembinaan(): HasMany
    {
        return $this->hasMany(Pembinaan::class, 'siswa_id');
    }

    /**
     * Growth monitoring records of the student.
     */
    public function perkembangan(): HasMany
    {
        return $this->hasMany(Perkembangan::class, 'siswa_id');
    }

    /**
     * Dynamically compute total accumulated violation points.
     */
    public function getTotalPoinAttribute(): int
    {
        if (array_key_exists('pelanggaran_sum_poin', $this->attributes)) {
            return (int) ($this->attributes['pelanggaran_sum_poin'] ?? 0);
        }

        return (int) $this->pelanggaran()->sum('poin');
    }

    /**
     * Two-letter initials for student avatar circle.
     */
    public function getInisialAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->nama)) ?: [];
        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= mb_strtoupper(mb_substr($word, 0, 1));
        }

        return $initials !== '' ? $initials : 'SW';
    }
}
