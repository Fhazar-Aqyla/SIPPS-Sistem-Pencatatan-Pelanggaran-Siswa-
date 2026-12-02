<x-layouts.app title="Perkembangan Siswa" subtitle="Pantau perkembangan perilaku siswa dan hasil penanganan">
    <div x-data="{
        openAdd: false,
        openEdit: false,
        editAction: '',
        editData: { tanggal_pemantauan: '', status: 'Membaik', catatan: '' },
        init() {
            const canvas = document.getElementById('perkembanganTrendChart');
            if (!canvas || !window.Chart) return;
            const ctx = canvas.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 240);
            gradient.addColorStop(0, 'rgba(38, 101, 46, 0.72)');
            gradient.addColorStop(1, 'rgba(38, 101, 46, 0.02)');

            new window.Chart(ctx, {
                type: 'line',
                data: {
                    labels: @js($chartLabels),
                    datasets: [{
                        label: 'Pelanggaran',
                        data: @js($chartValues),
                        borderColor: '#1D4C23',
                        borderWidth: 2,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.42,
                        pointRadius: 4.5,
                        pointBackgroundColor: @js($chartPointColors),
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
                            suggestedMax: 20,
                            grid: { display: false },
                            border: { color: '#1D4C23', width: 2 },
                            ticks: { precision: 0, color: '#1A1A1A' }
                        },
                        x: {
                            grid: { display: false },
                            border: { color: '#1D4C23', width: 2 },
                            ticks: { color: '#1A1A1A' }
                        }
                    }
                }
            });
        }
    }">
        <!-- 3 Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
            <div class="rounded-3xl bg-[#26652E] text-white p-6 flex flex-col justify-between min-h-[168px]">
                <div class="w-11 h-11 rounded-full bg-white text-[#1A1A1A] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="mt-4">
                    <div class="font-serif font-bold text-4xl">{{ $siswaDipantau }}</div>
                    <div class="text-xs text-white/85 mt-1">Siswa dipantau</div>
                </div>
            </div>

            <div class="rounded-3xl bg-white border border-[#DCE5DD] p-6 flex flex-col justify-between min-h-[168px]">
                <div class="w-11 h-11 rounded-full bg-[#F5F7F5] text-[#1A1A1A] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="mt-4">
                    <div class="font-serif font-bold text-4xl text-[#1A1A1A]">{{ $perkembanganMembaik }}</div>
                    <div class="text-xs text-[#787373] mt-1">Perkembangan membaik</div>
                </div>
            </div>

            <div class="rounded-3xl bg-white border border-[#DCE5DD] p-6 flex flex-col justify-between min-h-[168px]">
                <div class="w-11 h-11 rounded-full bg-[#F5F7F5] text-[#1A1A1A] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div class="mt-4">
                    <div class="font-serif font-bold text-4xl text-[#1A1A1A]">{{ $perluPemantauan }}</div>
                    <div class="text-xs text-[#787373] mt-1">Perlu pemantauan</div>
                </div>
            </div>
        </div>

        <!-- Monthly Trend Chart Card -->
        <div class="bg-white rounded-3xl border border-[#DCE5DD] p-6 sm:p-8 mb-7 shadow-xs">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-serif font-bold text-xl text-[#1A1A1A]">Tren Pelanggaran</h2>
                <span class="px-4 py-1.5 rounded-full bg-[#EFF3EF] text-xs font-semibold text-[#26652E]">
                    Periode: 26/27
                </span>
            </div>

            <div class="h-64 w-full">
                <canvas id="perkembanganTrendChart"></canvas>
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-center gap-6 text-xs font-medium text-[#1A1A1A]">
                <span class="inline-flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#16A34A]"></span> Membaik</span>
                <span class="inline-flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#DC2626]"></span> Perhatian</span>
                <span class="inline-flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-[#FED000]"></span> Belum mulai periode</span>
            </div>
        </div>

        <!-- Toolbar -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-5">
            <h2 class="font-serif font-bold text-xl text-[#1A1A1A]">Semua Data Perkembangan</h2>

            <div class="flex flex-wrap items-center gap-3">
                <form method="GET" action="{{ route('perkembangan.index') }}" class="flex flex-wrap items-center gap-2.5">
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
                    <span>Tambah perkembangan</span>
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
                            <th class="py-4 px-5 text-center">
                                <a href="{{ route('perkembangan.index', ['q' => $search, 'periode' => $periode, 'sort' => 'nama_siswa', 'direction' => $sort === 'nama_siswa' && $direction === 'asc' ? 'desc' : 'asc']) }}"
                                   class="inline-flex items-center gap-1 hover:text-[#1A1A1A]">
                                    <span>Nama Siswa</span><span class="text-[10px]">&#8645;</span>
                                </a>
                            </th>
                            <th class="py-4 px-5 text-center">NIS</th>
                            <th class="py-4 px-5 text-center">Kelas</th>
                            <th class="py-4 px-5 text-center">
                                <a href="{{ route('perkembangan.index', ['q' => $search, 'periode' => $periode, 'sort' => 'tanggal_pemantauan', 'direction' => $sort === 'tanggal_pemantauan' && $direction === 'asc' ? 'desc' : 'asc']) }}"
                                   class="inline-flex items-center gap-1 hover:text-[#1A1A1A]">
                                    <span>Pemantauan Terakhir</span><span class="text-[10px]">&#8645;</span>
                                </a>
                            </th>
                            <th class="py-4 px-5 text-center">
                                <a href="{{ route('perkembangan.index', ['q' => $search, 'periode' => $periode, 'sort' => 'status', 'direction' => $sort === 'status' && $direction === 'asc' ? 'desc' : 'asc']) }}"
                                   class="inline-flex items-center gap-1 hover:text-[#1A1A1A]">
                                    <span>Perkembangan</span><span class="text-[10px]">&#8645;</span>
                                </a>
                            </th>
                            <th class="py-4 px-5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @forelse($perkembanganList as $item)
                            <tr class="hover:bg-[#F5F7F5]/60 transition-colors">
                                <td class="py-4 px-5 text-center font-medium text-[#1A1A1A]">{{ $item->siswa?->nama ?? '-' }}</td>
                                <td class="py-4 px-5 text-center text-[#787373]">{{ $item->siswa?->nis ?? '-' }}</td>
                                <td class="py-4 px-5 text-center text-[#787373]">{{ $item->siswa?->kelas?->nama_kelas ?? '-' }}</td>
                                <td class="py-4 px-5 text-center text-[#787373]">{{ $item->tanggal_pemantauan?->locale('id')->translatedFormat('d M Y') }}</td>
                                <td class="py-4 px-5 text-center"><x-ui.badge-status :status="$item->status" plain /></td>
                                <td class="py-4 px-5">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('perkembangan.show', $item) }}" title="Lihat Detail"
                                           class="w-8 h-8 rounded-full bg-[#1D4ED8] hover:bg-[#1E40AF] text-white flex items-center justify-center">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <button @click="
                                                    editAction = '{{ route('perkembangan.update', $item) }}';
                                                    editData = {
                                                        tanggal_pemantauan: '{{ $item->tanggal_pemantauan?->toDateString() }}',
                                                        status: @js($item->status),
                                                        catatan: @js($item->catatan ?? '')
                                                    };
                                                    openEdit = true;
                                                "
                                                type="button"
                                                title="Edit Perkembangan"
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
                                <td colspan="6" class="py-10 text-center text-sm text-[#787373]">Belum ada data perkembangan siswa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <x-ui.pagination :paginator="$perkembanganList" />

        <!-- Add Modal -->
        <x-ui.modal name="openAdd" title="Tambah Pemantauan Perkembangan">
            <form method="POST" action="{{ route('perkembangan.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Siswa *</label>
                    <x-ui.student-select :students="$siswaOptions" name="siswa_id" />
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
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
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Catatan Evaluasi</label>
                    <textarea name="catatan" rows="3" placeholder="Observasi perkembangan perilaku siswa..." class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none"></textarea>
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button @click="openAdd = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Simpan Evaluasi</button>
                </div>
            </form>
        </x-ui.modal>

        <!-- Edit Modal -->
        <x-ui.modal name="openEdit" title="Edit Evaluasi Perkembangan">
            <form method="POST" :action="editAction" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Tanggal Pemantauan *</label>
                        <input type="date" name="tanggal_pemantauan" x-model="editData.tanggal_pemantauan" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Status Perkembangan *</label>
                        <select name="status" x-model="editData.status" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                            <option value="Membaik">Membaik</option>
                            <option value="Perhatian">Perhatian</option>
                            <option value="Belum mulai">Belum mulai</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Catatan Evaluasi</label>
                    <textarea name="catatan" x-model="editData.catatan" rows="3" class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none"></textarea>
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button @click="openEdit = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Perbarui</button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-layouts.app>
