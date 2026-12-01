@props([
    'title' => 'Dashboard',
    'subtitle' => '',
])
@php
    $tanggalIndonesia = \Illuminate\Support\Carbon::now()->locale('id')->translatedFormat('l, j F Y');
@endphp

<header class="px-6 lg:px-8 pt-6 pb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div class="flex items-start gap-3">
        <button @click="sidebarOpen = true"
                type="button"
                class="lg:hidden mt-1 p-2 rounded-xl bg-white border border-[#DCE5DD] text-[#1A1A1A] hover:bg-[#E9F0EA]"
                aria-label="Buka Sidebar">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <div>
            <h1 class="font-serif font-bold text-2xl sm:text-[28px] text-[#26652E] leading-tight">
                {{ $title }}
            </h1>
            @if ($subtitle !== '')
                <p class="text-xs sm:text-sm text-[#787373] mt-0.5">{{ $subtitle }}</p>
            @endif
        </div>
    </div>

    <div class="text-xs sm:text-sm font-medium text-[#26652E] shrink-0">
        {{ $tanggalIndonesia }}
    </div>
</header>
