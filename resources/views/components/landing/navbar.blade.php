<header x-data="{
            mobileMenuOpen: false,
            scrolled: false,
            pastHero: false,
            updateNav() {
                const hero = document.getElementById('home');
                const y = window.scrollY || window.pageYOffset;
                this.scrolled = y > 24;
                if (hero) {
                    this.pastHero = hero.getBoundingClientRect().bottom <= 80;
                } else {
                    this.pastHero = y > 24;
                }
            }
        }"
        x-init="updateNav()"
        @scroll.window="updateNav()"
        @resize.window="updateNav()"
        :class="pastHero
            ? 'bg-[#EFF3EF]/95 backdrop-blur-md border-b border-[#DCE5DD] shadow-xs'
            : (scrolled
                ? 'bg-[#1D4C23]/95 backdrop-blur-md border-b border-white/15 shadow-sm'
                : 'bg-transparent border-b border-transparent')"
        class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 ease-in-out">
    <div class="max-w-[1320px] mx-auto px-6 lg:px-10">
        <div class="flex items-center justify-between h-20">
            <!-- Adaptive Brand Logo (White over Hero, Green below Hero) -->
            <a href="{{ route('landing') }}" class="flex items-center gap-3 group shrink-0">
                <span class="relative w-11 h-10 shrink-0 transition-transform duration-200 group-hover:scale-105">
                    <img src="{{ asset('images/landing/01-landing-page-icon-12.svg') }}"
                         alt="Logo SIPP"
                         :class="pastHero ? 'opacity-0' : 'opacity-100'"
                         class="absolute inset-0 w-11 h-10 object-contain transition-opacity duration-300" />
                    <img src="{{ asset('images/landing/01-landing-page-icon-08.svg') }}"
                         alt=""
                         aria-hidden="true"
                         :class="pastHero ? 'opacity-100' : 'opacity-0'"
                         class="absolute inset-0 w-11 h-10 object-contain transition-opacity duration-300" />
                </span>
                <span :class="pastHero ? 'text-[#1A1A1A]' : 'text-white'"
                      class="text-[11px] font-bold leading-[1.15] tracking-wide uppercase transition-colors duration-300">
                    SISTEM<br>PENCATATAN<br>PELANGGARAN
                </span>
            </a>

            <!-- Desktop Navigation Links -->
            <nav :class="pastHero ? 'text-[#1A1A1A]' : 'text-white/90'"
                 class="hidden md:flex items-center gap-10 text-sm font-medium transition-colors duration-300">
                <a href="#home"
                   :class="pastHero ? 'hover:text-[#26652E]' : 'hover:text-[#FED000]'"
                   class="transition-colors duration-200">Home</a>
                <a href="#tentang"
                   :class="pastHero ? 'hover:text-[#26652E]' : 'hover:text-[#FED000]'"
                   class="transition-colors duration-200">Tentang</a>
                <a href="#fitur"
                   :class="pastHero ? 'hover:text-[#26652E]' : 'hover:text-[#FED000]'"
                   class="transition-colors duration-200">Fitur</a>
                <a href="#pertanyaan"
                   :class="pastHero ? 'hover:text-[#26652E]' : 'hover:text-[#FED000]'"
                   class="transition-colors duration-200">Pertanyaan</a>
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
                        :class="pastHero ? 'text-[#1A1A1A] hover:text-[#26652E] hover:bg-[#DEE8E0]' : 'text-white hover:bg-white/10'"
                        class="p-2 rounded-lg focus:outline-none transition-colors duration-300"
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
         :class="pastHero
            ? 'bg-[#F5F7F5] border-b border-[#DCE5DD] shadow-md'
            : 'bg-[#1D4C23]/95 backdrop-blur-md border-b border-white/15 shadow-xl'"
         class="md:hidden px-6 pt-2 pb-5 space-y-2 transition-colors duration-300">
        <a @click="mobileMenuOpen = false"
           href="#home"
           :class="pastHero ? 'text-[#1A1A1A] hover:bg-[#E9F0EA] hover:text-[#26652E]' : 'text-white hover:bg-white/10'"
           class="block px-3 py-2 rounded-lg text-sm font-semibold transition-colors">Home</a>
        <a @click="mobileMenuOpen = false"
           href="#tentang"
           :class="pastHero ? 'text-[#1A1A1A] hover:bg-[#E9F0EA] hover:text-[#26652E]' : 'text-white hover:bg-white/10'"
           class="block px-3 py-2 rounded-lg text-sm font-semibold transition-colors">Tentang</a>
        <a @click="mobileMenuOpen = false"
           href="#fitur"
           :class="pastHero ? 'text-[#1A1A1A] hover:bg-[#E9F0EA] hover:text-[#26652E]' : 'text-white hover:bg-white/10'"
           class="block px-3 py-2 rounded-lg text-sm font-semibold transition-colors">Fitur</a>
        <a @click="mobileMenuOpen = false"
           href="#pertanyaan"
           :class="pastHero ? 'text-[#1A1A1A] hover:bg-[#E9F0EA] hover:text-[#26652E]' : 'text-white hover:bg-white/10'"
           class="block px-3 py-2 rounded-lg text-sm font-semibold transition-colors">Pertanyaan</a>
        <div :class="pastHero ? 'border-[#DCE5DD]' : 'border-white/15'" class="pt-2 border-t">
            <a href="{{ route('login') }}" class="block w-full text-center px-4 py-2.5 rounded-lg font-semibold text-[#1A1A1A] bg-[#FED000] hover:bg-[#ebbf00]">
                Login Sekarang
            </a>
        </div>
    </div>
</header>
