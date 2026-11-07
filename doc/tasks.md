# SIPPS — Vibe Coding Roadmap & Task Execution Guide
**Panduan Rencana Implementasi Bertahap dan Template Prompt untuk AI Assistant**

---

| Properti | Detail |
| :--- | :--- |
| **Metodologi** | Incremental Micro-Phasing (Fase 1 s.d. 7) |
| **Gaya Pengerjaan** | Vibe Coding bersama AI (Cursor / Windsurf / Copilot / Claude) |
| **Standar Acuan** | `prd.md`, `architecture.md`, `design.md`, `database.md`, `system_design.md` |

---

## 1. Ikhtisar Alur Kerja Vibe Coding

Untuk menjaga AI tetap fokus, akurat, dan tidak menghasilkan *breaking changes*, jangan berikan seluruh proyek sekaligus. Kerjakan proyek per fase secara terisolasi dengan urutan berikut:

```mermaid
flowchart LR
    Fase1["Fase 1<br>Scaffolding & Auth"] --> Fase2["Fase 2<br>Database & Seeders"]
    Fase2 --> Fase3["Fase 3<br>Master & Siswa"]
    Fase3 --> Fase4["Fase 4<br>Pelanggaran"]
    Fase4 --> Fase5["Fase 5<br>BK & Growth"]
    Fase5 --> Fase6["Fase 6<br>Dashboard & Charts"]
    Fase6 --> Fase7["Fase 7<br>Export & Landing"]
```

---

## 2. Rincian Fase Implementasi & Template Prompt AI

### Fase 1: Scaffolding, Styling, & Autentikasi Dasar
- **Tujuan:** Menyiapkan proyek Laravel 11/12 terbaru, konfigurasi token warna Tailwind CSS, komponen layout master (Sidebar Hijau `#26652E`, Topbar, Avatar Guru BK), serta alur login username/password.
- **Berkas yang Dibuat/Diubah:**
  - `tailwind.config.js` (daftarkan token warna dari `design.md`)
  - `resources/views/layouts/app.blade.php` (layout sidebar 260px desktop)
  - `resources/views/components/sidebar.blade.php` & `topbar.blade.php`
  - `app/Http/Controllers/Auth/LoginController.php` (login via username + password)
  - `resources/views/pages/auth/login.blade.php`
- **Prompt AI Siap Pakai:**
  > *"Halo AI, tolong siapkan modul autentikasi dan master layout SIPPS di Laravel versi terbaru. Bacalah file `architecture.md` dan `design.md`. Konfigurasikan Tailwind CSS dengan warna `primary-normal: #26652E`, `accent: #FED000`, `white-second: #F5F7F5`. Buat komponen layout `resources/views/layouts/app.blade.php` yang memiliki fixed sidebar kiri (260px, latar `#26652E`) dengan logo, menu navigasi, profil 'Anggia Skyee — Guru BK', dan topbar sticky yang menampilkan tanggal Bahasa Indonesia. Kemudian buat layar login `/login` sesuai spesifikasi screen Figma 02-login-page dengan field Username dan Password."*

---

### Fase 2: Skema Basis Data, Model Eloquent, & Seeders
- **Tujuan:** Membuat seluruh tabel basis data, relasi foreign key, soft deletes, model Eloquent lengkap dengan casting dan helper, serta dummy data seeder realistis.
- **Berkas yang Dibuat/Diubah:**
  - `database/migrations/*` (8 migrasi sesuai `database.md`)
  - `app/Models/*` (`User`, `Kelas`, `Siswa`, `KategoriPelanggaran`, `Pelanggaran`, `Pembinaan`, `TindakLanjut`, `Perkembangan`)
  - `database/seeders/DatabaseSeeder.php`
- **Prompt AI Siap Pakai:**
  > *"Tolong buatkan seluruh file migration dan model Eloquent Laravel untuk SIPPS sesuai dokumen `database.md`. Pastikan tabel `users`, `kelas`, `siswa`, `kategori_pelanggaran`, `pelanggaran`, `pembinaan`, `tindak_lanjut`, dan `perkembangan` memiliki seluruh kolom, tipe data, foreign key, index, dan soft-delete persis seperti di `database.md`. Buatkan juga model dengan seluruh relasinya (hasMany, belongsTo) serta helper `getTotalPoinAttribute()` pada model Siswa. Terakhir, buatkan `DatabaseSeeder` dengan akun default Guru BK, data kelas X/XI/XII SMK PGRI Telagasari, dan kategori pelanggaran beserta bobot poinnya (5, 10, 20, 50)."*

---

### Fase 3: Master Data & Manajemen Data Siswa (CRUD, Impor Excel, 4-Tab Detail)
- **Tujuan:** Mengelola master kategori poin dan data kelas, tabel siswa dengan pagination 10 baris, pencarian instan nama/NIS, filter kelas, impor file Excel, dan halaman detail profil siswa dengan 4 tab navigasi.
- **Berkas yang Dibuat/Diubah:**
  - `app/Http/Controllers/Master/KategoriController.php` & `KelasController.php`
  - `app/Http/Controllers/SiswaController.php` & `SiswaImportController.php`
  - `resources/views/pages/siswa/index.blade.php`
  - `resources/views/pages/siswa/show.blade.php` (4 Tab: Informasi, Pelanggaran, Pembinaan, Perkembangan)
- **Prompt AI Siap Pakai:**
  > *"Kita masuk ke Fase 3: Manajemen Siswa dan Master Data. Berdasarkan `prd.md`, `design.md`, dan screen Figma 04-data-siswa serta 16-detail-siswa, tolong bangun CRUD Siswa di Laravel. Buat tampilan index dengan kartu statistik (Total Siswa, Siswa Aktif, Total Kelas), input pencarian, tombol Impor Excel dan Tambah Siswa, tabel 10 baris dengan badge status (Aktif hijau / Stop merah muda). Lalu buat halaman detail `/siswa/{id}` dengan navigasi 4 tab mendatar: (1) Informasi pribadi, (2) Riwayat Pelanggaran, (3) Riwayat Pembinaan, (4) Perkembangan Siswa."*

---

### Fase 4: Modul Pencatatan & Data Pelanggaran Siswa
- **Tujuan:** Form pencatatan pelanggaran baru dengan autocomplete siswa, snapshot poin otomatis, tabel data pelanggaran dengan filter periode (30 Hari Terakhir), badge warna poin, dan detail kejadian.
- **Berkas yang Dibuat/Diubah:**
  - `app/Http/Controllers/PelanggaranController.php`
  - `app/Actions/Pelanggaran/CatatPelanggaranAction.php`
  - `app/Http/Requests/StorePelanggaranRequest.php`
  - `resources/views/pages/pelanggaran/index.blade.php`
  - `resources/views/pages/pelanggaran/create.blade.php`
  - `resources/views/pages/pelanggaran/show.blade.php`
- **Prompt AI Siap Pakai:**
  > *"Implementasikan modul Inti Pelanggaran sesuai `prd.md` dan screen Figma 05-data-pelanggaran. Buat form Tambah Pelanggaran di mana Guru BK dapat memilih siswa, memilih kategori pelanggaran dari dropdown, dan nilai poin otomatis tersalin ke baris transaksi. Di halaman `/pelanggaran`, buat tabel dengan filter dropdown 'Periode: 30 Hari Terakhir', cari nama siswa, kolom Poin dengan badge warna sesuai bobot (5 poin hijau muda, 10 poin kuning, 20+ poin merah muda), dan tombol aksi (Lihat, Edit, Hapus)."*

---

### Fase 5: Bimbingan & Konseling (Pembinaan, Tindak Lanjut, Perkembangan Siswa)
- **Tujuan:** Alur pembinaan siswa pasca-pelanggaran, pelacakan kasus berjalan di menu Tindak Lanjut, serta monitoring perkembangan karakter siswa berkala.
- **Berkas yang Dibuat/Diubah:**
  - `app/Http/Controllers/PembinaanController.php`
  - `app/Http/Controllers/TindakLanjutController.php`
  - `app/Http/Controllers/PerkembanganController.php`
  - `resources/views/pages/pembinaan/*`
  - `resources/views/pages/tindak-lanjut/*`
  - `resources/views/pages/perkembangan/*`
- **Prompt AI Siap Pakai:**
  > *"Buatkan modul Bimbingan & Konseling lengkap: (1) Halaman `/pembinaan` untuk mencatat sesi konseling dengan status 'Selesai' atau 'Tindak Lanjut'. (2) Halaman `/tindak-lanjut` untuk memantau rencana aksi kasus yang belum selesai, lengkap dengan tanggal target dan input realisasi hasil. (3) Halaman `/perkembangan` untuk memantau pertumbuhan perilaku siswa dengan status 'Membaik', 'Perhatian', atau 'Belum mulai periode'. Pastikan UI mengikuti `design.md` dan tabel data menggunakan badge status yang rapi."*

---

### Fase 6: Dashboard Analitik & Visualisasi Grafik Real-time
- **Tujuan:** Mengagregasi data database nyata menjadi metrik kartu, grafik garis tren 7 hari, grafik horizontal kategori terbanyak, grafik batang angkatan X/XI/XII, dan feed aktivitas pelanggaran terbaru.
- **Berkas yang Dibuat/Diubah:**
  - `app/Http/Controllers/DashboardController.php`
  - `app/Services/AnalyticsService.php`
  - `resources/views/pages/dashboard.blade.php`
  - `resources/js/charts.js` (Chart.js wrapper)
- **Prompt AI Siap Pakai:**
  > *"Sekarang bangun halaman Dashboard utama (`/dashboard`) sesuai screen Figma 03-dashboard dan `architecture.md`. Hitung agregat di backend: Total Pelanggaran, Siswa Terlibat, Kategori Aktif, dan Pembinaan Tercatat. Tampilkan tombol cepat (Catat Pelanggaran, Tambah Siswa, Catat Pembinaan). Buat 3 grafik menggunakan Chart.js: Tren Pelanggaran 7 hari (Line Chart hijau `#26652E`), Kategori Pelanggaran Terbanyak (Horizontal Bar Chart), dan Pelanggaran Berdasarkan Angkatan (Bar Chart kelompok X/XI/XII). Di bawahnya, buat tabel Aktivitas Pelanggaran Terbaru (5 data terakhir)."*

---

### Fase 7: Laporan PDF/Excel, Landing Page Publik, & Polish
- **Tujuan:** Ekspor laporan rekapitulasi data pelanggaran/pembinaan ke PDF dan Excel, merapikan Landing Page publik lengkap dengan section Hero, Fitur, FAQ, dan Footer, serta pengecekan performa akhir.
- **Berkas yang Dibuat/Diubah:**
  - `app/Http/Controllers/LandingPageController.php`
  - `resources/views/pages/landing.blade.php`
  - `app/Exports/PelanggaranExport.php`
  - `resources/views/reports/surat-panggilan-pdf.blade.php`
- **Prompt AI Siap Pakai:**
  > *"Selesaikan Fase 7: (1) Buat halaman publik Landing Page (`/`) sesuai screen Figma 01-landing-page yang mencakup Hero, Tentang Kami, Fitur SIPPS, FAQ accordion, dan footer. (2) Implementasikan fitur ekspor data pelanggaran ke Excel (.xlsx) dan ekspor surat pemanggilan wali murid berformat PDF rapi menggunakan DomPDF dengan kop surat SMK PGRI Telagasari."*

---

## 3. Checklist Verifikasi Akhir (Definition of Done)

- [ ] Seluruh migrasi database berjalan sukses (`php artisan migrate:fresh --seed`).
- [ ] Akun `anggiaskyee` dapat login dan logout dengan lancar.
- [ ] Poin tersimpan secara snapshot saat pelanggaran dicatat.
- [ ] Detail Siswa menampilkan 4 tab secara reaktif tanpa me-reload seluruh halaman.
- [ ] Seluruh tabel memiliki pagination 10 data per halaman.
- [ ] Grafik di dashboard menampilkan data riil dari database.
- [ ] Warna, font, dan elemen visual selaras dengan Figma dan `design.md`.

