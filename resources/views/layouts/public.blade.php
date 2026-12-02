<!DOCTYPE html>
<html lang="id" class="scroll-smooth scroll-pt-20" style="scroll-padding-top: 5rem;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SIPPS | Sistem Pencatatan Pelanggaran Siswa | SMK PGRI Telagasari')</title>
    <meta name="description" content="SIPP membantu Guru BK mencatat, memantau, menganalisis, dan mendokumentasikan proses coaching siswa dalam satu sistem yang lebih terstruktur.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <style>
        [x-cloak] { display: none !important; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-[#E5ECE6] text-[#1A1A1A] font-sans antialiased selection:bg-[#26652E] selection:text-white">
    <div class="min-h-screen flex flex-col">
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>
