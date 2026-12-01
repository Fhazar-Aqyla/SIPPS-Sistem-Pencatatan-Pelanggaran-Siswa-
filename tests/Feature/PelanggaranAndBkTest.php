<?php

namespace Tests\Feature;

use App\Models\KategoriPelanggaran;
use App\Models\Kelas;
use App\Models\Pelanggaran;
use App\Models\Pembinaan;
use App\Models\Perkembangan;
use App\Models\Siswa;
use App\Models\TindakLanjut;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PelanggaranAndBkTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelanggaran_snapshot_point_remains_immutable_when_master_changes(): void
    {
        $user = User::factory()->create();
        $kelas = Kelas::factory()->create();
        $siswa = Siswa::factory()->create(['kelas_id' => $kelas->id]);
        $kategori = KategoriPelanggaran::factory()->create(['nama' => 'Keterlambatan', 'poin' => 5]);

        $this->actingAs($user)
            ->post('/pelanggaran', [
                'siswa_id' => $siswa->id,
                'kategori_id' => $kategori->id,
                'tanggal_kejadian' => now()->toDateString(),
                'deskripsi' => 'Terlambat masuk gerbang pukul 07.20 WIB',
            ])
            ->assertRedirect();

        // Master point changes later
        $kategori->update(['poin' => 25]);

        $pelanggaran = Pelanggaran::firstOrFail();
        $this->assertSame(5, $pelanggaran->poin);
        $this->assertSame(5, $siswa->fresh()->total_poin);

        $this->actingAs($user)->get("/pelanggaran/{$pelanggaran->id}")
            ->assertStatus(200)
            ->assertSee('+5 Poin Pelanggaran');
    }

    public function test_pembinaan_tindak_lanjut_and_perkembangan_flows_and_exports_work(): void
    {
        $user = User::factory()->create();
        $kelas = Kelas::factory()->create();
        $siswa = Siswa::factory()->create(['kelas_id' => $kelas->id]);
        $kategori = KategoriPelanggaran::factory()->create(['nama' => 'Keterlambatan', 'poin' => 10]);

        $pelanggaran = Pelanggaran::factory()->create([
            'siswa_id' => $siswa->id,
            'kategori_id' => $kategori->id,
            'poin' => 10,
            'dicatat_oleh' => $user->id,
        ]);

        $this->actingAs($user)->post('/pembinaan', [
            'siswa_id' => $siswa->id,
            'pelanggaran_id' => $pelanggaran->id,
            'tanggal_pembinaan' => now()->toDateString(),
            'jenis_pembinaan' => 'Konseling Individual',
            'status' => 'Tindak Lanjut',
            'catatan' => 'Diskusi kedisiplinan siswa',
        ])->assertRedirect();

        $pembinaan = Pembinaan::firstOrFail();

        $this->actingAs($user)->get("/pembinaan/{$pembinaan->id}")->assertStatus(200)->assertSee('Ringkasan Pembinaan');
        $this->actingAs($user)->get("/pembinaan/{$pembinaan->id}/surat-panggilan")->assertStatus(200);

        $this->actingAs($user)->post('/tindak-lanjut', [
            'pembinaan_id' => $pembinaan->id,
            'tanggal' => now()->addDays(5)->toDateString(),
            'rencana' => 'Pantau jam hadir selama 1 minggu',
            'status' => 'Berjalan',
        ])->assertRedirect();

        $tindakLanjut = TindakLanjut::firstOrFail();

        $this->actingAs($user)->put("/tindak-lanjut/{$tindakLanjut->id}", [
            'complete_action' => '1',
            'tanggal_diselesaikan' => now()->toDateString(),
            'hasil' => 'Siswa sudah hadir tepat waktu setiap hari',
        ])->assertRedirect();

        $this->assertSame('Selesai', $tindakLanjut->fresh()->status);
        $this->assertSame('Selesai', $pembinaan->fresh()->status);

        $this->actingAs($user)->post('/perkembangan', [
            'siswa_id' => $siswa->id,
            'tanggal_pemantauan' => now()->toDateString(),
            'status' => 'Membaik',
            'catatan' => 'Perilaku menunjukkan peningkatan positif',
        ])->assertRedirect();

        $perkembangan = Perkembangan::firstOrFail();
        $this->actingAs($user)->get("/perkembangan/{$perkembangan->id}")->assertStatus(200)->assertSee('Ringkasan Perkembangan');

        $this->actingAs($user)->get('/pelanggaran/export/excel')->assertStatus(200);
        $this->actingAs($user)->get('/pelanggaran/export/pdf')->assertStatus(200);
        $this->actingAs($user)->get('/pelanggaran/import/template')->assertStatus(200);
        $this->actingAs($user)->get('/pembinaan/export/pdf')->assertStatus(200);

        $this->actingAs($user)->delete("/pelanggaran/{$pelanggaran->id}")->assertRedirect('/pelanggaran');
        $this->assertSoftDeleted('pelanggaran', ['id' => $pelanggaran->id]);
    }
}
