<?php

namespace App\Services;

use App\Models\KategoriPelanggaran;
use App\Models\Pelanggaran;
use App\Models\Pembinaan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class AnalyticsService
{
    /**
     * Compute all real-time dashboard metrics, trend deltas, and chart datasets.
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(
        string $periode = 'hari_ini',
        string $trenPeriode = '7_hari',
        string $kategoriPeriode = '7_hari',
        string $angkatanPeriode = '7_hari',
    ): array {
        [$currentStart, $prevStart, $prevEnd] = $this->resolveWindow($periode);

        $pelanggaranCurrent = Pelanggaran::query()
            ->when($currentStart, fn ($q) => $q->whereDate('tanggal_kejadian', '>=', $currentStart));
        $pelanggaranPrev = Pelanggaran::query()
            ->when($prevStart && $prevEnd, fn ($q) => $q->whereBetween('tanggal_kejadian', [$prevStart->toDateString(), $prevEnd->toDateString()]));

        $pembinaanCurrent = Pembinaan::query()
            ->when($currentStart, fn ($q) => $q->whereDate('tanggal_pembinaan', '>=', $currentStart));
        $pembinaanPrev = Pembinaan::query()
            ->when($prevStart && $prevEnd, fn ($q) => $q->whereBetween('tanggal_pembinaan', [$prevStart->toDateString(), $prevEnd->toDateString()]));

        $totalPelanggaran = (clone $pelanggaranCurrent)->count();
        $prevPelanggaran = $prevStart ? (clone $pelanggaranPrev)->count() : 0;

        $siswaTerlibat = (clone $pelanggaranCurrent)->distinct('siswa_id')->count('siswa_id');
        $prevSiswaTerlibat = $prevStart ? (clone $pelanggaranPrev)->distinct('siswa_id')->count('siswa_id') : 0;

        $kategoriAktif = KategoriPelanggaran::where('aktif', true)->count();
        $kategoriTerpakai = (clone $pelanggaranCurrent)->distinct('kategori_id')->count('kategori_id');
        $prevKategoriTerpakai = $prevStart ? (clone $pelanggaranPrev)->distinct('kategori_id')->count('kategori_id') : 0;

        $pembinaanTercatat = (clone $pembinaanCurrent)->count();
        $prevPembinaan = $prevStart ? (clone $pembinaanPrev)->count() : 0;

        $deltaLabel = match ($periode) {
            '7_hari' => 'vs 7 hari lalu',
            '30_hari' => 'vs 30 hari lalu',
            'semua' => 'total akumulasi',
            default => 'yesterday',
        };

        $deltas = [
            'pelanggaran' => $this->formatDelta($totalPelanggaran, $prevPelanggaran),
            'siswa' => $this->formatDelta($siswaTerlibat, $prevSiswaTerlibat),
            'kategori' => $this->formatDelta($kategoriTerpakai, $prevKategoriTerpakai),
            'pembinaan' => $this->formatDelta($pembinaanTercatat, $prevPembinaan),
            'label' => $deltaLabel,
        ];

        // Tren Pelanggaran line chart
        $trendDays = $trenPeriode === '30_hari' ? 30 : 7;
        $trendStart = now()->subDays($trendDays - 1)->startOfDay();
        $trendRecords = Pelanggaran::whereDate('tanggal_kejadian', '>=', $trendStart)->get();

        $trendLabels = [];
        $trendData = [];
        if ($trendDays === 7) {
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $dateStr = $date->toDateString();
                $trendLabels[] = ucfirst($date->locale('id')->translatedFormat('l'));
                $trendData[] = $trendRecords->filter(
                    fn (Pelanggaran $p) => Carbon::parse($p->tanggal_kejadian)->toDateString() === $dateStr
                )->count();
            }
        } else {
            for ($i = 29; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $dateStr = $date->toDateString();
                $trendLabels[] = $date->format('d/m');
                $trendData[] = $trendRecords->filter(
                    fn (Pelanggaran $p) => Carbon::parse($p->tanggal_kejadian)->toDateString() === $dateStr
                )->count();
            }
        }

        // Angkatan grouped bar chart
        $angkatanDays = $angkatanPeriode === '30_hari' ? 30 : 7;
        $angkatanStart = now()->subDays($angkatanDays - 1)->startOfDay();
        $angkatanRecords = Pelanggaran::with('siswa.kelas')
            ->whereDate('tanggal_kejadian', '>=', $angkatanStart)
            ->get();

        $angkatanLabels = [];
        $angkatanX = [];
        $angkatanXI = [];
        $angkatanXII = [];

        if ($angkatanDays === 7) {
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $dateStr = $date->toDateString();
                $dayRecords = $angkatanRecords->filter(
                    fn (Pelanggaran $p) => Carbon::parse($p->tanggal_kejadian)->toDateString() === $dateStr
                );

                $angkatanLabels[] = ucfirst($date->locale('id')->translatedFormat('l'));
                $angkatanX[] = $dayRecords->filter(fn (Pelanggaran $p) => $p->siswa?->kelas?->tingkat === 'X')->count();
                $angkatanXI[] = $dayRecords->filter(fn (Pelanggaran $p) => $p->siswa?->kelas?->tingkat === 'XI')->count();
                $angkatanXII[] = $dayRecords->filter(fn (Pelanggaran $p) => $p->siswa?->kelas?->tingkat === 'XII')->count();
            }
        } else {
            // 4 weekly buckets
            for ($w = 3; $w >= 0; $w--) {
                $end = now()->subDays($w * 7)->endOfDay();
                $start = now()->subDays(($w * 7) + 6)->startOfDay();
                $weekRecords = $angkatanRecords->filter(function (Pelanggaran $p) use ($start, $end) {
                    $d = Carbon::parse($p->tanggal_kejadian);

                    return $d->between($start, $end);
                });

                $angkatanLabels[] = 'Minggu '.(4 - $w);
                $angkatanX[] = $weekRecords->filter(fn (Pelanggaran $p) => $p->siswa?->kelas?->tingkat === 'X')->count();
                $angkatanXI[] = $weekRecords->filter(fn (Pelanggaran $p) => $p->siswa?->kelas?->tingkat === 'XI')->count();
                $angkatanXII[] = $weekRecords->filter(fn (Pelanggaran $p) => $p->siswa?->kelas?->tingkat === 'XII')->count();
            }
        }

        // Top 5 violation categories
        $kategoriDays = match ($kategoriPeriode) {
            '30_hari' => 30,
            'semester' => 180,
            default => 7,
        };
        /** @var Collection<int, KategoriPelanggaran> $kategoriTerbanyak */
        $kategoriTerbanyak = KategoriPelanggaran::withCount(['pelanggaran' => function ($q) use ($kategoriDays) {
            $q->whereDate('tanggal_kejadian', '>=', now()->subDays($kategoriDays - 1));
        }])
            ->orderByDesc('pelanggaran_count')
            ->take(5)
            ->get();

        $maxKategoriCount = max(1, (int) ($kategoriTerbanyak->max('pelanggaran_count') ?? 1));

        // Pembinaan monitoring breakdown
        $pembinaanTotalAll = Pembinaan::count();
        $pembinaanSelesai = Pembinaan::where('status', 'Selesai')->count();
        $pembinaanTindakLanjut = Pembinaan::where('status', 'Tindak Lanjut')->count();

        // Latest 5 activities
        $aktivitasTerbaru = Pelanggaran::with(['siswa.kelas', 'kategori'])
            ->latest('tanggal_kejadian')
            ->latest('id')
            ->take(5)
            ->get();

        return [
            'periode' => $periode,
            'trenPeriode' => $trenPeriode,
            'kategoriPeriode' => $kategoriPeriode,
            'angkatanPeriode' => $angkatanPeriode,
            'totalPelanggaran' => $totalPelanggaran,
            'siswaTerlibat' => $siswaTerlibat,
            'kategoriAktif' => $kategoriAktif,
            'pembinaanTercatat' => $pembinaanTercatat,
            'deltas' => $deltas,
            'trendLabels' => $trendLabels,
            'trendData' => $trendData,
            'angkatanLabels' => $angkatanLabels,
            'angkatanX' => $angkatanX,
            'angkatanXI' => $angkatanXI,
            'angkatanXII' => $angkatanXII,
            'kategoriTerbanyak' => $kategoriTerbanyak,
            'maxKategoriCount' => $maxKategoriCount,
            'pembinaanTotalAll' => $pembinaanTotalAll,
            'pembinaanSelesai' => $pembinaanSelesai,
            'pembinaanTindakLanjut' => $pembinaanTindakLanjut,
            'aktivitasTerbaru' => $aktivitasTerbaru,
        ];
    }

    /**
     * @return array{0: ?Carbon, 1: ?Carbon, 2: ?Carbon}
     */
    private function resolveWindow(string $periode): array
    {
        return match ($periode) {
            '7_hari' => [now()->subDays(6)->startOfDay(), now()->subDays(13)->startOfDay(), now()->subDays(7)->endOfDay()],
            '30_hari' => [now()->subDays(29)->startOfDay(), now()->subDays(59)->startOfDay(), now()->subDays(30)->endOfDay()],
            'semua' => [null, null, null],
            default => [now()->startOfDay(), now()->subDay()->startOfDay(), now()->subDay()->endOfDay()],
        };
    }

    /**
     * @return array{text: string, positive: bool}
     */
    private function formatDelta(int $current, int $previous): array
    {
        if ($previous === 0) {
            $pct = $current > 0 ? 100 : 0;
        } else {
            $pct = (int) round((($current - $previous) / $previous) * 100);
        }

        $sign = $pct >= 0 ? '+' : '';

        return [
            'text' => "{$sign}{$pct}%",
            'positive' => $pct >= 0,
        ];
    }
}
