<?php

namespace Tests\Feature;

use App\Models\KategoriPelanggaran;
use App\Models\Kelas;
use App\Models\Pelanggaran;
use App\Models\Pembinaan;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_requires_authentication(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_dashboard_renders_real_database_aggregates_and_all_panels(): void
    {
        $user = User::factory()->create(['name' => 'Guru BK SMK PGRI Telagasari']);
        $kelas = Kelas::factory()->create(['tingkat' => 'XI', 'jurusan' => 'RPL', 'nomor_rombel' => '1', 'nama_kelas' => 'XI RPL 1']);
        $siswa = Siswa::factory()->create(['kelas_id' => $kelas->id, 'nama' => 'Ahmad Rizky']);
        $kategori = KategoriPelanggaran::factory()->create(['nama' => 'Keterlambatan', 'poin' => 5, 'aktif' => true]);

        Pelanggaran::factory()->create([
            'siswa_id' => $siswa->id,
            'kategori_id' => $kategori->id,
            'poin' => 5,
            'tanggal_kejadian' => now()->toDateString(),
            'dicatat_oleh' => $user->id,
        ]);

        Pembinaan::factory()->create([
            'siswa_id' => $siswa->id,
            'tanggal_pembinaan' => now()->toDateString(),
            'pembina_id' => $user->id,
            'status' => 'Selesai',
        ]);

        $response = $this->actingAs($user)->get('/dashboard?periode=hari_ini&tren_periode=30_hari&kategori_periode=semester&angkatan_periode=30_hari');

        $response->assertStatus(200);
        $response->assertSee('Dashboard');
        $response->assertSee('Tren Pelanggaran');
        $response->assertSee('Kategori Pelanggaran Terbanyak');
        $response->assertSee('Pemantauan Pembinaan');
        $response->assertSee('Pelanggaran Berdasarkan Angkatan');
        $response->assertSee('Aktivitas Pelanggaran Terbaru');
        $response->assertSee('Ahmad Rizky');
        $response->assertSee('+100%');
    }
}
