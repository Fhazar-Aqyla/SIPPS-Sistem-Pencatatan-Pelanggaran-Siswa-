<?php

namespace Database\Factories;

use App\Models\Kelas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kelas>
 */
class KelasFactory extends Factory
{
    public function definition(): array
    {
        $tingkat = fake()->randomElement(['X', 'XI', 'XII']);
        $jurusan = fake()->randomElement(['RPL', 'TKJ', 'TKR', 'TPM']);
        $rombel = (string) fake()->numberBetween(1, 9);

        return [
            'tingkat' => $tingkat,
            'jurusan' => $jurusan,
            'nomor_rombel' => $rombel,
            'nama_kelas' => "{$tingkat} {$jurusan} {$rombel}-".fake()->unique()->numberBetween(10, 99),
        ];
    }
}
