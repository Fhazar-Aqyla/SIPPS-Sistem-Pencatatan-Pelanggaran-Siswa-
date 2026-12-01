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

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function pelanggaran(): HasMany
    {
        return $this->hasMany(Pelanggaran::class, 'siswa_id');
    }

    public function pembinaan(): HasMany
    {
        return $this->hasMany(Pembinaan::class, 'siswa_id');
    }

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
     * Compute disciplinary threshold tier per PRD Section 4.3.
     *
     * @return array{tier: string, label: string, rekomendasi: string, badge_class: string}
     */
    public function getTingkatDisiplinAttribute(): array
    {
        $poin = $this->total_poin;

        return match (true) {
            $poin > 75 => [
                'tier' => 'Tingkat V',
                'label' => 'Kasus Berat',
                'rekomendasi' => 'Konferensi kasus dewan guru / Pengembalian kepada orang tua.',
                'badge_class' => 'bg-[#FEE2E2] text-[#DC2626]',
            ],
            $poin >= 51 => [
                'tier' => 'Tingkat IV',
                'label' => 'Kritis (SP 2)',
                'rekomendasi' => 'Surat Peringatan II (SP 2) + Skorsing pembinaan di rumah dengan tugas khusus.',
                'badge_class' => 'bg-[#FEE2E2] text-[#DC2626]',
            ],
            $poin >= 31 => [
                'tier' => 'Tingkat III',
                'label' => 'Peringatan (SP 1)',
                'rekomendasi' => 'Surat Peringatan I (SP 1) + Pemanggilan Orang Tua ke sekolah.',
                'badge_class' => 'bg-[#FEF3C7] text-[#92400E]',
            ],
            $poin >= 16 => [
                'tier' => 'Tingkat II',
                'label' => 'Sedang',
                'rekomendasi' => 'Pembinaan konseling tahap 1 & pembuatan surat pernyataan siswa.',
                'badge_class' => 'bg-[#FEF3C7] text-[#92400E]',
            ],
            default => [
                'tier' => 'Tingkat I',
                'label' => 'Ringan',
                'rekomendasi' => 'Peringatan lisan oleh Guru BK / Wali Kelas.',
                'badge_class' => 'bg-[#DCFCE7] text-[#166534]',
            ],
        };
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
