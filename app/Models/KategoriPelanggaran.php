<?php

namespace App\Models;

use Database\Factories\KategoriPelanggaranFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriPelanggaran extends Model
{
    /** @use HasFactory<KategoriPelanggaranFactory> */
    use HasFactory;

    protected $table = 'kategori_pelanggaran';

    protected $fillable = [
        'nama',
        'poin',
        'deskripsi',
        'aktif',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'poin' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    /**
     * Violations under this category.
     */
    public function pelanggaran(): HasMany
    {
        return $this->hasMany(Pelanggaran::class, 'kategori_id');
    }
}
