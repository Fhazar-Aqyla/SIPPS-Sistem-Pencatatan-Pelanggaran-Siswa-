<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Siswa>
 */
class SiswaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nis' => (string) fake()->unique()->numberBetween(2025001, 2026999),
            'nisn' => (string) fake()->unique()->numerify('008#######'),
            'nama' => fake()->name(),
            'kelas_id' => Kelas::factory(),
            'jenis_kelamin' => fake()->randomElement(['Laki-laki', 'Perempuan']),
            'tahun_angkatan' => fake()->randomElement(['2024', '2025', '2026']),
            'ttl' => 'Karawang, '.fake()->date('d M Y'),
            'alamat' => 'Jl. Raya Telagasari No. '.fake()->numberBetween(1, 120).', Karawang',
            'kontak_ortu' => '08'.fake()->numerify('12########'),
            'status' => 'Aktif',
        ];
    }
}
