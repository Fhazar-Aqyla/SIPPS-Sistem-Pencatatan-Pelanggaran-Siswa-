<section id="home" class="relative min-h-[680px] lg:min-h-[760px] flex flex-col justify-between overflow-hidden bg-[#26652E] text-white">
    <!-- Background School Photo + Deep Forest Green Overlay -->
    <img src="{{ asset('images/landing/01-landing-page-raw-03.png') }}"
         alt="SMK PGRI Telagasari"
         class="absolute inset-0 w-full h-full object-cover object-center scale-[1.01]"
         loading="eager" />
    <div class="absolute inset-0 bg-gradient-to-b from-[#1F5826]/88 via-[#26652E]/82 to-[#1D4C23]/92"></div>

    <!-- Top Spacer for Fixed Single Navbar -->
    <div class="relative z-10 h-20 shrink-0" aria-hidden="true"></div>

    <!-- Center Hero Content -->
    <div class="relative z-10 max-w-4xl mx-auto px-6 py-12 lg:py-16 text-center flex flex-col items-center">
        <!-- Pill Badge -->
        <div class="inline-flex items-center gap-2.5 pl-1.5 pr-4 py-1.5 rounded-full bg-white/15 backdrop-blur-sm border border-white/25 text-white">
            <img src="{{ asset('images/landing/01-landing-page-icon-05.svg') }}"
                 alt="SIPP Icon"
                 class="w-7 h-7 rounded-full shrink-0" />
            <span class="text-[11px] sm:text-xs font-semibold tracking-[0.07em] uppercase">
                THE NEXT GENERATION OF STUDENT GUIDANCE
            </span>
        </div>

        <!-- Main Heading H1 -->
        <h1 class="mt-6 font-serif font-normal text-4xl sm:text-5xl lg:text-[56px] leading-[1.16] tracking-tight text-white">
            Pencatatan Terstruktur,<br>
            Coaching Lebih Terarah.
        </h1>

        <!-- Subtitle -->
        <p class="mt-5 text-sm sm:text-base text-white/85 max-w-xl leading-relaxed">
            SIPP membantu Guru BK mencatat, memantau, menganalisis, dan mendokumentasikan proses coaching siswa dalam satu sistem yang lebih terstruktur.
        </p>

        <!-- Primary CTA -->
        <div class="mt-7">
            <a href="{{ route('login') }}"
               class="inline-flex items-center gap-2.5 px-6 py-3 rounded-lg bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-sm font-semibold shadow-md transition-all duration-150 hover:-translate-y-0.5">
                <span>Mulai Sekarang</span>
                <img src="{{ asset('images/landing/01-landing-page-icon-06.svg') }}" alt="" class="w-3 h-3 rotate-45" />
            </a>
        </div>
    </div>

    <!-- Bottom Hero Bar -->
    <div class="relative z-10 w-full">
        <div class="max-w-[1320px] mx-auto px-6 lg:px-10 pb-7 pt-4 flex items-end justify-between gap-4">
            <!-- Powered By -->
            <div>
                <div class="text-[11px] font-medium text-white/80 mb-1.5">Powered By:</div>
                <div class="flex items-center gap-2.5">
                    <img src="{{ asset('images/landing/01-landing-page-icon-11.svg') }}"
                         alt="Jasa Digital Nirwana"
                         class="w-5 h-5 object-contain" />
                    <span class="text-sm font-semibold tracking-tight text-white">Jasa Digital Nirwana</span>
                </div>
            </div>

            <!-- Scroll Down -->
            <a href="#tentang"
               class="inline-flex items-center gap-2 text-xs sm:text-sm font-medium text-white/90 hover:text-[#FED000] transition-colors pb-0.5">
                <span>Scroll Down</span>
                <img src="{{ asset('images/landing/01-landing-page-icon-03.svg') }}" alt="" class="w-3 h-3.5 rotate-180" />
            </a>
        </div>
    </div>
</section>
