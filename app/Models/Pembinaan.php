<?php

namespace App\Models;

use Database\Factories\PembinaanFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pembinaan extends Model
{
    /** @use HasFactory<PembinaanFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'pembinaan';

    protected $fillable = [
        'siswa_id',
        'pelanggaran_id',
        'tanggal_pembinaan',
        'waktu_pembinaan',
        'lokasi',
        'jenis_pembinaan',
        'pembina_id',
        'catatan',
        'hasil_pembinaan',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_pembinaan' => 'date',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function pelanggaran(): BelongsTo
    {
        return $this->belongsTo(Pelanggaran::class, 'pelanggaran_id');
    }

    public function pembina(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembina_id');
    }

    public function tindakLanjut(): HasMany
    {
        return $this->hasMany(TindakLanjut::class, 'pembinaan_id');
    }

    public function getKodeDokumenAttribute(): string
    {
        $year = $this->tanggal_pembinaan?->format('Y') ?? date('Y');

        return sprintf('PBN-%s-%03d', $year, $this->id);
    }

    public function scopeFilterPeriode(Builder $query, ?string $periode): Builder
    {
        return match ($periode) {
            'hari_ini' => $query->whereDate('tanggal_pembinaan', today()),
            '7_hari' => $query->whereDate('tanggal_pembinaan', '>=', now()->subDays(7)),
            '30_hari' => $query->whereDate('tanggal_pembinaan', '>=', now()->subDays(30)),
            default => $query,
        };
    }
}
