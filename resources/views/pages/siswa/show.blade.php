<x-layouts.app title="Detail Siswa" subtitle="Kelola informasi, riwayat pelanggaran, dan perkembangan siswa.">
    <div x-data="{
        tab: '{{ $activeTab }}',
        openEditSiswa: false,
        openCatatPelanggaran: false,
        openCatatPembinaan: false,
        renderStudentChart() {
            const canvas = document.getElementById('studentProgressChart');
            if (!canvas || !window.Chart) return;
            if (canvas._chartInstance) canvas._chartInstance.destroy();

            const ctx = canvas.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 220);
            gradient.addColorStop(0, 'rgba(220, 38, 38, 0.35)');
            gradient.addColorStop(1, 'rgba(220, 38, 38, 0.02)');

            canvas._chartInstance = new window.Chart(ctx, {
                type: 'line',
                data: {
                    labels: @js($chartLabels),
                    datasets: [{
                        label: 'Jumlah Pelanggaran',
                        data: @js($chartPoints),
                        borderColor: '#26652E',
                        borderWidth: 2.5,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.42,
                        pointRadius: 5,
                        pointBackgroundColor: @js($pointColors),
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 1.5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            suggestedMax: 10,
                            grid: { display: false },
                            border: { color: '#26652E', width: 2 },
                            ticks: { stepSize: 2, color: '#1A1A1A' }
                        },
                        x: {
                            grid: { display: false },
                            border: { color: '#26652E', width: 2 },
                            ticks: { color: '#1A1A1A' }
                        }
                    }
                }
            });
        }
    }"
    x-init="$watch('tab', val => { if (val === 'perkembangan') { $nextTick(() => renderStudentChart()); } }); if (tab === 'perkembangan') { $nextTick(() => renderStudentChart()); }">
        <!-- Cloud Banner & Profile Header -->
        <div class="relative mb-6">
            <div class="h-40 sm:h-48 w-full rounded-3xl overflow-hidden border border-[#DCE5DD] relative">
                <img src="{{ asset('images/app/banner-clouds.png') }}"
                     alt="Banner Detail Siswa"
                     class="w-full h-full object-cover object-center" />
                <a href="{{ route('siswa.index') }}"
                   class="absolute top-4 right-4 inline-flex items-center gap-2 pl-2.5 pr-4 py-2 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs font-semibold shadow-sm transition-colors">
                    <span class="w-5 h-5 rounded-full bg-white text-[#1A1A1A] flex items-center justify-center">&lt;</span>
                    <span>Kembali</span>
                </a>
            </div>

            <div class="px-6 flex flex-col lg:flex-row lg:items-end justify-between gap-4 -mt-14 relative z-10">
                <div>
                    <div class="w-28 h-28 rounded-full bg-[#26652E] text-white border-4 border-[#E5ECE6] flex items-center justify-center font-serif text-4xl shadow-md">
                        {{ $siswa->inisial }}
                    </div>
                    <h2 class="mt-3 font-serif font-bold text-2xl text-[#1A1A1A]">{{ $siswa->nama }}</h2>
                    <p class="text-xs text-[#787373]">NIS: {{ $siswa->nis }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('siswa.rekap-pdf', $siswa) }}"
                       class="inline-flex items-center gap-2 h-10 px-4 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold transition-colors">
                        <span>Cetak Rekap PDF</span>
                    </a>
                    <button @click="openEditSiswa = true"
                            type="button"
                            class="inline-flex items-center gap-2 h-10 px-4 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold transition-colors cursor-pointer">
                        <span>Edit data</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </button>

                    <button @click="openCatatPelanggaran = true"
                            type="button"
                            class="inline-flex items-center gap-2 h-10 px-4 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold transition-colors cursor-pointer">
                        <span>Catat pelanggaran</span>
                        <span class="w-5 h-5 rounded-full bg-white flex items-center justify-center">+</span>
                    </button>

                    <button @click="openCatatPembinaan = true"
                            type="button"
                            class="inline-flex items-center gap-2 h-10 px-4 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold transition-colors cursor-pointer">
                        <span>Catat pembinaan</span>
                        <span class="w-5 h-5 rounded-full bg-white flex items-center justify-center">+</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- 3 Summary Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-5">
            <div class="rounded-3xl bg-[#FEF3C7] border border-[#FDE68A] p-6 flex flex-col justify-between min-h-[160px]">
                <div class="flex items-center justify-between">
                    <div class="w-11 h-11 rounded-full bg-white text-[#1A1A1A] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold {{ $siswa->tingkat_disiplin['badge_class'] }}">
                        {{ $siswa->tingkat_disiplin['tier'] }} &bull; {{ $siswa->tingkat_disiplin['label'] }}
                    </span>
                </div>
                <div class="mt-4">
                    <div class="font-serif font-bold text-4xl text-[#92400E]">{{ $siswa->total_poin }}</div>
                    <div class="text-xs text-[#787373] mt-1">Poin pelanggaran</div>
                </div>
            </div>

            <div class="rounded-3xl bg-white border border-[#DCE5DD] p-6 flex flex-col justify-between min-h-[160px]">
                <div class="w-11 h-11 rounded-full bg-[#F5F7F5] text-[#1A1A1A] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="mt-4">
                    <div class="font-serif font-bold text-4xl text-[#1A1A1A]">{{ $siswa->pelanggaran->count() }}</div>
                    <div class="text-xs text-[#787373] mt-1">Total pelanggaran</div>
                </div>
            </div>

            <div class="rounded-3xl bg-white border border-[#DCE5DD] p-6 flex flex-col justify-between min-h-[160px]">
                <div class="w-11 h-11 rounded-full bg-[#F5F7F5] text-[#1A1A1A] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="mt-4">
                    <div class="font-serif font-bold text-4xl text-[#1A1A1A]">{{ $siswa->pembinaan->count() }}</div>
                    <div class="text-xs text-[#787373] mt-1">Total pembinaan</div>
                </div>
            </div>
        </div>

        <!-- PRD Disciplinary Threshold Recommendation Banner -->
        @if($siswa->total_poin > 0)
            <div class="mb-6 rounded-2xl bg-white border border-[#DCE5DD] px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 text-xs">
                <div class="flex items-center gap-2.5">
                    <span class="px-3 py-1 rounded-full font-bold {{ $siswa->tingkat_disiplin['badge_class'] }}">
                        {{ $siswa->tingkat_disiplin['tier'] }}: {{ $siswa->tingkat_disiplin['label'] }}
                    </span>
                    <span class="text-[#1A1A1A] font-medium">Rekomendasi BK: {{ $siswa->tingkat_disiplin['rekomendasi'] }}</span>
                </div>
            </div>
        @endif

        <!-- 4-Tab Card -->
        <div class="bg-white rounded-3xl border border-[#DCE5DD] overflow-hidden shadow-xs">
            <!-- Horizontal Tab Bar -->
            <div class="bg-[#F5F7F5] px-6 border-b border-[#DCE5DD] flex items-center gap-6 overflow-x-auto">
                <button @click="tab = 'informasi'"
                        type="button"
                        class="py-4 text-xs sm:text-sm whitespace-nowrap border-b-2 transition-colors cursor-pointer"
                        :class="tab === 'informasi' ? 'border-[#FED000] text-[#1A1A1A] font-semibold' : 'border-transparent text-[#787373] hover:text-[#1A1A1A]'">
                    Informasi
                </button>
                <button @click="tab = 'pelanggaran'"
                        type="button"
                        class="py-4 text-xs sm:text-sm whitespace-nowrap border-b-2 transition-colors cursor-pointer"
                        :class="tab === 'pelanggaran' ? 'border-[#FED000] text-[#1A1A1A] font-semibold' : 'border-transparent text-[#787373] hover:text-[#1A1A1A]'">
                    Riwayat Pelanggaran
                </button>
                <button @click="tab = 'pembinaan'"
                        type="button"
                        class="py-4 text-xs sm:text-sm whitespace-nowrap border-b-2 transition-colors cursor-pointer"
                        :class="tab === 'pembinaan' ? 'border-[#FED000] text-[#1A1A1A] font-semibold' : 'border-transparent text-[#787373] hover:text-[#1A1A1A]'">
                    Riwayat Pembinaan
                </button>
                <button @click="tab = 'perkembangan'"
                        type="button"
                        class="py-4 text-xs sm:text-sm whitespace-nowrap border-b-2 transition-colors cursor-pointer"
                        :class="tab === 'perkembangan' ? 'border-[#FED000] text-[#1A1A1A] font-semibold' : 'border-transparent text-[#787373] hover:text-[#1A1A1A]'">
                    Perkembangan Siswa
                </button>
            </div>

            <!-- Tab 1: Informasi Umum -->
            <div x-show="tab === 'informasi'" class="p-6 sm:p-8">
                <h3 class="font-serif font-bold text-lg text-[#1A1A1A] mb-4">Informasi umum</h3>
                <div class="rounded-2xl bg-[#EEF2EE] p-6 grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                    <div>
                        <div class="text-xs text-[#787373]">NIS</div>
                        <div class="font-semibold text-[#1A1A1A] mt-0.5">{{ $siswa->nis }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-[#787373]">Kelas</div>
                        <div class="font-semibold text-[#1A1A1A] mt-0.5">{{ $siswa->kelas?->nama_kelas ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-[#787373]">Status Siswa</div>
                        <div class="mt-1"><x-ui.badge-status :status="$siswa->status" /></div>
                    </div>
                    <div>
                        <div class="text-xs text-[#787373]">Tahun Angkatan</div>
                        <div class="font-semibold text-[#1A1A1A] mt-0.5">{{ $siswa->tahun_angkatan ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-[#787373]">Jenis Kelamin</div>
                        <div class="font-semibold text-[#1A1A1A] mt-0.5">{{ $siswa->jenis_kelamin }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-[#787373]">TTL</div>
                        <div class="font-semibold text-[#1A1A1A] mt-0.5">{{ $siswa->ttl ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-[#787373]">Kontak Orang Tua / Wali</div>
                        <div class="font-semibold text-[#1A1A1A] mt-0.5">{{ $siswa->kontak_ortu ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-[#787373]">Alamat Rumah</div>
                        <div class="font-semibold text-[#1A1A1A] mt-0.5">{{ $siswa->alamat ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <!-- Tab 2: Riwayat Pelanggaran -->
            <div x-show="tab === 'pelanggaran'" x-cloak class="p-6 sm:p-8">
                <h3 class="font-serif font-bold text-lg text-[#1A1A1A] mb-4">Riwayat Pelanggaran</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-[#DCE5DD] text-xs font-semibold text-[#787373]">
                                <th class="py-3 px-4 text-left">Tanggal Kejadian</th>
                                <th class="py-3 px-4 text-center">Kategori</th>
                                <th class="py-3 px-4 text-left">Deskripsi</th>
                                <th class="py-3 px-4 text-center">Poin</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5E7EB]">
                            @forelse($siswa->pelanggaran as $pel)
                                <tr>
                                    <td class="py-4 px-4 text-[#787373]">{{ $pel->tanggal_kejadian->locale('id')->translatedFormat('d M Y') }}</td>
                                    <td class="py-4 px-4 text-center">
                                        <span class="px-3 py-1 rounded-full bg-[#E5ECE6] text-[#4B5563] text-xs font-medium">{{ $pel->kategori?->nama ?? '-' }}</span>
                                    </td>
                                    <td class="py-4 px-4 text-[#787373]">{{ $pel->deskripsi }}</td>
                                    <td class="py-4 px-4 text-center"><x-ui.badge-poin :poin="$pel->poin" /></td>
                                    <td class="py-4 px-4 text-center">
                                        <a href="{{ Route::has('pelanggaran.show') ? route('pelanggaran.show', $pel) : '#' }}"
                                           class="inline-flex items-center px-4 py-1.5 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs font-semibold">
                                            Lihat Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-xs text-[#787373]">Belum ada riwayat pelanggaran untuk siswa ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab 3: Riwayat Pembinaan -->
            <div x-show="tab === 'pembinaan'" x-cloak class="p-6 sm:p-8">
                <h3 class="font-serif font-bold text-lg text-[#1A1A1A] mb-4">Riwayat Pembinaan</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-[#DCE5DD] text-xs font-semibold text-[#787373]">
                                <th class="py-3 px-4 text-left">Tanggal Pembinaan</th>
                                <th class="py-3 px-4 text-center">Jenis Pembinaan</th>
                                <th class="py-3 px-4 text-left">Ringkasan</th>
                                <th class="py-3 px-4 text-center">Pembina</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5E7EB]">
                            @forelse($siswa->pembinaan as $pmb)
                                <tr>
                                    <td class="py-4 px-4 text-[#787373]">{{ $pmb->tanggal_pembinaan->locale('id')->translatedFormat('d M Y') }}</td>
                                    <td class="py-4 px-4 text-center">
                                        <span class="px-3 py-1 rounded-full bg-[#E5ECE6] text-[#4B5563] text-xs font-medium">{{ $pmb->jenis_pembinaan }}</span>
                                    </td>
                                    <td class="py-4 px-4 text-[#787373]">{{ \Illuminate\Support\Str::limit($pmb->catatan ?? '-', 65) }}</td>
                                    <td class="py-4 px-4 text-center text-[#1A1A1A] font-medium">{{ $pmb->pembina?->name ?? '-' }}</td>
                                    <td class="py-4 px-4 text-center">
                                        <a href="{{ Route::has('pembinaan.show') ? route('pembinaan.show', $pmb) : '#' }}"
                                           class="inline-flex items-center px-4 py-1.5 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs font-semibold">
                                            Lihat Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-xs text-[#787373]">Belum ada riwayat pembinaan untuk siswa ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab 4: Perkembangan Siswa -->
            <div x-show="tab === 'perkembangan'" x-cloak class="p-6 sm:p-8">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-serif font-bold text-lg text-[#1A1A1A]">Statistik Pelanggaran</h3>
                    <span class="text-xs font-semibold text-[#26652E]">Progres Semester Ganjil</span>
                </div>

                <div class="h-64 w-full">
                    <canvas id="studentProgressChart"></canvas>
                </div>

                <div class="mt-6 pt-4 border-t border-[#E5E7EB] flex items-center justify-center gap-6 text-xs font-medium text-[#1A1A1A]">
                    <span class="inline-flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#16A34A]"></span> Aman</span>
                    <span class="inline-flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#DC2626]"></span> Perhatian</span>
                    <span class="inline-flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#FED000]"></span> Belum mulai periode</span>
                </div>
            </div>
        </div>

        <!-- Modal Edit Siswa -->
        <x-ui.modal name="openEditSiswa" title="Edit Data Siswa" maxWidth="max-w-2xl">
            <form method="POST" action="{{ route('siswa.update', $siswa) }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">NIS *</label>
                    <input type="text" name="nis" value="{{ $siswa->nis }}" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Nama Lengkap *</label>
                    <input type="text" name="nama" value="{{ $siswa->nama }}" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Kelas *</label>
                    <select name="kelas_id" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                        @foreach($kelasOptions as $kls)
                            <option value="{{ $kls->id }}" @selected($siswa->kelas_id === $kls->id)>{{ $kls->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                        <option value="Laki-laki" @selected($siswa->jenis_kelamin === 'Laki-laki')>Laki-laki</option>
                        <option value="Perempuan" @selected($siswa->jenis_kelamin === 'Perempuan')>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Status *</label>
                    <select name="status" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                        <option value="Aktif" @selected($siswa->status === 'Aktif')>Aktif</option>
                        <option value="Stop" @selected($siswa->status === 'Stop')>Stop</option>
                        <option value="Lulus" @selected($siswa->status === 'Lulus')>Lulus</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Kontak Orang Tua</label>
                    <input type="text" name="kontak_ortu" value="{{ $siswa->kontak_ortu }}" class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Alamat</label>
                    <textarea name="alamat" rows="2" class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">{{ $siswa->alamat }}</textarea>
                </div>
                <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                    <button @click="openEditSiswa = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </x-ui.modal>

        <!-- Modal Catat Pelanggaran -->
        <x-ui.modal name="openCatatPelanggaran" title="Catat Pelanggaran — {{ $siswa->nama }}">
            @if(Route::has('pelanggaran.store'))
                <form method="POST" action="{{ route('pelanggaran.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="siswa_id" value="{{ $siswa->id }}">
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Kategori Pelanggaran *</label>
                        <select name="kategori_id" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                            @foreach($kategoriOptions as $kat)
                                <option value="{{ $kat->id }}">{{ $kat->nama }} (+{{ $kat->poin }} Poin)</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Tanggal Kejadian *</label>
                        <input type="date" name="tanggal_kejadian" value="{{ now()->toDateString() }}" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Deskripsi Kejadian *</label>
                        <textarea name="deskripsi" rows="3" required placeholder="Kronologi kejadian..." class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button @click="openCatatPelanggaran = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373]">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Catat Pelanggaran</button>
                    </div>
                </form>
            @else
                <p class="text-xs text-[#787373]">Modul pelanggaran sedang disiapkan.</p>
            @endif
        </x-ui.modal>

        <!-- Modal Catat Pembinaan -->
        <x-ui.modal name="openCatatPembinaan" title="Catat Pembinaan — {{ $siswa->nama }}">
            @if(Route::has('pembinaan.store'))
                <form method="POST" action="{{ route('pembinaan.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="siswa_id" value="{{ $siswa->id }}">
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Tanggal Pembinaan *</label>
                        <input type="date" name="tanggal_pembinaan" value="{{ now()->toDateString() }}" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Jenis Pembinaan *</label>
                        <input type="text" name="jenis_pembinaan" required placeholder="Contoh: Konseling Individual / Kedisiplinan" class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Status *</label>
                        <select name="status" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                            <option value="Tindak Lanjut">Tindak Lanjut</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Catatan Pembinaan</label>
                        <textarea name="catatan" rows="3" placeholder="Ringkasan hasil diskusi dengan siswa..." class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button @click="openCatatPembinaan = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373]">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Simpan Pembinaan</button>
                    </div>
                </form>
            @else
                <p class="text-xs text-[#787373]">Modul pembinaan sedang disiapkan.</p>
            @endif
        </x-ui.modal>
    </div>
</x-layouts.app>
