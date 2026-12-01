<?php

namespace Database\Factories;

use App\Models\Pembinaan;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pembinaan>
 */
class PembinaanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'siswa_id' => Siswa::factory(),
            'pelanggaran_id' => null,
            'tanggal_pembinaan' => now()->toDateString(),
            'waktu_pembinaan' => '08.30 WIB',
            'lokasi' => 'Ruang BK SMK PGRI Telagasari',
            'jenis_pembinaan' => fake()->randomElement(['Konseling Individual', 'Kedisiplinan', 'Panggilan Orang Tua I']),
            'pembina_id' => User::factory(),
            'catatan' => fake()->paragraph(),
            'hasil_pembinaan' => fake()->sentence(),
            'status' => 'Tindak Lanjut',
        ];
    }
}
