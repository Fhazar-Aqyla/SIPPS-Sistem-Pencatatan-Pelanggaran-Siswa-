<x-layouts.app title="Detail Tindak Lanjut" subtitle="Pantau dan kelola tindakan lanjutan">
    @php
        $pembinaan = $tindakLanjut->pembinaan;
        $siswa = $pembinaan?->siswa;
        $pelanggaran = $pembinaan?->pelanggaran;
    @endphp

    <!-- Cloud Banner -->
    <div class="relative mb-6">
        <div class="h-40 sm:h-48 w-full rounded-3xl overflow-hidden border border-[#DCE5DD] relative">
            <img src="{{ asset('images/app/banner-clouds.png') }}" alt="Banner Tindak Lanjut" class="w-full h-full object-cover object-center" />
            <a href="{{ route('tindak-lanjut.index') }}"
               class="absolute top-4 right-4 inline-flex items-center gap-2 pl-2.5 pr-4 py-2 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs font-semibold shadow-sm">
                <span class="w-5 h-5 rounded-full bg-white flex items-center justify-center">&lt;</span>
                <span>Kembali</span>
            </a>
        </div>

        <div class="px-6 flex flex-col lg:flex-row lg:items-end justify-between gap-4 -mt-14 relative z-10">
            <div>
                <div class="w-28 h-28 rounded-full bg-[#26652E] text-white border-4 border-[#E5ECE6] flex items-center justify-center font-serif text-4xl shadow-md">
                    {{ $siswa?->inisial ?? 'SW' }}
                </div>
                <h2 class="mt-3 font-serif font-bold text-2xl text-[#1A1A1A]">{{ $siswa?->nama ?? '-' }}</h2>
                <p class="text-xs text-[#787373]">NIS: {{ $siswa?->nis ?? '-' }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if($siswa)
                    <a href="{{ route('siswa.show', $siswa) }}"
                       class="inline-flex items-center gap-2 h-10 px-4 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold">
                        <span>Lihat profil siswa</span>
                        <span>&gt;</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Header Summary Card -->
    <div class="bg-white rounded-3xl border border-[#DCE5DD] border-t-4 border-t-[#FED000] p-6 mb-6 shadow-xs">
        <div class="flex flex-wrap items-center gap-2.5 mb-2">
            <span class="text-[11px] font-medium tracking-wider text-[#787373] uppercase">CATATAN TINDAK LANJUT</span>
            <span class="px-3 py-0.5 rounded-full bg-[#F5F7F5] text-xs font-bold text-[#1A1A1A]">ID: {{ $tindakLanjut->kode_dokumen }}</span>
            <span class="px-3 py-0.5 rounded-full bg-[#E5ECE6] text-xs font-medium text-[#4B5563]">{{ $pelanggaran?->kategori?->nama ?? $pembinaan?->jenis_pembinaan ?? 'Kedisiplinan' }}</span>
            <x-ui.badge-status :status="$tindakLanjut->status" />
        </div>
        <div class="text-lg text-[#1A1A1A]">
            <span class="font-bold">Pembina:</span> {{ $pembinaan?->pembina?->name ?? '-' }}
        </div>
        <div class="mt-2.5 flex flex-wrap items-center gap-4 text-xs text-[#787373]">
            <span>Tenggat: {{ $tindakLanjut->tanggal?->locale('id')->translatedFormat('d F Y') }}</span>
            <span>&bull;</span>
            <span>SMK PGRI Telagasari</span>
        </div>
    </div>

    <!-- Main Detail Card -->
    <div class="bg-white rounded-3xl border border-[#DCE5DD] p-6 sm:p-8 space-y-6 shadow-xs">
        <h3 class="font-serif font-bold text-xl text-[#1A1A1A]">Informasi Tindak Lanjut</h3>

        <!-- Deskripsi Tindakan -->
        <div class="rounded-2xl border border-[#DCE5DD] p-5 space-y-4">
            <div class="flex items-center justify-between">
                <div class="text-sm font-semibold text-[#1A1A1A]">Deskripsi Tindakan</div>
                <span class="px-3 py-1 rounded-full bg-[#F5F7F5] text-xs font-medium text-[#787373]">Instruksi Konseling</span>
            </div>

            <div class="rounded-xl bg-[#EEF2EE] p-4 text-sm font-semibold text-[#1A1A1A]">
                "{{ $tindakLanjut->rencana }}"
            </div>

            @if(!empty($tindakLanjut->langkah_pelaksanaan))
                <div>
                    <div class="text-xs font-semibold text-[#1A1A1A] mb-2">Konteks &amp; Langkah Pelaksanaan</div>
                    <ul class="space-y-1.5 text-xs text-[#787373]">
                        @foreach($tindakLanjut->langkah_pelaksanaan as $langkah)
                            <li class="flex items-start gap-2">
                                <span class="text-[#26652E] font-bold">&#10003;</span>
                                <span>{{ $langkah }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Sumber Permasalahan -->
        @if($pelanggaran)
            <div class="rounded-2xl border border-[#DCE5DD] p-5 space-y-3">
                <div class="text-sm font-semibold text-[#1A1A1A]">Sumber Permasalahan</div>
                <div class="rounded-2xl bg-[#EEF2EE] p-5 space-y-3">
                    <div>
                        <div class="text-[11px] text-[#787373] uppercase">JENIS DOKUMEN — Nomor Dokumen</div>
                        <div class="text-sm font-bold text-[#1A1A1A]">{{ $pelanggaran->kode_dokumen }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-[#787373] mb-1">Kategori Masalah</div>
                        <span class="px-3 py-0.5 rounded-full bg-[#DCE5DD] text-[#4B5563] text-xs font-medium">{{ $pelanggaran->kategori?->nama ?? '-' }}</span>
                    </div>
                    <div>
                        <div class="text-xs text-[#787373] mb-0.5">Catatan Terkait</div>
                        <div class="text-sm font-semibold text-[#1A1A1A]">"{{ $pelanggaran->deskripsi }}"</div>
                    </div>
                    <div>
                        <div class="text-xs text-[#787373]">Tanggal Pelaksanaan Sesi</div>
                        <div class="text-sm font-semibold text-[#1A1A1A]">{{ $pembinaan?->tanggal_pembinaan?->locale('id')->translatedFormat('d F Y') }}</div>
                    </div>
                    <a href="{{ route('pelanggaran.show', $pelanggaran) }}"
                       class="mt-2 w-full inline-flex items-center justify-center gap-2 py-3 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-sm font-semibold transition-colors">
                        <span>Lihat Detail Pelanggaran</span>
                        <span class="w-5 h-5 rounded-full bg-white flex items-center justify-center text-xs">&gt;</span>
                    </a>
                </div>
            </div>
        @endif

        <!-- Form Penyelesaian -->
        <div class="rounded-2xl border border-[#DCE5DD] p-5">
            <div class="text-sm font-semibold text-[#1A1A1A] mb-4">Form Penyelesaian</div>

            <form method="POST" action="{{ route('tindak-lanjut.update', $tindakLanjut) }}" class="rounded-2xl bg-[#EEF2EE] p-5 space-y-4">
                @csrf
                @method('PUT')
                <input type="hidden" name="complete_action" value="1">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Tanggal Diselesaikan *</label>
                        <input type="date"
                               name="tanggal_diselesaikan"
                               value="{{ $tindakLanjut->tanggal_diselesaikan?->toDateString() ?? now()->toDateString() }}"
                               required
                               class="w-full h-11 px-4 rounded-xl bg-white border border-[#DCE5DD] text-sm outline-none focus:border-[#26652E]" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Dicatat Oleh</label>
                        <div class="w-full h-11 px-4 rounded-xl bg-[#E5ECE6] border border-[#DCE5DD] text-sm font-medium text-[#1A1A1A] flex items-center">
                            {{ auth()->user()?->name ?? 'Guru BK SMK PGRI Telagasari' }}
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Catatan Hasil Penyelesaian / Evaluasi Akhir *</label>
                    <textarea name="hasil"
                              rows="4"
                              required
                              placeholder="Tuliskan hasil evaluasi pemantauan kedisiplinan siswa..."
                              class="w-full p-4 rounded-xl bg-white border border-[#DCE5DD] text-sm outline-none focus:border-[#26652E]">{{ $tindakLanjut->hasil }}</textarea>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                    <span class="text-xs text-[#787373]">Status tindak lanjut akan diperbarui menjadi Selesai.</span>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2.5 pl-5 pr-3 py-2.5 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs font-semibold shadow-xs cursor-pointer">
                        <span>Simpan Penyelesaian</span>
                        <span class="w-5 h-5 rounded-full bg-white flex items-center justify-center">&gt;</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
