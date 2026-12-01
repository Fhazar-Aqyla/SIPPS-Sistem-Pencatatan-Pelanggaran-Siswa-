<section id="home" class="relative min-h-[680px] lg:min-h-[760px] flex flex-col justify-between overflow-hidden bg-[#26652E] text-white">
    <!-- Background School Photo + Deep Forest Green Overlay -->
    <img src="{{ asset('images/landing/01-landing-page-raw-03.png') }}"
         alt="SMK PGRI Telagasari"
         class="absolute inset-0 w-full h-full object-cover object-center scale-[1.01]"
         loading="eager" />
    <div class="absolute inset-0 bg-gradient-to-b from-[#1F5826]/88 via-[#26652E]/82 to-[#1D4C23]/92"></div>

    <!-- Integrated Transparent Top Navigation -->
    <header x-data="{ mobileMenuOpen: false }" class="relative z-20 w-full">
        <div class="max-w-[1320px] mx-auto px-6 lg:px-10 pt-6 pb-4 flex items-center justify-between">
            <!-- White Brand Logo -->
            <a href="{{ route('landing') }}" class="flex items-center gap-3 group shrink-0">
                <img src="{{ asset('images/landing/01-landing-page-icon-12.svg') }}"
                     alt="Logo SIPP"
                     class="w-11 h-10 object-contain transition-transform duration-200 group-hover:scale-105" />
                <span class="text-[11px] font-bold leading-[1.15] tracking-wide text-white uppercase">
                    SISTEM<br>PENCATATAN<br>PELANGGARAN
                </span>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden md:flex items-center gap-10 text-sm font-medium text-white/90">
                <a href="#home" class="hover:text-[#FED000] transition-colors">Home</a>
                <a href="#tentang" class="hover:text-[#FED000] transition-colors">Tentang</a>
                <a href="#fitur" class="hover:text-[#FED000] transition-colors">Fitur</a>
                <a href="#pertanyaan" class="hover:text-[#FED000] transition-colors">Pertanyaan</a>
            </nav>

            <!-- Desktop CTA Button -->
            <div class="hidden md:block shrink-0">
                <a href="{{ route('login') }}"
                   class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-sm font-semibold shadow-sm transition-all duration-150">
                    Login Sekarang
                </a>
            </div>

            <!-- Mobile Hamburger -->
            <button @click="mobileMenuOpen = !mobileMenuOpen"
                    type="button"
                    class="md:hidden p-2 rounded-lg text-white hover:bg-white/10 focus:outline-none"
                    aria-label="Buka Menu">
                <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Mobile Menu Panel -->
        <div x-show="mobileMenuOpen"
             x-cloak
             x-transition
             class="md:hidden mx-6 mb-4 rounded-xl bg-[#1D4C23]/95 backdrop-blur-md border border-white/15 p-4 space-y-2 shadow-xl">
            <a @click="mobileMenuOpen = false" href="#home" class="block px-3 py-2 rounded-lg text-sm font-medium text-white hover:bg-white/10">Home</a>
            <a @click="mobileMenuOpen = false" href="#tentang" class="block px-3 py-2 rounded-lg text-sm font-medium text-white hover:bg-white/10">Tentang</a>
            <a @click="mobileMenuOpen = false" href="#fitur" class="block px-3 py-2 rounded-lg text-sm font-medium text-white hover:bg-white/10">Fitur</a>
            <a @click="mobileMenuOpen = false" href="#pertanyaan" class="block px-3 py-2 rounded-lg text-sm font-medium text-white hover:bg-white/10">Pertanyaan</a>
            <div class="pt-2 border-t border-white/15">
                <a href="{{ route('login') }}" class="block w-full text-center px-4 py-2.5 rounded-lg bg-[#FED000] text-[#1A1A1A] text-sm font-semibold">
                    Login Sekarang
                </a>
            </div>
        </div>
    </header>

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
