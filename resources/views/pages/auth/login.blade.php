@extends('layouts.public')

@section('title', 'Login Guru BK — SIPPS')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl border border-[#E5E7EB] p-8 shadow-xl text-center space-y-4">
        <div class="w-12 h-12 rounded-xl bg-[#26652E] text-white flex items-center justify-center mx-auto font-bold">
            SIPPS
        </div>
        <h2 class="text-2xl font-bold text-[#1A1A1A]">Login Guru BK</h2>
        <p class="text-sm text-[#787373]">Modul autentikasi lengkap akan dibangun pada fase berikutnya.</p>
        <div class="pt-4">
            <a href="{{ route('landing') }}" class="text-sm font-semibold text-[#26652E] hover:underline">
                &larr; Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection

