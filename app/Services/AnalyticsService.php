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
     * Compute all real-time dashboard metrics and chart datasets from the database.
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(string $periode = 'hari_ini'): array
    {
        $startDate = match ($periode) {
            '7_hari' => now()->subDays(6)->startOfDay(),
            '30_hari' => now()->subDays(29)->startOfDay(),
            'semua' => null,
            default => now()->startOfDay(),
        };

        $pelanggaranQuery = Pelanggaran::query()
            ->when($startDate, fn ($q) => $q->whereDate('tanggal_kejadian', '>=', $startDate));

        $pembinaanQuery = Pembinaan::query()
            ->when($startDate, fn ($q) => $q->whereDate('tanggal_pembinaan', '>=', $startDate));

        $totalPelanggaran = (clone $pelanggaranQuery)->count();
        $siswaTerlibat = (clone $pelanggaranQuery)->distinct('siswa_id')->count('siswa_id');
        $kategoriAktif = KategoriPelanggaran::where('aktif', true)->count();
        $pembinaanTercatat = (clone $pembinaanQuery)->count();

        // 7-day trend (Senin..Minggu or last 7 days with Indonesian day names)
        $trendLabels = [];
        $trendData = [];
        $angkatanX = [];
        $angkatanXI = [];
        $angkatanXII = [];

        $recent7Days = Pelanggaran::with('siswa.kelas')
            ->whereDate('tanggal_kejadian', '>=', now()->subDays(6)->startOfDay())
            ->get();

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dateStr = $date->toDateString();
            $dayName = ucfirst($date->locale('id')->translatedFormat('l'));

            $dayRecords = $recent7Days->filter(
                fn (Pelanggaran $p) => Carbon::parse($p->tanggal_kejadian)->toDateString() === $dateStr
            );

            $trendLabels[] = $dayName;
            $trendData[] = $dayRecords->count();
            $angkatanX[] = $dayRecords->filter(fn (Pelanggaran $p) => $p->siswa?->kelas?->tingkat === 'X')->count();
            $angkatanXI[] = $dayRecords->filter(fn (Pelanggaran $p) => $p->siswa?->kelas?->tingkat === 'XI')->count();
            $angkatanXII[] = $dayRecords->filter(fn (Pelanggaran $p) => $p->siswa?->kelas?->tingkat === 'XII')->count();
        }

        // Top 5 violation categories (last 7 days or overall if empty)
        /** @var Collection<int, KategoriPelanggaran> $kategoriTerbanyak */
        $kategoriTerbanyak = KategoriPelanggaran::withCount(['pelanggaran' => function ($q) {
            $q->whereDate('tanggal_kejadian', '>=', now()->subDays(30));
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
            'totalPelanggaran' => $totalPelanggaran,
            'siswaTerlibat' => $siswaTerlibat,
            'kategoriAktif' => $kategoriAktif,
            'pembinaanTercatat' => $pembinaanTercatat,
            'trendLabels' => $trendLabels,
            'trendData' => $trendData,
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
}
