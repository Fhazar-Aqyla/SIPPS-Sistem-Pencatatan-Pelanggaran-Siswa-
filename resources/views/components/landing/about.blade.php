<section id="tentang" class="py-20 lg:py-28 bg-[#E5ECE6]">
    <div class="max-w-[1320px] mx-auto px-6 lg:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-stretch">
            <!-- Left Column: Eyebrow + Statement -->
            <div class="lg:col-span-6 flex flex-col justify-between py-2">
                <div>
                    <span class="text-xs font-medium tracking-[0.08em] text-[#787373] uppercase">
                        // TENTANG KAMI
                    </span>
                </div>

                <h2 class="mt-16 lg:mt-0 font-serif font-normal text-3xl sm:text-4xl lg:text-[40px] leading-[1.24] text-[#1A1A1A] max-w-xl">
                    SIPP dirancang untuk membantu Guru BK mengelola data pelanggaran dan proses coaching siswa secara terintegrasi.
                </h2>
            </div>

            <!-- Right Column: Single Stacked 3-Image Card -->
            <div class="lg:col-span-6">
                <div class="rounded-2xl overflow-hidden shadow-xl border border-black/5 flex flex-col">
                    <!-- 1. Terstruktur -->
                    <div class="relative h-[196px] p-7 flex flex-col justify-between overflow-hidden">
                        <img src="{{ asset('images/landing/01-landing-page-raw-01.png') }}"
                             alt="1. Terstruktur"
                             class="absolute inset-0 w-full h-full object-cover object-center" />
                        <div class="absolute inset-0 bg-gradient-to-b from-black/55 via-black/45 to-black/75"></div>

                        <h3 class="relative z-10 font-serif font-normal text-2xl sm:text-[26px] text-white">
                            1. Terstruktur
                        </h3>
                        <p class="relative z-10 text-xs sm:text-[13px] text-white/90 leading-relaxed max-w-md">
                            Seluruh data pelanggaran siswa tersimpan secara terorganisir sehingga riwayat dapat dicari dan dikelola dengan lebih mudah.
                        </p>
                    </div>

                    <!-- 2. Keputusan -->
                    <div class="relative h-[196px] p-7 flex flex-col justify-between overflow-hidden border-t border-white/15">
                        <img src="{{ asset('images/landing/01-landing-page-raw-06.png') }}"
                             alt="2. Keputusan"
                             class="absolute inset-0 w-full h-full object-cover object-center" />
                        <div class="absolute inset-0 bg-gradient-to-b from-black/55 via-black/45 to-black/75"></div>

                        <h3 class="relative z-10 font-serif font-normal text-2xl sm:text-[26px] text-white">
                            2. Keputusan
                        </h3>
                        <p class="relative z-10 text-xs sm:text-[13px] text-white/90 leading-relaxed max-w-md">
                            Data yang terkumpul dapat diolah menjadi laporan dan insight untuk membantu Guru BK memahami pola pelanggaran serta menentukan tindak lanjut.
                        </p>
                    </div>

                    <!-- 3. Coaching -->
                    <div class="relative h-[196px] p-7 flex flex-col justify-between overflow-hidden border-t border-white/15">
                        <img src="{{ asset('images/landing/01-landing-page-raw-04.png') }}"
                             alt="3. Coaching"
                             class="absolute inset-0 w-full h-full object-cover object-center" />
                        <div class="absolute inset-0 bg-gradient-to-b from-black/55 via-black/45 to-black/75"></div>

                        <h3 class="relative z-10 font-serif font-normal text-2xl sm:text-[26px] text-white">
                            3. Coaching
                        </h3>
                        <p class="relative z-10 text-xs sm:text-[13px] text-white/90 leading-relaxed max-w-md">
                            Proses coaching dan perkembangan siswa terdokumentasi sehingga Guru BK dapat memantau perjalanan pembinaan secara berkelanjutan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
