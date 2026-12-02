# SIPPS — Database Schema & Migration Specification
**Spesifikasi Skema Basis Data, Relasi Eloquent, dan Data Seeder**

---

| Properti | Detail |
| :--- | :--- |
| **DBMS** | MySQL 8.0+ / MariaDB 10.6+ |
| **Collation & Engine** | `utf8mb4_unicode_ci` / InnoDB |
| **ORM Framework** | Laravel Eloquent (Laravel 11.x / 12.x) |
| **Konvensi Penamaan** | Bahasa Indonesia untuk entitas domain sekolah (`siswa`, `kelas`, `pelanggaran`), snake_case untuk kolom |
| **Integritas Referensial**| Foreign Key Constraints dengan strategi `cascadeOnDelete` atau `restrictOnDelete` |

---

## 1. Diagram Hubungan Entitas (Entity Relationship Diagram - ERD)

```mermaid
erDiagram
    USERS ||--o{ PELANGGARAN : "mencatat"
    USERS ||--o{ PEMBINAAN : "membina"
    USERS ||--o{ PERKEMBANGAN : "memantau"
    
    KELAS ||--o{ SISWA : "memiliki"
    
    SISWA ||--o{ PELANGGARAN : "melakukan"
    SISWA ||--o{ PEMBINAAN : "menerima"
    SISWA ||--o{ PERKEMBANGAN : "memiliki rekam"
    
    KATEGORI_PELANGGARAN ||--o{ PELANGGARAN : "mengklasifikasikan"
    
    PEMBINAAN ||--o{ TINDAK_LANJUT : "menghasilkan"

    USERS {
        bigint id PK
        string name
        string username UK
        string email UK
        string password
        string role
        timestamp created_at
    }

    KELAS {
        bigint id PK
        string tingkat
        string jurusan
        string nomor_rombel
        string nama_kelas UK
        timestamp created_at
    }

    SISWA {
        bigint id PK
        string nis UK
        string nama
        bigint kelas_id FK
        enum jenis_kelamin
        enum status
        timestamp deleted_at
        timestamp created_at
    }

    KATEGORI_PELANGGARAN {
        bigint id PK
        string nama
        integer poin
        text deskripsi
        boolean aktif
        timestamp created_at
    }

    PELANGGARAN {
        bigint id PK
        bigint siswa_id FK
        bigint kategori_id FK
        integer poin
        date tanggal_kejadian
        text deskripsi
        bigint dicatat_oleh FK
        timestamp deleted_at
        timestamp created_at
    }

    PEMBINAAN {
        bigint id PK
        bigint siswa_id FK
        date tanggal_pembinaan
        string jenis_pembinaan
        bigint pembina_id FK
        text catatan
        enum status
        timestamp deleted_at
        timestamp created_at
    }

    TINDAK_LANJUT {
        bigint id PK
        bigint pembinaan_id FK
        date tanggal
        text rencana
        text hasil
        enum status
        timestamp created_at
    }

    PERKEMBANGAN {
        bigint id PK
        bigint siswa_id FK
        date tanggal_pemantauan
        enum status
        text catatan
        bigint dicatat_oleh FK
        timestamp created_at
    }
```

---

## 2. Definisi Detail Tabel & Skema Migrasi

### 2.1 Tabel `users`
Menyimpan akun pengguna sistem (Guru BK dan Administrator).

| Nama Kolom | Tipe Data | Modifiers | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `AUTO_INCREMENT, PRIMARY KEY` | ID Pengguna |
| `name` | `VARCHAR(150)` | `NOT NULL` | Nama lengkap (contoh: "Guru BK SMK PGRI Telagasari") |
| `username` | `VARCHAR(50)` | `UNIQUE, NOT NULL` | Username untuk login (misal: "gurubk") |
| `email` | `VARCHAR(100)` | `UNIQUE, NOT NULL` | Email resmi untuk pemulihan password |
| `password` | `VARCHAR(255)` | `NOT NULL` | Hash password (Argon2id/Bcrypt) |
| `role` | `VARCHAR(30)` | `DEFAULT 'guru_bk'` | Peran pengguna (`guru_bk`, `admin`, `guru`) |
| `avatar` | `VARCHAR(255)` | `NULLABLE` | Path berkas foto profil |
| `remember_token` | `VARCHAR(100)`| `NULLABLE` | Token sesi "Ingat Saya" |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Waktu pembuatan |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Waktu pembaruan |

---

### 2.2 Tabel `kelas`
Menyimpan data master kelas dan rombel di SMK PGRI Telagasari.

| Nama Kolom | Tipe Data | Modifiers | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `AUTO_INCREMENT, PRIMARY KEY` | ID Kelas |
| `tingkat` | `VARCHAR(10)` | `NOT NULL` | Jenjang tingkatan (`X`, `XI`, `XII`) |
| `jurusan` | `VARCHAR(30)` | `NOT NULL` | Jurusan keahlian (`RPL`, `TKJ`, `TKR`, `TPM`, dll.) |
| `nomor_rombel` | `VARCHAR(10)` | `NOT NULL` | Nomor rombongan belajar (`1`, `2`, `3`) |
| `nama_kelas` | `VARCHAR(50)` | `UNIQUE, NOT NULL` | Label kelas lengkap (misal: "XI RPL 1") |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Waktu pembuatan |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Waktu pembaruan |

---

### 2.3 Tabel `siswa`
Menyimpan data induk peserta didik.

| Nama Kolom | Tipe Data | Modifiers | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `AUTO_INCREMENT, PRIMARY KEY` | ID Siswa |
| `nis` | `VARCHAR(20)` | `UNIQUE, NOT NULL, INDEX` | Nomor Induk Siswa (misal: "2025001") |
| `nisn` | `VARCHAR(20)` | `NULLABLE, UNIQUE` | Nomor Induk Siswa Nasional |
| `nama` | `VARCHAR(150)` | `NOT NULL, INDEX` | Nama lengkap siswa |
| `kelas_id` | `BIGINT UNSIGNED` | `NOT NULL, FOREIGN KEY` | Relasi ke `kelas.id` (onDelete: restrict) |
| `jenis_kelamin` | `ENUM('Laki-laki', 'Perempuan')` | `NOT NULL` | Jenis kelamin |
| `kontak_ortu` | `VARCHAR(30)` | `NULLABLE` | Nomor WhatsApp/Telepon wali murid |
| `status` | `ENUM('Aktif', 'Stop', 'Lulus')` | `DEFAULT 'Aktif'` | Status keaktifan siswa di sekolah |
| `deleted_at` | `TIMESTAMP` | `NULLABLE` | Soft delete timestamp |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Waktu pembuatan |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Waktu pembaruan |

---

### 2.4 Tabel `kategori_pelanggaran`
Master daftar tata tertib, jenis pelanggaran, dan bobot poin standarnya.

| Nama Kolom | Tipe Data | Modifiers | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `AUTO_INCREMENT, PRIMARY KEY` | ID Kategori |
| `nama` | `VARCHAR(100)` | `NOT NULL` | Nama (misal: "Ketidakhadiran", "Keterlambatan") |
| `poin` | `INTEGER UNSIGNED` | `NOT NULL` | Bobot poin default (misal: 5, 10, 20) |
| `deskripsi` | `TEXT` | `NULLABLE` | Penjelasan ketentuan tata tertib |
| `aktif` | `BOOLEAN` | `DEFAULT TRUE` | Status aktif untuk pemilihan di form |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Waktu pembuatan |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Waktu pembaruan |

---

### 2.5 Tabel `pelanggaran`
Mencatat setiap transaksi pelanggaran kedisiplinan yang terjadi.

| Nama Kolom | Tipe Data | Modifiers | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `AUTO_INCREMENT, PRIMARY KEY` | ID Transaksi Pelanggaran |
| `siswa_id` | `BIGINT UNSIGNED` | `NOT NULL, FOREIGN KEY, INDEX` | Relasi ke `siswa.id` (onDelete: cascade) |
| `kategori_id` | `BIGINT UNSIGNED` | `NOT NULL, FOREIGN KEY, INDEX` | Relasi ke `kategori_pelanggaran.id` |
| `poin` | `INTEGER UNSIGNED` | `NOT NULL` | **Snapshot poin** saat dicatat (immutable) |
| `tanggal_kejadian`| `DATE` | `NOT NULL, INDEX` | Tanggal kejadian pelanggaran |
| `deskripsi` | `TEXT` | `NOT NULL` | Kronologi / detail kejadian spesifik |
| `dicatat_oleh` | `BIGINT UNSIGNED` | `NOT NULL, FOREIGN KEY` | Relasi ke `users.id` (Guru BK pencatat) |
| `deleted_at` | `TIMESTAMP` | `NULLABLE` | Soft delete timestamp |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Waktu pembuatan |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Waktu pembaruan |

---

### 2.6 Tabel `pembinaan`
Mencatat sesi bimbingan konseling tatap muka dengan siswa.

| Nama Kolom | Tipe Data | Modifiers | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `AUTO_INCREMENT, PRIMARY KEY` | ID Sesi Pembinaan |
| `siswa_id` | `BIGINT UNSIGNED` | `NOT NULL, FOREIGN KEY, INDEX` | Relasi ke `siswa.id` |
| `tanggal_pembinaan`| `DATE` | `NOT NULL, INDEX` | Tanggal sesi konseling dilaksanakan |
| `jenis_pembinaan` | `VARCHAR(100)` | `NOT NULL` | Jenis (Konseling Individual, Panggilan I, dll.) |
| `pembina_id` | `BIGINT UNSIGNED` | `NOT NULL, FOREIGN KEY` | Relasi ke `users.id` (Guru BK pendamping) |
| `catatan` | `TEXT` | `NULLABLE` | Catatan proses konseling dan pengakuan siswa |
| `status` | `ENUM('Selesai', 'Tindak Lanjut')` | `DEFAULT 'Tindak Lanjut'` | Status penyelesaian kasus |
| `deleted_at` | `TIMESTAMP` | `NULLABLE` | Soft delete timestamp |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Waktu pembuatan |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Waktu pembaruan |

---

### 2.7 Tabel `tindak_lanjut`
Mencatat rencana aksi lanjutan dan evaluasi dari kasus pembinaan yang belum tuntas.

| Nama Kolom | Tipe Data | Modifiers | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `AUTO_INCREMENT, PRIMARY KEY` | ID Tindak Lanjut |
| `pembinaan_id` | `BIGINT UNSIGNED` | `NOT NULL, FOREIGN KEY, INDEX` | Relasi ke `pembinaan.id` (onDelete: cascade) |
| `tanggal` | `DATE` | `NOT NULL` | Target tanggal evaluasi tindakan |
| `rencana` | `TEXT` | `NOT NULL` | Rencana aksi (mis: Surat Panggilan Orang Tua) |
| `hasil` | `TEXT` | `NULLABLE` | Realisasi / hasil setelah tindakan dijalankan |
| `status` | `ENUM('Belum', 'Berjalan', 'Selesai')`| `DEFAULT 'Belum'` | Status progres tindakan |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Waktu pembuatan |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Waktu pembaruan |

---

### 2.8 Tabel `perkembangan`
Mencatat evaluasi berkala perubahan sikap dan karakter siswa (*Growth Monitoring*).

| Nama Kolom | Tipe Data | Modifiers | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `AUTO_INCREMENT, PRIMARY KEY` | ID Perkembangan |
| `siswa_id` | `BIGINT UNSIGNED` | `NOT NULL, FOREIGN KEY, INDEX` | Relasi ke `siswa.id` |
| `tanggal_pemantauan`| `DATE` | `NOT NULL` | Tanggal evaluasi dilakukan |
| `status` | `ENUM('Membaik', 'Perhatian', 'Belum mulai')` | `NOT NULL` | Status evaluasi perilaku |
| `catatan` | `TEXT` | `NULLABLE` | Observasi perkembangan siswa di kelas |
| `dicatat_oleh` | `BIGINT UNSIGNED` | `NOT NULL, FOREIGN KEY` | Relasi ke `users.id` |
| `created_at` | `TIMESTAMP` | `NULLABLE` | Waktu pembuatan |
| `updated_at` | `TIMESTAMP` | `NULLABLE` | Waktu pembaruan |

---

## 3. Relasi Model Eloquent Laravel

### Model `Siswa` (`app/Models/Siswa.php`)
```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    use SoftDeletes;

    protected $table = 'siswa';
    protected $fillable = ['nis', 'nisn', 'nama', 'kelas_id', 'jenis_kelamin', 'kontak_ortu', 'status'];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function pelanggaran(): HasMany
    {
        return $this->hasMany(Pelanggaran::class, 'siswa_id');
    }

    public function pembinaan(): HasMany
    {
        return $this->hasMany(Pembinaan::class, 'siswa_id');
    }

    public function perkembangan(): HasMany
    {
        return $this->hasMany(Perkembangan::class, 'siswa_id');
    }

    // Helper kalkulasi total akumulasi poin
    public function getTotalPoinAttribute(): int
    {
        return (int) $this->pelanggaran()->sum('poin');
    }
}
```

### Model `Pelanggaran` (`app/Models/Pelanggaran.php`)
```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pelanggaran extends Model
{
    use SoftDeletes;

    protected $table = 'pelanggaran';
    protected $fillable = ['siswa_id', 'kategori_id', 'poin', 'tanggal_kejadian', 'deskripsi', 'dicatat_oleh'];
    protected $casts = [
        'tanggal_kejadian' => 'date',
        'poin'             => 'integer',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriPelanggaran::class, 'kategori_id');
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    public function scopeFilterPeriode($query, $periode)
    {
        return match($periode) {
            'hari_ini' => $query->whereDate('tanggal_kejadian', today()),
            '7_hari'   => $query->whereDate('tanggal_kejadian', '>=', now()->subDays(7)),
            '30_hari'  => $query->whereDate('tanggal_kejadian', '>=', now()->subDays(30)),
            default    => $query,
        };
    }
}
```

---

## 4. Master Data Seeders (`database/seeders/DatabaseSeeder.php`)

### 4.1 Akun Default Guru BK
```php
User::create([
    'name'     => 'Guru BK SMK PGRI Telagasari',
    'username' => 'gurubk',
    'email'    => 'gurubk@smkpgritelagasari.sch.id',
    'password' => bcrypt('password123'),
    'role'     => 'guru_bk',
]);
```

### 4.2 Master Kelas SMK PGRI Telagasari
```php
$dataKelas = [
    ['tingkat' => 'X',   'jurusan' => 'RPL', 'nomor_rombel' => '1', 'nama_kelas' => 'X RPL 1'],
    ['tingkat' => 'X',   'jurusan' => 'TKJ', 'nomor_rombel' => '1', 'nama_kelas' => 'X TKJ 1'],
    ['tingkat' => 'XI',  'jurusan' => 'RPL', 'nomor_rombel' => '1', 'nama_kelas' => 'XI RPL 1'],
    ['tingkat' => 'XI',  'jurusan' => 'TKR', 'nomor_rombel' => '2', 'nama_kelas' => 'XI TKR 2'],
    ['tingkat' => 'XII', 'jurusan' => 'TPM', 'nomor_rombel' => '1', 'nama_kelas' => 'XII TPM 1'],
];
foreach ($dataKelas as $item) {
    Kelas::firstOrCreate(['nama_kelas' => $item['nama_kelas']], $item);
}
```

### 4.3 Master Kategori Pelanggaran
```php
$kategoriList = [
    ['nama' => 'Keterlambatan Masuk Sekolah', 'poin' => 5,  'deskripsi' => 'Datang melebihi bel masuk (pukul 07.00 WIB)'],
    ['nama' => 'Atribut Seragam Tidak Lengkap', 'poin' => 5,  'deskripsi' => 'Tidak memakai dasi, sabuk sekolah, atau kaos kaki tidak sesuai'],
    ['nama' => 'Ketertiban & Kerapian',       'poin' => 10, 'deskripsi' => 'Rambut tidak rapi bagi putra, atau baju dikeluarkan'],
    ['nama' => 'Ketidakhadiran Tanpa Keterangan (Alpa)', 'poin' => 10, 'deskripsi' => 'Tidak hadir tanpa surat dokter atau keterangan orang tua'],
    ['nama' => 'Meninggalkan Sekolah Tanpa Izin (Membolos)', 'poin' => 20, 'deskripsi' => 'Keluar gerbang sekolah pada jam pelajaran berlangsung'],
    ['nama' => 'Pelanggaran Berat (Merokok / Asusila)', 'poin' => 50, 'deskripsi' => 'Membawa/menghisap rokok di lingkungan sekolah'],
];
foreach ($kategoriList as $kat) {
    KategoriPelanggaran::firstOrCreate(['nama' => $kat['nama']], $kat);
}
```

