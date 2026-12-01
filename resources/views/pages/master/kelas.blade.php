<x-layouts.app title="Data Kelas" subtitle="Kelola data kelas yang digunakan dalam sistem SIPPS.">
    <div x-data="{
        openAdd: false,
        openEdit: false,
        editAction: '',
        editData: { tingkat: 'X', jurusan: 'RPL', nomor_rombel: '1' }
    }">
        <!-- Toolbar -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
            <h2 class="font-serif font-bold text-xl text-[#1A1A1A]">Semua Data Kelas</h2>

            <div class="flex flex-wrap items-center gap-3">
                <form method="GET" action="{{ route('master.kelas.index') }}" class="relative">
                    <svg class="w-4 h-4 text-[#787373] absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text"
                           name="q"
                           value="{{ $search }}"
                           placeholder="Cari berdasarkan kelas .."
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

        <!-- Table Card -->
        <div class="bg-white rounded-3xl border border-[#DCE5DD] overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-[#DCE5DD] text-[#787373] text-xs font-semibold">
                            <th class="py-4 px-6 text-left w-28">
                                <a href="{{ route('master.kelas.index', ['q' => $search, 'direction' => $direction === 'asc' ? 'desc' : 'asc']) }}"
                                   class="inline-flex items-center gap-1 hover:text-[#1A1A1A]">
                                    <span>No</span>
                                    <span class="text-[10px]">&#8645;</span>
                                </a>
                            </th>
                            <th class="py-4 px-6 text-center">Nama Kelas</th>
                            <th class="py-4 px-6 text-center w-40">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @forelse($kelas as $index => $item)
                            <tr class="hover:bg-[#F5F7F5]/60 transition-colors">
                                <td class="py-4 px-6 text-[#1A1A1A] font-medium">
                                    {{ $kelas->firstItem() + $index }}.
                                </td>
                                <td class="py-4 px-6 text-center text-[#787373] font-medium">
                                    {{ $item->nama_kelas }}
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center justify-center gap-2">
                                        <button @click="
                                                    editAction = '{{ route('master.kelas.update', $item) }}';
                                                    editData = {
                                                        tingkat: @js($item->tingkat),
                                                        jurusan: @js($item->jurusan),
                                                        nomor_rombel: @js($item->nomor_rombel)
                                                    };
                                                    openEdit = true;
                                                "
                                                type="button"
                                                title="Edit Kelas"
                                                class="w-8 h-8 rounded-lg bg-[#16A34A] hover:bg-[#15803D] text-white flex items-center justify-center transition-colors cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>

                                        <form method="POST"
                                              action="{{ route('master.kelas.destroy', $item) }}"
                                              onsubmit="return confirm('Yakin ingin menghapus kelas {{ $item->nama_kelas }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Hapus Kelas"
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
                                <td colspan="3" class="py-10 text-center text-sm text-[#787373]">
                                    Belum ada data kelas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <x-ui.pagination :paginator="$kelas" />

        <!-- Add Modal -->
        <x-ui.modal name="openAdd" title="Tambah Data Kelas">
            <form method="POST" action="{{ route('master.kelas.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Tingkat *</label>
                    <select name="tingkat" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm focus:bg-white focus:border-[#26652E] outline-none">
                        <option value="X">X</option>
                        <option value="XI">XI</option>
                        <option value="XII">XII</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Jurusan *</label>
                    <input type="text" name="jurusan" required placeholder="Contoh: RPL, TKJ, TKR, TPM"
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm focus:bg-white focus:border-[#26652E] outline-none" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Nomor Rombel *</label>
                    <input type="text" name="nomor_rombel" required placeholder="Contoh: 1"
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm focus:bg-white focus:border-[#26652E] outline-none" />
                </div>
                <div class="pt-3 flex justify-end gap-2">
                    <button @click="openAdd = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373] hover:bg-[#F5F7F5]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Simpan Kelas</button>
                </div>
            </form>
        </x-ui.modal>

        <!-- Edit Modal -->
        <x-ui.modal name="openEdit" title="Edit Data Kelas">
            <form method="POST" :action="editAction" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Tingkat *</label>
                    <select name="tingkat" x-model="editData.tingkat" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm focus:bg-white focus:border-[#26652E] outline-none">
                        <option value="X">X</option>
                        <option value="XI">XI</option>
                        <option value="XII">XII</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Jurusan *</label>
                    <input type="text" name="jurusan" x-model="editData.jurusan" required
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm focus:bg-white focus:border-[#26652E] outline-none" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Nomor Rombel *</label>
                    <input type="text" name="nomor_rombel" x-model="editData.nomor_rombel" required
                           class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm focus:bg-white focus:border-[#26652E] outline-none" />
                </div>
                <div class="pt-3 flex justify-end gap-2">
                    <button @click="openEdit = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373] hover:bg-[#F5F7F5]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Perbarui</button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-layouts.app>
