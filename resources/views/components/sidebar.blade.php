@php
    $isManajemenSiswa = request()->routeIs('siswa.*') || request()->routeIs('pelanggaran.*');
    $isBimbingan = request()->routeIs('pembinaan.*') || request()->routeIs('tindak-lanjut.*') || request()->routeIs('perkembangan.*');
    $isMaster = request()->routeIs('master.*');
    $isProfile = request()->routeIs('profile.*');
    $user = auth()->user();
    $avatarPath = $user?->avatarUrl() ?? asset('images/app/avatar-anggia.png');
    $isDefaultAvatar = $user ? $user->usesDefaultAvatar() : true;
@endphp

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
       class="fixed inset-y-0 left-0 z-50 w-[260px] bg-[#F5F7F5] border-r border-[#DCE5DD] flex flex-col justify-between transition-transform duration-200 ease-in-out">
    <div>
        <!-- Brand Header -->
        <div class="px-5 py-5 border-b border-[#DCE5DD] flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/landing/01-landing-page-icon-08.svg') }}"
                     alt="Logo SIPP"
                     class="w-11 h-10 object-contain shrink-0" />
                <span class="text-[11px] font-bold leading-[1.15] tracking-wide text-[#1A1A1A] uppercase">
                    SISTEM<br>PENCATATAN<br>PELANGGARAN
                </span>
            </a>
            <button @click="sidebarOpen = false" type="button" class="lg:hidden p-1.5 rounded-lg text-[#787373] hover:bg-[#E9F0EA]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Navigation Menu -->
        <nav class="p-4 space-y-2 text-[13px]"
             x-data="{
                openSiswa: {{ $isManajemenSiswa ? 'true' : 'false' }},
                openBimbingan: {{ $isBimbingan ? 'true' : 'false' }},
                openMaster: {{ $isMaster ? 'true' : 'false' }},
             }">
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-[#26652E] text-white shadow-xs' : 'text-[#787373] hover:bg-[#E9F0EA] hover:text-[#1A1A1A]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Dashboard</span>
            </a>

            <!-- Manajemen Siswa -->
            <div>
                <button @click="openSiswa = !openSiswa"
                        type="button"
                        class="w-full flex items-center justify-between px-4 py-3 rounded-xl font-medium transition-colors cursor-pointer {{ $isManajemenSiswa ? 'bg-[#26652E] text-white shadow-xs' : 'text-[#787373] hover:bg-[#E9F0EA] hover:text-[#1A1A1A]' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Manajemen Siswa</span>
                    </span>
                    <svg class="w-4 h-4 transition-transform duration-150" :class="openSiswa ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openSiswa" x-cloak class="mt-2 ml-3 pl-3 border-l border-[#A8BCA9] space-y-1">
                    <a href="{{ Route::has('siswa.index') ? route('siswa.index') : '#' }}"
                       class="block px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('siswa.*') ? 'bg-[#BCCFBE]/80 text-[#26652E] font-semibold' : 'text-[#787373] hover:bg-[#E9F0EA] hover:text-[#1A1A1A]' }}">
                        Data Siswa
                    </a>
                    <a href="{{ Route::has('pelanggaran.index') ? route('pelanggaran.index') : '#' }}"
                       class="block px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('pelanggaran.*') ? 'bg-[#BCCFBE]/80 text-[#26652E] font-semibold' : 'text-[#787373] hover:bg-[#E9F0EA] hover:text-[#1A1A1A]' }}">
                        Data Pelanggaran
                    </a>
                </div>
            </div>

            <!-- Bimbingan & Konseling -->
            <div>
                <button @click="openBimbingan = !openBimbingan"
                        type="button"
                        class="w-full flex items-center justify-between px-4 py-3 rounded-xl font-medium transition-colors cursor-pointer {{ $isBimbingan ? 'bg-[#26652E] text-white shadow-xs' : 'text-[#787373] hover:bg-[#E9F0EA] hover:text-[#1A1A1A]' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        <span>Bimbingan &amp; Konseling</span>
                    </span>
                    <svg class="w-4 h-4 transition-transform duration-150" :class="openBimbingan ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openBimbingan" x-cloak class="mt-2 ml-3 pl-3 border-l border-[#A8BCA9] space-y-1">
                    <a href="{{ Route::has('pembinaan.index') ? route('pembinaan.index') : '#' }}"
                       class="block px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('pembinaan.*') ? 'bg-[#BCCFBE]/80 text-[#26652E] font-semibold' : 'text-[#787373] hover:bg-[#E9F0EA] hover:text-[#1A1A1A]' }}">
                        Pembinaan Siswa
                    </a>
                    <a href="{{ Route::has('tindak-lanjut.index') ? route('tindak-lanjut.index') : '#' }}"
                       class="block px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('tindak-lanjut.*') ? 'bg-[#BCCFBE]/80 text-[#26652E] font-semibold' : 'text-[#787373] hover:bg-[#E9F0EA] hover:text-[#1A1A1A]' }}">
                        Tindak Lanjut
                    </a>
                    <a href="{{ Route::has('perkembangan.index') ? route('perkembangan.index') : '#' }}"
                       class="block px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('perkembangan.*') ? 'bg-[#BCCFBE]/80 text-[#26652E] font-semibold' : 'text-[#787373] hover:bg-[#E9F0EA] hover:text-[#1A1A1A]' }}">
                        Perkembangan Siswa
                    </a>
                </div>
            </div>

            <!-- Master Data -->
            <div>
                <button @click="openMaster = !openMaster"
                        type="button"
                        class="w-full flex items-center justify-between px-4 py-3 rounded-xl font-medium transition-colors cursor-pointer {{ $isMaster ? 'bg-[#26652E] text-white shadow-xs' : 'text-[#787373] hover:bg-[#E9F0EA] hover:text-[#1A1A1A]' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
                        </svg>
                        <span>Master Data</span>
                    </span>
                    <svg class="w-4 h-4 transition-transform duration-150" :class="openMaster ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openMaster" x-cloak class="mt-2 ml-3 pl-3 border-l border-[#A8BCA9] space-y-1">
                    <a href="{{ Route::has('master.kategori.index') ? route('master.kategori.index') : '#' }}"
                       class="block px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('master.kategori.*') ? 'bg-[#BCCFBE]/80 text-[#26652E] font-semibold' : 'text-[#787373] hover:bg-[#E9F0EA] hover:text-[#1A1A1A]' }}">
                        Poin &amp; Pelanggaran
                    </a>
                    <a href="{{ Route::has('master.kelas.index') ? route('master.kelas.index') : '#' }}"
                       class="block px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('master.kelas.*') ? 'bg-[#BCCFBE]/80 text-[#26652E] font-semibold' : 'text-[#787373] hover:bg-[#E9F0EA] hover:text-[#1A1A1A]' }}">
                        Data Kelas
                    </a>
                </div>
            </div>
        </nav>
    </div>

    <!-- Bottom Guru BK Profile Link -->
    <a href="{{ route('profile.edit') }}"
       class="border-t border-[#DCE5DD] px-5 py-4 flex items-center justify-between gap-3 transition-colors {{ $isProfile ? 'bg-[#C7D4C2]' : 'hover:bg-[#E9F0EA]' }}">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-10 h-10 rounded-full overflow-hidden border border-[#DCE5DD] shrink-0 bg-[#E5E7EB]">
                <img src="{{ $avatarPath }}"
                     alt="{{ $user?->name ?? 'Guru BK SMK PGRI Telagasari' }}"
                     class="w-full h-full object-cover {{ $isDefaultAvatar ? 'object-top scale-[2.1] translate-y-2.5' : 'object-center' }}" />
            </div>
            <div class="min-w-0">
                <div class="font-serif font-semibold text-sm text-[#1A1A1A] truncate">
                    {{ $user?->name ?? 'Guru BK SMK PGRI Telagasari' }}
                </div>
                <div class="text-[11px] text-[#787373]">
                    {{ $user?->isAdmin() ? 'Administrator' : 'Guru BK' }}
                </div>
            </div>
        </div>
        <svg class="w-4 h-4 text-[#1A1A1A] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
        </svg>
    </a>
</aside>
