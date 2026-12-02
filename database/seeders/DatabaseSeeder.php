<?php

namespace Database\Seeders;

use App\Models\KategoriPelanggaran;
use App\Models\Kelas;
use App\Models\Pelanggaran;
use App\Models\Pembinaan;
use App\Models\Perkembangan;
use App\Models\Siswa;
use App\Models\TindakLanjut;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $guruBk = User::firstOrCreate(
            ['username' => 'gurubk'],
            [
                'name' => 'Guru BK SMK PGRI Telagasari',
                'email' => 'gurubk@smkpgritelagasari.sch.id',
                'password' => Hash::make('password123'),
                'role' => 'guru_bk',
                'foto' => 'images/app/avatar-anggia.png',
                'email_verified_at' => now(),
            ]
        );

        $dataKelas = [
            ['tingkat' => 'X', 'jurusan' => 'RPL', 'nomor_rombel' => '1', 'nama_kelas' => 'X RPL 1'],
            ['tingkat' => 'X', 'jurusan' => 'RPL', 'nomor_rombel' => '2', 'nama_kelas' => 'X RPL 2'],
            ['tingkat' => 'X', 'jurusan' => 'TKJ', 'nomor_rombel' => '1', 'nama_kelas' => 'X TKJ 1'],
            ['tingkat' => 'X', 'jurusan' => 'TKR', 'nomor_rombel' => '1', 'nama_kelas' => 'X TKR 1'],
            ['tingkat' => 'XI', 'jurusan' => 'RPL', 'nomor_rombel' => '1', 'nama_kelas' => 'XI RPL 1'],
            ['tingkat' => 'XI', 'jurusan' => 'RPL', 'nomor_rombel' => '2', 'nama_kelas' => 'XI RPL 2'],
            ['tingkat' => 'XI', 'jurusan' => 'TKJ', 'nomor_rombel' => '1', 'nama_kelas' => 'XI TKJ 1'],
            ['tingkat' => 'XI', 'jurusan' => 'TKR', 'nomor_rombel' => '2', 'nama_kelas' => 'XI TKR 2'],
            ['tingkat' => 'XII', 'jurusan' => 'RPL', 'nomor_rombel' => '1', 'nama_kelas' => 'XII RPL 1'],
            ['tingkat' => 'XII', 'jurusan' => 'TKJ', 'nomor_rombel' => '1', 'nama_kelas' => 'XII TKJ 1'],
            ['tingkat' => 'XII', 'jurusan' => 'TPM', 'nomor_rombel' => '1', 'nama_kelas' => 'XII TPM 1'],
            ['tingkat' => 'XII', 'jurusan' => 'TKR', 'nomor_rombel' => '1', 'nama_kelas' => 'XII TKR 1'],
        ];

        $kelasIds = [];
        foreach ($dataKelas as $item) {
            $kelas = Kelas::firstOrCreate(['nama_kelas' => $item['nama_kelas']], $item);
            $kelasIds[] = $kelas->id;
        }

        $kategoriSeed = [
            ['nama' => 'Keterlambatan', 'poin' => 5, 'deskripsi' => 'Datang melebihi bel masuk sekolah (pukul 07.00 WIB).', 'aktif' => true],
            ['nama' => 'Atribut', 'poin' => 5, 'deskripsi' => 'Tidak mengenakan dasi, sabuk sekolah, atau kaos kaki sesuai ketentuan.', 'aktif' => true],
            ['nama' => 'Ketertiban', 'poin' => 10, 'deskripsi' => 'Rambut tidak rapi bagi siswa putra, baju dikeluarkan, atau membuat gaduh di kelas.', 'aktif' => true],
            ['nama' => 'Ketidakhadiran', 'poin' => 10, 'deskripsi' => 'Tidak hadir tanpa surat dokter atau keterangan resmi dari orang tua/wali.', 'aktif' => true],
            ['nama' => 'Meninggalkan Sekolah', 'poin' => 20, 'deskripsi' => 'Keluar lingkungan sekolah pada jam pelajaran berlangsung tanpa izin piket.', 'aktif' => true],
            ['nama' => 'Pelanggaran Berat', 'poin' => 50, 'deskripsi' => 'Membawa/menghisap rokok, perkelahian, atau pelanggaran tata tertib berat.', 'aktif' => true],
            ['nama' => 'Lainnya', 'poin' => 5, 'deskripsi' => 'Pelanggaran tata tertib ringan lainnya berdasarkan evaluasi Guru BK.', 'aktif' => true],
        ];

        $kategoriModels = [];
        foreach ($kategoriSeed as $kat) {
            $kategoriModels[] = KategoriPelanggaran::firstOrCreate(['nama' => $kat['nama']], $kat);
        }

        $daftarSiswa = [
            ['2025001', 'Ahmad Rizky Pratama', 'Laki-laki', 'Aktif'],
            ['2025002', 'Dina Lestari Putri', 'Perempuan', 'Aktif'],
            ['2025003', 'Rizwan Maulana', 'Laki-laki', 'Aktif'],
            ['2025004', 'Siti Nurhaliza', 'Perempuan', 'Aktif'],
            ['2025005', 'Bagus Setiawan', 'Laki-laki', 'Aktif'],
            ['2025006', 'Nadia Kartika Sari', 'Perempuan', 'Aktif'],
            ['2025007', 'Fajar Ramadhan', 'Laki-laki', 'Aktif'],
            ['2025008', 'Aulia Rahmawati', 'Perempuan', 'Aktif'],
            ['2025009', 'Dimas Prasetyo', 'Laki-laki', 'Stop'],
            ['2025010', 'Putri Maharani', 'Perempuan', 'Aktif'],
            ['2025011', 'Hendra Wijaya', 'Laki-laki', 'Aktif'],
            ['2025012', 'Rani Kusuma Dewi', 'Perempuan', 'Aktif'],
            ['2025013', 'Galih Permana', 'Laki-laki', 'Aktif'],
            ['2025014', 'Tari Anggraini', 'Perempuan', 'Aktif'],
            ['2025015', 'Ilham Saputra', 'Laki-laki', 'Aktif'],
            ['2025016', 'Melati Puspita', 'Perempuan', 'Aktif'],
            ['2025017', 'Yoga Aditya', 'Laki-laki', 'Aktif'],
            ['2025018', 'Vina Oktaviani', 'Perempuan', 'Aktif'],
            ['2025019', 'Kevin Kurniawan', 'Laki-laki', 'Aktif'],
            ['2025020', 'Zahra Amalia', 'Perempuan', 'Aktif'],
            ['2025021', 'Bayu Nugroho', 'Laki-laki', 'Aktif'],
            ['2025022', 'Laila Fitriani', 'Perempuan', 'Aktif'],
            ['2025023', 'Reza Pahlevi', 'Laki-laki', 'Aktif'],
            ['2025024', 'Nisa Fauziah', 'Perempuan', 'Aktif'],
            ['2025025', 'Taufik Hidayat', 'Laki-laki', 'Aktif'],
            ['2025026', 'Cindy Permatasari', 'Perempuan', 'Aktif'],
            ['2025027', 'Arif Rahman Hakim', 'Laki-laki', 'Stop'],
            ['2025028', 'Salsa Nabila', 'Perempuan', 'Aktif'],
            ['2025029', 'Iqbal Maulana Yusuf', 'Laki-laki', 'Aktif'],
            ['2025030', 'Maya Safitri', 'Perempuan', 'Aktif'],
        ];

        $siswaModels = [];
        foreach ($daftarSiswa as $index => [$nis, $nama, $jk, $status]) {
            $kelasId = $kelasIds[$index % count($kelasIds)];
            $siswaModels[] = Siswa::firstOrCreate(
                ['nis' => $nis],
                [
                    'nisn' => '008'.str_pad((string) ($index + 1001), 7, '0', STR_PAD_LEFT),
                    'nama' => $nama,
                    'kelas_id' => $kelasId,
                    'jenis_kelamin' => $jk,
                    'tahun_angkatan' => $index % 3 === 0 ? '2026' : ($index % 3 === 1 ? '2025' : '2024'),
                    'ttl' => 'Karawang, '.(10 + ($index % 18)).' Mei 200'.(7 + ($index % 3)),
                    'alamat' => 'Jl. Raya Telagasari No. '.(12 + $index).', RT 0'.(($index % 4) + 1).'/RW 02, Karawang',
                    'kontak_ortu' => '0812-3456-78'.str_pad((string) ($index + 10), 2, '0', STR_PAD_LEFT).' (Wali Murid)',
                    'status' => $status,
                ]
            );
        }

        if (Pelanggaran::count() === 0) {
            $deskripsiMap = [
                'Keterlambatan' => 'Terlambat masuk sekolah lebih dari 15 menit setelah bel pukul 07.00 WIB.',
                'Atribut' => 'Tidak memakai dasi dan sabuk standar sekolah saat apel pagi.',
                'Ketertiban' => 'Baju seragam dikeluarkan di luar jam olahraga dan belum dirapikan.',
                'Ketidakhadiran' => 'Tidak mengikuti kegiatan belajar mengajar tanpa keterangan resmi.',
                'Meninggalkan Sekolah' => 'Meninggalkan area sekolah sebelum jam pulang tanpa izin guru piket.',
                'Pelanggaran Berat' => 'Kedapatan membawa rokok di lingkungan belakang bengkel.',
                'Lainnya' => 'Menggunakan ponsel saat jam pelajaran berlangsung tanpa izin guru.',
            ];

            $pelanggaranList = [];
            for ($i = 0; $i < 42; $i++) {
                $siswa = $siswaModels[$i % count($siswaModels)];
                $kategori = $kategoriModels[$i % count($kategoriModels)];
                // Distribute across today, yesterday, last 7 days, and Jul-Nov academic semester
                $daysAgo = match (true) {
                    $i < 7 => 0,
                    $i < 12 => 1,
                    $i < 22 => ($i % 6) + 1,
                    $i < 27 => 18,
                    $i < 32 => 45,
                    $i < 37 => 78,
                    default => 120,
                };

                $pelanggaranList[] = Pelanggaran::create([
                    'siswa_id' => $siswa->id,
                    'kategori_id' => $kategori->id,
                    'poin' => $kategori->poin,
                    'tanggal_kejadian' => now()->subDays($daysAgo)->toDateString(),
                    'waktu_kejadian' => '07.'.str_pad((string) (10 + ($i % 45)), 2, '0', STR_PAD_LEFT).' WIB',
                    'lokasi' => 'SMK PGRI Telagasari',
                    'deskripsi' => $deskripsiMap[$kategori->nama] ?? 'Pelanggaran tata tertib sekolah.',
                    'dicatat_oleh' => $guruBk->id,
                ]);
            }

            $jenisList = ['Konseling Individual', 'Kedisiplinan', 'Panggilan Orang Tua I', 'Bimbingan Sikap'];
            for ($j = 0; $j < 18; $j++) {
                $pel = $pelanggaranList[$j];
                $statusPembinaan = $j < 12 ? 'Selesai' : 'Tindak Lanjut';

                $pembinaan = Pembinaan::create([
                    'siswa_id' => $pel->siswa_id,
                    'pelanggaran_id' => $pel->id,
                    'tanggal_pembinaan' => now()->subDays($j % 14)->toDateString(),
                    'waktu_pembinaan' => '08.30 WIB',
                    'lokasi' => 'Ruang BK SMK PGRI Telagasari',
                    'jenis_pembinaan' => $jenisList[$j % count($jenisList)],
                    'pembina_id' => $guruBk->id,
                    'catatan' => 'Guru BK berdiskusi dengan siswa mengenai penyebab pelanggaran dan memberikan pengarahan tentang pentingnya kedisiplinan serta komitmen perbaikan diri.',
                    'hasil_pembinaan' => 'Siswa berkomitmen hadir lebih awal dan mematuhi tata tertib sekolah selama masa pemantauan.',
                    'status' => $statusPembinaan,
                ]);

                if ($statusPembinaan === 'Tindak Lanjut' || $j % 3 === 0) {
                    $isDone = $statusPembinaan === 'Selesai';
                    TindakLanjut::create([
                        'pembinaan_id' => $pembinaan->id,
                        'tanggal' => now()->addDays(5 - ($j % 4))->toDateString(),
                        'rencana' => 'Memantau kedisiplinan siswa selama satu minggu dan mengevaluasi apakah keterlambatan masih terjadi.',
                        'langkah_pelaksanaan' => [
                            'Pemeriksaan presensi jam gerbang pertama bersama Tim Ketertiban Sekolah setiap hari efektif pukul 06.45 WIB.',
                            'Konfirmasi silang kehadiran dengan Wali Kelas setiap akhir sesi jam pelajaran ke-4.',
                            'Konsultasi singkat evaluatif di Ruang BK jika terjadi indikasi pelanggaran berulang.',
                        ],
                        'hasil' => $isDone ? 'Siswa menunjukkan peningkatan disiplin dan tidak mengulangi pelanggaran selama masa evaluasi.' : null,
                        'tanggal_diselesaikan' => $isDone ? now()->subDays(1)->toDateString() : null,
                        'dicatat_oleh' => $guruBk->id,
                        'status' => $isDone ? 'Selesai' : ($j % 2 === 0 ? 'Berjalan' : 'Belum'),
                    ]);
                }
            }

            $statuses = ['Membaik', 'Membaik', 'Perhatian', 'Membaik', 'Belum mulai'];
            for ($k = 0; $k < 15; $k++) {
                $siswa = $siswaModels[$k];
                $status = $statuses[$k % count($statuses)];

                Perkembangan::create([
                    'siswa_id' => $siswa->id,
                    'tanggal_pemantauan' => now()->subDays($k * 2)->toDateString(),
                    'status' => $status,
                    'catatan' => match ($status) {
                        'Membaik' => 'Siswa menunjukkan peningkatan kedisiplinan yang baik berdasarkan pemantauan terpadu selama satu minggu.',
                        'Perhatian' => 'Siswa masih perlu pendampingan berkala terkait ketepatan waktu hadir di jam pertama.',
                        default => 'Siswa baru dijadwalkan untuk evaluasi periode pemantauan berikutnya.',
                    },
                    'dicatat_oleh' => $guruBk->id,
                ]);
            }
        }
    }
}
