<?php

namespace App\Http\Controllers;

use App\Models\KategoriPelanggaran;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, AnalyticsService $analytics): View
    {
        $periode = (string) $request->query('periode', 'hari_ini');
        $data = $analytics->getDashboardData($periode);

        $data['siswaOptions'] = Siswa::with('kelas')->where('status', 'Aktif')->orderBy('nama')->get();
        $data['kategoriOptions'] = KategoriPelanggaran::where('aktif', true)->orderBy('nama')->get();
        $data['kelasOptions'] = Kelas::orderBy('nama_kelas')->get();

        return view('pages.dashboard.index', $data);
    }
}
