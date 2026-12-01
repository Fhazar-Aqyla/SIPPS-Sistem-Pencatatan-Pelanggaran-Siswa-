<?php

namespace App\Http\Controllers;

use App\Actions\Pelanggaran\CatatPelanggaranAction;
use App\Models\KategoriPelanggaran;
use App\Models\Pelanggaran;
use App\Models\Siswa;
use App\Services\ExcelService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PelanggaranExportController extends Controller
{
    public function __construct(private readonly ExcelService $excel) {}

    public function template(): StreamedResponse
    {
        $headers = ['NIS', 'Kategori', 'Tanggal (YYYY-MM-DD)', 'Deskripsi'];
        $sampleRows = [
            ['2025001', 'Keterlambatan', now()->toDateString(), 'Terlambat masuk gerbang pukul 07.15 WIB'],
            ['2025002', 'Atribut', now()->toDateString(), 'Tidak memakai dasi saat apel pagi'],
        ];

        return $this->excel->downloadXlsx('template-import-pelanggaran.xlsx', $headers, $sampleRows);
    }

    public function exportExcel(Request $request): StreamedResponse
    {
        $periode = (string) $request->query('periode', '30_hari');
        $items = Pelanggaran::with(['siswa.kelas', 'kategori', 'pencatat'])
            ->filterPeriode($periode)
            ->latest('tanggal_kejadian')
            ->get();

        $headers = ['Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Kategori', 'Deskripsi', 'Poin', 'Pencatat'];
        $rows = [];
        foreach ($items as $item) {
            $rows[] = [
                $item->tanggal_kejadian?->format('Y-m-d') ?? '-',
                $item->siswa?->nis ?? '-',
                $item->siswa?->nama ?? '-',
                $item->siswa?->kelas?->nama_kelas ?? '-',
                $item->kategori?->nama ?? '-',
                $item->deskripsi,
                $item->poin,
                $item->pencatat?->name ?? '-',
            ];
        }

        return $this->excel->downloadXlsx('rekap-pelanggaran-sipps.xlsx', $headers, $rows);
    }

    public function exportPdf(Request $request): Response
    {
        $periode = (string) $request->query('periode', '30_hari');
        $items = Pelanggaran::with(['siswa.kelas', 'kategori', 'pencatat'])
            ->filterPeriode($periode)
            ->latest('tanggal_kejadian')
            ->get();

        $pdf = Pdf::loadView('reports.pelanggaran-pdf', [
            'items' => $items,
            'periode' => $periode,
            'dicetakOleh' => $request->user()?->name ?? 'Guru BK',
        ])->setPaper('a4', 'landscape');

        return $pdf->download('rekap-pelanggaran-sipps.pdf');
    }

    public function import(Request $request, CatatPelanggaranAction $action): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:5120'],
        ]);

        $rows = $this->excel->readRows($request->file('file')->getRealPath());
        if (count($rows) <= 1) {
            return back()->with('error', 'File impor pelanggaran kosong.');
        }

        $siswaMap = Siswa::all()->keyBy('nis');
        $kategoriMap = KategoriPelanggaran::all()->keyBy(fn (KategoriPelanggaran $k) => mb_strtolower($k->nama));
        $imported = 0;
        $errors = [];
        $userId = (int) $request->user()->id;

        DB::transaction(function () use ($rows, $siswaMap, $kategoriMap, $action, $userId, &$imported, &$errors) {
            foreach (array_slice($rows, 1) as $idx => $row) {
                $line = $idx + 2;
                $nis = trim($row[0] ?? '');
                $kategoriName = trim($row[1] ?? '');
                $tanggal = trim($row[2] ?? now()->toDateString());
                $deskripsi = trim($row[3] ?? '');

                $siswa = $siswaMap->get($nis);
                $kategori = $kategoriMap->get(mb_strtolower($kategoriName));

                if (! $siswa || ! $kategori || $deskripsi === '') {
                    $errors[] = "Baris {$line}: NIS/Kategori tidak valid atau deskripsi kosong.";

                    continue;
                }

                $action->execute([
                    'siswa_id' => $siswa->id,
                    'kategori_id' => $kategori->id,
                    'tanggal_kejadian' => $tanggal,
                    'deskripsi' => $deskripsi,
                ], $userId);

                $imported++;
            }
        });

        if ($imported === 0 && count($errors) > 0) {
            return back()->with('error', 'Impor pelanggaran gagal: '.implode(' ', array_slice($errors, 0, 3)));
        }

        return redirect()->route('pelanggaran.index')->with('success', "{$imported} catatan pelanggaran berhasil diimpor.");
    }
}
