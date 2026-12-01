<?php

namespace Database\Factories;

use App\Models\KategoriPelanggaran;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KategoriPelanggaran>
 */
class KategoriPelanggaranFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => fake()->randomElement(['Keterlambatan', 'Atribut', 'Ketertiban', 'Ketidakhadiran', 'Lainnya']),
            'poin' => fake()->randomElement([5, 10, 20]),
            'deskripsi' => fake()->sentence(),
            'aktif' => true,
        ];
    }
}
