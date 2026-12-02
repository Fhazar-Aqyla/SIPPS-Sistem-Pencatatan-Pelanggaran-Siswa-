<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Pemanggilan Wali Murid — {{ $siswa?->nama }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1A1A1A; line-height: 1.55; margin: 20px; }
        .kop { border-bottom: 3px double #26652E; padding-bottom: 10px; text-align: center; margin-bottom: 20px; }
        .kop h2 { margin: 0; font-size: 16px; color: #26652E; }
        .kop p { margin: 2px 0; font-size: 10px; color: #555; }
        .meta { margin-bottom: 18px; }
        .meta td { padding: 2px 8px 2px 0; }
        .box { background: #F5F7F5; border-left: 4px solid #26652E; padding: 12px; margin: 14px 0; }
        .ttd { margin-top: 40px; width: 100%; }
        .ttd td { width: 50%; vertical-align: top; }
    </style>
</head>
<body>
    <div class="kop">
        <h2>YAYASAN PEMBINA LEMBAGA PENDIDIKAN PGRI</h2>
        <h2>SMK PGRI TELAGASARI</h2>
        <p>Jl. Raya Telagasari - Kosambi No. 35, Telagasari, Kabupaten Karawang, Jawa Barat</p>
        <p>Unit Bimbingan dan Konseling (BK) — Sistem Pencatatan Pelanggaran Siswa (SIPPS)</p>
    </div>

    <table class="meta">
        <tr><td>Nomor</td><td>: {{ $pembinaan->kode_dokumen }}/BK-SMKPGRI/{{ now()->format('Y') }}</td></tr>
        <tr><td>Lampiran</td><td>: -</td></tr>
        <tr><td>Perihal</td><td>: <strong>Undangan Konseling &amp; Pembinaan Wali Murid</strong></td></tr>
    </table>

    <p>Kepada Yth.<br><strong>Bapak/Ibu Orang Tua / Wali Murid dari {{ $siswa?->nama ?? '-' }}</strong><br>di Tempat</p>

    <p>Dengan hormat,</p>
    <p>Dalam rangka pembinaan kedisiplinan dan pendampingan karakter peserta didik di SMK PGRI Telagasari, kami mengundang Bapak/Ibu Wali Murid untuk hadir pada sesi konsultasi Bimbingan dan Konseling bersama Guru BK terkait evaluasi putra/putri Bapak/Ibu:</p>

    <div class="box">
        <strong>Nama Siswa:</strong> {{ $siswa?->nama ?? '-' }} (NIS: {{ $siswa?->nis ?? '-' }})<br>
        <strong>Kelas:</strong> {{ $siswa?->kelas?->nama_kelas ?? '-' }}<br>
        <strong>Jenis Pembinaan:</strong> {{ $pembinaan->jenis_pembinaan }}<br>
        <strong>Total Akumulasi Poin:</strong> {{ $siswa?->total_poin ?? 0 }} Poin<br>
        <strong>Tanggal Pertemuan:</strong> {{ $pembinaan->tanggal_pembinaan?->locale('id')->translatedFormat('l, d F Y') }} (Pukul {{ $pembinaan->waktu_pembinaan ?? '08.30 WIB' }})<br>
        <strong>Tempat:</strong> Ruang Bimbingan &amp; Konseling SMK PGRI Telagasari
    </div>

    <p><strong>Ringkasan Catatan Pembinaan:</strong><br>{{ $pembinaan->catatan ?? 'Pembahasan kedisiplinan dan rencana pembinaan bersama.' }}</p>

    <p>Mengingat pentingnya kerja sama antara sekolah dan orang tua dalam pembinaan peserta didik, kami sangat mengharapkan kehadiran Bapak/Ibu tepat pada waktunya. Atas perhatian dan kerja samanya, kami ucapkan terima kasih.</p>

    <table class="ttd">
        <tr>
            <td></td>
            <td style="text-align:center;">
                Telagasari, {{ now()->locale('id')->translatedFormat('d F Y') }}<br>
                Guru Bimbingan &amp; Konseling,<br><br><br><br>
                <strong><u>{{ $pembinaan->pembina?->name ?? 'Guru BK SMK PGRI Telagasari' }}</u></strong>
            </td>
        </tr>
    </table>
</body>
</html>
