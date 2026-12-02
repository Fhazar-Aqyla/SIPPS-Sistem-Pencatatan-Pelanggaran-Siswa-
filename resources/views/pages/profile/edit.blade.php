<x-layouts.app title="Profile Guru" subtitle="Kelola nama, email dan password jika di perlukan">
    @php
        $avatarPath = $user->avatarUrl();
        $isDefaultAvatar = $user->usesDefaultAvatar();
    @endphp

    <!-- Cloud Banner + Overlapping Avatar -->
    <div class="relative mb-8">
        <div class="h-40 sm:h-48 w-full rounded-3xl overflow-hidden border border-[#DCE5DD]">
            <img src="{{ asset('images/app/banner-clouds.png') }}"
                 alt="Banner Profile"
                 class="w-full h-full object-cover object-center" />
        </div>

        <div class="px-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4 -mt-14 relative z-10">
            <div class="flex flex-col gap-3">
                <div class="relative w-28 h-28" x-data>
                    <div class="w-28 h-28 rounded-full overflow-hidden border-4 border-[#E5ECE6] shadow-md bg-[#E5E7EB]">
                        <img src="{{ $avatarPath }}"
                             alt="{{ $user->name }}"
                             class="w-full h-full object-cover {{ $isDefaultAvatar ? 'object-top scale-[2.1] translate-y-6' : 'object-center' }}" />
                    </div>

                    <form x-ref="quickFotoForm"
                          method="POST"
                          action="{{ route('profile.update') }}"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="name" value="{{ $user->name }}">
                        <input type="hidden" name="email" value="{{ $user->email }}">
                        <input x-ref="quickFotoInput"
                               type="file"
                               name="foto"
                               accept="image/png,image/jpeg,image/webp"
                               class="hidden"
                               @change="if ($event.target.files.length) { $refs.quickFotoForm.submit(); }" />
                    </form>

                    <button type="button"
                            @click="$refs.quickFotoInput.click()"
                            title="Ganti Foto Profil"
                            aria-label="Ganti Foto Profil"
                            class="absolute bottom-0 right-0 w-9 h-9 rounded-full bg-[#FED000] hover:bg-[#ebbf00] border-2 border-white text-[#1A1A1A] flex items-center justify-center shadow-sm transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </button>
                </div>
                <div>
                    <h2 class="font-serif font-bold text-2xl text-[#1A1A1A]">{{ $user->name }}</h2>
                    <p class="text-xs text-[#787373]">{{ $user->isAdmin() ? 'Administrator' : 'Guru BK' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 1: Informasi Profile -->
    <div class="bg-white rounded-3xl border border-[#DCE5DD] p-6 sm:p-8 mb-6 shadow-xs">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-8 h-8 rounded-lg bg-[#E9F0EA] text-[#1A1A1A] flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
            </div>
            <h3 class="font-serif font-bold text-lg text-[#1A1A1A]">Informasi Profile</h3>
        </div>

        <form method="POST"
              action="{{ route('profile.update') }}"
              enctype="multipart/form-data"
              class="space-y-5"
              x-data="{ previewUrl: null, fileName: '' }">
            @csrf
            @method('PATCH')

            <div>
                <label for="foto" class="block text-xs font-medium text-[#787373] mb-2">Foto Profil</label>
                <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-xl bg-[#EEF2EE] border border-[#DCE5DD]">
                    <div class="w-16 h-16 rounded-full overflow-hidden border-2 border-white shadow-xs bg-[#E5E7EB] shrink-0">
                        <template x-if="previewUrl">
                            <img :src="previewUrl" alt="Preview Foto Profil" class="w-full h-full object-cover object-center" />
                        </template>
                        <template x-if="!previewUrl">
                            <img src="{{ $avatarPath }}"
                                 alt="{{ $user->name }}"
                                 class="w-full h-full object-cover {{ $isDefaultAvatar ? 'object-top scale-[2.1] translate-y-3.5' : 'object-center' }}" />
                        </template>
                    </div>
                    <div class="flex-1 min-w-0">
                        <input id="foto"
                               name="foto"
                               type="file"
                               accept="image/png,image/jpeg,image/webp"
                               @change="
                                   const file = $event.target.files[0];
                                   if (file) {
                                       fileName = file.name;
                                       previewUrl = URL.createObjectURL(file);
                                   } else {
                                       fileName = '';
                                       previewUrl = null;
                                   }
                               "
                               class="block w-full text-xs text-[#1A1A1A] file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-white file:text-[#26652E] hover:file:bg-[#F5F7F5] file:cursor-pointer cursor-pointer" />
                        <p class="mt-1.5 text-[11px] text-[#787373]">
                            Format JPG, JPEG, PNG, atau WEBP (maks. 2MB).
                        </p>
                    </div>
                </div>
            </div>

            <div>
                <label for="name" class="block text-xs font-medium text-[#787373] mb-2">Nama Guru</label>
                <input id="name"
                       name="name"
                       type="text"
                       value="{{ old('name', $user->name) }}"
                       required
                       class="w-full h-11 px-4 rounded-xl bg-[#EEF2EE] border border-[#DCE5DD] text-sm text-[#1A1A1A] focus:bg-white focus:border-[#26652E] focus:ring-2 focus:ring-[#26652E]/15 outline-none transition" />
            </div>

            <div>
                <label for="email" class="block text-xs font-medium text-[#787373] mb-2">Email Guru</label>
                <input id="email"
                       name="email"
                       type="email"
                       value="{{ old('email', $user->email) }}"
                       required
                       class="w-full h-11 px-4 rounded-xl bg-[#EEF2EE] border border-[#DCE5DD] text-sm text-[#1A1A1A] focus:bg-white focus:border-[#26652E] focus:ring-2 focus:ring-[#26652E]/15 outline-none transition" />
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="px-6 py-2.5 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-sm font-semibold shadow-xs transition-colors cursor-pointer">
                    Simpan perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Card 2: Update Password -->
    <div class="bg-white rounded-3xl border border-[#DCE5DD] p-6 sm:p-8 shadow-xs" x-data="{ s1: false, s2: false, s3: false }">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-8 h-8 rounded-lg bg-[#E9F0EA] text-[#1A1A1A] flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="font-serif font-bold text-lg text-[#1A1A1A]">Update Password</h3>
        </div>

        <form method="POST" action="{{ route('profile.password') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-xs font-medium text-[#787373] mb-2">Password Saat Ini *</label>
                <div class="relative">
                    <input id="current_password"
                           name="current_password"
                           :type="s1 ? 'text' : 'password'"
                           required
                           placeholder="Masukkan password saat ini"
                           class="w-full h-11 pl-4 pr-10 rounded-xl bg-[#EEF2EE] border border-[#DCE5DD] text-sm text-[#1A1A1A] placeholder-[#9CA3AF] focus:bg-white focus:border-[#26652E] focus:ring-2 focus:ring-[#26652E]/15 outline-none transition" />
                    <button @click="s1 = !s1" type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-[#787373]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-[#787373] mb-2">Password Baru *</label>
                <div class="relative">
                    <input id="password"
                           name="password"
                           :type="s2 ? 'text' : 'password'"
                           required
                           placeholder="Masukkan password baru"
                           class="w-full h-11 pl-4 pr-10 rounded-xl bg-[#EEF2EE] border border-[#DCE5DD] text-sm text-[#1A1A1A] placeholder-[#9CA3AF] focus:bg-white focus:border-[#26652E] focus:ring-2 focus:ring-[#26652E]/15 outline-none transition" />
                    <button @click="s2 = !s2" type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-[#787373]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-medium text-[#787373] mb-2">Konfirmasi Password Baru *</label>
                <div class="relative">
                    <input id="password_confirmation"
                           name="password_confirmation"
                           :type="s3 ? 'text' : 'password'"
                           required
                           placeholder="Konfirmasi password baru"
                           class="w-full h-11 pl-4 pr-10 rounded-xl bg-[#EEF2EE] border border-[#DCE5DD] text-sm text-[#1A1A1A] placeholder-[#9CA3AF] focus:bg-white focus:border-[#26652E] focus:ring-2 focus:ring-[#26652E]/15 outline-none transition" />
                    <button @click="s3 = !s3" type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-[#787373]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit"
                        class="px-6 py-2.5 rounded-full bg-[#FED000] hover:bg-[#ebbf00] text-[#1A1A1A] text-sm font-semibold shadow-xs transition-colors cursor-pointer">
                    Simpan perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Log Out Button (Bottom) -->
    <div class="mt-6 flex justify-end">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-full bg-[#DC2626] hover:bg-[#B91C1C] text-white text-sm font-semibold shadow-sm transition-colors cursor-pointer">
                <span>Log Out</span>
                <span class="w-5 h-5 rounded-full bg-white text-[#DC2626] flex items-center justify-center">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </span>
            </button>
        </form>
    </div>
</x-layouts.app>
