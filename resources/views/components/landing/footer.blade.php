<footer class="bg-[#26652E] text-white pt-16 pb-8" x-data="{ legalModal: null }">
    <div class="max-w-[1320px] mx-auto px-6 lg:px-10">
        <!-- Top Footer Row -->
        <div class="flex flex-col md:flex-row justify-between gap-10 pb-14">
            <!-- Brand Block -->
            <div class="flex items-center gap-5">
                <img src="{{ asset('images/landing/01-landing-page-icon-07.svg') }}"
                     alt="Logo SIPP"
                     class="w-20 sm:w-28 h-auto shrink-0" />
                <div class="text-xl sm:text-2xl font-extrabold leading-[1.15] tracking-tight uppercase">
                    SISTEM<br>PENCATATAN<br>PELANGGARAN
                </div>
            </div>

            <!-- Navigation & Help Columns -->
            <div class="flex gap-16 sm:gap-24">
                <div>
                    <h4 class="text-xs font-medium tracking-[0.08em] text-white/75 uppercase mb-4">NAVIGATION</h4>
                    <ul class="space-y-2.5 text-sm font-medium text-white">
                        <li><a href="#home" class="hover:text-[#FED000] transition-colors">Home</a></li>
                        <li><a href="#tentang" class="hover:text-[#FED000] transition-colors">Tentang</a></li>
                        <li><a href="#fitur" class="hover:text-[#FED000] transition-colors">Fitur</a></li>
                        <li><a href="#pertanyaan" class="hover:text-[#FED000] transition-colors">Pertanyaan</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-medium tracking-[0.08em] text-white/75 uppercase mb-4">HELP</h4>
                    <ul class="space-y-2.5 text-sm font-medium text-white">
                        <li><a href="{{ route('login') }}" class="hover:text-[#FED000] transition-colors">Login</a></li>
                        <li><button @click="legalModal = 'terms'" type="button" class="hover:text-[#FED000] transition-colors cursor-pointer">Terms</button></li>
                        <li><button @click="legalModal = 'privacy'" type="button" class="hover:text-[#FED000] transition-colors cursor-pointer">Privacy</button></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Divider + Copyright -->
        <div class="border-t border-white/25 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-white/85">
            <div>&copy; 2026 SIPP Alright Reserved</div>
            <div>Powered By : Jasa Digital Nirwana</div>
        </div>
    </div>

    <!-- Terms & Privacy Modal -->
    <div x-show="legalModal !== null"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs"
         @keydown.escape.window="legalModal = null">
        <div @click.outside="legalModal = null" class="w-full max-w-lg rounded-2xl bg-white text-[#1A1A1A] p-6 sm:p-8 shadow-2xl">
            <div class="flex items-center justify-between pb-3 border-b border-[#E5E7EB]">
                <h3 class="font-serif text-xl font-bold text-[#26652E]" x-text="legalModal === 'terms' ? 'Ketentuan Penggunaan SIPP' : 'Kebijakan Privasi Data Siswa'"></h3>
                <button @click="legalModal = null" type="button" class="p-1.5 rounded-lg text-[#787373] hover:bg-[#F5F7F5]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="mt-4 text-sm text-[#787373] leading-relaxed space-y-3">
                <template x-if="legalModal === 'terms'">
                    <p>SIPPS adalah sistem internal Bimbingan Konseling SMK PGRI Telagasari. Seluruh pengguna terdaftar wajib menjaga kerahasiaan kredensial akun dan menggunakan data pelanggaran serta pembinaan semata-mata untuk kepentingan edukatif dan pembinaan karakter siswa.</p>
                </template>
                <template x-if="legalModal === 'privacy'">
                    <p>Data identitas siswa, catatan pelanggaran, sesi konseling, dan evaluasi perkembangan dilindungi dengan autentikasi terenkripsi dan tidak dipublikasikan ke halaman umum. Setiap pencatatan dan perubahan riwayat tercatat dengan identitas Guru BK penanggung jawab.</p>
                </template>
            </div>
            <div class="mt-6 flex justify-end">
                <button @click="legalModal = null" type="button" class="px-5 py-2 rounded-lg bg-[#26652E] text-white text-sm font-semibold hover:bg-[#1D4C23]">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</footer>
