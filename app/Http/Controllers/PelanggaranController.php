<?php

namespace App\Http\Controllers;

use App\Actions\Pelanggaran\CatatPelanggaranAction;
use App\Http\Requests\StorePelanggaranRequest;
use App\Models\KategoriPelanggaran;
use App\Models\Pelanggaran;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelanggaranController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $periode = (string) $request->query('periode', '30_hari');
        $sort = (string) $request->query('sort', 'tanggal_kejadian');
        $direction = $request->query('direction', 'desc') === 'asc' ? 'asc' : 'desc';

        $pelanggaranList = Pelanggaran::query()
            ->with(['siswa.kelas', 'kategori', 'pencatat'])
            ->filterPeriode($periode)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('deskripsi', 'like', "%{$search}%")
                        ->orWhereHas('siswa', fn ($q) => $q->where('nama', 'like', "%{$search}%")->orWhere('nis', 'like', "%{$search}%"))
                        ->orWhereHas('kategori', fn ($q) => $q->where('nama', 'like', "%{$search}%"));
                });
            })
            ->when($sort === 'nama_siswa', function ($query) use ($direction) {
                $query->leftJoin('siswa', 'pelanggaran.siswa_id', '=', 'siswa.id')
                    ->select('pelanggaran.*')
                    ->orderBy('siswa.nama', $direction);
            }, function ($query) use ($sort, $direction) {
                if (in_array($sort, ['tanggal_kejadian', 'poin'], true)) {
                    $query->orderBy($sort, $direction);
                } else {
                    $query->latest('tanggal_kejadian');
                }
            })
            ->paginate(10)
            ->withQueryString();

        $totalPelanggaran = Pelanggaran::count();
        $kategoriBerbeda = Pelanggaran::distinct('kategori_id')->count('kategori_id');
        $pelanggaranTerakhir = Pelanggaran::latest('tanggal_kejadian')->first()?->tanggal_kejadian;

        $siswaOptions = Siswa::with('kelas')->where('status', 'Aktif')->orderBy('nama')->get();
        $kategoriOptions = KategoriPelanggaran::where('aktif', true)->orderBy('nama')->get();

        return view('pages.pelanggaran.index', compact(
            'pelanggaranList',
            'totalPelanggaran',
            'kategoriBerbeda',
            'pelanggaranTerakhir',
            'siswaOptions',
            'kategoriOptions',
            'search',
            'periode',
            'sort',
            'direction'
        ));
    }

    public function store(StorePelanggaranRequest $request, CatatPelanggaranAction $action): RedirectResponse
    {
        $action->execute($request->validated(), (int) $request->user()->id);

        return back()->with('success', 'Data pelanggaran berhasil dicatat dengan snapshot poin.');
    }

    public function show(Pelanggaran $pelanggaran): View
    {
        $pelanggaran->load(['siswa.kelas', 'kategori', 'pencatat']);
        $kategoriOptions = KategoriPelanggaran::where('aktif', true)->orderBy('nama')->get();

        return view('pages.pelanggaran.show', compact('pelanggaran', 'kategoriOptions'));
    }

    public function update(Request $request, Pelanggaran $pelanggaran): RedirectResponse
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori_pelanggaran,id'],
            'tanggal_kejadian' => ['required', 'date'],
            'waktu_kejadian' => ['nullable', 'string', 'max:20'],
            'lokasi' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['required', 'string', 'max:1000'],
        ]);

        if ((int) $validated['kategori_id'] !== (int) $pelanggaran->kategori_id) {
            $kategori = KategoriPelanggaran::findOrFail($validated['kategori_id']);
            $validated['poin'] = $kategori->poin;
        }

        $pelanggaran->update($validated);

        return back()->with('success', 'Catatan pelanggaran berhasil diperbarui.');
    }

    public function destroy(Pelanggaran $pelanggaran): RedirectResponse
    {
        $pelanggaran->delete();

        return redirect()->route('pelanggaran.index')
            ->with('success', 'Catatan pelanggaran berhasil diarsipkan.');
    }
}
