<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Pembinaan Siswa — SMK PGRI Telagasari</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1A1A1A; }
        .header { border-bottom: 2px solid #26652E; padding-bottom: 10px; margin-bottom: 16px; }
        .school { font-size: 16px; font-weight: bold; color: #26652E; }
        .sub { font-size: 10px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #D1D5DB; padding: 6px 8px; text-align: left; }
        th { background-color: #26652E; color: #FFFFFF; font-size: 10px; }
        .footer { margin-top: 24px; text-align: right; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="school">SMK PGRI TELAGASARI</div>
        <div class="sub">Jl. Raya Telagasari - Kosambi No. 35, Karawang, Jawa Barat | Unit Bimbingan &amp; Konseling (SIPPS)</div>
    </div>

    <h3 style="margin:0 0 4px 0;">Laporan Rekapitulasi Pembinaan Siswa</h3>
    <div class="sub">Periode Filter: {{ strtoupper(str_replace('_', ' ', $periode)) }} | Dicetak oleh: {{ $dicetakOleh }} | Tanggal Cetak: {{ now()->format('d/m/Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Jenis Pembinaan</th>
                <th>Pembina</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->tanggal_pembinaan?->format('d/m/Y') }}</td>
                    <td>{{ $item->siswa?->nis ?? '-' }}</td>
                    <td>{{ $item->siswa?->nama ?? '-' }}</td>
                    <td>{{ $item->siswa?->kelas?->nama_kelas ?? '-' }}</td>
                    <td>{{ $item->jenis_pembinaan }}</td>
                    <td>{{ $item->pembina?->name ?? '-' }}</td>
                    <td>{{ $item->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center;">Tidak ada data pembinaan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Telagasari, {{ now()->locale('id')->translatedFormat('d F Y') }}<br><br><br>
        <strong>{{ $dicetakOleh }}</strong><br>
        Guru Bimbingan &amp; Konseling
    </div>
</body>
</html>
