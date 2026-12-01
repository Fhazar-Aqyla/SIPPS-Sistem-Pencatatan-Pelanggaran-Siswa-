<?php

namespace Tests\Feature;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class MasterAndSiswaTest extends TestCase
{
    use RefreshDatabase;

    public function test_master_kategori_and_kelas_crud_work(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/master/kategori', [
                'nama' => 'Atribut Tidak Lengkap',
                'poin' => 5,
                'deskripsi' => 'Tidak memakai dasi',
                'aktif' => '1',
            ])
            ->assertRedirect('/master/kategori');

        $this->assertDatabaseHas('kategori_pelanggaran', [
            'nama' => 'Atribut Tidak Lengkap',
            'poin' => 5,
        ]);

        $this->actingAs($user)
            ->post('/master/kelas', [
                'tingkat' => 'XI',
                'jurusan' => 'RPL',
                'nomor_rombel' => '1',
            ])
            ->assertRedirect('/master/kelas');

        $this->assertDatabaseHas('kelas', [
            'nama_kelas' => 'XI RPL 1',
        ]);

        $this->actingAs($user)->get('/master/kategori')->assertStatus(200)->assertSee('Atribut Tidak Lengkap');
        $this->actingAs($user)->get('/master/kelas')->assertStatus(200)->assertSee('XI RPL 1');
    }

    public function test_siswa_crud_detail_and_csv_import_work(): void
    {
        $user = User::factory()->create();
        $kelas = Kelas::factory()->create([
            'tingkat' => 'X',
            'jurusan' => 'RPL',
            'nomor_rombel' => '1',
            'nama_kelas' => 'X RPL 1',
        ]);

        $this->actingAs($user)
            ->post('/siswa', [
                'nis' => '2026001',
                'nama' => 'Ahmad Rizky',
                'kelas_id' => $kelas->id,
                'jenis_kelamin' => 'Laki-laki',
                'status' => 'Aktif',
            ])
            ->assertRedirect('/siswa');

        $siswa = Siswa::where('nis', '2026001')->firstOrFail();

        $this->actingAs($user)
            ->get("/siswa/{$siswa->id}")
            ->assertStatus(200)
            ->assertSee('Ahmad Rizky')
            ->assertSee('Informasi umum');

        $csvContent = "NIS,Nama Siswa,Kelas,Jenis Kelamin,Status,Kontak Ortu,Alamat\n"
            ."2026002,Dina Lestari,X RPL 1,Perempuan,Aktif,08123456789,Karawang\n";
        $file = UploadedFile::fake()->createWithContent('siswa.csv', $csvContent);

        $this->actingAs($user)
            ->post('/siswa/import', ['file' => $file])
            ->assertRedirect('/siswa');

        $this->assertDatabaseHas('siswa', ['nis' => '2026002', 'nama' => 'Dina Lestari']);

        $this->actingAs($user)
            ->delete("/siswa/{$siswa->id}")
            ->assertRedirect('/siswa');

        $this->assertSoftDeleted('siswa', ['id' => $siswa->id]);
    }
}
