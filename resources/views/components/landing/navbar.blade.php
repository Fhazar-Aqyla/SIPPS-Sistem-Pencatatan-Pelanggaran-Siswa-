<header x-data="{ mobileMenuOpen: false, scrolled: false }"
        @scroll.window="scrolled = (window.pageYOffset > 20)"
        :class="scrolled ? 'bg-white/95 backdrop-blur-md shadow-sm border-b border-[#E5E7EB]' : 'bg-white/80 backdrop-blur-md border-b border-[#E5E7EB]/60'"
        class="sticky top-0 z-50 transition-all duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Brand Logo -->
            <a href="{{ route('landing') }}" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-xl bg-[#26652E] flex items-center justify-center text-white font-bold shadow-md shadow-[#26652E]/20 group-hover:scale-105 transition-transform duration-200">
                    <svg class="w-6 h-6 text-[#FED000]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="text-2xl font-extrabold tracking-tight text-[#26652E]">SIPPS</span>
                        <span class="w-2 h-2 rounded-full bg-[#FED000]"></span>
                    </div>
                    <p class="text-xs font-medium text-[#787373] tracking-wide">SMK PGRI TELAGASARI</p>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden md:flex items-center gap-8">
                <a href="#tentang" class="text-sm font-semibold text-[#1A1A1A] hover:text-[#26652E] transition-colors duration-150">Tentang Kami</a>
                <a href="#fitur" class="text-sm font-semibold text-[#1A1A1A] hover:text-[#26652E] transition-colors duration-150">Fitur Unggulan</a>
                <a href="#alur" class="text-sm font-semibold text-[#1A1A1A] hover:text-[#26652E] transition-colors duration-150">Alur Sistem</a>
                <a href="#faq" class="text-sm font-semibold text-[#1A1A1A] hover:text-[#26652E] transition-colors duration-150">FAQ</a>
            </nav>

            <!-- CTA Button -->
            <div class="hidden md:flex items-center gap-4">
                <a href="{{ route('login') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-[#26652E] hover:bg-[#1D4C23] active:bg-[#16441b] shadow-sm shadow-[#26652E]/30 transition-all duration-200 hover:-translate-y-0.5">
                    <span>Login Sekarang</span>
                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>

            <!-- Mobile Hamburger Button -->
            <div class="flex md:hidden">
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                        type="button"
                        class="p-2 rounded-xl text-[#1A1A1A] hover:text-[#26652E] hover:bg-[#E9F0EA] focus:outline-none transition-colors"
                        aria-label="Buka Menu">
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
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="md:hidden bg-white border-b border-[#E5E7EB] px-4 pt-3 pb-6 space-y-3 shadow-lg">
        <a @click="mobileMenuOpen = false" href="#tentang" class="block px-3 py-2 rounded-lg text-base font-semibold text-[#1A1A1A] hover:bg-[#E9F0EA] hover:text-[#26652E]">Tentang Kami</a>
        <a @click="mobileMenuOpen = false" href="#fitur" class="block px-3 py-2 rounded-lg text-base font-semibold text-[#1A1A1A] hover:bg-[#E9F0EA] hover:text-[#26652E]">Fitur Unggulan</a>
        <a @click="mobileMenuOpen = false" href="#alur" class="block px-3 py-2 rounded-lg text-base font-semibold text-[#1A1A1A] hover:bg-[#E9F0EA] hover:text-[#26652E]">Alur Sistem</a>
        <a @click="mobileMenuOpen = false" href="#faq" class="block px-3 py-2 rounded-lg text-base font-semibold text-[#1A1A1A] hover:bg-[#E9F0EA] hover:text-[#26652E]">FAQ</a>
        <div class="pt-3 border-t border-[#E5E7EB]">
            <a href="{{ route('login') }}" class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-xl font-bold text-white bg-[#26652E] hover:bg-[#1D4C23]">
                <span>Login Sekarang</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </a>
        </div>
    </div>
</header>

