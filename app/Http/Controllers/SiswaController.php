<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSiswaRequest;
use App\Http\Requests\UpdateSiswaRequest;
use App\Models\KategoriPelanggaran;
use App\Models\Kelas;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $kelasFilter = $request->query('kelas_id');
        $sort = $request->query('sort', 'nama');
        $direction = $request->query('direction', 'asc') === 'desc' ? 'desc' : 'asc';

        $allowedSorts = ['nama', 'nis', 'jenis_kelamin', 'status', 'kelas_id'];
        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'nama';
        }

        $siswaList = Siswa::query()
            ->with('kelas')
            ->withSum('pelanggaran as pelanggaran_sum_poin', 'poin')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%");
                });
            })
            ->when($kelasFilter, fn ($query) => $query->where('kelas_id', $kelasFilter))
            ->when($sort === 'kelas_id', function ($query) use ($direction) {
                $query->leftJoin('kelas', 'siswa.kelas_id', '=', 'kelas.id')
                    ->select('siswa.*')
                    ->orderBy('kelas.nama_kelas', $direction);
            }, fn ($query) => $query->orderBy($sort, $direction))
            ->paginate(10)
            ->withQueryString();

        $totalSiswa = Siswa::count();
        $siswaAktif = Siswa::where('status', 'Aktif')->count();
        $totalKelas = Kelas::count();
        $kelasOptions = Kelas::orderBy('nama_kelas')->get();

        return view('pages.siswa.index', compact(
            'siswaList',
            'totalSiswa',
            'siswaAktif',
            'totalKelas',
            'kelasOptions',
            'search',
            'kelasFilter',
            'sort',
            'direction'
        ));
    }

    public function store(StoreSiswaRequest $request): RedirectResponse
    {
        Siswa::create($request->validated());

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa baru berhasil ditambahkan.');
    }

    public function show(Request $request, Siswa $siswa): View
    {
        $siswa->load([
            'kelas',
            'pelanggaran' => fn ($q) => $q->with('kategori', 'pencatat')->latest('tanggal_kejadian'),
            'pembinaan' => fn ($q) => $q->with('pembina', 'pelanggaran.kategori')->latest('tanggal_pembinaan'),
            'perkembangan' => fn ($q) => $q->with('pencatat')->latest('tanggal_pemantauan'),
        ]);

        $activeTab = $request->query('tab', 'informasi');
        $kelasOptions = Kelas::orderBy('nama_kelas')->get();
        $kategoriOptions = KategoriPelanggaran::where('aktif', true)->orderBy('nama')->get();

        // Monthly chart points (Jul - Dec current semester or recent 6 months)
        $months = [
            ['month' => 7, 'label' => 'Juli'],
            ['month' => 8, 'label' => 'Agustus'],
            ['month' => 9, 'label' => 'September'],
            ['month' => 10, 'label' => 'Oktober'],
            ['month' => 11, 'label' => 'November'],
            ['month' => 12, 'label' => 'Desember'],
        ];

        $chartPoints = [];
        $pointColors = [];
        foreach ($months as $item) {
            $count = $siswa->pelanggaran
                ->filter(fn ($p) => (int) Carbon::parse($p->tanggal_kejadian)->format('n') === $item['month'])
                ->count();
            $chartPoints[] = $count;
            $pointColors[] = match (true) {
                $count >= 2 => '#DC2626',
                $item['month'] > (int) now()->format('n') => '#FED000',
                default => '#16A34A',
            };
        }

        return view('pages.siswa.show', [
            'siswa' => $siswa,
            'activeTab' => $activeTab,
            'kelasOptions' => $kelasOptions,
            'kategoriOptions' => $kategoriOptions,
            'chartLabels' => array_column($months, 'label'),
            'chartPoints' => $chartPoints,
            'pointColors' => $pointColors,
        ]);
    }

    public function update(UpdateSiswaRequest $request, Siswa $siswa): RedirectResponse
    {
        $siswa->update($request->validated());

        return back()->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        $siswa->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diarsipkan.');
    }

    public function exportPdf(Siswa $siswa): Response
    {
        $siswa->load([
            'kelas',
            'pelanggaran' => fn ($q) => $q->with('kategori')->latest('tanggal_kejadian'),
            'pembinaan' => fn ($q) => $q->with('pembina')->latest('tanggal_pembinaan'),
        ]);

        $pdf = Pdf::loadView('reports.siswa-rekap-pdf', [
            'siswa' => $siswa,
        ])->setPaper('a4', 'portrait');

        return $pdf->download("rekap-disiplin-{$siswa->nis}.pdf");
    }
}
