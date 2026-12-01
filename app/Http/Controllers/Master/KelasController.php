<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $direction = $request->query('direction', 'asc') === 'desc' ? 'desc' : 'asc';

        $kelas = Kelas::query()
            ->withCount('siswa')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('nama_kelas', 'like', "%{$search}%")
                    ->orWhere('jurusan', 'like', "%{$search}%");
            })
            ->orderBy('id', $direction)
            ->paginate(10)
            ->withQueryString();

        return view('pages.master.kelas', compact('kelas', 'search', 'direction'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tingkat' => ['required', 'in:X,XI,XII'],
            'jurusan' => ['required', 'string', 'max:30'],
            'nomor_rombel' => ['required', 'string', 'max:10'],
        ], [
            'tingkat.required' => 'Tingkat kelas wajib dipilih.',
            'jurusan.required' => 'Jurusan wajib diisi.',
            'nomor_rombel.required' => 'Nomor rombel wajib diisi.',
        ]);

        $jurusan = mb_strtoupper(trim($validated['jurusan']));
        $rombel = trim($validated['nomor_rombel']);
        $namaKelas = "{$validated['tingkat']} {$jurusan} {$rombel}";

        if (Kelas::where('nama_kelas', $namaKelas)->exists()) {
            return back()->withErrors(['jurusan' => "Kelas {$namaKelas} sudah terdaftar."]);
        }

        Kelas::create([
            'tingkat' => $validated['tingkat'],
            'jurusan' => $jurusan,
            'nomor_rombel' => $rombel,
            'nama_kelas' => $namaKelas,
        ]);

        return redirect()->route('master.kelas.index')
            ->with('success', "Data kelas {$namaKelas} berhasil ditambahkan.");
    }

    public function update(Request $request, Kelas $kelas): RedirectResponse
    {
        $validated = $request->validate([
            'tingkat' => ['required', 'in:X,XI,XII'],
            'jurusan' => ['required', 'string', 'max:30'],
            'nomor_rombel' => ['required', 'string', 'max:10'],
        ]);

        $jurusan = mb_strtoupper(trim($validated['jurusan']));
        $rombel = trim($validated['nomor_rombel']);
        $namaKelas = "{$validated['tingkat']} {$jurusan} {$rombel}";

        if (Kelas::where('nama_kelas', $namaKelas)->where('id', '!=', $kelas->id)->exists()) {
            return back()->withErrors(['jurusan' => "Kelas {$namaKelas} sudah terdaftar."]);
        }

        $kelas->update([
            'tingkat' => $validated['tingkat'],
            'jurusan' => $jurusan,
            'nomor_rombel' => $rombel,
            'nama_kelas' => $namaKelas,
        ]);

        return redirect()->route('master.kelas.index')
            ->with('success', "Data kelas {$namaKelas} berhasil diperbarui.");
    }

    public function destroy(Kelas $kelas): RedirectResponse
    {
        if ($kelas->siswa()->exists()) {
            return redirect()->route('master.kelas.index')
                ->with('error', 'Kelas tidak dapat dihapus karena masih memiliki siswa terdaftar.');
        }

        $kelas->delete();

        return redirect()->route('master.kelas.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }
}
