@extends('layouts.auth')

@section('title', 'Buat Password Baru — SIPPS')
@section('back_url', route('password.request'))
@section('back_label', 'Kembali ke Verifikasi Email')
@section('illustration', asset('images/auth/reset-password-illustration.png'))
@section('illustration_alt', 'Ilustrasi Buat Password Baru')

@section('form')
    <div class="text-center mb-8">
        <h1 class="font-serif font-bold text-3xl text-[#1A1A1A]">Buat Password Baru</h1>
        <p class="mt-2 text-xs sm:text-sm text-[#787373]">Silahkan buat password baru<br>untuk melanjutkan.</p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-xl bg-[#DCFCE7] border border-[#166534]/20 px-4 py-3 text-xs font-medium text-[#166534]">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-xl bg-[#FEE2E2] border border-[#DC2626]/20 px-4 py-3 text-xs font-medium text-[#DC2626]">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="space-y-6" x-data="{ showPass: false, showConfirm: false }">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">

        <div class="relative">
            <label for="password" class="sr-only">Masukkan password baru</label>
            <input id="password"
                   name="password"
                   :type="showPass ? 'text' : 'password'"
                   required
                   autofocus
                   autocomplete="new-password"
                   placeholder="Masukkan password baru"
                   class="w-full bg-transparent border-0 border-b border-[#787373]/60 focus:border-[#26652E] focus:ring-0 pl-0 pr-8 py-2.5 text-sm text-[#1A1A1A] placeholder-[#787373] outline-none transition-colors" />
            <button @click="showPass = !showPass"
                    type="button"
                    class="absolute right-0 top-1/2 -translate-y-1/2 p-1 text-[#787373] hover:text-[#1A1A1A] cursor-pointer"
                    aria-label="Lihat atau sembunyikan password baru">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </button>
        </div>

        <div class="relative">
            <label for="password_confirmation" class="sr-only">Konfirmasi password baru</label>
            <input id="password_confirmation"
                   name="password_confirmation"
                   :type="showConfirm ? 'text' : 'password'"
                   required
                   autocomplete="new-password"
                   placeholder="Konfirmasi password baru"
                   class="w-full bg-transparent border-0 border-b border-[#787373]/60 focus:border-[#26652E] focus:ring-0 pl-0 pr-8 py-2.5 text-sm text-[#1A1A1A] placeholder-[#787373] outline-none transition-colors" />
            <button @click="showConfirm = !showConfirm"
                    type="button"
                    class="absolute right-0 top-1/2 -translate-y-1/2 p-1 text-[#787373] hover:text-[#1A1A1A] cursor-pointer"
                    aria-label="Lihat atau sembunyikan konfirmasi password">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </button>
        </div>

        <button type="submit"
                class="w-full py-3 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-sm font-semibold shadow-sm transition-colors cursor-pointer">
            Ubah Password
        </button>
    </form>
@endsection

@section('footer_help')
    Mengalami kendala saat ubah password? Silakan<br>hubungi administrator.
@endsection
