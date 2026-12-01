<x-layouts.app title="Detail Pelanggaran" subtitle="Kelola dan pantau catatan pelanggaran siswa secara terpusat.">
    <div x-data="{ openEdit: false, openPembinaan: false }">
        <!-- Cloud Banner & Student Header -->
        <div class="relative mb-6">
            <div class="h-40 sm:h-48 w-full rounded-3xl overflow-hidden border border-[#DCE5DD] relative">
                <img src="{{ asset('images/app/banner-clouds.png') }}" alt="Banner Pelanggaran" class="w-full h-full object-cover object-center" />
                <a href="{{ route('pelanggaran.index') }}"
                   class="absolute top-4 right-4 inline-flex items-center gap-2 pl-2.5 pr-4 py-2 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs font-semibold shadow-sm">
                    <span class="w-5 h-5 rounded-full bg-white flex items-center justify-center">&lt;</span>
                    <span>Kembali</span>
                </a>
            </div>

            <div class="px-6 flex flex-col lg:flex-row lg:items-end justify-between gap-4 -mt-14 relative z-10">
                <div>
                    <div class="w-28 h-28 rounded-full bg-[#26652E] text-white border-4 border-[#E5ECE6] flex items-center justify-center font-serif text-4xl shadow-md">
                        {{ $pelanggaran->siswa?->inisial ?? 'SW' }}
                    </div>
                    <h2 class="mt-3 font-serif font-bold text-2xl text-[#1A1A1A]">{{ $pelanggaran->siswa?->nama ?? '-' }}</h2>
                    <p class="text-xs text-[#787373]">NIS: {{ $pelanggaran->siswa?->nis ?? '-' }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    @if($pelanggaran->siswa)
                        <a href="{{ route('siswa.show', $pelanggaran->siswa) }}"
                           class="inline-flex items-center gap-2 h-10 px-4 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold">
                            <span>Lihat profil siswa</span>
                            <span>&gt;</span>
                        </a>
                    @endif
                    <button @click="openEdit = true" type="button"
                            class="inline-flex items-center gap-2 h-10 px-4 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold cursor-pointer">
                        <span>Edit pelanggaran</span>
                    </button>
                    <button @click="openPembinaan = true" type="button"
                            class="inline-flex items-center gap-2 h-10 px-4 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold cursor-pointer">
                        <span>Catat pembinaan</span>
                        <span class="w-5 h-5 rounded-full bg-white flex items-center justify-center">+</span>
                    </button>
                    <form method="POST" action="{{ route('pelanggaran.destroy', $pelanggaran) }}" onsubmit="return confirm('Arsipkan catatan pelanggaran ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-2 h-10 px-4 rounded-full bg-[#FEE2E2] hover:bg-[#FECACA] border border-[#FCA5A5] text-[#DC2626] text-xs font-semibold cursor-pointer">
                            <span>Arsipkan</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Yellow-Accent Summary Card -->
        <div class="bg-white rounded-3xl border border-[#DCE5DD] border-t-4 border-t-[#FED000] p-6 mb-6 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="text-[11px] font-medium tracking-wider text-[#787373] uppercase">CATATAN PELANGGARAN</span>
                    <span class="px-3 py-0.5 rounded-full bg-[#F5F7F5] text-xs font-bold text-[#1A1A1A]">{{ $pelanggaran->kode_dokumen }}</span>
                    <span class="px-3 py-0.5 rounded-full bg-[#E5ECE6] text-xs font-medium text-[#4B5563]">{{ $pelanggaran->kategori?->nama ?? '-' }}</span>
                </div>
                <span class="px-3.5 py-1 rounded-full bg-[#DCFCE7] text-[#166534] text-xs font-bold">
                    +{{ $pelanggaran->poin }} Poin Pelanggaran
                </span>
            </div>

            <div class="text-lg font-medium text-[#1A1A1A]">{{ \Illuminate\Support\Str::limit($pelanggaran->deskripsi, 120) }}</div>

            <div class="mt-3 flex flex-wrap items-center gap-4 text-xs text-[#787373]">
                <span>{{ $pelanggaran->tanggal_kejadian?->locale('id')->translatedFormat('d F Y') }}</span>
                <span>&bull;</span>
                <span>Pukul {{ $pelanggaran->waktu_kejadian ?? '07.25 WIB' }}</span>
                <span>&bull;</span>
                <span>{{ $pelanggaran->lokasi ?? 'SMK PGRI Telagasari' }}</span>
            </div>
        </div>

        <!-- Detail Information Card -->
        <div class="bg-white rounded-3xl border border-[#DCE5DD] p-6 sm:p-8 shadow-xs">
            <h3 class="font-serif font-bold text-xl text-[#1A1A1A] mb-5">Informasi Pelanggaran</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                <div class="rounded-2xl bg-[#EEF2EE] p-4">
                    <div class="text-xs text-[#787373]">Nama Siswa</div>
                    <div class="font-semibold text-sm text-[#1A1A1A] mt-1">{{ $pelanggaran->siswa?->nama ?? '-' }}</div>
                </div>
                <div class="rounded-2xl bg-[#EEF2EE] p-4">
                    <div class="text-xs text-[#787373]">Tanggal Kejadian</div>
                    <div class="font-semibold text-sm text-[#1A1A1A] mt-1">{{ $pelanggaran->tanggal_kejadian?->locale('id')->translatedFormat('d F Y') }}</div>
                </div>
                <div class="rounded-2xl bg-[#EEF2EE] p-4">
                    <div class="text-xs text-[#787373] mb-1.5">Kategori Pelanggaran</div>
                    <span class="inline-flex px-3.5 py-1 rounded-full bg-[#DCE5DD] text-[#4B5563] text-xs font-medium">{{ $pelanggaran->kategori?->nama ?? '-' }}</span>
                </div>
                <div class="rounded-2xl bg-[#EEF2EE] p-4">
                    <div class="text-xs text-[#787373] mb-1.5">Poin Pelanggaran</div>
                    <span class="inline-flex px-3.5 py-1 rounded-full bg-[#DCFCE7] text-[#166534] text-xs font-bold">+{{ $pelanggaran->poin }} Poin</span>
                </div>
            </div>

            <div>
                <div class="text-xs font-medium text-[#787373] mb-2">Deskripsi Kejadian</div>
                <div class="rounded-2xl bg-[#EEF2EE] p-5 text-sm text-[#1A1A1A] leading-relaxed">
                    {{ $pelanggaran->deskripsi }}
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <x-ui.modal name="openEdit" title="Edit Pelanggaran">
            <form method="POST" action="{{ route('pelanggaran.update', $pelanggaran) }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Kategori Pelanggaran *</label>
                    <select name="kategori_id" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                        @foreach($kategoriOptions as $kat)
                            <option value="{{ $kat->id }}" @selected($pelanggaran->kategori_id === $kat->id)>{{ $kat->nama }} ({{ $kat->poin }} Poin)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Tanggal Kejadian *</label>
                    <input type="date" name="tanggal_kejadian" value="{{ $pelanggaran->tanggal_kejadian?->toDateString() }}" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Deskripsi *</label>
                    <textarea name="deskripsi" rows="3" required class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">{{ $pelanggaran->deskripsi }}</textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button @click="openEdit = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Simpan</button>
                </div>
            </form>
        </x-ui.modal>

        <!-- Catat Pembinaan Modal -->
        <x-ui.modal name="openPembinaan" title="Catat Pembinaan Terkait">
            <form method="POST" action="{{ route('pembinaan.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="siswa_id" value="{{ $pelanggaran->siswa_id }}">
                <input type="hidden" name="pelanggaran_id" value="{{ $pelanggaran->id }}">
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Tanggal Pembinaan *</label>
                    <input type="date" name="tanggal_pembinaan" value="{{ now()->toDateString() }}" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Jenis Pembinaan *</label>
                    <input type="text" name="jenis_pembinaan" value="{{ $pelanggaran->kategori?->nama ?? 'Kedisiplinan' }}" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Status *</label>
                    <select name="status" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                        <option value="Tindak Lanjut">Tindak Lanjut</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Ringkasan Pembinaan</label>
                    <textarea name="catatan" rows="3" placeholder="Ringkasan diskusi dengan siswa..." class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button @click="openPembinaan = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Simpan Pembinaan</button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-layouts.app>
