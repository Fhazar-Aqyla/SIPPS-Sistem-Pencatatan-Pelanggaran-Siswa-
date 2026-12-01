<header x-data="{ mobileMenuOpen: false }"
        class="sticky top-0 z-40 bg-[#EFF3EF]/95 backdrop-blur-md border-b border-[#DCE5DD]">
    <div class="max-w-[1320px] mx-auto px-6 lg:px-10">
        <div class="flex items-center justify-between h-20">
            <!-- Brand Logo (Green) -->
            <a href="{{ route('landing') }}" class="flex items-center gap-3 group shrink-0">
                <img src="{{ asset('images/landing/01-landing-page-icon-08.svg') }}"
                     alt="Logo SIPP"
                     class="w-11 h-10 object-contain transition-transform duration-200 group-hover:scale-105" />
                <span class="text-[11px] font-bold leading-[1.15] tracking-wide text-[#1A1A1A] uppercase">
                    SISTEM<br>PENCATATAN<br>PELANGGARAN
                </span>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden md:flex items-center gap-10 text-sm font-medium text-[#1A1A1A]">
                <a href="#home" class="hover:text-[#26652E] transition-colors">Home</a>
                <a href="#tentang" class="hover:text-[#26652E] transition-colors">Tentang</a>
                <a href="#fitur" class="hover:text-[#26652E] transition-colors">Fitur</a>
                <a href="#pertanyaan" class="hover:text-[#26652E] transition-colors">Pertanyaan</a>
            </nav>

            <!-- CTA Button -->
            <div class="hidden md:block shrink-0">
                <a href="{{ route('login') }}"
                   class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-sm font-semibold shadow-sm transition-all duration-150">
                    Login Sekarang
                </a>
            </div>

            <!-- Mobile Hamburger Button -->
            <div class="flex md:hidden">
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                        type="button"
                        class="p-2 rounded-lg text-[#1A1A1A] hover:text-[#26652E] hover:bg-[#DEE8E0] focus:outline-none transition-colors"
                        aria-label="Buka Menu Navigasi">
                    <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Dropdown -->
    <div x-show="mobileMenuOpen"
         x-cloak
         x-transition
         class="md:hidden bg-[#F5F7F5] border-b border-[#DCE5DD] px-6 pt-2 pb-5 space-y-2 shadow-md">
        <a @click="mobileMenuOpen = false" href="#home" class="block px-3 py-2 rounded-lg text-sm font-semibold text-[#1A1A1A] hover:bg-[#E9F0EA] hover:text-[#26652E]">Home</a>
        <a @click="mobileMenuOpen = false" href="#tentang" class="block px-3 py-2 rounded-lg text-sm font-semibold text-[#1A1A1A] hover:bg-[#E9F0EA] hover:text-[#26652E]">Tentang</a>
        <a @click="mobileMenuOpen = false" href="#fitur" class="block px-3 py-2 rounded-lg text-sm font-semibold text-[#1A1A1A] hover:bg-[#E9F0EA] hover:text-[#26652E]">Fitur</a>
        <a @click="mobileMenuOpen = false" href="#pertanyaan" class="block px-3 py-2 rounded-lg text-sm font-semibold text-[#1A1A1A] hover:bg-[#E9F0EA] hover:text-[#26652E]">Pertanyaan</a>
        <div class="pt-2 border-t border-[#DCE5DD]">
            <a href="{{ route('login') }}" class="block w-full text-center px-4 py-2.5 rounded-lg font-semibold text-[#1A1A1A] bg-[#FED000] hover:bg-[#ebbf00]">
                Login Sekarang
            </a>
        </div>
    </div>
</header>
