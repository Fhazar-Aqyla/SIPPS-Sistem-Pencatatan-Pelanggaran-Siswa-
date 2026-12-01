@extends('layouts.auth')

@section('title', 'Login Guru BK — SIPPS')
@section('back_url', route('landing'))
@section('back_label', 'Kembali ke Beranda')
@section('illustration', asset('images/auth/login-illustration.png'))
@section('illustration_alt', 'Ilustrasi Guru BK dan Siswa')

@section('form')
    <div class="text-center mb-8">
        <h1 class="font-serif font-bold text-3xl text-[#1A1A1A]">Selamat datang!</h1>
        <p class="mt-2 text-xs sm:text-sm text-[#787373]">Silahkan masukkan akun anda.</p>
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

    <form method="POST" action="{{ route('login.store') }}" class="space-y-6" x-data="{ showPassword: false }">
        @csrf

        <div>
            <label for="username" class="sr-only">Username</label>
            <input id="username"
                   name="username"
                   type="text"
                   value="{{ old('username') }}"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="Username"
                   class="w-full bg-transparent border-0 border-b border-[#787373]/60 focus:border-[#26652E] focus:ring-0 px-0 py-2.5 text-sm text-[#1A1A1A] placeholder-[#787373] outline-none transition-colors" />
        </div>

        <div>
            <div class="relative">
                <label for="password" class="sr-only">Password</label>
                <input id="password"
                       name="password"
                       :type="showPassword ? 'text' : 'password'"
                       required
                       autocomplete="current-password"
                       placeholder="Password"
                       class="w-full bg-transparent border-0 border-b border-[#787373]/60 focus:border-[#26652E] focus:ring-0 pl-0 pr-8 py-2.5 text-sm text-[#1A1A1A] placeholder-[#787373] outline-none transition-colors" />
                <button @click="showPassword = !showPassword"
                        type="button"
                        class="absolute right-0 top-1/2 -translate-y-1/2 p-1 text-[#787373] hover:text-[#1A1A1A] cursor-pointer"
                        aria-label="Lihat atau sembunyikan password">
                    <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </button>
            </div>

            <div class="mt-2.5 flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-xs text-[#787373] cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-[#26652E] focus:ring-[#26652E]">
                    <span>Ingat saya</span>
                </label>
                <a href="{{ route('password.request') }}" class="text-xs text-[#787373] underline hover:text-[#26652E] transition-colors">
                    Lupa password?
                </a>
            </div>
        </div>

        <button type="submit"
                class="w-full py-3 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-sm font-semibold shadow-sm transition-colors cursor-pointer">
            Login Sekarang
        </button>
    </form>
@endsection

@section('footer_help')
    Mengalami kendala saat login? Silakan<br>hubungi administrator.
@endsection
