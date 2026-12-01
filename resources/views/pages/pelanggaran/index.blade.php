<x-layouts.app title="Data Pelanggaran" subtitle="Kelola dan pantau catatan pelanggaran siswa secara terpusat.">
    <div x-data="{
        openAdd: false,
        openImport: false,
        openEdit: false,
        editAction: '',
        editData: { kategori_id: '', tanggal_kejadian: '', deskripsi: '' }
    }">
        <!-- Top Export / Import Pills -->
        <div class="flex flex-wrap items-center justify-end gap-3 mb-5">
            <button @click="openImport = true"
                    type="button"
                    class="inline-flex items-center gap-2.5 h-10 pl-4 pr-2.5 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold transition-colors cursor-pointer">
                <span>Import Data Excel</span>
                <span class="w-6 h-6 rounded-full bg-white flex items-center justify-center">&uarr;</span>
            </button>
            <a href="{{ route('pelanggaran.export.excel', ['periode' => $periode]) }}"
               class="inline-flex items-center gap-2.5 h-10 pl-4 pr-2.5 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold transition-colors">
                <span>Export Data Excel</span>
                <span class="w-6 h-6 rounded-full bg-white flex items-center justify-center">&darr;</span>
            </a>
            <a href="{{ route('pelanggaran.export.pdf', ['periode' => $periode]) }}"
               class="inline-flex items-center gap-2.5 h-10 pl-4 pr-2.5 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold transition-colors">
                <span>Export Data PDF</span>
                <span class="w-6 h-6 rounded-full bg-white flex items-center justify-center">&darr;</span>
            </a>
        </div>

        <!-- 3 Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-7">
            <div class="rounded-3xl bg-[#26652E] text-white p-6 flex flex-col justify-between min-h-[168px] shadow-xs">
                <div class="w-11 h-11 rounded-full bg-white text-[#1A1A1A] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div class="mt-4">
                    <div class="font-serif font-bold text-4xl">{{ $totalPelanggaran }}</div>
                    <div class="text-xs text-white/85 mt-1">Total pelanggaran</div>
                </div>
            </div>

            <div class="rounded-3xl bg-white border border-[#DCE5DD] p-6 flex flex-col justify-between min-h-[168px] shadow-xs">
                <div class="w-11 h-11 rounded-full bg-[#F5F7F5] text-[#1A1A1A] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </div>
                <div class="mt-4">
                    <div class="font-serif font-bold text-4xl text-[#1A1A1A]">{{ $kategoriBerbeda }}</div>
                    <div class="text-xs text-[#787373] mt-1">Kategori berbeda</div>
                </div>
            </div>

            <div class="rounded-3xl bg-white border border-[#DCE5DD] p-6 flex flex-col justify-between min-h-[168px] shadow-xs">
                <div class="w-11 h-11 rounded-full bg-[#F5F7F5] text-[#1A1A1A] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="mt-4">
                    <div class="font-serif font-bold text-3xl text-[#1A1A1A]">
                        {{ $pelanggaranTerakhir ? $pelanggaranTerakhir->locale('id')->translatedFormat('d M Y') : '-' }}
                    </div>
                    <div class="text-xs text-[#787373] mt-1">Pelanggaran terakhir</div>
                </div>
            </div>
        </div>

        <!-- Toolbar -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-5">
            <h2 class="font-serif font-bold text-xl text-[#1A1A1A]">Semua Data Pelanggaran</h2>

            <div class="flex flex-wrap items-center gap-3">
                <form method="GET" action="{{ route('pelanggaran.index') }}" class="flex flex-wrap items-center gap-2.5">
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

                    <select name="periode" onchange="this.form.submit()" class="h-10 px-4 rounded-full bg-[#EFF3EF] border border-[#DCE5DD] text-xs font-semibold text-[#26652E] outline-none">
                        <option value="30_hari" @selected($periode === '30_hari')>Periode: 30 Hari terakhir</option>
                        <option value="7_hari" @selected($periode === '7_hari')>Periode: 7 Hari Terakhir</option>
                        <option value="hari_ini" @selected($periode === 'hari_ini')>Periode: Hari Ini</option>
                        <option value="semua" @selected($periode === 'semua')>Periode: Semua Waktu</option>
                    </select>
                </form>

                <button @click="openAdd = true"
                        type="button"
                        class="inline-flex items-center gap-2.5 h-10 pl-5 pr-2.5 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs sm:text-sm font-semibold shadow-xs transition-colors cursor-pointer">
                    <span>Tambah data pelanggaran</span>
                    <span class="w-6 h-6 rounded-full bg-white text-[#1A1A1A] flex items-center justify-center font-bold">+</span>
                </button>
            </div>
        </div>

        <!-- Violations Table -->
        <div class="bg-white rounded-3xl border border-[#DCE5DD] overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-[#DCE5DD] text-[#787373] text-xs font-semibold">
                            <th class="py-4 px-5 text-center">
                                <a href="{{ route('pelanggaran.index', ['q' => $search, 'periode' => $periode, 'sort' => 'tanggal_kejadian', 'direction' => $sort === 'tanggal_kejadian' && $direction === 'asc' ? 'desc' : 'asc']) }}"
                                   class="inline-flex items-center gap-1 hover:text-[#1A1A1A]">
                                    <span>Tanggal Kejadian</span><span class="text-[10px]">&#8645;</span>
                                </a>
                            </th>
                            <th class="py-4 px-5 text-center">
                                <a href="{{ route('pelanggaran.index', ['q' => $search, 'periode' => $periode, 'sort' => 'nama_siswa', 'direction' => $sort === 'nama_siswa' && $direction === 'asc' ? 'desc' : 'asc']) }}"
                                   class="inline-flex items-center gap-1 hover:text-[#1A1A1A]">
                                    <span>Nama Siswa</span><span class="text-[10px]">&#8645;</span>
                                </a>
                            </th>
                            <th class="py-4 px-5 text-center">Kelas</th>
                            <th class="py-4 px-5 text-center">Kategori</th>
                            <th class="py-4 px-5 text-left">Deskripsi</th>
                            <th class="py-4 px-5 text-center">
                                <a href="{{ route('pelanggaran.index', ['q' => $search, 'periode' => $periode, 'sort' => 'poin', 'direction' => $sort === 'poin' && $direction === 'asc' ? 'desc' : 'asc']) }}"
                                   class="inline-flex items-center gap-1 hover:text-[#1A1A1A]">
                                    <span>Poin</span><span class="text-[10px]">&#8645;</span>
                                </a>
                            </th>
                            <th class="py-4 px-5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @forelse($pelanggaranList as $item)
                            <tr class="hover:bg-[#F5F7F5]/60 transition-colors">
                                <td class="py-4 px-5 text-center text-[#787373] whitespace-nowrap">
                                    {{ $item->tanggal_kejadian?->locale('id')->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-4 px-5 text-center font-medium text-[#1A1A1A]">
                                    {{ $item->siswa?->nama ?? '-' }}
                                </td>
                                <td class="py-4 px-5 text-center text-[#787373]">
                                    {{ $item->siswa?->kelas?->nama_kelas ?? '-' }}
                                </td>
                                <td class="py-4 px-5 text-center">
                                    <span class="px-3 py-1 rounded-full bg-[#DCE5DD]/70 text-[#4B5563] text-xs font-medium">
                                        {{ $item->kategori?->nama ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-4 px-5 text-[#787373] max-w-xs truncate">
                                    {{ $item->deskripsi }}
                                </td>
                                <td class="py-4 px-5 text-center">
                                    <x-ui.badge-poin :poin="$item->poin" />
                                </td>
                                <td class="py-4 px-5">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('pelanggaran.show', $item) }}"
                                           title="Lihat Detail"
                                           class="w-8 h-8 rounded-full bg-[#1D4ED8] hover:bg-[#1E40AF] text-white flex items-center justify-center transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <button @click="
                                                    editAction = '{{ route('pelanggaran.update', $item) }}';
                                                    editData = {
                                                        kategori_id: '{{ $item->kategori_id }}',
                                                        tanggal_kejadian: '{{ $item->tanggal_kejadian?->toDateString() }}',
                                                        deskripsi: @js($item->deskripsi)
                                                    };
                                                    openEdit = true;
                                                "
                                                type="button"
                                                title="Edit Pelanggaran"
                                                class="w-8 h-8 rounded-lg bg-[#16A34A] hover:bg-[#15803D] text-white flex items-center justify-center transition-colors cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-sm text-[#787373]">
                                    Tidak ada data pelanggaran untuk periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <x-ui.pagination :paginator="$pelanggaranList" />

        <!-- Add Modal -->
        <x-ui.modal name="openAdd" title="Catat Pelanggaran Baru">
            <form method="POST" action="{{ route('pelanggaran.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Siswa *</label>
                    <x-ui.student-select :students="$siswaOptions" name="siswa_id" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Kategori Pelanggaran *</label>
                    <select name="kategori_id" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoriOptions as $kat)
                            <option value="{{ $kat->id }}">{{ $kat->nama }} ({{ $kat->poin }} Poin)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Tanggal Kejadian *</label>
                    <input type="date" name="tanggal_kejadian" value="{{ now()->toDateString() }}" required
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Deskripsi Kejadian *</label>
                    <textarea name="deskripsi" rows="3" required placeholder="Tuliskan kronologi pelanggaran..."
                              class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none focus:bg-white focus:border-[#26652E]"></textarea>
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button @click="openAdd = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Simpan Pelanggaran</button>
                </div>
            </form>
        </x-ui.modal>

        <!-- Edit Modal -->
        <x-ui.modal name="openEdit" title="Edit Catatan Pelanggaran">
            <form method="POST" :action="editAction" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Kategori Pelanggaran *</label>
                    <select name="kategori_id" x-model="editData.kategori_id" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                        @foreach($kategoriOptions as $kat)
                            <option value="{{ $kat->id }}">{{ $kat->nama }} ({{ $kat->poin }} Poin)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Tanggal Kejadian *</label>
                    <input type="date" name="tanggal_kejadian" x-model="editData.tanggal_kejadian" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Deskripsi Kejadian *</label>
                    <textarea name="deskripsi" x-model="editData.deskripsi" rows="3" required class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none"></textarea>
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button @click="openEdit = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Perbarui</button>
                </div>
            </form>
        </x-ui.modal>

        <!-- Import Modal -->
        <x-ui.modal name="openImport" title="Impor Data Pelanggaran (Excel / CSV)">
            <form method="POST" action="{{ route('pelanggaran.import') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="text-xs text-[#787373] bg-[#F5F7F5] p-4 rounded-2xl border border-[#DCE5DD] space-y-2">
                    <p>Format kolom: <strong class="text-[#1A1A1A]">NIS, Kategori, Tanggal (YYYY-MM-DD), Deskripsi</strong>. Poin akan disalin otomatis dari Master Kategori.</p>
                    <a href="{{ route('pelanggaran.import.template') }}" class="inline-flex items-center gap-1 font-semibold text-[#26652E] hover:underline">
                        &darr; Unduh Template Excel (.xlsx)
                    </a>
                </div>
                <input type="file" name="file" required accept=".xlsx,.xls,.csv"
                       class="w-full text-xs text-[#787373] file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#E9F0EA] file:text-[#26652E]" />
                <div class="pt-2 flex justify-end gap-2">
                    <button @click="openImport = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#26652E] text-white text-xs font-semibold cursor-pointer">Unggah &amp; Impor</button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-layouts.app>
