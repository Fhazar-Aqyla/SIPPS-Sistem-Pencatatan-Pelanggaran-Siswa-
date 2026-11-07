# SIPPS — Product Requirements Document (PRD)
**Sistem Pencatatan Pelanggaran Siswa — SMK PGRI Telagasari**

---

| Dokumen | Deskripsi |
| :--- | :--- |
| **Versi Produk** | 1.0.0 (Release v1 — Fokus Guru BK & Operasional Sekolah) |
| **Status Dokumen** | Disetujui untuk Implementasi / Vibe Coding |
| **Target Framework** | Laravel 11.x / 12.x (PHP 8.2+) |
| **Institusi Klien** | SMK PGRI Telagasari |
| **Referensi Desain** | Figma “SIPPS” (22 Layar Utama, File Key: `0OtgM9bF90x3vKUF6OGONm`) |
| **Tim Pengembang** | Tim Nirwana (PM: Fhazar Raffiful Aqyla, SA: Fadel R., FE: Ferry N.H., BE: Hildan A.T.P., QA: Acep U.S., UI/UX: Daffa N.Z.) |

---

## 1. Visi & Ringkasan Produk

**SIPPS (Sistem Pencatatan Pelanggaran Siswa)** adalah platform web terpadu yang mentransformasi tata kelola kedisiplinan dan pembinaan konseling di SMK PGRI Telagasari dari buku catatan manual fisik menjadi sistem digital modern yang terpusat, akuntabel, dan berorientasi pada pembinaan karakter siswa (*coaching & growth*).

### Masalah Nyata di Lapangan
1. **Pencatatan Tercecer:** Pelanggaran dicatat pada buku harian piket atau lembaran kertas BK yang rentan hilang, rusak, atau terselip.
2. **Pencarian Riwayat Lambat:** Guru BK kesulitan merekonstruksi akumulasi rekam jejak pelanggaran siswa secara instan saat pemanggilan wali murid.
3. **Rekapitulasi Manual Memakan Waktu:** Penyusunan laporan mingguan/bulanan untuk kepala sekolah memerlukan penghitungan manual berulang.
4. **Pembinaan Tidak Terpantau Kontinu:** Tindak lanjut setelah siswa melanggar sering kali terputus tanpa catatan terstruktur apakah perilaku siswa sudah membaik atau butuh intervensi lanjutan.

### Solusi SIPPS
Menyediakan portal berbasis web responsif untuk:
- Mencatat pelanggaran dalam hitungan detik dengan katalog poin terstandarisasi.
- Mengagregasi riwayat disiplin, pembinaan (*coaching*), tindak lanjut (*follow-up*), dan perkembangan karakter siswa dalam satu profil terpadu (*360° student disciplinary record*).
- Menyajikan visualisasi tren data, analitik kategori pelanggaran, dan status pembinaan melalui dashboard interaktif.
- Menghasilkan laporan terstruktur dan memfasilitasi pertukaran data melalui impor/ekspor Excel/PDF.

---

## 2. Pengguna & Matriks Hak Akses

| Peran (*Role*) | Deskripsi | Cakupan Akses di v1 |
| :--- | :--- | :--- |
| **Guru BK (Konselor)** *(Primary Actor)* | Staf Bimbingan Konseling yang menangani pembinaan, konseling, dan penegakan tata tertib. | **Akses Penuh:** Dashboard analitik, CRUD Siswa, Pencatatan Pelanggaran, Pembinaan & Tindak Lanjut, Monitoring Perkembangan, Master Data, Ekspor/Impor data. |
| **Wali Kelas / Guru Piket** *(Secondary)* | Guru yang mencatat kejadian di lapangan saat bertugas piket. | Hak input pelanggaran cepat, melihat rekap kelas yang diampu (dialokasikan ke peran Guru BK / Guru pada v1). |
| **Siswa** *(Context Persona)* | Siswa SMK PGRI Telagasari yang ingin melihat status poin dan rekam catatan dirinya. | *Fase 2 (Post-v1)* — Tidak memiliki login mandiri di 22 screen Figma v1; data disajikan melalui cetak rekapan atau tatap muka konseling. |
| **Orang Tua / Wali** *(Context Persona)* | Wali murid yang menerima laporan perkembangan kedisiplinan putra/putrinya. | *Fase 2 (Post-v1)* — Laporan surat panggilan/rekap dicetak oleh Guru BK via sistem untuk diserahkan ke wali murid. |

> **Prinsip V1:** Mengacu pada 22 screen Figma yang sudah tervalidasi, fokus implementasi V1 adalah menyempurnakan alur operasional kerja **Guru BK** secara tuntas (*end-to-end*).

---

## 3. Fitur Utama & Kebutuhan Pengguna (User Stories)

### 3.1 Modul 1: Landing Page Publik (`/`)
- **Fungsi:** Media representasi publik SIPPS untuk sivitas sekolah.
- **Komponen:**
  - *Hero Section*: Slogan ("Pencatatan Terstruktur, Coaching Lebih Terarah") & CTA "Login Sekarang".
  - *Tentang Kami*: 3 pilar sistem (Terstruktur, Keputusan Berbasis Data, Coaching Terarah).
  - *Fitur Unggulan*: Pencatatan Pelanggaran, Laporan Otomatis, Statistik Real-time, Coaching Siswa, Growth Monitoring.
  - *FAQ Accordion*: 5 pertanyaan umum seputar pencatatan dan evaluasi kedisiplinan.
  - *Footer*: Tautan legalitas, privasi, dan navigasi.

### 3.2 Modul 2: Autentikasi & Akun (`/login`, `/reset-password`)
- **US-01 (Login Akun):** Sebagai Guru BK, saya dapat masuk menggunakan **Username** dan **Password** agar dapat mengakses data internal secara aman.
  - *Kriteria Penerimaan:* Validasi format, proteksi brute-force (rate limiter Laravel), hashing password (Argon2id/Bcrypt), persistensi sesi "Remember Me".
- **US-02 (Pemulihan Password):** Sebagai pengguna yang lupa kata sandi, saya dapat memasukkan alamat email terdaftar untuk menerima tautan/token reset password yang aman dan kedaluwarsa dalam 60 menit.
- **US-03 (Manajemen Profil):** Pengguna dapat mengubah nama tampilan, email, dan kata sandi pada halaman `/profile`.

### 3.3 Modul 3: Dashboard & Ringkasan Analitik (`/dashboard`)
- **US-04 (Statistik Cepat):** Menampilkan 4 kartu metrik utama:
  - Total Pelanggaran (dengan filter: Hari Ini / 7 Hari Terakhir / 30 Hari Terakhir).
  - Total Siswa Terlibat.
  - Total Kategori Pelanggaran Aktif.
  - Total Pembinaan Tercatat.
- **US-05 (Tombol Aksi Cepat):** Tombol pintas di header: *Catat Pelanggaran*, *Tambah Data Siswa*, *Catat Pembinaan*.
- **US-06 (Visualisasi Tren):**
  - Grafik garis Tren Pelanggaran (Senin–Minggu atau 30 hari).
  - Grafik batang horizontal Kategori Pelanggaran Terbanyak (Ketidakhadiran, Keterlambatan, Ketertiban, Atribut, dll.).
  - Kartu Ringkasan Pemantauan Pembinaan (rasio Selesai vs Tindak Lanjut).
  - Grafik Pelanggaran Berdasarkan Angkatan (Kelas X, XI, XII).
- **US-07 (Feed Aktivitas Terbaru):** Tabel ringkas 5–10 kejadian pelanggaran terkini dengan navigasi langsung ke detail kejadian.

### 3.4 Modul 4: Manajemen Siswa (`/siswa`)
- **US-08 (Katalog & Pencarian Siswa):** Menampilkan tabel data siswa (NIS, Nama Siswa, Kelas, Jenis Kelamin, Status Aktif/Stop) dengan *live search* nama/NIS dan filter rombel kelas.
- **US-09 (CRUD Siswa):** Tambah siswa baru, edit biodata, dan soft-delete data siswa (mempertahankan integritas riwayat lama).
- **US-10 (Impor Massal Excel):** Guru BK dapat mengunggah file template Excel (.xlsx/.csv) untuk memasukkan ratusan data siswa baru saat tahun ajaran baru dimulai.
- **US-11 (Detail Siswa Komprehensif — 4 Tab):**
  - Tab 1: *Informasi Pribadi & Kontak*
  - Tab 2: *Riwayat Pelanggaran* (Daftar semua pelanggaran yang pernah dilakukan, tanggal, kategori, akumulasi poin).
  - Tab 3: *Riwayat Pembinaan* (Rekam konseling yang pernah diterima).
  - Tab 4: *Perkembangan Siswa* (Status evaluasi perkembangan karakter: Membaik / Perhatian / Belum mulai).

### 3.5 Modul 5: Pencatatan & Data Pelanggaran (`/pelanggaran`)
- **US-12 (Pencatatan Kejadian):** Guru BK dapat mencatat kejadian baru dengan formulir:
  - Pemilihan Siswa (autocomplete search berdasarkan Nama/NIS/Kelas).
  - Pemilihan Kategori Pelanggaran (dropdown master kategori).
  - Poin Pelanggaran (otomatis terisi dari master, namun tersimpan permanen di baris transaksi).
  - Tanggal Kejadian (default: hari ini).
  - Deskripsi/Keterangan Kejadian (catatan kronologi rinci).
- **US-13 (Katalog & Filter Pelanggaran):** Tabel riwayat dengan pagination 10 data, badge warna sesuai bobot poin (Ringan: 5 poin, Sedang: 10 poin, Berat: 20+ poin), filter rentang waktu (30 Hari Terakhir, Semester ini).
- **US-14 (Impor/Ekspor Pelanggaran):** Dukungan impor batch kejadian dan ekspor data ke Excel/PDF.

### 3.6 Modul 6: Bimbingan & Konseling — Pembinaan & Tindak Lanjut (`/pembinaan`, `/tindak-lanjut`)
- **US-15 (Pencatatan Pembinaan):** Menghubungkan siswa yang memiliki akumulasi poin tertentu ke sesi konseling tatap muka.
  - Data: Tanggal Pembinaan, Nama Siswa, Jenis Pembinaan (Panggilan 1, Konseling Individual, Bimbingan Sikap), Nama Guru Pembina, Catatan Sesi, dan Status (Selesai / Tindak Lanjut).
- **US-16 (Alur Tindak Lanjut):** Kasus yang belum terselesaikan masuk ke daftar *Tindak Lanjut* (`/tindak-lanjut`), memuat rencana aksi, tanggal evaluasi, dan hasil realisasi hingga status menjadi "Selesai".

### 3.7 Modul 7: Pemantauan Perkembangan Siswa (`/perkembangan`)
- **US-17 (Growth Monitoring):** Evaluasi berkala terhadap siswa yang sedang dipantau.
  - Status perkembangan: **Membaik** (Hijau), **Perhatian** (Kuning), **Belum Mulai Periode** (Abu-abu).
  - Grafik tren bulanan efektivitas pembinaan.

### 3.8 Modul 8: Master Data (`/master/kategori`, `/master/kelas`)
- **US-18 (Kategori & Poin):** Pengelolaan jenis pelanggaran (Ketidakhadiran, Keterlambatan, Atribut Seragam, Kedisiplinan/Ketertiban, Pelanggaran Berat) beserta bobot poin default.
- **US-19 (Data Kelas):** Manajemen rombongan belajar (Tingkat: X, XI, XII; Jurusan: RPL, TKJ, TKR, TPM, dll.; Nomor Rombel: 1, 2, 3; Nama Kelas: misal "XI RPL 1").

---

## 4. Aturan Bisnis & Logika Kalkulasi

1. **Snapshot Poin (Immutability):**
   - Saat pelanggaran dicatat, nilai poin disalin (*copy*) dari `kategori_pelanggaran.poin` ke `pelanggaran.poin`. Jika di masa mendatang poin master diubah oleh pihak sekolah, rekam jejak poin pelanggaran lama tidak boleh berubah.
2. **Kalkulasi Akumulasi Poin Siswa:**
   - Total Poin Siswa dihitung secara dinamis:
     $$\text{Total Poin} = \sum \text{pelanggaran.poin} \quad (\text{untuk siswa tertentu pada tahun ajaran aktif})$$
   - Tidak disimpan sebagai kolom statis yang rentan *out-of-sync*.
3. **Tingkatan Ambang Batas Poin Disiplin (Rekomendasi Operasional BK):**
   - **0 – 15 Poin (Tingkat I / Ringan):** Peringatan lisan oleh Guru BK / Wali Kelas.
   - **16 – 30 Poin (Tingkat II / Sedang):** Pembinaan konseling tahap 1, pembuatan surat pernyataan siswa.
   - **31 – 50 Poin (Tingkat III / Peringatan):** Surat Peringatan I (SP 1) + Pemanggilan Orang Tua ke sekolah.
   - **51 – 75 Poin (Tingkat IV / Kritis):** Surat Peringatan II (SP 2) + Skorsing pembinaan di rumah dengan tugas khusus.
   - **> 75 Poin (Tingkat V / Kasus Berat):** Konferensi kasus dewan guru / Pengembalian kepada orang tua.
4. **Prinsip Penghapusan Data (Soft Delete):**
   - Data siswa dan catatan pelanggaran tidak boleh di-hard delete dari database produksi untuk menjaga keabsahan riwayat hukum sekolah. Diterapkan fitur `SoftDeletes` bawaan Laravel.

---

## 5. Kebutuhan Non-Fungsional (NFR)

1. **Performa:**
   - Waktu respon pemuatan halaman utama/dashboard $\le 500\text{ ms}$ pada jaringan lokal sekolah.
   - Query pencarian data siswa menggunakan indexing database pada kolom `nis` dan `nama`.
2. **Keamanan & Privasi:**
   - Seluruh data pelanggaran bersifat rahasia (*confidential*) dan dilindungi hak akses `auth`.
   - Menggunakan CSRF protection bawaan Laravel pada semua form POST/PUT/DELETE.
   - Sanitasi input untuk mencegah serangan SQL Injection dan XSS.
3. **Keandalan & Audit Trail:**
   - Setiap transaksi pencatatan pelanggaran atau pembinaan mencatat `dicatat_oleh` (ID Guru BK yang bertugas).
4. **Kompatibilitas Tampilan:**
   - Prioritas utama: Desktop 1440×926 px (sesuai spesifikasi monitor ruang BK).
   - Adaptif untuk tablet dan laptop standar (1366×768 px).

---

## 6. Batasan Ruang Lingkup (Scope Boundary)

### Termasuk dalam v1 (In-Scope)
- 22 Layar Figma tuntas: Landing page, Login, Reset password, Dashboard, Data Siswa, Data Pelanggaran, Pembinaan, Tindak Lanjut, Perkembangan Siswa, Master Kategori, Master Kelas, Profil, serta 4 Tab Detail Siswa.
- Impor/Ekspor berkas Excel dan cetak PDF laporan.
- Arsitektur berbasis Laravel versi terbaru.

### Di Luar v1 (Out-of-Scope / Tahap Lanjutan)
- Aplikasi *native* mobile Android/iOS.
- Gateway WhatsApp otomatis berbayar (Twilio/Wablas) — dapat disiapkan arsitektur webhook/event di masa depan.
- Prediksi perilaku siswa berbasis Machine Learning / AI generatif di sisi produksi.
- Portal *self-service* siswa dan orang tua (menunggu regulasi kebijakan privasi sekolah).

---

## 7. Kriteria Penerimaan (Definition of Done)

Proyek dinyatakan siap rilis v1 apabila:
1. Seluruh 22 rute layar dapat diakses tanpa galat (*zero 404 & 500 errors*).
2. Guru BK dapat menyelesaikan alur: **Login $\to$ Impor Siswa $\to$ Catat Pelanggaran $\to$ Lihat Detail 4-Tab $\to$ Buat Pembinaan $\to$ Monitoring Perkembangan**.
3. Dashboard menampilkan agregasi data nyata dari database secara akurat.
4. UI konsisten dengan Design Tokens Figma (Warna Utama `#26652E`, Aksen `#FED000`, Typography rapi, Layout Sidebar).

