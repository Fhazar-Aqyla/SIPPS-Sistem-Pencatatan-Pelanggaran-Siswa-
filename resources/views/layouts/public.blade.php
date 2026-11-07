<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SIPPS — Sistem Pencatatan Pelanggaran Siswa | SMK PGRI Telagasari')</title>
    <meta name="description" content="SIPPS adalah sistem informasi terpadu pencatatan pelanggaran, bimbingan konseling, dan pembinaan karakter siswa di SMK PGRI Telagasari.">

    <!-- Fonts & Favicon -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <style>
        [x-cloak] { display: none !important; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-[#F5F7F5] text-[#1A1A1A] font-sans antialiased selection:bg-[#26652E] selection:text-white">
    <div class="min-h-screen flex flex-col justify-between">
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>

