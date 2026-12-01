<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\KategoriRequest;
use App\Models\KategoriPelanggaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KategoriPelanggaranController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $sort = $request->query('sort', 'id');
        $direction = $request->query('direction', 'asc') === 'desc' ? 'desc' : 'asc';

        $allowedSorts = ['id', 'nama', 'poin'];
        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'id';
        }

        $kategori = KategoriPelanggaran::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            })
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        return view('pages.master.kategori', compact('kategori', 'search', 'sort', 'direction'));
    }

    public function store(KategoriRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        KategoriPelanggaran::create([
            'nama' => $validated['nama'],
            'poin' => $validated['poin'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'aktif' => $request->boolean('aktif', true),
        ]);

        return redirect()->route('master.kategori.index')
            ->with('success', 'Kategori pelanggaran berhasil ditambahkan.');
    }

    public function update(KategoriRequest $request, KategoriPelanggaran $kategori): RedirectResponse
    {
        $validated = $request->validated();

        $kategori->update([
            'nama' => $validated['nama'],
            'poin' => $validated['poin'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'aktif' => $request->boolean('aktif', true),
        ]);

        return redirect()->route('master.kategori.index')
            ->with('success', 'Kategori pelanggaran berhasil diperbarui.');
    }

    public function destroy(KategoriPelanggaran $kategori): RedirectResponse
    {
        if ($kategori->pelanggaran()->exists()) {
            return redirect()->route('master.kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan pada riwayat pelanggaran.');
        }

        $kategori->delete();

        return redirect()->route('master.kategori.index')
            ->with('success', 'Kategori pelanggaran berhasil dihapus.');
    }
}
