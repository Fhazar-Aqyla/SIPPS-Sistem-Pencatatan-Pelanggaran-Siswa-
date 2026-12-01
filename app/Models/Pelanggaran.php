<?php

namespace App\Models;

use Database\Factories\PelanggaranFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pelanggaran extends Model
{
    /** @use HasFactory<PelanggaranFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'pelanggaran';

    protected $fillable = [
        'siswa_id',
        'kategori_id',
        'poin',
        'tanggal_kejadian',
        'waktu_kejadian',
        'lokasi',
        'deskripsi',
        'dicatat_oleh',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_kejadian' => 'date',
            'poin' => 'integer',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriPelanggaran::class, 'kategori_id');
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    public function pembinaan(): HasMany
    {
        return $this->hasMany(Pembinaan::class, 'pelanggaran_id');
    }

    /**
     * Formatted document code (e.g. PLG-2026-001).
     */
    public function getKodeDokumenAttribute(): string
    {
        $year = $this->tanggal_kejadian?->format('Y') ?? date('Y');

        return sprintf('PLG-%s-%03d', $year, $this->id);
    }

    /**
     * Filter violations by period key.
     */
    public function scopeFilterPeriode(Builder $query, ?string $periode): Builder
    {
        return match ($periode) {
            'hari_ini' => $query->whereDate('tanggal_kejadian', today()),
            '7_hari' => $query->whereDate('tanggal_kejadian', '>=', now()->subDays(7)),
            '30_hari' => $query->whereDate('tanggal_kejadian', '>=', now()->subDays(30)),
            default => $query,
        };
    }
}
