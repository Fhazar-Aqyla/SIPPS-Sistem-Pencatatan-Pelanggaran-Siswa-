<x-layouts.app title="Kategori Poin & Pelanggaran" subtitle="Kelola kategori pelanggaran dan poin untuk pencatatan pelanggaran siswa.">
    <div x-data="{
        openAdd: false,
        openEdit: false,
        editAction: '',
        editData: { nama: '', poin: 5, deskripsi: '', aktif: true }
    }">
        <!-- Section Toolbar -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
            <h2 class="font-serif font-bold text-xl text-[#1A1A1A]">Semua Kategori Poin &amp; Pelanggaran</h2>

            <div class="flex flex-wrap items-center gap-3">
                <form method="GET" action="{{ route('master.kategori.index') }}" class="relative">
                    <svg class="w-4 h-4 text-[#787373] absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text"
                           name="q"
                           value="{{ $search }}"
                           placeholder="Cari berdasarkan kategori .."
                           class="h-10 pl-10 pr-4 w-64 rounded-full bg-[#EFF3EF] border border-[#DCE5DD] text-xs text-[#1A1A1A] placeholder-[#787373] focus:bg-white focus:border-[#26652E] outline-none transition" />
                </form>

                <button @click="openAdd = true"
                        type="button"
                        class="inline-flex items-center gap-2.5 h-10 pl-5 pr-2.5 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs sm:text-sm font-semibold shadow-xs transition-colors cursor-pointer">
                    <span>Tambah data</span>
                    <span class="w-6 h-6 rounded-full bg-white text-[#1A1A1A] flex items-center justify-center font-bold">+</span>
                </button>
            </div>
        </div>

        <!-- Data Table Card -->
        <div class="bg-white rounded-3xl border border-[#DCE5DD] overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-[#DCE5DD] text-[#787373] text-xs font-semibold">
                            <th class="py-4 px-6 text-left w-24">
                                <a href="{{ route('master.kategori.index', ['q' => $search, 'sort' => 'id', 'direction' => $sort === 'id' && $direction === 'asc' ? 'desc' : 'asc']) }}"
                                   class="inline-flex items-center gap-1 hover:text-[#1A1A1A]">
                                    <span>No</span>
                                    <span class="text-[10px]">&#8645;</span>
                                </a>
                            </th>
                            <th class="py-4 px-6 text-center">Kategori Pelanggaran</th>
                            <th class="py-4 px-6 text-center">
                                <a href="{{ route('master.kategori.index', ['q' => $search, 'sort' => 'poin', 'direction' => $sort === 'poin' && $direction === 'asc' ? 'desc' : 'asc']) }}"
                                   class="inline-flex items-center gap-1 hover:text-[#1A1A1A]">
                                    <span>Poin Pelanggaran</span>
                                    <span class="text-[10px]">&#8645;</span>
                                </a>
                            </th>
                            <th class="py-4 px-6 text-center w-36">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @forelse($kategori as $index => $item)
                            <tr class="hover:bg-[#F5F7F5]/60 transition-colors">
                                <td class="py-4 px-6 text-[#1A1A1A] font-medium">
                                    {{ $kategori->firstItem() + $index }}.
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-[#DCE5DD]/70 text-[#4B5563] text-xs font-medium">
                                        {{ $item->nama }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <x-ui.badge-poin :poin="$item->poin" />
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center justify-center gap-2">
                                        <button @click="
                                                    editAction = '{{ route('master.kategori.update', $item) }}';
                                                    editData = {
                                                        nama: @js($item->nama),
                                                        poin: {{ $item->poin }},
                                                        deskripsi: @js($item->deskripsi ?? ''),
                                                        aktif: {{ $item->aktif ? 'true' : 'false' }}
                                                    };
                                                    openEdit = true;
                                                "
                                                type="button"
                                                title="Edit Kategori"
                                                class="w-8 h-8 rounded-lg bg-[#16A34A] hover:bg-[#15803D] text-white flex items-center justify-center transition-colors cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>

                                        <form method="POST"
                                              action="{{ route('master.kategori.destroy', $item) }}"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori {{ $item->nama }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Hapus Kategori"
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
                                <td colspan="4" class="py-10 text-center text-sm text-[#787373]">
                                    Belum ada data kategori pelanggaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <x-ui.pagination :paginator="$kategori" />

        <!-- Add Modal -->
        <x-ui.modal name="openAdd" title="Tambah Kategori Pelanggaran">
            <form method="POST" action="{{ route('master.kategori.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Nama Kategori *</label>
                    <input type="text" name="nama" required placeholder="Contoh: Keterlambatan"
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm focus:bg-white focus:border-[#26652E] outline-none" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Bobot Poin *</label>
                    <input type="number" name="poin" required min="1" max="500" value="5"
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm focus:bg-white focus:border-[#26652E] outline-none" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Deskripsi Tata Tertib</label>
                    <textarea name="deskripsi" rows="3" placeholder="Keterangan ketentuan pelanggaran..."
                              class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm focus:bg-white focus:border-[#26652E] outline-none"></textarea>
                </div>
                <label class="inline-flex items-center gap-2 text-xs font-medium text-[#1A1A1A]">
                    <input type="checkbox" name="aktif" value="1" checked class="rounded text-[#26652E] focus:ring-[#26652E]">
                    <span>Kategori aktif digunakan</span>
                </label>
                <div class="pt-3 flex justify-end gap-2">
                    <button @click="openAdd = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373] hover:bg-[#F5F7F5]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Simpan Kategori</button>
                </div>
            </form>
        </x-ui.modal>

        <!-- Edit Modal -->
        <x-ui.modal name="openEdit" title="Edit Kategori Pelanggaran">
            <form method="POST" :action="editAction" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Nama Kategori *</label>
                    <input type="text" name="nama" x-model="editData.nama" required
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm focus:bg-white focus:border-[#26652E] outline-none" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Bobot Poin *</label>
                    <input type="number" name="poin" x-model="editData.poin" required min="1" max="500"
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm focus:bg-white focus:border-[#26652E] outline-none" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Deskripsi Tata Tertib</label>
                    <textarea name="deskripsi" x-model="editData.deskripsi" rows="3"
                              class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm focus:bg-white focus:border-[#26652E] outline-none"></textarea>
                </div>
                <label class="inline-flex items-center gap-2 text-xs font-medium text-[#1A1A1A]">
                    <input type="checkbox" name="aktif" value="1" x-model="editData.aktif" class="rounded text-[#26652E] focus:ring-[#26652E]">
                    <span>Kategori aktif digunakan</span>
                </label>
                <div class="pt-3 flex justify-end gap-2">
                    <button @click="openEdit = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373] hover:bg-[#F5F7F5]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Perbarui</button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-layouts.app>
