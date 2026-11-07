
SIPPS — System Design
Sistem Pencatatan Pelanggaran Siswa — SMK PGRI Telagasari
Sumber desain: Figma “SIPPS”, fileKey 0OtgM9bF90x3vKUF6OGONm, Page 1 (node 0:1)
Link Figma: https://www.figma.com/design/0OtgM9bF90x3vKUF6OGONm/SIPPS
Tanggal analisis: 6 November 2026 (desain dicek ulang hari ini; token dan struktur sama dengan ekstraksi 5 Nov 2026)
Status dokumen: draf kerja untuk coding. Bagian yang berasal dari Figma ditandai sebagai terverifikasi dari desain. Bagian arsitektur, API, dan model data adalah usulan implementasi, bukan isi Figma, dan masih boleh diubah sebelum coding.

1. Ringkasan
   SIPPS menggantikan pencatatan pelanggaran siswa yang sebelumnya manual di buku fisik. Tujuannya, dari desain dan konteks proyek: satu tempat terpusat untuk mencatat pelanggaran, melihat riwayat siswa, memantau pembinaan dan perkembangan, lalu mengolahnya jadi laporan dan statistik untuk Guru BK.
   Pengguna utama yang terlihat di desain adalah Guru BK. Di layar login dan semua layar dalam, akun yang tampil adalah “Anggia Skyee — Guru BK”. Peran siswa dan orang tua ada di konteks proyek SIPPS, tapi tidak ada screen khusus siswa/orang tua di 22 screen Figma ini. Jadi untuk v1, bangun dulu alur Guru BK sesuai desain. Akses siswa/orang tua jangan diasumsikan, tanyakan dulu ke pemilik desain / Tim Nirwana sebelum dibuat.
   Angka di desain adalah data contoh, bukan data asli. Contohnya Dashboard menampilkan 35 total pelanggaran, 24 siswa terlibat, dan tabel berisi nama yang sama berulang (“Mike Morales”, NIS 2025001, XI RPL 1). Jangan pakai angka itu sebagai kebutuhan nyata, dan jangan jadikan nama contoh itu data seed.
2. Yang terverifikasi dari Figma
   1 halaman, 22 screen utama, semua 1440×926 kecuali Landing Page 1440×4830. Ada 1 duplikat Landing Page di canvas.
   Navigasi utama (sidebar): Dashboard, Manajemen Siswa (Data Siswa, Data Pelanggaran), Bimbingan & Konseling (Pembinaan Siswa, Tindak Lanjut, Perkembangan Siswa), Master Data (Kategori & Poin Pelanggaran, Data Kelas). Plus Profile dan halaman-halaman Detail.
   Warna (collection SIPPS, dicek ulang 6 Nov 2026): Primary Normal #26652E, Primary Light #E9F0EA, Primary Light hover #DEE8E0, active #BCCFBE, Accent #FED000, Black Main #1A1A1A, Black Second #787373, White Main #FFFFFF, White Second #F5F7F5.
   Warna hard-coded lain di desain (bukan variable): #1D4C23, #166534 / #16A34A, #DCFCE7, #DC2626, #FEF3C7, #92400E, #E9C1C1.
   Font tidak ditemukan di Figma. Variable defs tidak berisi font dan design context tidak mendeklarasikan font-family. Jangan asumsi font untuk coding; cek langsung di Figma atau tanya pemilik desain.
   Aset yang sudah diekstrak 5 Nov 2026: 451 file — 22 screenshot PNG, 101 gambar, 326 icon SVG, plus README dan manifest per screen. Folder Drive lama: “SIPPS - Figma Assets”, https://drive.google.com/drive/folders/1FG6haw3Ml_OLY73duSA8uIrQRQ7CySP2 (tidak di-share).
   Keterbatasan aset yang masih berlaku: icon terpotong (cap 20 per node) di 5 screen — Dashboard, Data Siswa, Perkembangan Siswa, Detail Tindak Lanjut, Detail Pembinaan. 14 modal, 8 sidebar, dan 12 frame library icon tidak diekstrak terpisah. Nama file gambar mentah tidak bermakna (raw-image-NN).
3. Pengguna dan peran
   Peran
   Yang terlihat di desain
   Catatan
   Guru BK
   Ya. Login, dashboard, semua CRUD, pembinaan, laporan/statistik. Akun contoh: Anggia Skyee.
   Peran utama v1.
   Admin
   Tidak dibedakan di desain.
   Jangan buat peran admin terpisah sebelum dikonfirmasi. Kalau perlu, admin = Guru BK dengan akses Master Data dulu.
   Siswa
   Tidak ada screen khusus.
   Ada di konteks proyek, tapi alur dan hak aksesnya belum ada di desain. Perlu konfirmasi.
   Orang tua
   Tidak ada screen khusus.
   Sama seperti siswa. Perlu konfirmasi.
   Aturan peran yang diusulkan untuk v1 (bukan dari Figma): hanya akun yang login yang bisa masuk ke halaman dalam. Semua halaman dalam memakai layout sidebar yang sama. Master Data (kategori/poin dan data kelas) hanya bisa diubah oleh Guru BK yang login, bukan oleh akun read-only, kalau nanti ada akun seperti itu.
4. Peta screen dan rute yang diusulkan
   Rute di bawah ini usulan pemetaan dari screen ke URL, supaya coding tidak menebak-nebak. Nama screen mengikuti Figma.

Screen (node)
Rute usulan
Fungsi utama
1
Landing Page (1:27)
/
Pengenalan SIPPS, Tentang, Fitur, FAQ, tombol Login Sekarang.
2
Login Page (1:224)
/login
Username + Password, “Lupa password?”, tombol Login Sekarang.
3
Dashboard (1:257)
/dashboard
Ringkasan, tren, kategori terbanyak, pemantauan pembinaan, aktivitas terbaru.
4
Data Siswa (1:683)
/siswa
Tabel siswa, cari nama, Import Data, Tambah data siswa.
5
Data Pelanggaran (1:992)
/pelanggaran
Tabel pelanggaran, filter periode, Import Excel/PDF, Tambah data pelanggaran.
6
Pembinaan Siswa (1:1319)
/pembinaan
Tabel pembinaan, cari nama, filter periode, Import Excel/PDF, Tambah pembinaan.
7
Tindak Lanjut (1:1606)
/tindak-lanjut
Daftar tindak lanjut dari pembinaan. Detail: 13-detail-tindak-lanjut.
8
Perkembangan Siswa (1:1897)
/perkembangan
Tren perkembangan, tabel pemantauan, Tambah perkembangan.
9
Kategori & Poin Pelanggaran (1:2193)
/master/kategori
Master kategori dan poin.
10
Data Kelas (1:2388)
/master/kelas
Master kelas.
11
Profile (1:2555)
/profile
Profil akun yang login.
12
Detail Perkembangan Siswa (1:2686)
/perkembangan/:id
Detail satu perkembangan siswa.
13
Detail Tindak Lanjut (1:2840)
/tindak-lanjut/:id
Detail satu tindak lanjut.
14
Detail Pembinaan (1:3079)
/pembinaan/:id
Detail satu pembinaan.
15
Detail Pelanggaran (1:3260)
/pelanggaran/:id
Detail satu pelanggaran.
16
Detail Siswa — Informasi (1:3415)
/siswa/:id
Informasi siswa.
17
Detail Siswa — Riwayat Pelanggaran (1:3572)
/siswa/:id/pelanggaran
Riwayat pelanggaran satu siswa.
18
Detail Siswa — Riwayat Pembinaan (1:3752)
/siswa/:id/pembinaan
Riwayat pembinaan satu siswa.
19
Detail Siswa — Perkembangan Siswa (1:3925)
/siswa/:id/perkembangan
Perkembangan satu siswa.
20
Enter Email Page (1:5442)
/reset-password
Masukkan email untuk reset password.
21
Enter New Password Page (1:5494)
/reset-password/baru
Masukkan password baru.
22
Landing Page duplikat (1:5526)
—
Duplikat di canvas, jangan dibuat jadi halaman kedua.
Navigasi sidebar yang terlihat di desain: Dashboard di atas, lalu grup Manajemen Siswa, Bimbingan & Konseling, dan Master Data. Setiap layar dalam menampilkan tanggal di kanan atas (contoh: “Kamis, 29 Oktober 2026”) dan profil Guru BK di kiri bawah sidebar.
5. Modul fungsional
5.1 Landing Page (publik, tanpa login)
Bagian yang terlihat: hero “Pencatatan Terstruktur, Coaching Lebih Terarah”, Tentang Kami (Terstruktur, Keputusan, Coaching), Fitur Kami (Pencatatan Pelanggaran, Laporan, Statistik, Coaching, Growth), FAQ (cara masuk dashboard, apakah data bisa dicari kembali, apakah riwayat tiap siswa bisa dilihat, apakah data bisa dipakai untuk evaluasi, siapa yang membantu kalau ada kendala), footer dengan navigasi dan Help (Login, Terms, Privacy).
Yang perlu diperhatikan saat coding: isi FAQ di desain hanya judul pertanyaan; jawaban lengkapnya tidak semuanya terbaca dari screenshot. Jangan karang jawaban FAQ. Ambil jawaban dari pemilik desain, atau buat FAQ mengikuti perilaku sistem yang benar-benar dibangun.
5.2 Auth: Login dan Reset Password
Login memakai Username dan Password (bukan email), tombol “Login Sekarang”, link “Lupa password?”.
Reset password memakai dua screen: Enter Email, lalu Enter New Password. Tidak ada screen kode OTP di Figma.
Yang belum ditentukan di desain: apakah reset dikirim lewat email berupa link, berapa lama link berlaku, dan apakah ada batas percobaan login. Ini harus diputuskan sebelum coding modul auth, dan dicatat di sini, bukan diasumsikan diam-diam.
5.3 Dashboard
Kartu ringkasan: Total pelanggaran, Siswa terlibat, Kategori pelanggaran, Pembinaan tercatat. Ada filter “Periode: Hari Ini” dan tombol cepat: Catat pelanggaran, Tambah data siswa, Catat pembinaan.
Panel yang terlihat:
Tren Pelanggaran — grafik garis, filter “Periode: 7 Hari Terakhir”, sumbu hari Senin–Minggu.
Kategori Pelanggaran Terbanyak — bar horizontal, contoh kategori: Ketidakhadiran 38, Keterlambatan 29, Ketertiban 25, Atribut 46, Lainnya 12. Angka ini data contoh.
Pemantauan Pembinaan — contoh: 120 pembinaan tercatat, 116 selesai, 4 tindak lanjut.
Pelanggaran Berdasarkan Angkatan — bar per hari, kelompok X / XI / XII.
Aktivitas Pelanggaran Terbaru — tabel Tanggal, Nama Siswa, Kelas, Kategori, Poin, Aksi (lihat, edit).
5.4 Manajemen Siswa — Data Siswa
Kartu: Total siswa, Siswa aktif, Total Kelas. Contoh di desain: 1.124 total, 1.120 aktif, 24 kelas. Tabel kolom: NIS, Nama Siswa, Kelas, Jenis Kelamin, Status (Aktif / Stop), Aksi (lihat, edit, hapus). Fitur: cari berdasarkan nama, Import Data, Tambah data siswa, pagination 10 data per halaman (“Showing 1–10 data”).
5.5 Manajemen Siswa — Data Pelanggaran
Kartu: Total pelanggaran, Kategori berbeda, Pelanggaran terakhir (tanggal). Tabel kolom: Tanggal Kejadian, Nama Siswa, Kelas, Kategori, Deskripsi, Poin, Aksi (lihat, edit). Fitur: cari nama, filter “Periode: 30 Hari terakhir”, Import Data Excel, Import Data PDF, Tambah data pelanggaran.
Poin yang terlihat di contoh: 5, 10, 20, dengan warna berbeda (hijau muda, kuning muda, merah muda). Aturan warna poin dan ambang batasnya tidak tertulis di desain; tentukan bersama pemilik desain sebelum coding.
5.6 Bimbingan & Konseling — Pembinaan Siswa
Kartu: Total pembinaan, Pembinaan bulan ini, Siswa yang mendapat pembinaan. Tabel kolom: Tanggal Pembinaan, Nama Siswa, Kelas, Jenis Pembinaan, Pembina, Aksi (lihat, edit). Fitur: cari nama, filter periode 30 hari, Import Excel/PDF, Tambah pembinaan.
5.7 Bimbingan & Konseling — Tindak Lanjut
Screen daftar tindak lanjut dan satu screen detail. Di desain, tindak lanjut terhubung ke pembinaan: ada pembinaan yang berstatus tindak lanjut (contoh di Dashboard: 4 tindak lanjut dari 120 pembinaan). Isi field detailnya mengikuti pola detail lain (tanggal, siswa, kelas, jenis, pembina, status, catatan).
5.8 Bimbingan & Konseling — Perkembangan Siswa
Kartu: Siswa dipantau, Perkembangan membaik, Perlu pemantauan. Grafik “Tren Pelanggaran” per bulan (Jul–Jun) dengan legenda Membaik / Perhatian / Belum mulai periode. Tabel kolom: Nama Siswa, NIS, Kelas, Pemantauan Terakhir, Perkembangan (Membaik), Aksi (lihat, edit). Fitur: cari nama, filter periode, Tambah perkembangan.
5.9 Master Data
Kategori & Poin Pelanggaran: master kategori dan poinnya. Kategori yang terlihat di desain: Ketidakhadiran, Keterlambatan, Ketertiban, Atribut, Lainnya. Poin per kategori tidak tercantum eksplisit di screen ini; ambil dari data contoh pelanggaran (5/10/20) hanya sebagai petunjuk, bukan keputusan final.
Data Kelas: master kelas. Contoh kelas yang terlihat: X RPL 1, XI RPL 1, dan kelompok angkatan X / XI / XII. Struktur kelas (tingkat, jurusan, nomor rombel) perlu dikonfirmasi, jangan menebak formatnya.
5.10 Profile dan Detail Siswa
Profile: profil akun Guru BK yang login.
Detail Siswa punya 4 tab/halaman: Informasi, Riwayat Pelanggaran, Riwayat Pembinaan, Perkembangan Siswa. Ini satu kesatuan: satu siswa, empat sudut pandang. Saat coding, buat satu halaman /siswa/:id dengan tab, bukan empat halaman yang tidak terhubung.
6. Alur utama
6.1 Guru BK mencatat pelanggaran
Login sebagai Guru BK.
Dari Dashboard klik “Catat pelanggaran”, atau buka Data Pelanggaran lalu “Tambah data pelanggaran”.
Pilih siswa (berdasarkan NIS/nama/kelas), pilih kategori, isi tanggal kejadian dan deskripsi. Poin terisi dari master kategori.
Simpan. Data muncul di tabel Data Pelanggaran, di riwayat siswa, dan di agregat Dashboard.
Kalau poin siswa melewati ambang yang disepakati, sistem menandai siswa itu untuk pembinaan. Ambang ini belum ditentukan di desain; jangan buat angka sendiri tanpa konfirmasi.
6.2 Guru BK melakukan pembinaan dan tindak lanjut
Buka Pembinaan Siswa, klik “Tambah pembinaan”.
Pilih siswa, isi tanggal pembinaan, jenis pembinaan, dan pembina (Guru BK yang login).
Kalau pembinaan belum selesai, buat Tindak Lanjut dengan status dan rencana berikutnya.
Setiap tindak lanjut dicatat tanggal dan hasilnya, sampai statusnya selesai.
Perkembangan siswa dicatat terpisah di Perkembangan Siswa, dengan status Membaik / Perhatian / Belum mulai periode.
6.3 Guru BK melihat laporan dan statistik
Dashboard dan Perkembangan Siswa adalah laporan utama di desain. Tidak ada screen laporan cetak/PDF khusus di Figma. Kalau laporan unduhan diminta, tentukan formatnya (PDF/Excel, periode, kolom) bersama pemilik desain sebelum coding, karena tidak ada di desain.
7. Model data (usulan)
Ini model yang diturunkan dari tabel dan field yang terlihat di desain. Nama tabel/kolom boleh disesuaikan saat coding, tapi relasinya jangan diubah diam-diam.
pengguna

- id, username (unik), password_hash, nama, peran (guru_bk),
  email (untuk reset password), dibuat_pada, diubah_pada

siswa

- id, nis (unik), nama, kelas_id, jenis_kelamin (Laki-laki / Perempuan),
  status (Aktif / Stop), dibuat_pada, diubah_pada

kelas

- id, tingkat (X / XI / XII), jurusan, nomor_rombel, nama_kelas (contoh: XI RPL 1),
  dibuat_pada, diubah_pada

kategori_pelanggaran

- id, nama (contoh: Ketidakhadiran, Keterlambatan, Ketertiban, Atribut, Lainnya),
  poin, deskripsi, aktif, dibuat_pada, diubah_pada

pelanggaran

- id, siswa_id -> siswa.id, kategori_id -> kategori_pelanggaran.id,
  tanggal_kejadian, deskripsi, poin (disalin dari kategori saat dicatat),
  dicatat_oleh -> pengguna.id, dibuat_pada, diubah_pada

pembinaan

- id, siswa_id -> siswa.id, tanggal_pembinaan, jenis_pembinaan,
  pembina_id -> pengguna.id, catatan, status (Selesai / Tindak Lanjut),
  dibuat_pada, diubah_pada

tindak_lanjut

- id, pembinaan_id -> pembinaan.id, tanggal, rencana, hasil,
  status (Belum / Berjalan / Selesai), dibuat_pada, diubah_pada

perkembangan

- id, siswa_id -> siswa.id, tanggal_pemantauan, status (Membaik / Perhatian / Belum mulai),
  catatan, dicatat_oleh -> pengguna.id, dibuat_pada, diubah_pada
  Catatan model:
  Poin pelanggaran disalin ke tabel pelanggaran saat dicatat, supaya kalau poin master diubah belakangan, riwayat lama tidak ikut berubah.
  Total poin siswa dihitung dari jumlah poin di pelanggaran, bukan disimpan sebagai angka tetap di siswa, supaya tidak ada dua sumber kebenaran.
  Hapus data di desain memakai tombol hapus di tabel. Untuk data siswa dan pelanggaran, lebih aman memakai soft-delete (status nonaktif / dihapus) daripada hapus permanen, karena ini data riwayat sekolah. Putuskan bersama pemilik desain sebelum coding.
  Import Excel/PDF yang ada di desain (Data Siswa, Data Pelanggaran, Pembinaan) berarti ada kebutuhan impor massal. Format kolom impor harus ditulis terpisah sebelum coding; jangan mengarang formatnya.

8. Arsitektur yang diusulkan (Laravel Versi Terbaru)
   Teknologi resmi yang diputuskan untuk vibe coding dan implementasi proyek adalah **Laravel versi terbaru (Laravel 11.x / 12.x)** dengan ekosistem modern PHP 8.2+.
   
   Rancangan arsitektur inti:
   - **Framework Backend:** Laravel versi terbaru (struktur streamlined: `bootstrap/app.php`, routing ringkas, middleware terpusat).
   - **Frontend UI:** Laravel Blade + Alpine.js + Tailwind CSS (atau Laravel Livewire v3 / Laravel Inertia.js Vue/React). Layout sidebar konsisten untuk semua halaman dalam sesuai 22 screen Figma.
   - **Database:** MySQL 8.0+ / MariaDB. Menggunakan Eloquent ORM dengan Foreign Key constraints, indexing pada NIS, tanggal kejadian, dan relasi master.
   - **Authentication & Authorization:** Laravel Session Auth (Laravel Breeze / Fortify) berbasis username/password, dilengkapi proteksi CSRF, password hashing Argon2id/Bcrypt, serta Role Policy (default peran v1: `guru_bk`).
   - **File & Impor Massal:** Laravel Excel (Maatwebsite/FastExcel) untuk impor/ekspor data siswa, pelanggaran, dan pembinaan.
   - **Pelaporan & Cetak:** Paket PDF (Barryvdh DomPDF / Snappy) jika dibutuhkan ekspor laporan formal.
   - **Statistik & Agregat:** Single source of truth dihitung di backend melalui query Eloquent / agregasi database (GROUP BY, COUNT, SUM) dengan filter periode (Hari Ini, 7 Hari Terakhir, 30 Hari Terakhir, per bulan), bukan dikalkulasi di client-side.
   - **Scope v1:** Fokus pada alur kerja Guru BK desktop (1440px). Aplikasi mobile terpisah, chatbot/AI prediktif, dan portal publik siswa/wali disiapkan untuk fase pasca-v1 setelah alur utama sekolah stabil.

9. Struktur Routing & Endpoint Laravel (routes/web.php)
   Mapping rute disesuaikan dengan arsitektur Laravel (Web / Resource Controller) untuk kemudahan vibe coding:

   **Publik & Autentikasi (`routes/web.php`):**
   - `GET  /` -> `LandingPageController@index` (Landing Page publik)
   - `GET  /login` -> `AuthenticatedSessionController@create` (Tampilan login)
   - `POST /login` -> `AuthenticatedSessionController@store` (Proses login username + password)
   - `POST /logout` -> `AuthenticatedSessionController@destroy`
   - `GET  /lupa-password` -> `PasswordResetLinkController@create` (Enter Email)
   - `POST /lupa-password` -> `PasswordResetLinkController@store`
   - `GET  /reset-password/{token}` -> `NewPasswordController@create` (Enter New Password)
   - `POST /reset-password` -> `NewPasswordController@store`

   **Area Terproteksi (`middleware(['auth'])`):**
   - **Dashboard:**
     - `GET  /dashboard` -> `DashboardController@index` (Ringkasan statistik, tren 7 hari, kategori terbanyak, aktivitas terbaru)
   - **Manajemen Siswa:**
     - `GET  /siswa` -> `SiswaController@index` (Tabel siswa, pagination 10, pencarian q, filter kelas)
     - `GET  /siswa/create` -> `SiswaController@create`
     - `POST /siswa` -> `SiswaController@store`
     - `GET  /siswa/{id}` -> `SiswaController@show` (Halaman detail siswa dengan tab: Informasi, Pelanggaran, Pembinaan, Perkembangan)
     - `GET  /siswa/{id}/edit` -> `SiswaController@edit`
     - `PUT  /siswa/{id}` -> `SiswaController@update`
     - `DELETE /siswa/{id}` -> `SiswaController@destroy` (Soft delete)
     - `POST /siswa/import` -> `SiswaImportController@store` (Impor Excel/CSV)
   - **Data Pelanggaran:**
     - `GET  /pelanggaran` -> `PelanggaranController@index` (Tabel pelanggaran, filter 30 hari, cari nama)
     - `GET  /pelanggaran/create` -> `PelanggaranController@create`
     - `POST /pelanggaran` -> `PelanggaranController@store`
     - `GET  /pelanggaran/{id}` -> `PelanggaranController@show` (Detail pelanggaran)
     - `GET  /pelanggaran/{id}/edit` -> `PelanggaranController@edit`
     - `PUT  /pelanggaran/{id}` -> `PelanggaranController@update`
     - `DELETE /pelanggaran/{id}` -> `PelanggaranController@destroy`
     - `POST /pelanggaran/import` -> `PelanggaranImportController@store`
     - `GET  /pelanggaran/export` -> `PelanggaranExportController@export` (Excel / PDF)
   - **Bimbingan & Konseling (Pembinaan, Tindak Lanjut, Perkembangan):**
     - `GET  /pembinaan` -> `PembinaanController@index`
     - `POST /pembinaan` -> `PembinaanController@store`
     - `GET  /pembinaan/{id}` -> `PembinaanController@show`
     - `PUT  /pembinaan/{id}` -> `PembinaanController@update`
     - `GET  /tindak-lanjut` -> `TindakLanjutController@index`
     - `POST /tindak-lanjut` -> `TindakLanjutController@store`
     - `GET  /tindak-lanjut/{id}` -> `TindakLanjutController@show`
     - `PUT  /tindak-lanjut/{id}` -> `TindakLanjutController@update`
     - `GET  /perkembangan` -> `PerkembanganController@index`
     - `POST /perkembangan` -> `PerkembanganController@store`
     - `GET  /perkembangan/{id}` -> `PerkembanganController@show`
     - `PUT  /perkembangan/{id}` -> `PerkembanganController@update`
   - **Master Data:**
     - `GET  /master/kategori` -> `KategoriPelanggaranController@index`
     - `POST /master/kategori` -> `KategoriPelanggaranController@store`
     - `PUT  /master/kategori/{id}` -> `KategoriPelanggaranController@update`
     - `DELETE /master/kategori/{id}` -> `KategoriPelanggaranController@destroy`
     - `GET  /master/kelas` -> `KelasController@index`
     - `POST /master/kelas` -> `KelasController@store`
     - `PUT  /master/kelas/{id}` -> `KelasController@update`
     - `DELETE /master/kelas/{id}` -> `KelasController@destroy`
   - **Profil Pengguna:**
     - `GET  /profile` -> `ProfileController@edit`
     - `PATCH /profile` -> `ProfileController@update`
Aturan umum API: semua endpoint halaman dalam butuh login. Validasi di backend, bukan hanya di frontend. Pagination 10 data per halaman mengikuti desain. Pencarian nama memakai q. Filter periode memakai parameter yang sama dengan label di desain.
10. Keamanan dan data siswa
Data siswa adalah data sensitif. Jangan tampilkan NIS, nama, dan riwayat pelanggaran di halaman publik (Landing Page).
Login hanya dengan username + password. Jangan simpan password plain, jangan kirim password lewat URL.
Reset password memakai token sekali pakai dan masa berlaku; token tidak boleh bisa dipakai ulang.
Setiap pencatatan menyimpan siapa yang mencatat (dicatat_oleh / pembina_id), supaya riwayat bisa dipertanggungjawabkan.
Impor massal harus divalidasi: NIS duplikat, kelas tidak dikenal, kategori tidak dikenal, dan tanggal tidak valid harus ditolak per baris dengan pesan yang jelas, bukan diam-diam dilewati.
Backup database dan pembatasan siapa yang bisa ekspor data perlu diputuskan bersama sekolah sebelum sistem dipakai di data asli.
11. Design system dan aset
Layout: desktop 1440px. Sidebar kiri tetap, konten kanan dengan kartu-kartu putih di atas latar hijau muda #F5F7F5 / #E9F0EA.
Warna utama: hijau #26652E untuk sidebar aktif, kartu utama, dan tombol utama. Kuning #FED000 untuk aksen dan tombol tambah. Lihat Bagian 2 untuk token lengkap.
Tabel: header abu, baris bergaris, aksi lihat (biru), edit (hijau), hapus (merah). Status memakai pill: Aktif hijau, Stop merah muda, Membaik hijau, dan seterusnya.
Pagination: 10 data per halaman, tombol Prev / nomor halaman / Next.
Aset di Drive (folder “assets”, lihat Bagian 12):
screenshots/ — 22 PNG, satu per screen.
images/ — 101 PNG (1 export full-page + 100 gambar mentah; unik isi: 33).
icons/ — 326 SVG (unik isi: 80).
system_design.md — dokumen ini, salinannya juga di Drive.
README.md dan manifest.json dari ekstraksi 5 Nov 2026 ikut disertakan di folder assets, supaya asal asetnya tetap terlacak.
Font: belum ditentukan (lihat Bagian 2). Jangan pakai font sembarangan sebagai “font resmi” sebelum dikonfirmasi.
12. Folder Drive “assets”
Folder Drive baru bernama “assets” dibuat untuk permintaan ini, berisi salinan aset SIPPS yang sudah diekstrak 5 Nov 2026 (bukan unduhan ulang dari Figma, supaya hemat limit Figma). Isinya sama dengan folder lama “SIPPS - Figma Assets”, ditambah dokumen ini.
Folder lama: “SIPPS - Figma Assets”, https://drive.google.com/drive/folders/1FG6haw3Ml_OLY73duSA8uIrQRQ7CySP2
Folder baru: “assets” — link diisi setelah pembuatan di Drive (lihat laporan pengiriman di chat).
Folder tidak di-share ke siapa pun. Jangan share tanpa izin Aqyla.
13. Rencana implementasi bertahap
Fase 1 — Fondasi dan auth
Login, reset password, layout sidebar, Profile, Master Data (kategori/poin, kelas).
Fase 2 — Inti pencatatan
Data Siswa (CRUD, cari, pagination, import), Data Pelanggaran (CRUD, filter periode, import Excel/PDF).
Fase 3 — Pembinaan dan perkembangan
Pembinaan Siswa, Tindak Lanjut, Perkembangan Siswa, plus halaman Detail Siswa dengan 4 tab.
Fase 4 — Dashboard dan laporan
Agregat dashboard, tren, kategori terbanyak, pelanggaran per angkatan, aktivitas terbaru. Uji dengan data contoh dulu, bukan data asli sekolah.
Setelah v1 — baru diputuskan
Akses siswa/orang tua, laporan unduhan PDF/Excel, notifikasi, dan fitur lain yang belum ada di desain.
14. Yang masih harus dikonfirmasi
Font resmi SIPPS — tidak ada di Figma.
Ambang poin dan aturan warna poin (5 / 10 / 20 di contoh) serta kapan siswa masuk pembinaan.
Format kolom impor Excel/PDF untuk siswa, pelanggaran, dan pembinaan.
Apakah hapus data memakai soft-delete atau hapus permanen.
Apakah siswa dan orang tua benar-benar butuh akun, dan kalau ya, apa yang boleh mereka lihat.
Format laporan unduhan, kalau diminta (PDF/Excel, periode, kolom).
Aturan reset password: link email, masa berlaku token, batas percobaan login.
Isi jawaban FAQ Landing Page yang lengkap.
Icon yang terpotong di 5 screen, serta modal dan sidebar yang belum diekstrak terpisah — apakah perlu diambil susulan dari Figma.
Teknologi final (frontend/backend/database) dan tempat hosting, diputuskan Tim Nirwana.
Lampiran: daftar screen
01-landing-page (1:27, 1440×4830)
02-login-page (1:224)
03-dashboard (1:257)
04-data-siswa (1:683)
05-data-pelanggaran (1:992)
06-pembinaan-siswa (1:1319)
07-tindak-lanjut (1:1606)
08-perkembangan-siswa (1:1897)
09-kategori-poin-pelanggaran (1:2193)
10-data-kelas (1:2388)
11-profile (1:2555)
12-detail-perkembangan-siswa (1:2686)
13-detail-tindak-lanjut (1:2840)
14-detail-pembinaan (1:3079)
15-detail-pelanggaran (1:3260)
16-detail-siswa-informasi (1:3415)
17-detail-siswa-riwayat-pelanggaran (1:3572)
18-detail-siswa-riwayat-pembinaan (1:3752)
19-detail-siswa-perkembangan (1:3925)
20-enter-email-page (1:5442)
21-enter-new-password-page (1:5494)
22-landing-page-2 (1:5526, duplikat Landing Page)
