# SIPPS — UI/UX Design System & Specification
**Panduan Desain Antarmuka, Design Tokens, dan Spesifikasi Komponen**

---

| Properti | Detail |
| :--- | :--- |
| **Sumber Desain** | Figma “SIPPS” (File Key: `0OtgM9bF90x3vKUF6OGONm`, Page 1, Node `0:1`) |
| **Total Layar Utama** | 22 Layar (Resolusi Dasar: 1440×926 px; Landing Page: 1440×4830 px) |
| **Koleksi Token** | SIPPS Design Collection |
| **Karakter Visual** | Clean Institutional, Trustworthy, Modern Islamic-Green, Human-centered Counseling |
| **Framework CSS** | Tailwind CSS v3/v4 |
| **Rekomendasi Font** | Plus Jakarta Sans / Inter |

---

## 1. Filosofi Visual & Arah Desain

Sistem antarmuka SIPPS ditujukan untuk staf pengajar dan Guru Bimbingan Konseling (BK) di lingkungan SMK PGRI Telagasari. Karakter desain memadukan:
1. **Kejelasan (*Clarity*):** Data pelanggaran dan rekam jejak siswa disajikan terstruktur tanpa visual yang bising atau membingungkan.
2. **Ketenangan & Pembinaan (*Calm & Restorative*):** Dominasi warna hijau alam (*Forest Green*) menciptakan nuansa yang bersahabat dan suportif, bukan sekadar menghukum, selaras dengan semangat pembinaan (*coaching*).
3. **Hirarki Informasi yang Tegas:** Pembedaan jelas antara kartu metrik, tabel riwayat, dan badge tingkat keparahan pelanggaran menggunakan kode warna konsisten.

---

## 2. Palet Warna & Design Tokens

Semua token warna diekstraksi langsung dari file Figma resmi dan dikonfigurasi untuk integrasi langsung di `tailwind.config.js`.

### 2.1 Token Warna Utama

| Token Name | Hex Code | Penggunaan di Antarmuka | Tailwind Class Example |
| :--- | :--- | :--- | :--- |
| `primary-normal` | `#26652E` | Latar belakang sidebar, tombol utama, kartu metrik aktif, judul utama | `bg-[#26652E]`, `text-[#26652E]` |
| `primary-light` | `#E9F0EA` | Latar belakang kontainer ringan, hover sidebar item, badge ringan | `bg-[#E9F0EA]` |
| `primary-light-hover` | `#DEE8E0` | Status hover pada tombol/elemen warna hijau muda | `hover:bg-[#DEE8E0]` |
| `primary-active` | `#BCCFBE` | Status aktif/terpilih pada navigasi sidebar | `bg-[#BCCFBE]` |
| `primary-dark` | `#1D4C23` | Border aksen dan kontras header tabel | `border-[#1D4C23]` |
| `accent-gold` | `#FED000` | Tombol aksi cepat tambah data, badge sorotan, indikator poin penting | `bg-[#FED000]`, `text-[#1A1A1A]` |

### 2.2 Warna Netral & Kanvas

| Token Name | Hex Code | Penggunaan |
| :--- | :--- | :--- |
| `black-main` | `#1A1A1A` | Teks judul utama, isi teks tebal, nilai angka metrik |
| `black-second` | `#787373` | Teks keterangan, label form, placeholder, tanggal, metadata tabel |
| `white-main` | `#FFFFFF` | Latar belakang kartu (*card surface*), modal, dropdown, pop-up |
| `white-second` | `#F5F7F5` | Latar belakang seluruh halaman (*canvas body background*) |
| `border-subtle` | `#E5E7EB` | Garis pemisah baris tabel dan border kartu |

### 2.3 Status & Severity (Tingkat Poin & Evaluasi Perkembangan)

```mermaid
flowchart LR
    Low["Ringan (Poin 5 / Membaik)<br>Text: #166534<br>BG: #DCFCE7"]
    Medium["Sedang (Poin 10 / Perhatian)<br>Text: #92400E<br>BG: #FEF3C7"]
    High["Berat (Poin 20+ / Stop)<br>Text: #DC2626<br>BG: #FEE2E2"]
```

| Tingkat / Status | Warna Teks | Warna Latar (Pill) | Arti & Konteks |
| :--- | :--- | :--- | :--- |
| **Ringan / Aktif / Membaik** | `#166534` | `#DCFCE7` | Poin 5, Siswa aktif, evaluasi perkembangan membaik |
| **Sedang / Perhatian** | `#92400E` | `#FEF3C7` | Poin 10, Siswa memerlukan pemantauan berkala |
| **Berat / Kritis / Stop** | `#DC2626` | `#FEE2E2` / `#E9C1C1` | Poin 20+, Siswa berstatus non-aktif/skorsing |
| **Netral / Belum Mulai** | `#4B5563` | `#F3F4F6` | Status pemantauan belum dimulai |

---

## 3. Tipografi & Hierarki Teks

Rekomendasi jenis font: **Plus Jakarta Sans** (Alternatif: **Inter**). Kedua font ini memiliki keterbacaan tinggi untuk format angka (*tabular numbers*) dan formulir data sekolah.

| Tingkat Hierarki | Ukuran | Weight | Line Height | Contoh Penggunaan |
| :--- | :--- | :--- | :--- | :--- |
| **Display H1** | 30px / `text-3xl` | Bold (700) | 38px | Hero Landing Page ("Pencatatan Terstruktur") |
| **Page Title** | 24px / `text-2xl` | Bold (700) | 32px | Judul halaman ("Dashboard", "Data Siswa") |
| **Section Title** | 18px / `text-lg` | SemiBold (600) | 26px | Judul kartu panel ("Tren Pelanggaran", "Aktivitas") |
| **Stat Metric** | 28px / `text-3xl` | Bold (700) | 34px | Angka metrik ("35", "1.124", "120") |
| **Body Regular** | 14px / `text-sm` | Regular (400) | 20px | Isi tabel, deskripsi paragraf, input text |
| **Body Medium** | 14px / `text-sm` | Medium (500) | 20px | Label form, nama siswa di baris tabel |
| **Caption / Badge** | 12px / `text-xs` | SemiBold (600) | 16px | Status pill, NIS, tanggal kejadian, badge poin |

---

## 4. Layout Grid & Struktur Halaman

Resolusi referensi desktop adalah **1440×926 px**.

```text
+---------------------------------------------------------------------------------------+
|  [SIDEBAR 260px]    |  [TOPBAR / HEADER - Sticky 64px]                                |
|                     |  Tanggal: Kamis, 29 Oktober 2026          [Search] [Guru BK]     |
|  - Logo SIPPS       +-----------------------------------------------------------------+
|  - SMK PGRI         |  [MAIN CONTENT AREA - Padding: px-8 py-6, BG: #F5F7F5]          |
|                     |                                                                 |
|  * Dashboard        |  [Breadcrumb / Page Title]                    [Aksi Tambah CTA] |
|  * Manajemen Siswa  |                                                                 |
|    - Data Siswa     |  +------------------+  +------------------+  +---------------+  |
|    - Pelanggaran    |  | Kartu Metrik 1   |  | Kartu Metrik 2   |  | Kartu Metrik 3|  |
|  * Bimbingan BK     |  +------------------+  +------------------+  +---------------+  |
|    - Pembinaan      |                                                                 |
|    - Tindak Lanjut  |  +-----------------------------------------------------------+  |
|    - Perkembangan   |  | Panel Utama: Grafik Tren / Filter Periode                 |  |
|  * Master Data      |  +-----------------------------------------------------------+  |
|    - Kategori Poin  |                                                                 |
|    - Data Kelas     |  +-----------------------------------------------------------+  |
|                     |  | Tabel Data / Pagination (10 data per halaman)             |  |
|  [Profil Guru BK]   |  +-----------------------------------------------------------+  |
+---------------------------------------------------------------------------------------+
```

### 4.1 Spesifikasi Sidebar
- **Lebar:** Lebar tetap 260px, tinggi `100vh` (*sticky* atau *fixed*).
- **Warna Latar:** `#26652E`.
- **Item Navigasi:**
  - Jarak antar item: 8px.
  - Padding item: `px-4 py-3`, sudut membulat `rounded-xl`.
  - Warna default teks/ikon: Putih dengan opasitas 80% (`text-white/80`).
  - Status aktif: Latar `#1D4C23` atau `#E9F0EA` dengan teks `#26652E` dan aksen garis tepi.
- **Profil Bawah:**
  - Menampilkan foto avatar lingkaran, nama Guru BK ("Anggia Skyee"), jabatan ("Guru BK"), dan ikon logout/settings.

### 4.2 Spesifikasi Topbar
- **Tinggi:** 64px, posisi di atas kanvas konten.
- **Elemen Kiri:** Tanggal aktual sistem dengan format Bahasa Indonesia (misal: "Kamis, 29 Oktober 2026").
- **Elemen Kanan:** Input pencarian cepat (*quick search*) dan ikon notifikasi status.

---

## 5. Spesifikasi Komponen Inti (Component Guidelines)

### 5.1 Kartu Metrik Ringkasan (*Summary Stat Card*)
- **Dimensi:** Tinggi sekitar 110px–125px, latar belakang putih murni (`#FFFFFF`), border radius `rounded-2xl`, border halus `border border-gray-100`, bayangan lembut `shadow-sm`.
- **Anatomi:**
  1. *Container Ikon:* Kotak sudut melengkung 44×44px di sisi kiri dengan latar belakang hijau muda (`#E9F0EA`) atau aksen kuning (`#FEF3C7`).
  2. *Label:* Teks abu-abu (`#787373`), ukuran 13px, font medium.
  3. *Nilai Metrik:* Angka tebal 28px (`#1A1A1A`), font bold.
  4. *Subketerangan/Trend:* Indikator kecil di bawah nilai (misal: "+2 hari ini").

### 5.2 Tabel Data Terstruktur (*Data Table*)
- **Header:** Latar abu-abu sangat muda (`bg-gray-50`), teks kapital kecil (`text-xs font-semibold text-gray-500 uppercase tracking-wider`), padding vertikal 12px.
- **Baris:** Padding sel 16px (`py-4 px-6`), garis batas bawah tipis `border-b border-gray-100`, efek hover `hover:bg-gray-50/60 transition-colors duration-150`.
- **Kolom Aksi:**
  - Tombol Ikon Lihat: Biru (`text-blue-600 hover:bg-blue-50 p-2 rounded-lg`).
  - Tombol Ikon Edit: Hijau (`text-emerald-600 hover:bg-emerald-50 p-2 rounded-lg`).
  - Tombol Ikon Hapus: Merah (`text-red-600 hover:bg-red-50 p-2 rounded-lg`).
- **Pagination Bar:**
  - Sisi kiri: Informasi jumlah ("Showing 1–10 of 124 data").
  - Sisi kanan: Tombol Prev/Next dan nomor halaman dengan latar putih, border abu-abu, sudut membulat `rounded-lg`.

### 5.3 Detail Siswa — 4 Tab Navigation
Pada halaman `/siswa/{id}`, navigasi menggunakan tab mendatar (*horizontal segment control*):
```html
<div class="flex border-b border-gray-200 space-x-6">
  <button class="py-3 font-semibold text-sm border-b-2 border-[#26652E] text-[#26652E]">
    Informasi
  </button>
  <button class="py-3 font-medium text-sm text-gray-500 hover:text-gray-700">
    Riwayat Pelanggaran
  </button>
  <button class="py-3 font-medium text-sm text-gray-500 hover:text-gray-700">
    Riwayat Pembinaan
  </button>
  <button class="py-3 font-medium text-sm text-gray-500 hover:text-gray-700">
    Perkembangan Siswa
  </button>
</div>
```

### 5.4 Tombol Utama (*Buttons*)
- **Primary CTA (Tambah / Simpan):**
  - Varian 1 (Aksen Kuning dari Desain): `bg-[#FED000] hover:bg-[#E5BC00] text-gray-900 font-semibold px-4 py-2.5 rounded-xl shadow-sm transition`.
  - Varian 2 (Hijau Sekolah): `bg-[#26652E] hover:bg-[#1D4C23] text-white font-medium px-4 py-2.5 rounded-xl shadow-sm transition`.
- **Secondary Button (Batal / Filter):**
  - `bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium px-4 py-2.5 rounded-xl transition`.
- **Touch & Accessibility Target:** Tinggi minimal 42px–44px untuk kenyamanan klik.

### 5.5 Formulir & Modal (*Forms & Modals*)
- **Input Fields:**
  - Tinggi `h-11`, padding `px-4`, border `border-gray-300`, sudut membulat `rounded-xl`.
  - Status fokus: `focus:border-[#26652E] focus:ring-2 focus:ring-[#26652E]/20 outline-none`.
- **Modal Dialog:**
  - Backdrop semi-transparan `bg-black/40 backdrop-blur-xs`.
  - Kotak modal di tengah layar, sudut membulat `rounded-2xl`, padding `p-6` atau `p-8`.
  - Header dengan tombol *close* (X) di kanan atas.

---

## 6. Visualisasi Data & Grafik (Chart Guidelines)

1. **Tren Pelanggaran 7 Hari (Line Chart):**
   - Garis kurva halus (*smooth spline*), warna garis `#26652E` dengan ketebalan 3px.
   - Area di bawah garis diberi gradasi transparan hijau (`rgba(38, 101, 46, 0.15)` ke `rgba(38, 101, 46, 0.0)`).
   - Tooltip interaktif menampilkan hari dan jumlah kejadian.
2. **Kategori Pelanggaran Terbanyak (Horizontal Bar Chart):**
   - Bar membulat di ujung kanan (`rounded-r-lg`).
   - Warna bar menggunakan gradasi hijau atau variasi aksen emas untuk bar tertinggi.
3. **Pelanggaran Berdasarkan Angkatan (Bar Chart):**
   - 3 kelompok bar berdampingan untuk Angkatan X, XI, dan XII.
   - Skema warna: Kelas X (`#26652E`), Kelas XI (`#FED000`), Kelas XII (`#787373`).

---

## 7. Desain Responsif & Standar Aksesibilitas

### 7.1 Breakpoints
- **Desktop (Utama):** $\ge 1280\text{px}$ (Optimal pada $1440\times926\text{px}$). Tampilan sidebar penuh, tabel data lengkap 6-7 kolom.
- **Tablet / Laptop Ringkas (1024px–1279px):** Sidebar tetap 240px, tabel mendukung scroll horizontal terarah pada data teks panjang.
- **Mobile (< 768px):** Sidebar otomatis berubah menjadi *off-canvas sliding drawer* dengan tombol hamburger menu pada header.

### 7.2 Standar Aksesibilitas (WCAG 2.1 AA)
- Rasio kontras teks utama (`#1A1A1A`) terhadap latar belakang putih (`#FFFFFF`) mencapai $16.1:1$ (jauh melampaui standar minimal $4.5:1$).
- Rasio kontras teks tombol hijau (`#FFFFFF` di atas `#26652E`) adalah $5.4:1$ (Lolos standar AA).
- Seluruh elemen input memiliki label eksplisit yang terbaca oleh *screen reader*.
- Semua interaksi tombol menyertakan `cursor-pointer` dan status fokus keyboard yang terlihat (*visible focus ring*).

