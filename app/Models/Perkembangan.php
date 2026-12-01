<?php

namespace App\Models;

use Database\Factories\PerkembanganFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Perkembangan extends Model
{
    /** @use HasFactory<PerkembanganFactory> */
    use HasFactory;

    protected $table = 'perkembangan';

    protected $fillable = [
        'siswa_id',
        'tanggal_pemantauan',
        'status',
        'catatan',
        'dicatat_oleh',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_pemantauan' => 'date',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    public function scopeFilterPeriode(Builder $query, ?string $periode): Builder
    {
        return match ($periode) {
            'hari_ini' => $query->whereDate('tanggal_pemantauan', today()),
            '7_hari' => $query->whereDate('tanggal_pemantauan', '>=', now()->subDays(7)),
            '30_hari' => $query->whereDate('tanggal_pemantauan', '>=', now()->subDays(30)),
            default => $query,
        };
    }
}
