@extends('layouts.public')

@section('title', 'SIPPS | Sistem Pencatatan Pelanggaran Siswa | SMK PGRI Telagasari')

@section('content')
    <!-- Single Adaptive Sticky Navigation Bar -->
    @include('components.landing.navbar')

    <!-- Hero Section -->
    @include('components.landing.hero')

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
