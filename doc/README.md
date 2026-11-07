# SIPPS — Sistem Pencatatan Pelanggaran Siswa
> **Sistem Informasi Kedisiplinan & Bimbingan Konseling Siswa Terpadu**  
> **Institusi:** SMK PGRI Telagasari  
> **Tech Stack Utama:** Laravel 11.x / 12.x (PHP 8.2+) | Tailwind CSS | Alpine.js | MySQL 8.0+  
> **Status:** Siap Pengembangan (Vibe Coding Ready)

---

## 1. Tentang Proyek SIPPS

**SIPPS** adalah solusi digital modern yang menggantikan pencatatan buku saku manual di SMK PGRI Telagasari. Sistem ini dirancang untuk mendigitalkan seluruh rekam jejak kedisiplinan siswa, memfasilitasi pembinaan (*coaching*), mengelola tindak lanjut konseling, serta menyajikan analitik tren pelanggaran secara *real-time* kepada Guru Bimbingan Konseling (BK).

### Keunggulan Utama
- **Sentralisasi Data:** Seluruh catatan pelanggaran, poin, dan histori konseling tersimpan dalam satu basis data terpusat.
- **Pendekatan Restoratif (*Coaching & Growth*):** Bukan sekadar mencatat denda/poin, melainkan memantau perubahan karakter dan efektivitas pembinaan siswa dari waktu ke waktu.
- **Pengambilan Keputusan Berbasis Data:** Visualisasi tren 7 hari, pelanggaran per angkatan, dan kategori kasus terbanyak membantu pihak sekolah mengevaluasi kebijakan tata tertib.
- **Efisiensi Administrasi:** Pencatatan cepat, pencarian siswa dengan *instant search*, serta ekspor/impor massal data via Excel dan laporan PDF resmi.

---

## 2. Peta Dokumen Konteks (Context Hub untuk AI & Developer)

Seluruh dokumen pendukung telah distandarisasi agar AI coding assistant (*Cursor, Windsurf, Copilot, Antigravity*) dapat memahami spesifikasi secara menyeluruh tanpa halusinasi:

| Dokumen | Isi & Kegunaan Utama | Tautan Berkas |
| :--- | :--- | :--- |
| **`prd.md`** | Dokumen Kebutuhan Produk: Visi, Persona, User Stories, Batasan Lingkup, Aturan Bisnis & Ambang Poin. | [`prd.md`](./prd.md) |
| **`architecture.md`** | Arsitektur Teknis Sistem: Pola Laravel 11/12 Modern, Struktur Folder, Layered Pattern, Keamanan, Sesi Auth. | [`architecture.md`](./architecture.md) |
| **`design.md`** | Panduan UI/UX Design System: Design Tokens resmi dari Figma, Kode Hex Hijau/Emas, Tipografi, Komponen Blade, & Aksesibilitas. | [`design.md`](./design.md) |
| **`system_design.md`** | Pemetaan 22 Screen Figma, ID Node, Spesifikasi API & Route Controller Laravel, serta Riwayat Ekstraksi Desain. | [`system_design.md`](./system_design.md) |
| **`database.md`** | Skema Basis Data Lengkap: Diagram ERD, Kamus Data Tabel, Tipe Data, Indexing, Relasi Eloquent, & Data Seeder. | [`database.md`](./database.md) |
| **`tasks.md`** | Rencana Implementasi Bertahap (Roadmap) & Template Prompt Vibe Coding untuk Setiap Fase Pengerjaan. | [`tasks.md`](./tasks.md) |
| **`.cursorrules`** | Aturan Coding & Prompting Khusus untuk AI Assistant agar mematuhi standar kode Laravel dan penamaan domain. | [`.cursorrules`](./.cursorrules) |

---

## 3. Peta Navigasi & Rute Layar (22 Screen Figma)

Aplikasi dipetakan ke dalam struktur rute web Laravel berikut:

```text
Publik:
├── /                                Landing Page (Hero, Fitur, FAQ)
├── /login                           Halaman Masuk Guru BK
└── /reset-password                  Alur Pemulihan Kata Sandi

Area Terproteksi (Guru BK):
├── /dashboard                       Ringkasan Metrik, Grafik Tren & Feed Aktivitas
├── /siswa                           Katalog Siswa, Pencarian & Impor Excel
│   └── /siswa/{id}                  Detail Profil Siswa (4-Tab: Info, Pelanggaran, Pembinaan, Perkembangan)
├── /pelanggaran                     Daftar Pelanggaran, Filter 30 Hari, & Catat Baru
│   └── /pelanggaran/{id}            Detail Kejadian Pelanggaran
├── /pembinaan                       Daftar Sesi Pembinaan & Konseling
│   └── /pembinaan/{id}              Detail Pembinaan
├── /tindak-lanjut                   Pemantauan Kasus Berjalan & Selesai
│   └── /tindak-lanjut/{id}          Detail Rencana & Hasil Tindak Lanjut
├── /perkembangan                    Monitoring Pertumbuhan Karakter Siswa
│   └── /perkembangan/{id}           Detail Evaluasi Sikap
├── /master/kategori                 Master Kategori Tata Tertib & Poin
├── /master/kelas                    Master Kelas & Rombel (X, XI, XII)
└── /profile                         Profil Guru BK & Ganti Sandi
```

---

## 4. Panduan Menjalankan Proyek (Quick Start)

### Prasyarat Sistem
- PHP >= 8.2 (Ekstensi aktif: `pdo_mysql`, `mbstring`, `openssl`, `bcmath`, `fileinfo`)
- Composer >= 2.6
- Node.js >= 18.x & NPM
- MySQL 8.0+ / MariaDB 10.6+

### Langkah Instalasi
```bash
# 1. Masuk ke direktori proyek sipps
cd sipps

# 2. Instal dependensi backend PHP (Laravel)
composer install

# 3. Instal dependensi frontend (Tailwind CSS, Alpine.js, Chart.js)
npm install

# 4. Salin environment file dan konfigurasi database
cp .env.example .env

# Sesuaikan isi .env:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=sipps_db
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Generate application key
php artisan key:generate

# 6. Jalankan migrasi dan seeder awal (Master data, user BK)
php artisan migrate --seed

# 7. Jalankan server lokal & asset watcher
npm run dev
php artisan serve
```

Akses sistem di browser: `http://localhost:8000`  
Akun Default Guru BK: `anggiaskyee` | Sandi: `password123`

---

## 5. Ringkasan Tim Proyek (Tim Nirwana)

Proyek ini dikembangkan oleh **Tim Nirwana** untuk tugas besar *Information System Project Management*:
- **Fhazar Raffiful Aqyla** — Project Manager
- **Fadel Rahmadhan** — System Analyst
- **Ferry Noer Hendriawan** — Front End Developer
- **Hildan Anugrah Tamadi Putra** — Backend Developer
- **Acep Ugan Saputra** — QA Testing
- **Daffa Nazriel Zaidan** — UI/UX Designer

