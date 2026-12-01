<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePembinaanRequest;
use App\Models\Pelanggaran;
use App\Models\Pembinaan;
use App\Models\Siswa;
use App\Services\ExcelService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PembinaanController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $periode = (string) $request->query('periode', '30_hari');
        $sort = (string) $request->query('sort', 'tanggal_pembinaan');
        $direction = $request->query('direction', 'desc') === 'asc' ? 'asc' : 'desc';

        $pembinaanList = Pembinaan::query()
            ->with(['siswa.kelas', 'pembina', 'pelanggaran.kategori'])
            ->filterPeriode($periode)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('jenis_pembinaan', 'like', "%{$search}%")
                        ->orWhereHas('siswa', fn ($q) => $q->where('nama', 'like', "%{$search}%")->orWhere('nis', 'like', "%{$search}%"));
                });
            })
            ->when($sort === 'nama_siswa', function ($query) use ($direction) {
                $query->leftJoin('siswa', 'pembinaan.siswa_id', '=', 'siswa.id')
                    ->select('pembinaan.*')
                    ->orderBy('siswa.nama', $direction);
            }, fn ($query) => $query->orderBy('tanggal_pembinaan', $direction))
            ->paginate(10)
            ->withQueryString();

        $totalPembinaan = Pembinaan::count();
        $pembinaanBulanIni = Pembinaan::whereMonth('tanggal_pembinaan', now()->month)
            ->whereYear('tanggal_pembinaan', now()->year)
            ->count();
        $siswaDibina = Pembinaan::distinct('siswa_id')->count('siswa_id');

        $siswaOptions = Siswa::with('kelas')->where('status', 'Aktif')->orderBy('nama')->get();
        $pelanggaranOptions = Pelanggaran::with(['siswa', 'kategori'])->latest('tanggal_kejadian')->take(30)->get();

        return view('pages.pembinaan.index', compact(
            'pembinaanList',
            'totalPembinaan',
            'pembinaanBulanIni',
            'siswaDibina',
            'siswaOptions',
            'pelanggaranOptions',
            'search',
            'periode',
            'sort',
            'direction'
        ));
    }

    public function store(StorePembinaanRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Pembinaan::create([
            ...$validated,
            'pembina_id' => $request->user()->id,
            'waktu_pembinaan' => $validated['waktu_pembinaan'] ?? now()->format('H.i').' WIB',
            'lokasi' => $validated['lokasi'] ?? 'SMK PGRI Telagasari',
        ]);

        return back()->with('success', 'Catatan pembinaan siswa berhasil disimpan.');
    }

    public function show(Pembinaan $pembinaan): View
    {
        $pembinaan->load(['siswa.kelas', 'pembina', 'pelanggaran.kategori']);
        $pelanggaranOptions = Pelanggaran::where('siswa_id', $pembinaan->siswa_id)->with('kategori')->latest('tanggal_kejadian')->get();

        return view('pages.pembinaan.show', compact('pembinaan', 'pelanggaranOptions'));
    }

    public function update(Request $request, Pembinaan $pembinaan): RedirectResponse
    {
        $validated = $request->validate([
            'pelanggaran_id' => ['nullable', 'exists:pelanggaran,id'],
            'tanggal_pembinaan' => ['required', 'date'],
            'jenis_pembinaan' => ['required', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'hasil_pembinaan' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:Selesai,Tindak Lanjut'],
        ]);

        $pembinaan->update($validated);

        return back()->with('success', 'Data pembinaan berhasil diperbarui.');
    }

    public function destroy(Pembinaan $pembinaan): RedirectResponse
    {
        $pembinaan->delete();

        return redirect()->route('pembinaan.index')->with('success', 'Data pembinaan berhasil diarsipkan.');
    }

    public function exportExcel(Request $request, ExcelService $excel): StreamedResponse
    {
        $periode = (string) $request->query('periode', '30_hari');
        $items = Pembinaan::with(['siswa.kelas', 'pembina'])
            ->filterPeriode($periode)
            ->latest('tanggal_pembinaan')
            ->get();

        $headers = ['Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis Pembinaan', 'Pembina', 'Status', 'Catatan'];
        $rows = [];
        foreach ($items as $item) {
            $rows[] = [
                $item->tanggal_pembinaan?->format('Y-m-d') ?? '-',
                $item->siswa?->nis ?? '-',
                $item->siswa?->nama ?? '-',
                $item->siswa?->kelas?->nama_kelas ?? '-',
                $item->jenis_pembinaan,
                $item->pembina?->name ?? '-',
                $item->status,
                $item->catatan ?? '-',
            ];
        }

        return $excel->downloadXlsx('rekap-pembinaan-sipps.xlsx', $headers, $rows);
    }

    public function exportPdf(Request $request): Response
    {
        $periode = (string) $request->query('periode', '30_hari');
        $items = Pembinaan::with(['siswa.kelas', 'pembina'])
            ->filterPeriode($periode)
            ->latest('tanggal_pembinaan')
            ->get();

        $pdf = Pdf::loadView('reports.pembinaan-pdf', [
            'items' => $items,
            'periode' => $periode,
            'dicetakOleh' => $request->user()?->name ?? 'Guru BK',
        ])->setPaper('a4', 'landscape');

        return $pdf->download('rekap-pembinaan-sipps.pdf');
    }

    public function suratPanggilanPdf(Pembinaan $pembinaan): Response
    {
        $pembinaan->load(['siswa.kelas', 'pembina', 'pelanggaran.kategori']);

        $pdf = Pdf::loadView('reports.surat-panggilan-pdf', [
            'pembinaan' => $pembinaan,
            'siswa' => $pembinaan->siswa,
        ])->setPaper('a4', 'portrait');

        return $pdf->download("surat-panggilan-{$pembinaan->siswa->nis}.pdf");
    }
}
