<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Disiplin 360° — {{ $siswa->nama }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1A1A1A; line-height: 1.45; }
        .kop { border-bottom: 3px double #26652E; padding-bottom: 8px; text-align: center; margin-bottom: 16px; }
        .kop h2 { margin: 0; font-size: 15px; color: #26652E; }
        .kop p { margin: 2px 0; font-size: 10px; color: #555; }
        .section { margin-top: 16px; }
        .section h3 { font-size: 12px; color: #26652E; border-bottom: 1px solid #DCE5DD; padding-bottom: 4px; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { border: 1px solid #D1D5DB; padding: 5px 7px; text-align: left; }
        th { background: #F5F7F5; font-size: 10px; }
        .tier-box { background: #FEF3C7; border-left: 4px solid #92400E; padding: 8px 12px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="kop">
        <h2>SMK PGRI TELAGASARI</h2>
        <p>Jl. Raya Telagasari - Kosambi No. 35, Karawang | Bimbingan &amp; Konseling (SIPPS)</p>
        <p><strong>REKAPITULASI CATATAN KEDISIPLINAN &amp; PEMBINAAN SISWA</strong></p>
    </div>

    <table>
        <tr>
            <th style="width:18%;">NIS</th><td style="width:32%;">{{ $siswa->nis }}</td>
            <th style="width:18%;">Kelas</th><td style="width:32%;">{{ $siswa->kelas?->nama_kelas ?? '-' }}</td>
        </tr>
        <tr>
            <th>Nama Siswa</th><td><strong>{{ $siswa->nama }}</strong></td>
            <th>Status Siswa</th><td>{{ $siswa->status }}</td>
        </tr>
        <tr>
            <th>Total Poin</th><td><strong>{{ $siswa->total_poin }} Poin</strong></td>
            <th>Kontak Wali</th><td>{{ $siswa->kontak_ortu ?? '-' }}</td>
        </tr>
    </table>

    <div class="tier-box">
        <strong>Status Ambang Poin ({{ $siswa->tingkat_disiplin['tier'] }} — {{ $siswa->tingkat_disiplin['label'] }}):</strong><br>
        {{ $siswa->tingkat_disiplin['rekomendasi'] }}
    </div>

    <div class="section">
        <h3>Riwayat Pelanggaran ({{ $siswa->pelanggaran->count() }})</h3>
        <table>
            <thead>
                <tr><th>Tanggal</th><th>Kategori</th><th>Deskripsi</th><th>Poin</th></tr>
            </thead>
            <tbody>
                @forelse($siswa->pelanggaran as $pel)
                    <tr>
                        <td>{{ $pel->tanggal_kejadian?->format('d/m/Y') }}</td>
                        <td>{{ $pel->kategori?->nama ?? '-' }}</td>
                        <td>{{ $pel->deskripsi }}</td>
                        <td>{{ $pel->poin }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" style="text-align:center;">Tidak ada catatan pelanggaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="section">
        <h3>Riwayat Pembinaan &amp; Konseling ({{ $siswa->pembinaan->count() }})</h3>
        <table>
            <thead>
                <tr><th>Tanggal</th><th>Jenis Pembinaan</th><th>Pembina</th><th>Status</th><th>Catatan</th></tr>
            </thead>
            <tbody>
                @forelse($siswa->pembinaan as $pmb)
                    <tr>
                        <td>{{ $pmb->tanggal_pembinaan?->format('d/m/Y') }}</td>
                        <td>{{ $pmb->jenis_pembinaan }}</td>
                        <td>{{ $pmb->pembina?->name ?? '-' }}</td>
                        <td>{{ $pmb->status }}</td>
                        <td>{{ $pmb->catatan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center;">Belum ada catatan pembinaan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:28px; text-align:right; font-size:10px;">
        Telagasari, {{ now()->locale('id')->translatedFormat('d F Y') }}<br><br><br>
        <strong>{{ auth()->user()?->name ?? 'Guru BK' }}</strong><br>
        Guru Bimbingan &amp; Konseling
    </div>
</body>
</html>
