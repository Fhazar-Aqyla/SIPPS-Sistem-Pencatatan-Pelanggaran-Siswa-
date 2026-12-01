@extends('layouts.public')

@section('title', 'SIPPS — Sistem Pencatatan Pelanggaran Siswa | SMK PGRI Telagasari')

@section('content')
    <!-- Hero Section with Integrated Top Navbar -->
    @include('components.landing.hero')

    <!-- Secondary Sticky Navigation Bar -->
    @include('components.landing.navbar')

    <main class="flex-1">
        <!-- // TENTANG KAMI -->
        @include('components.landing.about')

        <!-- // FITUR KAMI -->
        @include('components.landing.features')

        <!-- // PERTANYAAN -->
        @include('components.landing.faq')
    </main>

    <!-- Footer -->
    @include('components.landing.footer')
@endsection
