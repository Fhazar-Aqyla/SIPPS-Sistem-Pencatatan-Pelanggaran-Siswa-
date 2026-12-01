<?php

namespace App\Http\Controllers;

use App\Models\Pelanggaran;
use App\Models\Perkembangan;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class PerkembanganController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $periode = (string) $request->query('periode', '30_hari');

        $perkembanganList = Perkembangan::query()
            ->with(['siswa.kelas', 'pencatat'])
            ->filterPeriode($periode)
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('siswa', fn ($q) => $q->where('nama', 'like', "%{$search}%")->orWhere('nis', 'like', "%{$search}%"));
            })
            ->latest('tanggal_pemantauan')
            ->paginate(10)
            ->withQueryString();

        $siswaDipantau = Perkembangan::distinct('siswa_id')->count('siswa_id');
        $perkembanganMembaik = Perkembangan::where('status', 'Membaik')->count();
        $perluPemantauan = Perkembangan::where('status', 'Perhatian')->count();

        $siswaOptions = Siswa::with('kelas')->where('status', 'Aktif')->orderBy('nama')->get();

        // Academic year monthly chart Jul - Jun
        $academicMonths = [
            ['month' => 7, 'label' => 'Jul'],
            ['month' => 8, 'label' => 'Aug'],
            ['month' => 9, 'label' => 'Sept'],
            ['month' => 10, 'label' => 'Okt'],
            ['month' => 11, 'label' => 'Nov'],
            ['month' => 12, 'label' => 'Des'],
            ['month' => 1, 'label' => 'Jan'],
            ['month' => 2, 'label' => 'Feb'],
            ['month' => 3, 'label' => 'Mar'],
            ['month' => 4, 'label' => 'Apr'],
            ['month' => 5, 'label' => 'Mei'],
            ['month' => 6, 'label' => 'Jun'],
        ];

        $allViolations = Pelanggaran::select('tanggal_kejadian')->get();
        $chartValues = [];
        $chartPointColors = [];

        foreach ($academicMonths as $m) {
            $count = $allViolations->filter(fn ($v) => (int) Carbon::parse($v->tanggal_kejadian)->format('n') === $m['month'])->count();
            $chartValues[] = $count;
            $chartPointColors[] = match (true) {
                $count >= 5 => '#DC2626',
                $count >= 1 => '#16A34A',
                default => '#FED000',
            };
        }

        return view('pages.perkembangan.index', [
            'perkembanganList' => $perkembanganList,
            'siswaDipantau' => $siswaDipantau,
            'perkembanganMembaik' => $perkembanganMembaik,
            'perluPemantauan' => $perluPemantauan,
            'siswaOptions' => $siswaOptions,
            'search' => $search,
            'periode' => $periode,
            'chartLabels' => array_column($academicMonths, 'label'),
            'chartValues' => $chartValues,
            'chartPointColors' => $chartPointColors,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'siswa_id' => ['required', 'exists:siswa,id'],
            'tanggal_pemantauan' => ['required', 'date'],
            'status' => ['required', 'in:Membaik,Perhatian,Belum mulai'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);

        Perkembangan::create([
            ...$validated,
            'dicatat_oleh' => $request->user()->id,
        ]);

        return back()->with('success', 'Data perkembangan siswa berhasil dicatat.');
    }

    public function show(Perkembangan $perkembangan): View
    {
        $perkembangan->load(['siswa.kelas', 'pencatat']);
        $riwayatPemantauan = Perkembangan::with('pencatat')
            ->where('siswa_id', $perkembangan->siswa_id)
            ->latest('tanggal_pemantauan')
            ->get();

        return view('pages.perkembangan.show', compact('perkembangan', 'riwayatPemantauan'));
    }

    public function update(Request $request, Perkembangan $perkembangan): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_pemantauan' => ['required', 'date'],
            'status' => ['required', 'in:Membaik,Perhatian,Belum mulai'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);

        $perkembangan->update($validated);

        return back()->with('success', 'Data perkembangan siswa berhasil diperbarui.');
    }
}
