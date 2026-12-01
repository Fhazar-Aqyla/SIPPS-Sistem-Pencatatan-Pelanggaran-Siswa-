<x-layouts.app title="Detail Pembinaan" subtitle="Kelola dan dokumentasikan kegiatan pembinaan siswa oleh Guru BK.">
    <div x-data="{ openEdit: false, openTambah: false }">
        <!-- Cloud Banner -->
        <div class="relative mb-6">
            <div class="h-40 sm:h-48 w-full rounded-3xl overflow-hidden border border-[#DCE5DD] relative">
                <img src="{{ asset('images/app/banner-clouds.png') }}" alt="Banner Pembinaan" class="w-full h-full object-cover object-center" />
                <a href="{{ route('pembinaan.index') }}"
                   class="absolute top-4 right-4 inline-flex items-center gap-2 pl-2.5 pr-4 py-2 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs font-semibold shadow-sm">
                    <span class="w-5 h-5 rounded-full bg-white flex items-center justify-center">&lt;</span>
                    <span>Kembali</span>
                </a>
            </div>

            <div class="px-6 flex flex-col lg:flex-row lg:items-end justify-between gap-4 -mt-14 relative z-10">
                <div>
                    <div class="w-28 h-28 rounded-full bg-[#26652E] text-white border-4 border-[#E5ECE6] flex items-center justify-center font-serif text-4xl shadow-md">
                        {{ $pembinaan->siswa?->inisial ?? 'SW' }}
                    </div>
                    <h2 class="mt-3 font-serif font-bold text-2xl text-[#1A1A1A]">{{ $pembinaan->siswa?->nama ?? '-' }}</h2>
                    <p class="text-xs text-[#787373]">NIS: {{ $pembinaan->siswa?->nis ?? '-' }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    @if($pembinaan->siswa)
                        <a href="{{ route('siswa.show', $pembinaan->siswa) }}"
                           class="inline-flex items-center gap-2 h-10 px-4 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold">
                            <span>Lihat profil siswa</span>
                            <span>&gt;</span>
                        </a>
                    @endif
                    <a href="{{ route('pembinaan.surat-panggilan', $pembinaan) }}"
                       class="inline-flex items-center gap-2 h-10 px-4 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold">
                        <span>Cetak Surat Panggilan PDF</span>
                    </a>
                    <button @click="openEdit = true" type="button"
                            class="inline-flex items-center gap-2 h-10 px-4 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold cursor-pointer">
                        <span>Edit pembinaan</span>
                    </button>
                    <form method="POST" action="{{ route('pembinaan.destroy', $pembinaan) }}" onsubmit="return confirm('Arsipkan catatan pembinaan ini?')">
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

        <!-- Yellow Top Border Card -->
        <div class="bg-white rounded-3xl border border-[#DCE5DD] border-t-4 border-t-[#FED000] p-6 mb-6 shadow-xs">
            <div class="flex flex-wrap items-center gap-2.5 mb-2">
                <span class="text-[11px] font-medium tracking-wider text-[#787373] uppercase">CATATAN PEMBINAAN</span>
                <span class="px-3 py-0.5 rounded-full bg-[#F5F7F5] text-xs font-bold text-[#1A1A1A]">ID: {{ $pembinaan->kode_dokumen }}</span>
                <span class="px-3 py-0.5 rounded-full bg-[#E5ECE6] text-xs font-medium text-[#4B5563]">{{ $pembinaan->jenis_pembinaan }}</span>
                <x-ui.badge-status :status="$pembinaan->status" />
            </div>
            <div class="text-lg text-[#1A1A1A]">
                <span class="font-bold">Pembina:</span> {{ $pembinaan->pembina?->name ?? '-' }}
            </div>
            <div class="mt-2.5 flex flex-wrap items-center gap-4 text-xs text-[#787373]">
                <span>{{ $pembinaan->tanggal_pembinaan?->locale('id')->translatedFormat('d F Y') }}</span>
                <span>&bull;</span>
                <span>Pukul {{ $pembinaan->waktu_pembinaan ?? '08.30 WIB' }}</span>
                <span>&bull;</span>
                <span>{{ $pembinaan->lokasi ?? 'SMK PGRI Telagasari' }}</span>
            </div>
        </div>

        <!-- Content Blocks -->
        <div class="bg-white rounded-3xl border border-[#DCE5DD] p-6 sm:p-8 space-y-5 shadow-xs">
            <h3 class="font-serif font-bold text-xl text-[#1A1A1A]">Informasi Pembinaan</h3>

            <!-- Ringkasan Pembinaan -->
            <div class="rounded-2xl border border-[#DCE5DD] p-5">
                <div class="text-sm font-semibold text-[#1A1A1A] mb-3">Ringkasan Pembinaan</div>
                <div class="rounded-xl bg-[#EEF2EE] p-4 text-sm text-[#1A1A1A] leading-relaxed">
                    {{ $pembinaan->catatan ?? 'Belum ada catatan ringkasan sesi pembinaan.' }}
                </div>
            </div>

            <!-- Hasil Pembinaan -->
            <div class="rounded-2xl border border-[#DCE5DD] p-5">
                <div class="text-sm font-semibold text-[#1A1A1A] mb-3">Hasil Pembinaan</div>
                <div class="rounded-xl bg-[#EEF2EE] border-l-4 border-l-[#FED000] p-4 text-sm text-[#1A1A1A] leading-relaxed">
                    {{ $pembinaan->hasil_pembinaan ?? 'Siswa berkomitmen memperbaiki kedisiplinan dan akan dipantau oleh Guru BK.' }}
                </div>
            </div>

            <!-- Pelanggaran Terkait -->
            @if($pembinaan->pelanggaran)
                <div class="rounded-2xl border border-[#DCE5DD] p-5">
                    <div class="text-sm font-semibold text-[#1A1A1A] mb-3">Pelanggaran Terkait</div>
                    <div class="rounded-2xl bg-[#EEF2EE] p-5 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <div class="text-xs text-[#787373]">Tanggal Kejadian</div>
                                <div class="font-semibold text-sm text-[#1A1A1A]">{{ $pembinaan->pelanggaran->tanggal_kejadian?->locale('id')->translatedFormat('d F Y') }}</div>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-[#DCFCE7] text-[#166534] text-xs font-bold">+{{ $pembinaan->pelanggaran->poin }} Poin Pelanggaran</span>
                        </div>
                        <div>
                            <div class="text-xs text-[#787373] mb-1">Kategori Pelanggaran</div>
                            <span class="inline-flex px-3 py-0.5 rounded-full bg-[#DCE5DD] text-[#4B5563] text-xs font-medium">{{ $pembinaan->pelanggaran->kategori?->nama ?? '-' }}</span>
                        </div>
                        <div>
                            <div class="text-xs text-[#787373] mb-0.5">Deskripsi Kejadian</div>
                            <div class="text-sm text-[#1A1A1A]">{{ $pembinaan->pelanggaran->deskripsi }}</div>
                        </div>
                        <a href="{{ route('pelanggaran.show', $pembinaan->pelanggaran) }}"
                           class="mt-2 w-full inline-flex items-center justify-center gap-2 py-3 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-sm font-semibold transition-colors">
                            <span>Lihat Detail Pelanggaran</span>
                            <span class="w-5 h-5 rounded-full bg-white flex items-center justify-center text-xs">&gt;</span>
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Edit Modal -->
        <x-ui.modal name="openEdit" title="Edit Pembinaan">
            <form method="POST" action="{{ route('pembinaan.update', $pembinaan) }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Tanggal Pembinaan *</label>
                    <input type="date" name="tanggal_pembinaan" value="{{ $pembinaan->tanggal_pembinaan?->toDateString() }}" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Jenis Pembinaan *</label>
                    <input type="text" name="jenis_pembinaan" value="{{ $pembinaan->jenis_pembinaan }}" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Status *</label>
                    <select name="status" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                        <option value="Tindak Lanjut" @selected($pembinaan->status === 'Tindak Lanjut')>Tindak Lanjut</option>
                        <option value="Selesai" @selected($pembinaan->status === 'Selesai')>Selesai</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Ringkasan Pembinaan</label>
                    <textarea name="catatan" rows="3" class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">{{ $pembinaan->catatan }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Hasil Pembinaan</label>
                    <textarea name="hasil_pembinaan" rows="2" class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">{{ $pembinaan->hasil_pembinaan }}</textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button @click="openEdit = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Perbarui</button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-layouts.app>
