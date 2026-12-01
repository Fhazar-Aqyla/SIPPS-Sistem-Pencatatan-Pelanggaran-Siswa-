<?php

namespace App\Models;

use Database\Factories\TindakLanjutFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TindakLanjut extends Model
{
    /** @use HasFactory<TindakLanjutFactory> */
    use HasFactory;

    protected $table = 'tindak_lanjut';

    protected $fillable = [
        'pembinaan_id',
        'tanggal',
        'rencana',
        'langkah_pelaksanaan',
        'hasil',
        'tanggal_diselesaikan',
        'dicatat_oleh',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'tanggal_diselesaikan' => 'date',
            'langkah_pelaksanaan' => 'array',
        ];
    }

    public function pembinaan(): BelongsTo
    {
        return $this->belongsTo(Pembinaan::class, 'pembinaan_id');
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    public function getKodeDokumenAttribute(): string
    {
        $year = $this->tanggal?->format('Y') ?? date('Y');

        return sprintf('TL-%s-%03d', $year, $this->id);
    }

    public function scopeFilterPeriode(Builder $query, ?string $periode): Builder
    {
        return match ($periode) {
            'hari_ini' => $query->whereDate('tanggal', today()),
            '7_hari' => $query->whereDate('tanggal', '>=', now()->subDays(7)),
            '30_hari' => $query->whereDate('tanggal', '>=', now()->subDays(30)),
            default => $query,
        };
    }
}
