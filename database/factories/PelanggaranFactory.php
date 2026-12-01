<?php

namespace Database\Factories;

use App\Models\KategoriPelanggaran;
use App\Models\Pelanggaran;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pelanggaran>
 */
class PelanggaranFactory extends Factory
{
    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::factory(),
            'kategori_id' => KategoriPelanggaran::factory(),
            'poin' => 5,
            'tanggal_kejadian' => now()->toDateString(),
            'waktu_kejadian' => '07.15 WIB',
            'lokasi' => 'SMK PGRI Telagasari',
            'deskripsi' => fake()->sentence(),
            'dicatat_oleh' => User::factory(),
        ];
    }
}
