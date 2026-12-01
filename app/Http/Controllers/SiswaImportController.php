<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Services\ExcelService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SiswaImportController extends Controller
{
    public function __construct(private readonly ExcelService $excel) {}

    public function template(): StreamedResponse
    {
        $headers = ['NIS', 'Nama Siswa', 'Kelas', 'Jenis Kelamin', 'Status', 'Kontak Ortu', 'Alamat'];
        $sampleRows = [
            ['2026101', 'Budi Santoso', 'X RPL 1', 'Laki-laki', 'Aktif', '081234567890', 'Jl. Raya Telagasari No. 10'],
            ['2026102', 'Siti Aminah', 'XI TKJ 1', 'Perempuan', 'Aktif', '081298765432', 'Jl. Kosambi No. 24'],
        ];

        return $this->excel->downloadXlsx('template-import-siswa.xlsx', $headers, $sampleRows);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:5120'],
        ], [
            'file.required' => 'Pilih file Excel/CSV terlebih dahulu.',
            'file.mimes' => 'Format file harus .xlsx, .xls, atau .csv.',
        ]);

        $rows = $this->excel->readRows($request->file('file')->getRealPath());
        if (count($rows) <= 1) {
            return back()->with('error', 'File impor kosong atau hanya berisi baris header.');
        }

        $kelasMap = Kelas::all()->keyBy(fn (Kelas $k) => mb_strtolower($k->nama_kelas));
        $imported = 0;
        $errors = [];

        DB::transaction(function () use ($rows, $kelasMap, &$imported, &$errors) {
            foreach (array_slice($rows, 1) as $index => $row) {
                $lineNumber = $index + 2;
                $nis = trim($row[0] ?? '');
                $nama = trim($row[1] ?? '');
                $namaKelas = trim($row[2] ?? '');
                $jkRaw = mb_strtolower(trim($row[3] ?? ''));
                $statusRaw = trim($row[4] ?? 'Aktif');
                $kontak = trim($row[5] ?? '');
                $alamat = trim($row[6] ?? '');

                if ($nis === '' || $nama === '' || $namaKelas === '') {
                    $errors[] = "Baris {$lineNumber}: NIS, Nama, dan Kelas wajib diisi.";

                    continue;
                }

                if (Siswa::where('nis', $nis)->exists()) {
                    $errors[] = "Baris {$lineNumber}: NIS {$nis} sudah terdaftar.";

                    continue;
                }

                $kelas = $kelasMap->get(mb_strtolower($namaKelas));
                if (! $kelas) {
                    $errors[] = "Baris {$lineNumber}: Kelas '{$namaKelas}' tidak ditemukan di Master Data.";

                    continue;
                }

                $jk = match ($jkRaw) {
                    'l', 'laki-laki', 'laki laki', 'pria' => 'Laki-laki',
                    'p', 'perempuan', 'wanita' => 'Perempuan',
                    default => null,
                };

                if (! $jk) {
                    $errors[] = "Baris {$lineNumber}: Jenis kelamin '{$row[3]}' harus Laki-laki atau Perempuan.";

                    continue;
                }

                $status = in_array($statusRaw, ['Aktif', 'Stop', 'Lulus'], true) ? $statusRaw : 'Aktif';

                Siswa::create([
                    'nis' => $nis,
                    'nama' => $nama,
                    'kelas_id' => $kelas->id,
                    'jenis_kelamin' => $jk,
                    'status' => $status,
                    'kontak_ortu' => $kontak !== '' ? $kontak : null,
                    'alamat' => $alamat !== '' ? $alamat : null,
                ]);

                $imported++;
            }
        });

        if ($imported === 0 && count($errors) > 0) {
            return back()->with('error', 'Impor gagal: '.implode(' ', array_slice($errors, 0, 3)));
        }

        $message = "{$imported} data siswa berhasil diimpor.";
        if (count($errors) > 0) {
            $message .= ' Catatan dilewati: '.implode(' ', array_slice($errors, 0, 3));
        }

        return redirect()->route('siswa.index')->with('success', $message);
    }
}
