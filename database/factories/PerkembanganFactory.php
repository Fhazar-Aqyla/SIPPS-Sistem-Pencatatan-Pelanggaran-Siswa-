<?php

namespace Database\Factories;

use App\Models\Perkembangan;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Perkembangan>
 */
class PerkembanganFactory extends Factory
{
    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::factory(),
            'tanggal_pemantauan' => now()->toDateString(),
            'status' => fake()->randomElement(['Membaik', 'Perhatian', 'Belum mulai']),
            'catatan' => fake()->sentence(),
            'dicatat_oleh' => User::factory(),
        ];
    }
}
