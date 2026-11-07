@extends('layouts.public')

@section('title', 'SIPPS — Sistem Pencatatan Pelanggaran Siswa | SMK PGRI Telagasari')

@section('content')
    <!-- Top Navigation Bar -->
    @include('components.landing.navbar')

    <main class="flex-1">
        <!-- Hero Section -->
        @include('components.landing.hero')

        <!-- Tentang Kami (3 Pilar) -->
        @include('components.landing.about')

        <!-- Fitur Unggulan & Alur Sistem -->
        @include('components.landing.features')

        <!-- FAQ Accordion -->
        @include('components.landing.faq')
    </main>

    <!-- Footer -->
    @include('components.landing.footer')
@endsection
