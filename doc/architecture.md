# SIPPS — System Architecture Document
**Arsitektur Teknis Sistem Berbasis Laravel Versi Terbaru**

---

| Dokumen | Deskripsi |
| :--- | :--- |
| **Framework Utama** | **Laravel 11.x / 12.x (PHP 8.2+)** |
| **Pola Arsitektur** | Modular Monolith (MVC + Action/Service Layer) |
| **Frontend Stack** | Blade Components + Alpine.js + Tailwind CSS v3/v4 |
| **Database** | MySQL 8.0+ / MariaDB 10.6+ (InnoDB, UTF8mb4) |
| **Authentication** | Laravel Session Auth (Laravel Breeze / Custom Session Guard) |
| **Target Lingkungan** | Local Development (Vibe Coding) & Production Hosting (Nginx/LiteSpeed, PHP-FPM) |

---

## 1. Ikhtisar Arsitektur (High-Level Overview)

SIPPS dirancang menggunakan pendekatan **Modern Laravel Monolith**. Pemilihan arsitektur ini memberikan sejumlah keunggulan utama untuk efisiensi implementasi dan *vibe coding*:
- **Satu Codebase Terpadu:** Menghilangkan friksi sinkronisasi antara repositori frontend terpisah dan backend API.
- **Produktivitas Tinggi:** Fitur Blade Components, Eloquent ORM, dan Form Request bawaan Laravel mempercepat penulisan kode secara konsisten bersama AI assistant.
- **Reaktivitas Ringan:** Kombinasi **Alpine.js** dan **Tailwind CSS** memberikan pengalaman antarmuka yang dinamis (modal, tab, dropdown, live search) tanpa kompleksitas build-step React/Next.js yang berlebihan.
- **Keamanan Bawaan:** Proteksi bawaan terhadap ancaman web umum (CSRF token, XSS escaping, SQL Injection via PDO parameterized query, serta rate limiting).

```mermaid
flowchart TD
    Client["Browser Klien (Desktop / Tablet)"]
    
    subgraph WebServer ["Web Server (Nginx / Apache / PHP-FPM)"]
        Router["Laravel Routing (routes/web.php)"]
        Middleware["Security & Auth Middleware"]
        Controllers["Controllers (HTTP Handlers)"]
        Services["Action / Service Layer"]
        Models["Eloquent ORM (Entities & Relations)"]
        Views["Blade View Engine + Alpine.js"]
    end
    
    subgraph DataStorage ["Data & Storage Layer"]
        DB[("MySQL 8.0 Database (InnoDB)")]
        Storage[("Local File Storage (Excel/PDF Exports)")]
    end

    Client -->|HTTP Request / HTTPS| Router
    Router --> Middleware
    Middleware --> Controllers
    Controllers --> Services
    Services --> Models
    Models <-->|PDO SQL Queries| DB
    Services <-->|Read / Write| Storage
    Controllers --> Views
    Views -->|HTML + Tailwind CSS + JSON| Client
```

---

## 2. Struktur Proyek Modern Laravel (Laravel 11/12 Streamlined Layout)

Laravel versi terbaru mengadopsi struktur direktori yang lebih ramping (*lean*), tanpa file boilerplate `Kernel.php` lama. Semua konfigurasi rute dan middleware dikelola terpusat di `bootstrap/app.php`.

```text
sipps/
├── app/
│   ├── Actions/                  # Logika bisnis atomik (mis: CatatPelanggaranAction)
│   │   ├── Pelanggaran/
│   │   ├── Pembinaan/
│   │   └── Siswa/
│   ├── Http/
│   │   ├── Controllers/          # Controller ramping pengatur alur HTTP
│   │   │   ├── Auth/
│   │   │   ├── Master/
│   │   │   ├── DashboardController.php
│   │   │   ├── SiswaController.php
│   │   │   ├── PelanggaranController.php
│   │   │   ├── PembinaanController.php
│   │   │   └── TindakLanjutController.php
│   │   ├── Requests/             # Form Request Validation (Validasi input form)
│   │   └── Middleware/           # Middleware kustom (mis: RoleCheck)
│   ├── Models/                   # Eloquent Models & Relasi Database
│   │   ├── User.php
│   │   ├── Siswa.php
│   │   ├── Kelas.php
│   │   ├── KategoriPelanggaran.php
│   │   ├── Pelanggaran.php
│   │   ├── Pembinaan.php
│   │   ├── TindakLanjut.php
│   │   └── Perkembangan.php
│   └── Services/                 # Service untuk kalkulasi atau integrasi kompleks
│       ├── AnalyticsService.php
│       └── ExcelImportService.php
├── bootstrap/
│   ├── app.php                   # Bootstrapping middleware, exception, dan routing
│   └── providers.php
├── config/                       # Konfigurasi aplikasi
├── database/
│   ├── factories/                # Factory untuk testing & seeding
│   ├── migrations/               # Struktur DDL skema basis data
│   └── seeders/                  # Data awal (User BK, Master Kelas, Kategori Poin)
├── public/                       # Aset publik statis (compiled CSS, JS, logo)
├── resources/
│   ├── css/
│   │   └── app.css               # Directives Tailwind CSS & Design Tokens
│   ├── js/
│   │   └── app.js                # Inisialisasi Alpine.js & plugin chart
│   └── views/
│       ├── components/           # Blade UI Components yang dapat digunakan ulang
│       │   ├── alert.blade.php
│       │   ├── button.blade.php
│       │   ├── card-stat.blade.php
│       │   ├── modal.blade.php
│       │   ├── sidebar.blade.php
│       │   ├── topbar.blade.php
│       │   └── table.blade.php
│       ├── layouts/              # Master layout
│       │   ├── app.blade.php     # Layout halaman dalam dengan sidebar
│       │   ├── guest.blade.php   # Layout login & landing page
│       │   └── public.blade.php  # Layout khusus landing page publik
│       └── pages/                # Tampilan spesifik 22 screen Figma
│           ├── landing.blade.php
│           ├── auth/
│           ├── dashboard/
│           ├── siswa/
│           ├── pelanggaran/
│           ├── pembinaan/
│           ├── tindak-lanjut/
│           ├── perkembangan/
│           └── master/
├── routes/
│   ├── web.php                   # Definisi seluruh rute aplikasi SIPPS
│   └── console.php               # Perintah artisan terjadwal
├── storage/                      # Berkas cache, log, dan ekspor laporan
├── tests/                        # Feature & Unit Tests
└── composer.json
```

---

## 3. Pembagian Lapisan Kode (Layered Architecture Pattern)

Untuk menjaga kode tetap bersih, mudah diuji, dan sangat ramah *vibe coding*, setiap alur mengikuti pola kerja berikut:

### 3.1 HTTP & Validation Layer (Form Requests)
Validasi tidak ditulis menumpuk di dalam controller, melainkan menggunakan `FormRequest` khusus:
- Contoh: `StorePelanggaranRequest`, `StoreSiswaRequest`.
- Memastikan tipe data, keberadaan ID referensi (`exists:siswa,id`), batasan panjang karakter, dan format tanggal sudah tervalidasi sebelum menyentuh lapisan bisnis.

### 3.2 Controller Layer (Slim Controllers)
Controller hanya bertugas:
1. Menerima request yang sudah tervalidasi.
2. Memanggil Model atau Action/Service terkait.
3. Mengembalikan respons berupa `view('pages.nama-halaman', $data)` atau `redirect()->with('success', '...')`.

### 3.3 Action & Service Layer
Operasi yang melibatkan lebih dari satu tabel dibungkus dalam Action Class dengan transaksi basis data:
```php
namespace App\Actions\Pelanggaran;

use App\Models\Pelanggaran;
use App\Models\KategoriPelanggaran;
use Illuminate\Support\Facades\DB;

class CatatPelanggaranAction
{
    public function execute(array $data, int $userId): Pelanggaran
    {
        return DB::transaction(function () use ($data, $userId) {
            $kategori = KategoriPelanggaran::findOrFail($data['kategori_id']);

            return Pelanggaran::create([
                'siswa_id'         => $data['siswa_id'],
                'kategori_id'      => $kategori->id,
                'poin'             => $kategori->poin, // Snapshot poin
                'tanggal_kejadian' => $data['tanggal_kejadian'],
                'deskripsi'        => $data['deskripsi'],
                'dicatat_oleh'     => $userId,
            ]);
        });
    }
}
```

### 3.4 Domain & Eloquent Layer
- Menggunakan fitur casting modern Laravel: `'tanggal_kejadian' => 'date'`.
- Menggunakan Query Scopes untuk filter periode: `scopeDalamPeriode($query, $hari)`.
- Menggunakan `SoftDeletes` untuk menjaga arsip data kedisiplinan sekolah.

---

## 4. Keamanan & Kebijakan Autentikasi

1. **Stateful Session Authentication:**
   - Menggunakan mekanisme sesi berbasis cookie terenkripsi bawaan Laravel.
   - Sesi terlindung dengan flag `HttpOnly`, `SameSite=Lax`, dan `Secure` (di lingkungan HTTPS).
2. **Brute Force Protection:**
   - Menerapkan `RateLimiter` pada endpoint login: maksimal 5 percobaan gagal per menit sebelum terkunci selama 60 detik.
3. **Password Security:**
   - Password di-hash menggunakan algoritma **Argon2id** (atau Bcrypt dengan cost factor minimal 12).
   - Fitur reset password menggunakan tabel `password_reset_tokens` dengan token SHA-256 sekali pakai berumur 60 menit.
4. **Role & Authorization Policy:**
   - Menggunakan Laravel Gate/Policy (`SiswaPolicy`, `PelanggaranPolicy`).
   - Pada v1, seluruh pengguna terverifikasi diperlakukan sebagai `guru_bk` yang memiliki hak kelola data.

---

## 5. Strategi Agregasi Analitik & Dashboard

Menghindari kalkulasi berat di sisi browser dengan menyediakan query teroptimasi dari basis data:
1. **Statistik Metrik Kartu:**
   ```php
   $totalPelanggaran = Pelanggaran::whereDate('tanggal_kejadian', '>=', $startDate)->count();
   $siswaTerlibat   = Pelanggaran::whereDate('tanggal_kejadian', '>=', $startDate)->distinct('siswa_id')->count('siswa_id');
   $totalPembinaan   = Pembinaan::whereDate('tanggal_pembinaan', '>=', $startDate)->count();
   ```
2. **Kategori Terbanyak:**
   ```php
   $kategoriTerbanyak = KategoriPelanggaran::withCount(['pelanggaran' => function($q) use ($startDate) {
       $q->whereDate('tanggal_kejadian', '>=', $startDate);
   }])->orderByDesc('pelanggaran_count')->take(5)->get();
   ```
3. **Optimasi Indeks:**
   - Kolom `tanggal_kejadian`, `siswa_id`, dan `kategori_id` pada tabel `pelanggaran` diberi indeks majemuk (*composite index*) untuk menjaga kecepatan query agregat di bawah 50ms.

---

## 6. Pipeline Impor & Ekspor Data

1. **Impor Excel / CSV Siswa & Pelanggaran:**
   - Menggunakan library `maatwebsite/excel` (atau `rap2hpoutre/fast-excel` untuk kecepatan pemrosesan tinggi).
   - Validasi baris demi baris (*row validation*): jika NIS sudah terdaftar atau format kelas tidak valid, sistem mengembalikan pesan galat spesifik tanpa merusak baris data valid lainnya.
2. **Ekspor Laporan PDF:**
   - Menggunakan `barryvdh/laravel-dompdf` untuk menghasilkan dokumen Surat Panggilan Wali Murid atau Lembar Rekap Pelanggaran dengan header resmi SMK PGRI Telagasari.

---

## 7. Desain Antarmuka (UI/UX Integration)

- **Utility First dengan Tailwind CSS:** Semua class merujuk pada token warna `#26652E` (Primary Green) dan `#FED000` (Accent Gold).
- **Komponen Blade Reusable:**
  - `<x-layout.app title="Data Pelanggaran">`: Membungkus struktur 1440px desktop dengan fixed sidebar dan sticky topbar.
  - `<x-ui.badge color="success">Membaik</x-ui.badge>`
  - `<x-ui.modal name="modal-catat-pelanggaran">`
- **Reaktivitas Alpine.js:**
  - Dropdown filter, toggle tab detail siswa (Informasi, Pelanggaran, Pembinaan, Perkembangan), modal pop-up tambah data, dan live search debounce.
- **Visualisasi Grafik:**
  - Menggunakan library ringan **Chart.js** via CDN/npm yang diinisialisasi melalui wrapper komponen Blade `<x-charts.line>` dan `<x-charts.bar>`.

