<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SIPPS | SMK PGRI Telagasari')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <style>
        [x-cloak] { display: none !important; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F2F5F2] text-[#1A1A1A] font-sans antialiased">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        <!-- Left Illustration Panel -->
        <div class="lg:col-span-7 bg-[#DDE5DE] flex flex-col justify-between p-8 sm:p-12">
            <div>
                <a href="@yield('back_url', route('landing'))"
                   class="inline-flex items-center gap-2 text-sm font-medium text-[#26652E] underline decoration-[#26652E]/50 hover:text-[#1D4C23] transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 5L5 19m0 0h11m-11 0V8" />
                    </svg>
                    <span>@yield('back_label', 'Kembali ke Beranda')</span>
                </a>
            </div>

            <div class="my-8 flex items-center justify-center">
                <img src="@yield('illustration')"
                     alt="@yield('illustration_alt', 'Ilustrasi SIPPS')"
                     class="w-full max-w-[460px] h-auto object-contain" />
            </div>

            <div class="text-center space-y-2 pb-2">
                <p class="text-xs font-medium text-[#787373]">Powered by JD Nirwana</p>
                <p class="font-serif text-2xl sm:text-[28px] leading-snug text-[#26652E]">
                    Guiding Students Toward a<br>Brighter Future.
                </p>
            </div>
        </div>

        <!-- Right Form Panel -->
        <div class="lg:col-span-5 bg-[#F2F5F2] flex flex-col justify-between p-8 sm:p-14">
            <div class="hidden lg:block"></div>

            <div class="w-full max-w-sm mx-auto my-auto py-8">
                <div class="flex justify-center mb-6">
                    <img src="{{ asset('images/landing/01-landing-page-icon-08.svg') }}"
                         alt="Logo SIPP"
                         class="w-12 h-11 object-contain" />
                </div>

                @yield('form')
            </div>

            <div class="text-center text-xs text-[#787373] leading-relaxed pt-6">
                @yield('footer_help')
            </div>
        </div>
    </div>
</body>
</html>
