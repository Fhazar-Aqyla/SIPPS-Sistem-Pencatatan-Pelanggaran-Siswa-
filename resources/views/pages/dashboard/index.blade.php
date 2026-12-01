<x-layouts.app title="Dashboard" subtitle="Ringkasan data pelanggaran, statistik siswa, dan aktivitas terbaru.">
    <div x-data="{
        openCatatPelanggaran: false,
        openTambahSiswa: false,
        openCatatPembinaan: false,
        openEditPelanggaran: false,
        editAction: '',
        editData: { kategori_id: '', tanggal_kejadian: '', deskripsi: '' },
        init() {
            this.initTrendChart();
            this.initAngkatanChart();
        },
        initTrendChart() {
            const canvas = document.getElementById('dashboardTrendChart');
            if (!canvas || !window.Chart) return;
            const ctx = canvas.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 230);
            gradient.addColorStop(0, 'rgba(38, 101, 46, 0.72)');
            gradient.addColorStop(1, 'rgba(38, 101, 46, 0.02)');

            new window.Chart(ctx, {
                type: 'line',
                data: {
                    labels: @js($trendLabels),
                    datasets: [{
                        label: 'Pelanggaran',
                        data: @js($trendData),
                        borderColor: '#1D4C23',
                        borderWidth: 2.5,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.42,
                        pointRadius: 4,
                        pointBackgroundColor: '#1D4C23',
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
        },
        initAngkatanChart() {
            const canvas = document.getElementById('dashboardAngkatanChart');
            if (!canvas || !window.Chart) return;
            const ctx = canvas.getContext('2d');

            const trackPlugin = {
                id: 'angkatanPillTracks',
                beforeDatasetsDraw(chart) {
                    const { ctx: c, chartArea } = chart;
                    const metas = [0, 1, 2].map(i => chart.getDatasetMeta(i)).filter(m => m && m.data);
                    c.save();
                    c.fillStyle = '#F3F5F3';
                    metas.forEach(meta => {
                        meta.data.forEach(bar => {
                            const w = bar.width || 12;
                            const x = bar.x - w / 2;
                            const top = chartArea.top;
                            const h = chartArea.bottom - top;
                            c.beginPath();
                            c.roundRect(x, top, w, h, 99);
                            c.fill();
                        });
                    });
                    c.restore();
                }
            };

            new window.Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @js($angkatanLabels),
                    datasets: [
                        {
                            label: 'X',
                            data: @js($angkatanX),
                            backgroundColor: '#FED000',
                            borderRadius: 99,
                            barThickness: 12
                        },
                        {
                            label: 'XI',
                            data: @js($angkatanXI),
                            backgroundColor: '#26652E',
                            borderRadius: 99,
                            barThickness: 12
                        },
                        {
                            label: 'XII',
                            data: @js($angkatanXII),
                            backgroundColor: '#1D4C23',
                            borderRadius: 99,
                            barThickness: 12
                        }
                    ]
                },
                plugins: [trackPlugin],
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: { usePointStyle: true, boxWidth: 8, font: { size: 11 } }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            suggestedMax: 10,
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
        <!-- Top Period Filter + Quick Actions Bar -->
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <form method="GET" action="{{ route('dashboard') }}">
                <input type="hidden" name="tren_periode" value="{{ $trenPeriode }}">
                <input type="hidden" name="kategori_periode" value="{{ $kategoriPeriode }}">
                <input type="hidden" name="angkatan_periode" value="{{ $angkatanPeriode }}">
                <select name="periode"
                        onchange="this.form.submit()"
                        class="h-10 px-4 rounded-full bg-[#EFF3EF] border border-[#DCE5DD] text-xs font-semibold text-[#26652E] outline-none cursor-pointer">
                    <option value="hari_ini" @selected($periode === 'hari_ini')>Periode: Hari Ini</option>
                    <option value="7_hari" @selected($periode === '7_hari')>Periode: 7 Hari Terakhir</option>
                    <option value="30_hari" @selected($periode === '30_hari')>Periode: 30 Hari Terakhir</option>
                    <option value="semua" @selected($periode === 'semua')>Periode: Semua Waktu</option>
                </select>
            </form>

            <div class="flex flex-wrap items-center gap-2.5">
                <button @click="openCatatPelanggaran = true"
                        type="button"
                        class="inline-flex items-center gap-2 h-10 pl-4 pr-2.5 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold transition-colors cursor-pointer">
                    <span>Catat pelanggaran</span>
                    <span class="w-5 h-5 rounded-full bg-white flex items-center justify-center">+</span>
                </button>

                <button @click="openTambahSiswa = true"
                        type="button"
                        class="inline-flex items-center gap-2 h-10 pl-4 pr-2.5 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold transition-colors cursor-pointer">
                    <span>Tambah data siswa</span>
                    <span class="w-5 h-5 rounded-full bg-white flex items-center justify-center">+</span>
                </button>

                <button @click="openCatatPembinaan = true"
                        type="button"
                        class="inline-flex items-center gap-2 h-10 pl-4 pr-2.5 rounded-full bg-[#EFF3EF] hover:bg-[#DEE8E0] border border-[#DCE5DD] text-[#26652E] text-xs font-semibold transition-colors cursor-pointer">
                    <span>Catat pembinaan</span>
                    <span class="w-5 h-5 rounded-full bg-white flex items-center justify-center">+</span>
                </button>
            </div>
        </div>

        <!-- 4 Summary Stat Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
            <!-- Card 1: Dark Green -->
            <div class="rounded-3xl bg-[#26652E] text-white p-6 flex flex-col justify-between min-h-[162px] shadow-xs">
                <div class="flex items-start justify-between">
                    <div class="w-11 h-11 rounded-full bg-white text-[#1A1A1A] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="text-right text-[11px] leading-tight">
                        <div class="font-semibold text-white">{{ $deltas['pelanggaran']['text'] }}</div>
                        <div class="text-white/75">{{ $deltas['label'] }}</div>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="font-serif font-bold text-4xl">{{ $totalPelanggaran }}</div>
                    <div class="text-xs text-white/85 mt-1">Total pelanggaran</div>
                </div>
            </div>

            <!-- Card 2: Siswa Terlibat -->
            <div class="rounded-3xl bg-white border border-[#DCE5DD] p-6 flex flex-col justify-between min-h-[162px] shadow-xs">
                <div class="flex items-start justify-between">
                    <div class="w-11 h-11 rounded-full bg-[#F5F7F5] text-[#1A1A1A] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <div class="text-right text-[11px] leading-tight">
                        <div class="font-semibold {{ $deltas['siswa']['positive'] ? 'text-[#DC2626]' : 'text-[#16A34A]' }}">{{ $deltas['siswa']['text'] }}</div>
                        <div class="text-[#787373]">{{ $deltas['label'] }}</div>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="font-serif font-bold text-4xl text-[#1A1A1A]">{{ $siswaTerlibat }}</div>
                    <div class="text-xs text-[#787373] mt-1">Siswa terlibat</div>
                </div>
            </div>

            <!-- Card 3: Kategori Pelanggaran -->
            <div class="rounded-3xl bg-white border border-[#DCE5DD] p-6 flex flex-col justify-between min-h-[162px] shadow-xs">
                <div class="flex items-start justify-between">
                    <div class="w-11 h-11 rounded-full bg-[#F5F7F5] text-[#1A1A1A] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </div>
                    <div class="text-right text-[11px] leading-tight">
                        <div class="font-semibold text-[#16A34A]">{{ $deltas['kategori']['text'] }}</div>
                        <div class="text-[#787373]">{{ $deltas['label'] }}</div>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="font-serif font-bold text-4xl text-[#1A1A1A]">{{ $kategoriAktif }}</div>
                    <div class="text-xs text-[#787373] mt-1">Kategori pelanggaran</div>
                </div>
            </div>

            <!-- Card 4: Pembinaan Tercatat -->
            <div class="rounded-3xl bg-white border border-[#DCE5DD] p-6 flex flex-col justify-between min-h-[162px] shadow-xs">
                <div class="flex items-start justify-between">
                    <div class="w-11 h-11 rounded-full bg-[#F5F7F5] text-[#1A1A1A] flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" />
                        </svg>
                    </div>
                    <div class="text-right text-[11px] leading-tight">
                        <div class="font-semibold text-[#16A34A]">{{ $deltas['pembinaan']['text'] }}</div>
                        <div class="text-[#787373]">{{ $deltas['label'] }}</div>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="font-serif font-bold text-4xl text-[#1A1A1A]">{{ $pembinaanTercatat }}</div>
                    <div class="text-xs text-[#787373] mt-1">Pembinaan tercatat</div>
                </div>
            </div>
        </div>

        <!-- Middle Row: Tren Pelanggaran (Line) + Kategori Pelanggaran Terbanyak -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-6">
            <div class="lg:col-span-7 bg-white rounded-3xl border border-[#DCE5DD] p-6 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                    <h2 class="font-serif font-bold text-xl text-[#1A1A1A]">Tren Pelanggaran</h2>
                    <form method="GET" action="{{ route('dashboard') }}">
                        <input type="hidden" name="periode" value="{{ $periode }}">
                        <input type="hidden" name="kategori_periode" value="{{ $kategoriPeriode }}">
                        <input type="hidden" name="angkatan_periode" value="{{ $angkatanPeriode }}">
                        <select name="tren_periode"
                                onchange="this.form.submit()"
                                class="h-9 px-4 rounded-full bg-[#EFF3EF] text-xs font-semibold text-[#26652E] outline-none cursor-pointer">
                            <option value="7_hari" @selected($trenPeriode === '7_hari')>Periode: 7 Hari Terakhir</option>
                            <option value="30_hari" @selected($trenPeriode === '30_hari')>Periode: 30 Hari Terakhir</option>
                        </select>
                    </form>
                </div>
                <div class="h-60 w-full">
                    <canvas id="dashboardTrendChart"></canvas>
                </div>
            </div>

            <div class="lg:col-span-5 bg-white rounded-3xl border border-[#DCE5DD] p-6 flex flex-col justify-between shadow-xs">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
                        <h2 class="font-serif font-bold text-xl text-[#1A1A1A]">Kategori Pelanggaran Terbanyak</h2>
                        <form method="GET" action="{{ route('dashboard') }}">
                            <input type="hidden" name="periode" value="{{ $periode }}">
                            <input type="hidden" name="tren_periode" value="{{ $trenPeriode }}">
                            <input type="hidden" name="angkatan_periode" value="{{ $angkatanPeriode }}">
                            <select name="kategori_periode"
                                    onchange="this.form.submit()"
                                    class="h-8 px-3.5 rounded-full bg-[#EFF3EF] text-[11px] font-semibold text-[#26652E] outline-none cursor-pointer">
                                <option value="7_hari" @selected($kategoriPeriode === '7_hari')>Periode: 7 Hari Terakhir</option>
                                <option value="30_hari" @selected($kategoriPeriode === '30_hari')>Periode: 30 Hari Terakhir</option>
                                <option value="semester" @selected($kategoriPeriode === 'semester')>Periode: Semester</option>
                            </select>
                        </form>
                    </div>

                    <div class="space-y-4">
                        @foreach($kategoriTerbanyak as $idx => $kat)
                            @php
                                $pct = round(($kat->pelanggaran_count / $maxKategoriCount) * 100);
                                $barColor = $idx % 2 === 0 ? 'bg-[#FED000]' : 'bg-[#26652E]';
                            @endphp
                            <div class="grid grid-cols-12 items-center gap-2">
                                <span class="col-span-4 text-xs font-semibold text-[#1A1A1A] truncate">{{ $kat->nama }}</span>
                                <div class="col-span-7 h-6 rounded-lg bg-[#EFF3EF] overflow-hidden">
                                    <div class="h-full rounded-lg {{ $barColor }}" style="width: {{ max(8, $pct) }}%"></div>
                                </div>
                                <span class="col-span-1 text-right text-xs font-semibold text-[#26652E]">{{ $kat->pelanggaran_count }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-5 pt-2">
                    <a href="{{ route('master.kategori.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#26652E] hover:underline">
                        <span>Lihat Semua Kategori</span>
                        <span>&gt;</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Lower Row: Pemantauan Pembinaan (Bubbles) + Pelanggaran Berdasarkan Angkatan -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-7">
            <div class="lg:col-span-4 bg-white rounded-3xl border border-[#DCE5DD] p-6 flex flex-col justify-between shadow-xs">
                <h2 class="font-serif font-bold text-xl text-[#1A1A1A]">Pemantauan Pembinaan</h2>

                <div class="my-6 flex items-center justify-center">
                    <div class="relative w-60 h-52">
                        <div class="absolute top-0 left-2 w-36 h-36 rounded-full bg-[#FED000] text-[#1A1A1A] flex flex-col items-center justify-center text-center shadow-sm">
                            <span class="font-serif font-bold text-3xl leading-none">{{ $pembinaanTotalAll }}</span>
                            <span class="text-[11px] font-medium leading-tight mt-1">Pembinaan<br>tercatat</span>
                        </div>
                        <div class="absolute top-12 right-1 w-28 h-28 rounded-full bg-[#26652E] text-white border-4 border-white flex flex-col items-center justify-center text-center shadow-sm">
                            <span class="font-serif font-bold text-2xl leading-none">{{ $pembinaanSelesai }}</span>
                            <span class="text-[11px] leading-tight mt-0.5">Selesai</span>
                        </div>
                        <div class="absolute bottom-0 left-16 w-22 h-22 rounded-full bg-[#1D4C23] text-white border-4 border-white flex flex-col items-center justify-center text-center shadow-sm">
                            <span class="font-serif font-bold text-xl leading-none">{{ $pembinaanTindakLanjut }}</span>
                            <span class="text-[10px] leading-tight mt-0.5">Tindak<br>lanjut</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('pembinaan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#26652E] hover:underline">
                    <span>Lihat Pembinaan</span>
                    <span>&gt;</span>
                </a>
            </div>

            <div class="lg:col-span-8 bg-white rounded-3xl border border-[#DCE5DD] p-6 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <h2 class="font-serif font-bold text-xl text-[#1A1A1A]">Pelanggaran Berdasarkan Angkatan</h2>
                    <form method="GET" action="{{ route('dashboard') }}">
                        <input type="hidden" name="periode" value="{{ $periode }}">
                        <input type="hidden" name="tren_periode" value="{{ $trenPeriode }}">
                        <input type="hidden" name="kategori_periode" value="{{ $kategoriPeriode }}">
                        <select name="angkatan_periode"
                                onchange="this.form.submit()"
                                class="h-9 px-4 rounded-full bg-[#EFF3EF] text-xs font-semibold text-[#26652E] outline-none cursor-pointer">
                            <option value="7_hari" @selected($angkatanPeriode === '7_hari')>Periode: 7 Hari Terakhir</option>
                            <option value="30_hari" @selected($angkatanPeriode === '30_hari')>Periode: 30 Hari Terakhir</option>
                        </select>
                    </form>
                </div>
                <div class="h-60 w-full">
                    <canvas id="dashboardAngkatanChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Bottom Table: Aktivitas Pelanggaran Terbaru -->
        <div class="flex items-center justify-between gap-4 mb-4">
            <h2 class="font-serif font-bold text-xl text-[#1A1A1A]">Aktivitas Pelanggaran Terbaru</h2>
            <a href="{{ route('pelanggaran.index') }}"
               class="inline-flex items-center gap-2.5 h-10 pl-5 pr-2.5 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-xs font-semibold shadow-xs transition-colors">
                <span>Lihat Semua</span>
                <span class="w-6 h-6 rounded-full bg-white flex items-center justify-center font-bold">&gt;</span>
            </a>
        </div>

        <div class="bg-white rounded-3xl border border-[#DCE5DD] overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-[#DCE5DD] text-[#787373] text-xs font-semibold">
                            <th class="py-4 px-5 text-center">Tanggal</th>
                            <th class="py-4 px-5 text-center">Nama Siswa</th>
                            <th class="py-4 px-5 text-center">Kelas</th>
                            <th class="py-4 px-5 text-center">Kategori</th>
                            <th class="py-4 px-5 text-center">Poin</th>
                            <th class="py-4 px-5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @forelse($aktivitasTerbaru as $pel)
                            <tr class="hover:bg-[#F5F7F5]/60 transition-colors">
                                <td class="py-4 px-5 text-center text-[#787373]">{{ $pel->tanggal_kejadian?->locale('id')->translatedFormat('d M Y') }}</td>
                                <td class="py-4 px-5 text-center font-medium text-[#1A1A1A]">{{ $pel->siswa?->nama ?? '-' }}</td>
                                <td class="py-4 px-5 text-center text-[#787373]">{{ $pel->siswa?->kelas?->nama_kelas ?? '-' }}</td>
                                <td class="py-4 px-5 text-center">
                                    <span class="px-3 py-1 rounded-full bg-[#DCE5DD]/70 text-[#4B5563] text-xs font-medium">{{ $pel->kategori?->nama ?? '-' }}</span>
                                </td>
                                <td class="py-4 px-5 text-center"><x-ui.badge-poin :poin="$pel->poin" /></td>
                                <td class="py-4 px-5">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('pelanggaran.show', $pel) }}"
                                           title="Lihat Detail"
                                           class="w-8 h-8 rounded-full bg-[#1D4ED8] hover:bg-[#1E40AF] text-white flex items-center justify-center">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <button @click="
                                                    editAction = '{{ route('pelanggaran.update', $pel) }}';
                                                    editData = {
                                                        kategori_id: '{{ $pel->kategori_id }}',
                                                        tanggal_kejadian: '{{ $pel->tanggal_kejadian?->toDateString() }}',
                                                        deskripsi: @js($pel->deskripsi)
                                                    };
                                                    openEditPelanggaran = true;
                                                "
                                                type="button"
                                                title="Edit Pelanggaran"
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
                                <td colspan="6" class="py-8 text-center text-sm text-[#787373]">Belum ada aktivitas pelanggaran terbaru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Action Modals -->
        <x-ui.modal name="openCatatPelanggaran" title="Catat Pelanggaran Cepat">
            <form method="POST" action="{{ route('pelanggaran.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Siswa *</label>
                    <select name="siswa_id" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($siswaOptions as $sis)
                            <option value="{{ $sis->id }}">{{ $sis->nis }} — {{ $sis->nama }} ({{ $sis->kelas?->nama_kelas }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Kategori Pelanggaran *</label>
                    <select name="kategori_id" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                        @foreach($kategoriOptions as $kat)
                            <option value="{{ $kat->id }}">{{ $kat->nama }} ({{ $kat->poin }} Poin)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Tanggal Kejadian *</label>
                    <input type="date" name="tanggal_kejadian" value="{{ now()->toDateString() }}" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Deskripsi *</label>
                    <textarea name="deskripsi" rows="3" required class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button @click="openCatatPelanggaran = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Simpan</button>
                </div>
            </form>
        </x-ui.modal>

        <x-ui.modal name="openTambahSiswa" title="Tambah Data Siswa Cepat">
            <form method="POST" action="{{ route('siswa.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">NIS *</label>
                        <input type="text" name="nis" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Kelas *</label>
                        <select name="kelas_id" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                            @foreach($kelasOptions as $kls)
                                <option value="{{ $kls->id }}">{{ $kls->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Nama Lengkap *</label>
                    <input type="text" name="nama" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Jenis Kelamin *</label>
                        <select name="jenis_kelamin" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Status *</label>
                        <select name="status" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                            <option value="Aktif">Aktif</option>
                            <option value="Stop">Stop</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button @click="openTambahSiswa = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Simpan</button>
                </div>
            </form>
        </x-ui.modal>

        <x-ui.modal name="openCatatPembinaan" title="Catat Pembinaan Cepat">
            <form method="POST" action="{{ route('pembinaan.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Siswa *</label>
                    <select name="siswa_id" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($siswaOptions as $sis)
                            <option value="{{ $sis->id }}">{{ $sis->nis }} — {{ $sis->nama }} ({{ $sis->kelas?->nama_kelas }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Tanggal *</label>
                        <input type="date" name="tanggal_pembinaan" value="{{ now()->toDateString() }}" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#787373] mb-1.5">Status *</label>
                        <select name="status" required class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none">
                            <option value="Tindak Lanjut">Tindak Lanjut</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Jenis Pembinaan *</label>
                    <input type="text" name="jenis_pembinaan" required placeholder="Konseling Individual" class="w-full h-11 px-4 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#787373] mb-1.5">Catatan</label>
                    <textarea name="catatan" rows="2" class="w-full p-3.5 rounded-xl bg-[#F5F7F5] border border-[#DCE5DD] text-sm outline-none"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button @click="openCatatPembinaan = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Simpan</button>
                </div>
            </form>
        </x-ui.modal>

        <x-ui.modal name="openEditPelanggaran" title="Edit Pelanggaran">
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
                <div class="flex justify-end gap-2 pt-2">
                    <button @click="openEditPelanggaran = false" type="button" class="px-4 py-2.5 rounded-xl border border-[#DCE5DD] text-xs font-semibold text-[#787373]">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FED000] text-[#1A1A1A] text-xs font-semibold cursor-pointer">Perbarui</button>
                </div>
            </form>
        </x-ui.modal>
    </div>
</x-layouts.app>
