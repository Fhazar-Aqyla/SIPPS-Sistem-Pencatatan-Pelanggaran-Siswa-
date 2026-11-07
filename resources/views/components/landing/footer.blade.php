<footer class="bg-[#1A1A1A] text-white pt-16 pb-12 border-t border-neutral-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-neutral-800">
            <!-- Brand & Institution Info (2 Cols) -->
            <div class="lg:col-span-2 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#26652E] flex items-center justify-center text-white font-bold shadow-md">
                        <svg class="w-5 h-5 text-[#FED000]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-xl font-extrabold tracking-tight text-white">SIPPS</span>
                            <span class="w-2 h-2 rounded-full bg-[#FED000]"></span>
                        </div>
                        <p class="text-xs font-semibold text-neutral-400">SMK PGRI TELAGASARI</p>
                    </div>
                </div>
                <p class="text-sm text-neutral-400 leading-relaxed max-w-sm">
                    Sistem Informasi Pencatatan Pelanggaran & Bimbingan Konseling Siswa Terpadu. Menumbuhkan kedisiplinan berkarakter dengan pendekatan restoratif.
                </p>
                <div class="text-xs text-neutral-400 space-y-1 pt-2">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#FED000]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Jl. Raya Telagasari - Kosambi No. 35, Karawang, Jawa Barat</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#FED000]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>smkpgritelagasari1@gmail.com</span>
                    </div>
                </div>
            </div>

            <!-- Col 2: Navigasi Cepat -->
            <div class="space-y-4">
                <h4 class="text-sm font-bold uppercase tracking-wider text-white">Navigasi Halaman</h4>
                <ul class="space-y-2.5 text-sm text-neutral-400">
                    <li><a href="{{ route('landing') }}" class="hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="#tentang" class="hover:text-white transition-colors">Tentang SIPPS</a></li>
                    <li><a href="#fitur" class="hover:text-white transition-colors">Fitur Unggulan</a></li>
                    <li><a href="#alur" class="hover:text-white transition-colors">Alur Sistem</a></li>
                    <li><a href="#faq" class="hover:text-white transition-colors">Pertanyaan Umum</a></li>
                </ul>
            </div>

            <!-- Col 3: Akses Sistem Guru BK -->
            <div class="space-y-4">
                <h4 class="text-sm font-bold uppercase tracking-wider text-white">Akses Petugas BK</h4>
                <ul class="space-y-2.5 text-sm text-neutral-400">
                    <li>
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-white hover:text-[#FED000] font-semibold transition-colors">
                            <span>Masuk Dashboard</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Pemulihan Sandi</a></li>
                    <li><span class="text-neutral-400 text-xs">Akun Terdaftar: Anggia Skyee (Guru BK)</span></li>
                    <li><span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#26652E] text-white">v1.0 Produksi</span></li>
                </ul>
            </div>

            <!-- Col 4: Tim Pengembang (Tim Nirwana) -->
            <div class="space-y-4">
                <h4 class="text-sm font-bold uppercase tracking-wider text-white">Tim Pengembang</h4>
                <div class="text-xs text-neutral-400 space-y-1.5 leading-relaxed">
                    <p class="text-white font-semibold">Tim Nirwana</p>
                    <p><span class="text-neutral-400">PM:</span> Fhazar Raffiful Aqyla</p>
                    <p><span class="text-neutral-400">System Analyst:</span> Fadel R.</p>
                    <p><span class="text-neutral-400">Front End:</span> Ferry Noer H.</p>
                    <p><span class="text-neutral-400">Back End:</span> Hildan Anugrah T.P.</p>
                    <p><span class="text-neutral-400">QA & UI/UX:</span> Acep U.S. & Daffa N.Z.</p>
                </div>
            </div>
        </div>

        <!-- Bottom Copyright -->
        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-neutral-400">
            <div>
                &copy; {{ date('Y') }} <strong>SIPPS</strong> — SMK PGRI Telagasari. Hak Cipta Dilindungi Undang-Undang.
            </div>
            <div class="flex items-center gap-6">
                <span>Didesain untuk Bimbingan Konseling Modern</span>
            </div>
        </div>
    </div>
</footer>

