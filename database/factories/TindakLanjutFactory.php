<?php

namespace Database\Factories;

use App\Models\Pembinaan;
use App\Models\TindakLanjut;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TindakLanjut>
 */
class TindakLanjutFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pembinaan_id' => Pembinaan::factory(),
            'tanggal' => now()->addDays(7)->toDateString(),
            'rencana' => 'Memantau kedisiplinan siswa selama satu minggu dan mengevaluasi apakah keterlambatan masih terjadi.',
            'langkah_pelaksanaan' => [
                'Pemeriksaan presensi jam gerbang pertama bersama Tim Ketertiban Sekolah setiap hari efektif pukul 06.45 WIB.',
                'Konfirmasi silang kehadiran dengan Wali Kelas setiap akhir sesi jam pelajaran ke-4.',
            ],
            'hasil' => null,
            'tanggal_diselesaikan' => null,
            'dicatat_oleh' => User::factory(),
            'status' => 'Berjalan',
        ];
    }
}
