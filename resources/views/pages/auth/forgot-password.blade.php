@extends('layouts.auth')

@section('title', 'Verifikasi Email — SIPPS')
@section('back_url', route('login'))
@section('back_label', 'Kembali ke Login')
@section('illustration', asset('images/auth/forgot-password-illustration.png'))
@section('illustration_alt', 'Ilustrasi Verifikasi Email')

@section('form')
    <div class="text-center mb-8">
        <h1 class="font-serif font-bold text-3xl text-[#1A1A1A]">Verifikasi Email</h1>
        <p class="mt-2 text-xs sm:text-sm text-[#787373]">Masukkan email untuk ubah<br>password</p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-xl bg-[#DCFCE7] border border-[#166534]/20 px-4 py-3 text-xs font-medium text-[#166534] space-y-2">
            <div>{{ session('status') }}</div>
            @if (session('dev_reset_url'))
                <a href="{{ session('dev_reset_url') }}" class="inline-block underline font-bold text-[#26652E]">
                    Buka Tautan Reset Password &rarr;
                </a>
            @endif
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-xl bg-[#FEE2E2] border border-[#DC2626]/20 px-4 py-3 text-xs font-medium text-[#DC2626]">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <div>
            <label for="email" class="sr-only">Email</label>
            <input id="email"
                   name="email"
                   type="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="email"
                   placeholder="Email"
                   class="w-full bg-transparent border-0 border-b border-[#787373]/60 focus:border-[#26652E] focus:ring-0 px-0 py-2.5 text-sm text-[#1A1A1A] placeholder-[#787373] outline-none transition-colors" />
        </div>

        <button type="submit"
                class="w-full py-3 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-sm font-semibold shadow-sm transition-colors cursor-pointer">
            Verifikasi Email
        </button>
    </form>
@endsection

@section('footer_help')
    Mengalami kendala saat verifikasi? Silakan<br>hubungi administrator.
@endsection
