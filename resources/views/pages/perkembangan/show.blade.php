<x-layouts.app title="Detail Perkembangan Siswa" subtitle="Pantau perkembangan perilaku siswa dan hasil penanganan">
    <div x-data="{ openEdit: false, openTambah: false }">
        <!-- Cloud Banner -->
        <div class="relative mb-6">
            <div class="h-40 sm:h-48 w-full rounded-3xl overflow-hidden border border-[#DCE5DD] relative">
                <img src="{{ asset('images/app/banner-clouds.png') }}" alt="Banner Perkembangan" class="w-full h-full object-cover object-center" />
                <a href="{{ route('perkembangan.index') }}"
                   class="absolute top-4 right-4 inline-flex items-center gap-2 pl-2.5 pr-4 py-2 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs font-semibold shadow-sm">
                    <span class="w-5 h-5 rounded-full bg-white flex items-center justify-center">&lt;</span>
                    <span>Kembali</span>
                </a>
            </div>

            <div class="px-6 flex flex-col lg:flex-row lg:items-end justify-between gap-4 -mt-14 relative z-10">
                <div>
                    <div class="w-28 h-28 rounded-full bg-[#26652E] text-white border-4 border-[#E5ECE6] flex items-center justify-center font-serif text-4xl shadow-md">
                        {{ $perkembangan->siswa?->inisial ?? 'SW' }}
                    </div>
                    <h2 class="mt-3 font-serif font-bold text-2xl text-[#1A1A1A]">{{ $perkembangan->siswa?->nama ?? '-' }}</h2>
                    <p class="text-xs text-[#787373]">NIS: {{ $perkembangan->siswa?->nis ?? '-' }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    @if($perkembangan->siswa)
                        <a href="{{ route('siswa.show', $perkembangan->siswa) }}"
                           class="inline-flex items-center gap-2 h-10 px-4 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold">
                            <span>Lihat profil siswa</span>
                            <span>&gt;</span>
                        </a>
                    @endif
                    <button @click="openEdit = true" type="button"
                            class="inline-flex items-center gap-2 h-10 px-4 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold cursor-pointer">
                        <span>Edit perkembangan</span>
                    </button>
                    <button @click="openTambah = true" type="button"
                            class="inline-flex items-center gap-2 h-10 px-4 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold cursor-pointer">
                        <span>Tambah perkembangan</span>
                        <span class="w-5 h-5 rounded-full bg-white flex items-center justify-center">+</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Ringkasan Perkembangan Card -->
        <div class="bg-white rounded-3xl border border-[#DCE5DD] p-6 sm:p-8 mb-6 shadow-xs">
            <h3 class="font-serif font-bold text-lg text-[#1A1A1A] mb-4">Ringkasan Perkembangan</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div class="rounded-2xl bg-[#EEF2EE] p-4">
                    <div class="text-xs text-[#787373]">Tanggal Pemantauan Terakhir</div>
                    <div class="font-semibold text-sm text-[#1A1A1A] mt-1">{{ $perkembangan->tanggal_pemantauan?->locale('id')->translatedFormat('d F Y') }}</div>
                </div>
                <div class="rounded-2xl bg-[#EEF2EE] p-4">
                    <div class="text-xs text-[#787373] mb-1.5">Status Perkembangan</div>
                    <x-ui.badge-status :status="$perkembangan->status" />
                </div>
                <div class="rounded-2xl bg-[#EEF2EE] p-4">
                    <div class="text-xs text-[#787373]">Guru Bimbingan Konseling</div>
                    <div class="font-semibold text-sm text-[#1A1A1A] mt-1">{{ $perkembangan->pencatat?->name ?? '-' }}</div>
                </div>
            </div>

            <div class="rounded-2xl bg-[#EEF2EE] p-5">
                <div class="text-[11px] font-medium tracking-wider text-[#787373] uppercase mb-1.5">CATATAN EVALUASI GURU BK</div>
                <p class="text-sm font-semibold text-[#1A1A1A]">"{{ $perkembangan->catatan ?? '-' }}"</p>
            </div>
        </div>

        <!-- Riwayat Pemantauan Table -->
        <div class="bg-white rounded-3xl border border-[#DCE5DD] p-6 sm:p-8 shadow-xs">
            <h3 class="font-serif font-bold text-lg text-[#1A1A1A] mb-4">Riwayat Pemantauan</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-[#DCE5DD] text-xs font-semibold text-[#787373] bg-[#F5F7F5]">
                            <th class="py-3.5 px-4 text-left">Tanggal Pemantauan</th>
                            <th class="py-3.5 px-4 text-left">Status Perkembangan</th>
                            <th class="py-3.5 px-4 text-left">Catatan Evaluasi</th>
                            <th class="py-3.5 px-4 text-left">Guru BK</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @foreach($riwayatPemantauan as $riwayat)
                            <tr>
                                <td class="py-4 px-4 font-semibold text-[#1A1A1A] whitespace-nowrap">{{ $riwayat->tanggal_pemantauan?->locale('id')->translatedFormat('d M Y') }}</td>
                                <td class="py-4 px-4"><x-ui.badge-status :status="$riwayat->status" plain /></td>
                                <td class="py-4 px-4 text-[#787373] text-xs leading-relaxed">{{ $riwayat->catatan ?? '-' }}</td>
                                <td class="py-4 px-4 text-[#787373] whitespace-nowrap">{{ $riwayat->pencatat?->name ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Edit Modal -->
        <x-ui.modal name="openEdit" title="Edit Perkembangan">
            <form method="POST" action="{{ route('perkembangan.update', $perkembangan) }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Tanggal Pemantauan *</label>
                    <input type="date" name="tanggal_pemantauan" value="{{ $perkembangan->tanggal_pemantauan?->toDateString() }}" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Status Perkembangan *</label>
                    <select name="status" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                        <option value="Membaik" @selected($perkembangan->status === 'Membaik')>Membaik</option>
                        <option value="Perhatian" @selected($perkembangan->status === 'Perhatian')>Perhatian</option>
                        <option value="Belum mulai" @selected($perkembangan->status === 'Belum mulai')>Belum mulai</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Catatan Evaluasi</label>
                    <textarea name="catatan" rows="3" class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">{{ $perkembangan->catatan }}</textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button @click="openEdit = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Simpan</button>
                </div>
            </form>
        </x-ui.modal>

        <!-- Add Modal -->
        <x-ui.modal name="openTambah" title="Tambah Catatan Perkembangan Baru">
            <form method="POST" action="{{ route('perkembangan.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="siswa_id" value="{{ $perkembangan->siswa_id }}">
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Tanggal Pemantauan *</label>
                    <input type="date" name="tanggal_pemantauan" value="{{ now()->toDateString() }}" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Status Perkembangan *</label>
                    <select name="status" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                        <option value="Membaik">Membaik</option>
                        <option value="Perhatian">Perhatian</option>
                        <option value="Belum mulai">Belum mulai</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Catatan Evaluasi</label>
                    <textarea name="catatan" rows="3" placeholder="Observasi terbaru..." class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button @click="openTambah = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Simpan</button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-layouts.app>
