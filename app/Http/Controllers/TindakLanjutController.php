<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTindakLanjutRequest;
use App\Models\Pembinaan;
use App\Models\TindakLanjut;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TindakLanjutController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $periode = (string) $request->query('periode', '30_hari');
        $sort = (string) $request->query('sort', 'tanggal');
        $direction = $request->query('direction', 'desc') === 'asc' ? 'asc' : 'desc';

        $tindakLanjutList = TindakLanjut::query()
            ->with(['pembinaan.siswa.kelas', 'pembinaan.pembina', 'pembinaan.pelanggaran.kategori'])
            ->filterPeriode($periode)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('rencana', 'like', "%{$search}%")
                        ->orWhereHas('pembinaan.siswa', fn ($q) => $q->where('nama', 'like', "%{$search}%")->orWhere('nis', 'like', "%{$search}%"));
                });
            })
            ->when($sort === 'status', fn ($q) => $q->orderBy('status', $direction), fn ($q) => $q->orderBy('tanggal', $direction))
            ->paginate(10)
            ->withQueryString();

        $totalTindakLanjut = TindakLanjut::count();
        $perluDitindakLanjuti = TindakLanjut::whereIn('status', ['Belum', 'Berjalan'])->count();
        $selesaiCount = TindakLanjut::where('status', 'Selesai')->count();

        $pembinaanOptions = Pembinaan::with(['siswa.kelas', 'pelanggaran.kategori'])->latest('tanggal_pembinaan')->get();

        return view('pages.tindak-lanjut.index', compact(
            'tindakLanjutList',
            'totalTindakLanjut',
            'perluDitindakLanjuti',
            'selesaiCount',
            'pembinaanOptions',
            'search',
            'periode',
            'sort',
            'direction'
        ));
    }

    public function store(StoreTindakLanjutRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $langkah = null;
        if (! empty($validated['langkah_text'])) {
            $langkah = array_values(array_filter(array_map('trim', explode("\n", $validated['langkah_text']))));
        }

        TindakLanjut::create([
            'pembinaan_id' => $validated['pembinaan_id'],
            'tanggal' => $validated['tanggal'],
            'rencana' => $validated['rencana'],
            'langkah_pelaksanaan' => $langkah,
            'dicatat_oleh' => $request->user()->id,
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Rencana tindak lanjut berhasil ditambahkan.');
    }

    public function show(TindakLanjut $tindakLanjut): View
    {
        $tindakLanjut->load(['pembinaan.siswa.kelas', 'pembinaan.pembina', 'pembinaan.pelanggaran.kategori', 'pencatat']);

        return view('pages.tindak-lanjut.show', compact('tindakLanjut'));
    }

    public function update(Request $request, TindakLanjut $tindakLanjut): RedirectResponse
    {
        if ($request->boolean('complete_action')) {
            $validated = $request->validate([
                'tanggal_diselesaikan' => ['required', 'date'],
                'hasil' => ['required', 'string', 'max:2000'],
            ], [
                'tanggal_diselesaikan.required' => 'Tanggal diselesaikan wajib diisi.',
                'hasil.required' => 'Catatan hasil penyelesaian wajib diisi.',
            ]);

            DB::transaction(function () use ($tindakLanjut, $validated, $request) {
                $tindakLanjut->update([
                    'tanggal_diselesaikan' => $validated['tanggal_diselesaikan'],
                    'hasil' => $validated['hasil'],
                    'status' => 'Selesai',
                    'dicatat_oleh' => $request->user()->id,
                ]);

                $tindakLanjut->pembinaan?->update(['status' => 'Selesai']);
            });

            return back()->with('success', 'Status tindak lanjut berhasil diperbarui menjadi Selesai.');
        }

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'rencana' => ['required', 'string', 'max:2000'],
            'hasil' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:Belum,Berjalan,Selesai'],
        ]);

        $tindakLanjut->update($validated);

        return back()->with('success', 'Data tindak lanjut berhasil diperbarui.');
    }
}
