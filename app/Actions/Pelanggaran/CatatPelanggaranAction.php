<?php

namespace App\Actions\Pelanggaran;

use App\Models\KategoriPelanggaran;
use App\Models\Pelanggaran;
use Illuminate\Support\Facades\DB;

class CatatPelanggaranAction
{
    /**
     * Record a student violation with an immutable point snapshot.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data, int $userId): Pelanggaran
    {
        return DB::transaction(function () use ($data, $userId) {
            $kategori = KategoriPelanggaran::findOrFail($data['kategori_id']);

            return Pelanggaran::create([
                'siswa_id' => $data['siswa_id'],
                'kategori_id' => $kategori->id,
                'poin' => $kategori->poin,
                'tanggal_kejadian' => $data['tanggal_kejadian'],
                'waktu_kejadian' => $data['waktu_kejadian'] ?? now()->format('H.i').' WIB',
                'lokasi' => $data['lokasi'] ?? 'SMK PGRI Telagasari',
                'deskripsi' => $data['deskripsi'],
                'dicatat_oleh' => $userId,
            ]);
        });
    }
}
