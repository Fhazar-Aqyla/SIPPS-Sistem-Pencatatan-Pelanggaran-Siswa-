<x-layouts.app title="Tindak Lanjut" subtitle="Pantau dan kelola tindakan lanjutan">
    <div x-data="{
        openAdd: false,
        openEdit: false,
        editAction: '',
        editData: { tanggal: '', rencana: '', hasil: '', status: 'Berjalan' }
    }">
        <!-- 3 Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-7">
            <div class="rounded-3xl bg-[#26652E] text-white p-6 flex flex-col justify-between min-h-[168px]">
                <div class="w-11 h-11 rounded-full bg-white text-[#1A1A1A] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="mt-4">
                    <div class="font-serif font-bold text-4xl">{{ $totalTindakLanjut }}</div>
                    <div class="text-xs text-white/85 mt-1">Total tindak lanjut</div>
                </div>
            </div>

            <div class="rounded-3xl bg-white border border-[#DCE5DD] p-6 flex flex-col justify-between min-h-[168px]">
                <div class="w-11 h-11 rounded-full bg-[#F5F7F5] text-[#1A1A1A] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="mt-4">
                    <div class="font-serif font-bold text-4xl text-[#1A1A1A]">{{ $perluDitindakLanjuti }}</div>
                    <div class="text-xs text-[#787373] mt-1">Perlu ditindak lanjuti</div>
                </div>
            </div>

            <div class="rounded-3xl bg-white border border-[#DCE5DD] p-6 flex flex-col justify-between min-h-[168px]">
                <div class="w-11 h-11 rounded-full bg-[#F5F7F5] text-[#1A1A1A] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="mt-4">
                    <div class="font-serif font-bold text-4xl text-[#1A1A1A]">{{ $selesaiCount }}</div>
                    <div class="text-xs text-[#787373] mt-1">Selesai</div>
                </div>
            </div>
        </div>

        <!-- Toolbar -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-5">
            <h2 class="font-serif font-bold text-xl text-[#1A1A1A]">Semua Data Tindak Lanjut</h2>

            <div class="flex flex-wrap items-center gap-3">
                <form method="GET" action="{{ route('tindak-lanjut.index') }}" class="flex flex-wrap items-center gap-2.5">
                    <div class="relative">
                        <svg class="w-4 h-4 text-[#787373] absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" name="q" value="{{ $search }}" placeholder="Cari berdasarkan nama .."
                               class="h-10 pl-10 pr-4 w-56 sm:w-64 rounded-full bg-[#EFF3EF] border border-[#DCE5DD] text-xs outline-none focus:bg-white focus:border-[#26652E]" />
                    </div>
                    <select name="periode" onchange="this.form.submit()" class="h-10 px-4 rounded-full bg-[#EFF3EF] border border-[#DCE5DD] text-xs font-semibold text-[#26652E] outline-none">
                        <option value="30_hari" @selected($periode === '30_hari')>Periode: 30 Hari terakhir</option>
                        <option value="7_hari" @selected($periode === '7_hari')>Periode: 7 Hari Terakhir</option>
                        <option value="semua" @selected($periode === 'semua')>Periode: Semua Waktu</option>
                    </select>
                </form>

                <button @click="openAdd = true" type="button"
                        class="inline-flex items-center gap-2.5 h-10 pl-5 pr-2.5 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs sm:text-sm font-semibold shadow-xs cursor-pointer">
                    <span>Tambah tindak lanjut</span>
                    <span class="w-6 h-6 rounded-full bg-white flex items-center justify-center font-bold">+</span>
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-3xl border border-[#DCE5DD] overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-[#DCE5DD] text-[#787373] text-xs font-semibold">
                            <th class="py-4 px-5 text-left">Nama Siswa</th>
                            <th class="py-4 px-5 text-left">Permasalahan</th>
                            <th class="py-4 px-5 text-left">Tindak Lanjut</th>
                            <th class="py-4 px-5 text-center">Pembina</th>
                            <th class="py-4 px-5 text-center">
                                <a href="{{ route('tindak-lanjut.index', ['q' => $search, 'periode' => $periode, 'sort' => 'tanggal', 'direction' => $sort === 'tanggal' && $direction === 'asc' ? 'desc' : 'asc']) }}"
                                   class="inline-flex items-center gap-1 hover:text-[#1A1A1A]">
                                    <span>Tenggat</span><span class="text-[10px]">&#8645;</span>
                                </a>
                            </th>
                            <th class="py-4 px-5 text-center">
                                <a href="{{ route('tindak-lanjut.index', ['q' => $search, 'periode' => $periode, 'sort' => 'status', 'direction' => $sort === 'status' && $direction === 'asc' ? 'desc' : 'asc']) }}"
                                   class="inline-flex items-center gap-1 hover:text-[#1A1A1A]">
                                    <span>Keterangan</span><span class="text-[10px]">&#8645;</span>
                                </a>
                            </th>
                            <th class="py-4 px-5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @forelse($tindakLanjutList as $item)
                            @php
                                $siswa = $item->pembinaan?->siswa;
                                $kategori = $item->pembinaan?->pelanggaran?->kategori?->nama ?? $item->pembinaan?->jenis_pembinaan ?? 'Konseling';
                            @endphp
                            <tr class="hover:bg-[#F5F7F5]/60 transition-colors">
                                <td class="py-4 px-5 font-medium text-[#1A1A1A]">{{ $siswa?->nama ?? '-' }}</td>
                                <td class="py-4 px-5 text-[#787373] text-xs">Pelanggaran — {{ $kategori }}</td>
                                <td class="py-4 px-5 text-[#787373] text-xs max-w-xs truncate">{{ $item->rencana }}</td>
                                <td class="py-4 px-5 text-center text-[#1A1A1A] font-medium">{{ $item->pembinaan?->pembina?->name ?? '-' }}</td>
                                <td class="py-4 px-5 text-center text-[#787373] whitespace-nowrap">{{ $item->tanggal?->locale('id')->translatedFormat('d M Y') }}</td>
                                <td class="py-4 px-5 text-center">
                                    <x-ui.badge-status :status="$item->status" plain />
                                </td>
                                <td class="py-4 px-5">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('tindak-lanjut.show', $item) }}" title="Lihat Detail"
                                           class="w-8 h-8 rounded-full bg-[#1D4ED8] hover:bg-[#1E40AF] text-white flex items-center justify-center">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <button @click="
                                                    editAction = '{{ route('tindak-lanjut.update', $item) }}';
                                                    editData = {
                                                        tanggal: '{{ $item->tanggal?->toDateString() }}',
                                                        rencana: @js($item->rencana),
                                                        hasil: @js($item->hasil ?? ''),
                                                        status: @js($item->status)
                                                    };
                                                    openEdit = true;
                                                "
                                                type="button"
                                                title="Edit Tindak Lanjut"
                                                class="w-8 h-8 rounded-lg bg-[#16A34A] hover:bg-[#15803D] text-white flex items-center justify-center cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-sm text-[#787373]">Belum ada data tindak lanjut.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <x-ui.pagination :paginator="$tindakLanjutList" />

        <!-- Add Modal -->
        <x-ui.modal name="openAdd" title="Tambah Rencana Tindak Lanjut">
            <form method="POST" action="{{ route('tindak-lanjut.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Sesi Pembinaan Terkait *</label>
                    <select name="pembinaan_id" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                        <option value="">-- Pilih Pembinaan --</option>
                        @foreach($pembinaanOptions as $pmb)
                            <option value="{{ $pmb->id }}">{{ $pmb->kode_dokumen }} — {{ $pmb->siswa?->nama }} ({{ $pmb->jenis_pembinaan }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Tenggat Evaluasi *</label>
                        <input type="date" name="tanggal" value="{{ now()->addDays(7)->toDateString() }}" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Status *</label>
                        <select name="status" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                            <option value="Berjalan">Dalam Proses (Berjalan)</option>
                            <option value="Belum">Belum Mulai</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Deskripsi Tindakan / Rencana *</label>
                    <textarea name="rencana" rows="2" required placeholder="Contoh: Memantau kedisiplinan siswa selama satu minggu..." class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Langkah Pelaksanaan (1 baris per poin)</label>
                    <textarea name="langkah_text" rows="3" placeholder="Pemeriksaan presensi gerbang setiap pagi&#10;Konfirmasi dengan Wali Kelas" class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none"></textarea>
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button @click="openAdd = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Simpan Rencana</button>
                </div>
            </form>
        </x-ui.modal>

        <!-- Edit Modal -->
        <x-ui.modal name="openEdit" title="Edit Tindak Lanjut">
            <form method="POST" :action="editAction" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Tenggat Evaluasi *</label>
                        <input type="date" name="tanggal" x-model="editData.tanggal" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Status *</label>
                        <select name="status" x-model="editData.status" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                            <option value="Belum">Belum</option>
                            <option value="Berjalan">Dalam Proses</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Rencana Tindakan *</label>
                    <textarea name="rencana" x-model="editData.rencana" rows="2" required class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Hasil Evaluasi</label>
                    <textarea name="hasil" x-model="editData.hasil" rows="2" class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none"></textarea>
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button @click="openEdit = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Perbarui</button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-layouts.app>
