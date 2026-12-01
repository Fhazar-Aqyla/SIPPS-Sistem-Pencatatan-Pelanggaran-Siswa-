<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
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

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:kategori_pelanggaran,nama'],
            'poin' => ['required', 'integer', 'min:1', 'max:500'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'aktif' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama kategori pelanggaran wajib diisi.',
            'nama.unique' => 'Kategori pelanggaran sudah ada.',
            'poin.required' => 'Bobot poin wajib diisi.',
            'poin.min' => 'Poin minimal bernilai 1.',
        ]);

        KategoriPelanggaran::create([
            'nama' => $validated['nama'],
            'poin' => $validated['poin'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'aktif' => $request->boolean('aktif', true),
        ]);

        return redirect()->route('master.kategori.index')
            ->with('success', 'Kategori pelanggaran berhasil ditambahkan.');
    }

    public function update(Request $request, KategoriPelanggaran $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', "unique:kategori_pelanggaran,nama,{$kategori->id}"],
            'poin' => ['required', 'integer', 'min:1', 'max:500'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'aktif' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama kategori pelanggaran wajib diisi.',
            'nama.unique' => 'Kategori pelanggaran sudah ada.',
            'poin.required' => 'Bobot poin wajib diisi.',
        ]);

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
