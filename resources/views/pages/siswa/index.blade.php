<x-layouts.app title="Data Siswa" subtitle="Kelola data siswa untuk mendukung pencatatan.">
    <div x-data="{
        openAdd: false,
        openImport: false,
        openEdit: false,
        editAction: '',
        editData: { nis: '', nisn: '', nama: '', kelas_id: '', jenis_kelamin: 'Laki-laki', tahun_angkatan: '', ttl: '', kontak_ortu: '', alamat: '', status: 'Aktif' }
    }">
        <!-- 3 Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-7">
            <!-- Card 1: Dark Green -->
            <div class="rounded-3xl bg-[#26652E] text-white p-6 flex flex-col justify-between min-h-[168px] shadow-xs">
                <div class="w-11 h-11 rounded-full bg-white text-[#1A1A1A] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="mt-4">
                    <div class="font-serif font-bold text-4xl tracking-tight">{{ number_format($totalSiswa, 0, ',', '.') }}</div>
                    <div class="text-xs text-white/85 mt-1">Total siswa</div>
                </div>
            </div>

            <!-- Card 2: White -->
            <div class="rounded-3xl bg-white border border-[#DCE5DD] p-6 flex flex-col justify-between min-h-[168px] shadow-xs">
                <div class="w-11 h-11 rounded-full bg-[#F5F7F5] text-[#1A1A1A] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="mt-4">
                    <div class="font-serif font-bold text-4xl text-[#1A1A1A] tracking-tight">{{ number_format($siswaAktif, 0, ',', '.') }}</div>
                    <div class="text-xs text-[#787373] mt-1">Siswa aktif</div>
                </div>
            </div>

            <!-- Card 3: White -->
            <div class="rounded-3xl bg-white border border-[#DCE5DD] p-6 flex flex-col justify-between min-h-[168px] shadow-xs">
                <div class="w-11 h-11 rounded-full bg-[#F5F7F5] text-[#1A1A1A] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="mt-4">
                    <div class="font-serif font-bold text-4xl text-[#1A1A1A] tracking-tight">{{ number_format($totalKelas, 0, ',', '.') }}</div>
                    <div class="text-xs text-[#787373] mt-1">Total Kelas</div>
                </div>
            </div>
        </div>

        <!-- Toolbar -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-5">
            <h2 class="font-serif font-bold text-xl text-[#1A1A1A]">Semua Siswa</h2>

            <div class="flex flex-wrap items-center gap-3">
                <form method="GET" action="{{ route('siswa.index') }}" class="flex flex-wrap items-center gap-2.5">
                    <div class="relative">
                        <svg class="w-4 h-4 text-[#787373] absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text"
                               name="q"
                               value="{{ $search }}"
                               placeholder="Cari berdasarkan nama .."
                               class="h-10 pl-10 pr-4 w-56 sm:w-64 rounded-full bg-[#EFF3EF] border border-[#DCE5DD] text-xs text-[#1A1A1A] placeholder-[#787373] focus:bg-white focus:border-[#26652E] outline-none transition" />
                    </div>
                    <select name="kelas_id" onchange="this.form.submit()" class="h-10 px-4 rounded-full bg-[#EFF3EF] border border-[#DCE5DD] text-xs font-medium text-[#26652E] outline-none">
                        <option value="">Semua Kelas</option>
                        @foreach($kelasOptions as $kls)
                            <option value="{{ $kls->id }}" @selected((string) $kelasFilter === (string) $kls->id)>{{ $kls->nama_kelas }}</option>
                        @endforeach
                    </select>
                </form>

                <button @click="openImport = true"
                        type="button"
                        class="inline-flex items-center gap-2.5 h-10 pl-4 pr-2.5 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs sm:text-sm font-semibold transition-colors cursor-pointer">
                    <span>Import Data</span>
                    <span class="w-6 h-6 rounded-full bg-white text-[#26652E] flex items-center justify-center">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                    </span>
                </button>

                <button @click="openAdd = true"
                        type="button"
                        class="inline-flex items-center gap-2.5 h-10 pl-5 pr-2.5 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs sm:text-sm font-semibold shadow-xs transition-colors cursor-pointer">
                    <span>Tambah data siswa</span>
                    <span class="w-6 h-6 rounded-full bg-white text-[#1A1A1A] flex items-center justify-center font-bold">+</span>
                </button>
            </div>
        </div>

        <!-- Students Table -->
        <div class="bg-white rounded-3xl border border-[#DCE5DD] overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-[#DCE5DD] text-[#787373] text-xs font-semibold">
                            <th class="py-4 px-6 text-center">
                                <a href="{{ route('siswa.index', ['q' => $search, 'kelas_id' => $kelasFilter, 'sort' => 'nis', 'direction' => $sort === 'nis' && $direction === 'asc' ? 'desc' : 'asc']) }}"
                                   class="inline-flex items-center gap-1 hover:text-[#1A1A1A]">
                                    <span>NIS</span><span class="text-[10px]">&#8645;</span>
                                </a>
                            </th>
                            <th class="py-4 px-6 text-center">
                                <a href="{{ route('siswa.index', ['q' => $search, 'kelas_id' => $kelasFilter, 'sort' => 'nama', 'direction' => $sort === 'nama' && $direction === 'asc' ? 'desc' : 'asc']) }}"
                                   class="inline-flex items-center gap-1 hover:text-[#1A1A1A]">
                                    <span>Nama Siswa</span><span class="text-[10px]">&#8645;</span>
                                </a>
                            </th>
                            <th class="py-4 px-6 text-center">
                                <a href="{{ route('siswa.index', ['q' => $search, 'kelas_id' => $kelasFilter, 'sort' => 'kelas_id', 'direction' => $sort === 'kelas_id' && $direction === 'asc' ? 'desc' : 'asc']) }}"
                                   class="inline-flex items-center gap-1 hover:text-[#1A1A1A]">
                                    <span>Kelas</span><span class="text-[10px]">&#8645;</span>
                                </a>
                            </th>
                            <th class="py-4 px-6 text-center">
                                <a href="{{ route('siswa.index', ['q' => $search, 'kelas_id' => $kelasFilter, 'sort' => 'jenis_kelamin', 'direction' => $sort === 'jenis_kelamin' && $direction === 'asc' ? 'desc' : 'asc']) }}"
                                   class="inline-flex items-center gap-1 hover:text-[#1A1A1A]">
                                    <span>Jenis Kelamin</span><span class="text-[10px]">&#8645;</span>
                                </a>
                            </th>
                            <th class="py-4 px-6 text-center">
                                <a href="{{ route('siswa.index', ['q' => $search, 'kelas_id' => $kelasFilter, 'sort' => 'status', 'direction' => $sort === 'status' && $direction === 'asc' ? 'desc' : 'asc']) }}"
                                   class="inline-flex items-center gap-1 hover:text-[#1A1A1A]">
                                    <span>Status</span><span class="text-[10px]">&#8645;</span>
                                </a>
                            </th>
                            <th class="py-4 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @forelse($siswaList as $siswa)
                            <tr class="hover:bg-[#F5F7F5]/60 transition-colors">
                                <td class="py-4 px-6 text-center text-[#787373]">{{ $siswa->nis }}</td>
                                <td class="py-4 px-6 text-center font-medium text-[#1A1A1A]">{{ $siswa->nama }}</td>
                                <td class="py-4 px-6 text-center text-[#787373]">{{ $siswa->kelas?->nama_kelas ?? '-' }}</td>
                                <td class="py-4 px-6 text-center text-[#787373]">{{ $siswa->jenis_kelamin }}</td>
                                <td class="py-4 px-6 text-center">
                                    <x-ui.badge-status :status="$siswa->status" plain />
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('siswa.show', $siswa) }}"
                                           title="Lihat Detail Siswa"
                                           class="w-8 h-8 rounded-full bg-[#1D4ED8] hover:bg-[#1E40AF] text-white flex items-center justify-center transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>

                                        <button @click="
                                                    editAction = '{{ route('siswa.update', $siswa) }}';
                                                    editData = {
                                                        nis: @js($siswa->nis),
                                                        nisn: @js($siswa->nisn ?? ''),
                                                        nama: @js($siswa->nama),
                                                        kelas_id: '{{ $siswa->kelas_id }}',
                                                        jenis_kelamin: @js($siswa->jenis_kelamin),
                                                        tahun_angkatan: @js($siswa->tahun_angkatan ?? ''),
                                                        ttl: @js($siswa->ttl ?? ''),
                                                        kontak_ortu: @js($siswa->kontak_ortu ?? ''),
                                                        alamat: @js($siswa->alamat ?? ''),
                                                        status: @js($siswa->status)
                                                    };
                                                    openEdit = true;
                                                "
                                                type="button"
                                                title="Edit Siswa"
                                                class="w-8 h-8 rounded-lg bg-[#16A34A] hover:bg-[#15803D] text-white flex items-center justify-center transition-colors cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>

                                        <form method="POST"
                                              action="{{ route('siswa.destroy', $siswa) }}"
                                              onsubmit="return confirm('Arsipkan data siswa {{ $siswa->nama }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Hapus Siswa"
                                                    class="w-8 h-8 rounded-lg bg-[#DC2626] hover:bg-[#B91C1C] text-white flex items-center justify-center transition-colors cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-sm text-[#787373]">
                                    Belum ada data siswa yang cocok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <x-ui.pagination :paginator="$siswaList" />

        <!-- Add Siswa Modal -->
        <x-ui.modal name="openAdd" title="Tambah Data Siswa" maxWidth="max-w-2xl">
            <form method="POST" action="{{ route('siswa.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">NIS *</label>
                    <input type="text" name="nis" required placeholder="Contoh: 2026001"
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">NISN</label>
                    <input type="text" name="nisn" placeholder="Opsional"
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]" />
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Nama Lengkap Siswa *</label>
                    <input type="text" name="nama" required placeholder="Nama lengkap siswa"
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Kelas *</label>
                    <select name="kelas_id" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelasOptions as $kls)
                            <option value="{{ $kls->id }}">{{ $kls->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Tahun Angkatan</label>
                    <input type="text" name="tahun_angkatan" value="{{ date('Y') }}"
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Status *</label>
                    <select name="status" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]">
                        <option value="Aktif">Aktif</option>
                        <option value="Stop">Stop</option>
                        <option value="Lulus">Lulus</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Tempat, Tanggal Lahir</label>
                    <input type="text" name="ttl" placeholder="Karawang, 15 Mei 2009"
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Kontak Orang Tua / Wali</label>
                    <input type="text" name="kontak_ortu" placeholder="0812-xxxx-xxxx"
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]" />
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Alamat Rumah</label>
                    <textarea name="alamat" rows="2" class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]"></textarea>
                </div>
                <div class="sm:col-span-2 pt-2 flex justify-end gap-2">
                    <button @click="openAdd = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373] hover:bg-[#F5F7F5]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Simpan Data Siswa</button>
                </div>
            </form>
        </x-ui.modal>

        <!-- Edit Siswa Modal -->
        <x-ui.modal name="openEdit" title="Edit Data Siswa" maxWidth="max-w-2xl">
            <form method="POST" :action="editAction" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">NIS *</label>
                    <input type="text" name="nis" x-model="editData.nis" required
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">NISN</label>
                    <input type="text" name="nisn" x-model="editData.nisn"
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]" />
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Nama Lengkap Siswa *</label>
                    <input type="text" name="nama" x-model="editData.nama" required
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Kelas *</label>
                    <select name="kelas_id" x-model="editData.kelas_id" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]">
                        @foreach($kelasOptions as $kls)
                            <option value="{{ $kls->id }}">{{ $kls->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" x-model="editData.jenis_kelamin" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Tahun Angkatan</label>
                    <input type="text" name="tahun_angkatan" x-model="editData.tahun_angkatan"
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Status *</label>
                    <select name="status" x-model="editData.status" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]">
                        <option value="Aktif">Aktif</option>
                        <option value="Stop">Stop</option>
                        <option value="Lulus">Lulus</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">TTL</label>
                    <input type="text" name="ttl" x-model="editData.ttl"
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Kontak Orang Tua / Wali</label>
                    <input type="text" name="kontak_ortu" x-model="editData.kontak_ortu"
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]" />
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Alamat Rumah</label>
                    <textarea name="alamat" x-model="editData.alamat" rows="2" class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]"></textarea>
                </div>
                <div class="sm:col-span-2 pt-2 flex justify-end gap-2">
                    <button @click="openEdit = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373] hover:bg-[#F5F7F5]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Perbarui</button>
                </div>
            </form>
        </x-ui.modal>

        <!-- Import Modal -->
        <x-ui.modal name="openImport" title="Impor Data Siswa (Excel / CSV)">
            <form method="POST" action="{{ route('siswa.import') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="rounded-2xl bg-[#F5F7F5] border border-[#DCE5DD] p-4 text-xs text-[#787373] space-y-2">
                    <p>Unduh template Excel terlebih dahulu agar urutan kolom (<strong class="text-[#1A1A1A]">NIS, Nama Siswa, Kelas, Jenis Kelamin, Status, Kontak Ortu, Alamat</strong>) sesuai standar sistem.</p>
                    <a href="{{ route('siswa.import.template') }}" class="inline-flex items-center gap-1.5 font-semibold text-[#26652E] hover:underline">
                        &darr; Unduh Template Excel (.xlsx)
                    </a>
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Pilih File (.xlsx, .xls, .csv) *</label>
                    <input type="file" name="file" required accept=".xlsx,.xls,.csv"
                           class="w-full text-xs text-[#787373] file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#E9F0EA] file:text-[#26652E] hover:file:bg-[#DEE8E0]" />
                </div>

                <div class="pt-3 flex justify-end gap-2">
                    <button @click="openImport = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373] hover:bg-[#F5F7F5]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#26652E] hover:bg-[#1D4C23] text-white text-xs font-semibold cursor-pointer">Unggah &amp; Impor</button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-layouts.app>
