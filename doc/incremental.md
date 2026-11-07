
## Incremental Development & Commit Workflow

Saya ingin kamu menerapkan workflow pengembangan secara bertahap (*incremental development*) dengan Git. Jangan mengerjakan seluruh perubahan sekaligus lalu membuat satu commit besar di akhir.

**Prinsip utama: Satu perubahan logis yang selesai = Satu commit.**

### 1. Kerjakan secara bertahap

- Pecah pekerjaan menjadi beberapa perubahan kecil berdasarkan fitur, komponen, fungsi, bug fix, atau bagian pekerjaan yang memiliki tujuan jelas.
- Kerjakan satu perubahan terlebih dahulu. Jangan langsung mengimplementasikan semua perubahan dalam satu waktu.
- Setelah satu perubahan selesai dan sudah diverifikasi, segera buat commit sebelum melanjutkan ke perubahan berikutnya.
- Jangan menunggu seluruh task selesai untuk membuat commit.
- Lanjutkan ke perubahan berikutnya setelah commit sebelumnya berhasil dibuat.

### 2. Aturan commit

Setiap commit harus mewakili satu perubahan yang spesifik dan dapat dipahami secara mandiri.

Contoh workflow:

1. Membuat struktur komponen navbar → commit.
2. Mengimplementasikan tampilan navbar → commit.
3. Menambahkan responsive navbar → commit.
4. Membuat validasi form login → commit.
5. Memperbaiki bug autentikasi → commit.
6. Menambahkan loading state → commit.

Gunakan commit message yang deskriptif dan mengikuti pola Conventional Commits jika sesuai.

Contoh:

- `feat: add responsive navbar`
- `feat: implement login form validation`
- `fix: resolve authentication redirect issue`
- `refactor: extract reusable button component`
- `style: improve dashboard spacing`

Jangan membuat commit kosong, commit yang tidak memiliki perubahan bermakna, atau memecah satu perubahan secara artifisial hanya untuk memperbanyak jumlah commit.

### 3. Verifikasi sebelum commit

Sebelum membuat setiap commit:

- Periksa perubahan menggunakan `git diff`.
- Pastikan perubahan hanya mencakup pekerjaan yang sedang dikerjakan.
- Jalankan pemeriksaan atau testing yang relevan jika tersedia.
- Pastikan tidak ada perubahan yang tidak sengaja ikut masuk.
- Stage hanya file yang berkaitan dengan perubahan tersebut.
- Buat commit setelah perubahan dinyatakan selesai.

Jika terdapat perubahan milik saya yang sudah ada sebelum pekerjaan dimulai, jangan menghapus, menimpa, atau memasukkannya ke dalam commit tanpa izin.

### 4. Jangan menumpuk perubahan

Hindari pola kerja seperti:

- Mengubah banyak komponen sekaligus.
- Menambahkan beberapa fitur yang tidak berkaitan dalam satu batch.
- Menyelesaikan seluruh pekerjaan terlebih dahulu.
- Membuat satu commit besar yang mencakup semua perubahan.

Sebaliknya, selesaikan satu unit pekerjaan, commit, kemudian lanjutkan ke unit berikutnya.

### 5. Ketentuan Git

- Gunakan branch yang sedang aktif kecuali saya meminta perubahan branch.
- Jangan melakukan `git commit --amend`, reset, rebase, atau mengubah riwayat commit tanpa izin.
- Jangan melakukan push secara otomatis. Push hanya jika saya memintanya.
- Jika konfigurasi Git atau kondisi repository menghalangi commit, jelaskan kendalanya dan jangan memaksakan proses.
- Jika perubahan tidak memerlukan modifikasi kode atau tidak menghasilkan perubahan file, tidak perlu membuat commit.

### 6. Laporan progres

Setelah setiap commit berhasil dibuat, berikan laporan singkat yang mencakup:

- Perubahan yang telah diselesaikan.
- Commit message.
- Short commit hash.
- Hasil testing atau verifikasi.

Setelah itu lanjutkan ke perubahan logis berikutnya tanpa menunggu instruksi tambahan dari saya.

### 7. Prioritas utama

Saya lebih memilih rangkaian commit kecil yang bermakna, terstruktur, dan merepresentasikan proses pengembangan sebenarnya daripada satu commit besar yang menampung seluruh pekerjaan.

Terapkan workflow ini secara konsisten untuk setiap task pengembangan, baik ketika membuat fitur baru, memperbaiki bug, melakukan refactoring, maupun memperbaiki UI/UX.

**Jangan hanya menyelesaikan task. Pastikan riwayat Git juga merepresentasikan tahapan pekerjaan yang benar-benar dilakukan.**
