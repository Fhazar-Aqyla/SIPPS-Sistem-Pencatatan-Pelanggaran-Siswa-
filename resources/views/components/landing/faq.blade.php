<section id="faq" class="py-20 lg:py-28 bg-white border-t border-[#E5E7EB]" x-data="{ activeFaq: 1 }">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto mb-16 space-y-4">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#E9F0EA] text-xs font-bold text-[#26652E] uppercase tracking-wider">
                Pertanyaan Umum
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#1A1A1A] tracking-tight">
                Frequently Asked Questions (FAQ)
            </h2>
            <p class="text-base text-[#787373]">
                Pertanyaan seputar penggunaan platform SIPPS dan alur bimbingan konseling di SMK PGRI Telagasari.
            </p>
        </div>

        <!-- FAQ Accordion List -->
        <div class="space-y-4">
            <!-- FAQ 1 -->
            <div class="border border-[#E5E7EB] rounded-2xl overflow-hidden transition-colors duration-200"
                 :class="activeFaq === 1 ? 'border-[#26652E]/40 bg-[#F5F7F5]/50 shadow-sm' : 'hover:border-gray-300'">
                <button @click="activeFaq = activeFaq === 1 ? null : 1"
                        type="button"
                        class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 focus:outline-none">
                    <span class="text-base sm:text-lg font-bold text-[#1A1A1A]">
                        Bagaimana cara Guru BK masuk ke dashboard SIPPS?
                    </span>
                    <span class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 transition-transform duration-200"
                          :class="activeFaq === 1 ? 'bg-[#26652E] text-white rotate-180' : 'bg-[#E9F0EA] text-[#26652E]'">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </button>
                <div x-show="activeFaq === 1"
                     x-cloak
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="px-6 pb-6 text-sm sm:text-base text-[#787373] leading-relaxed border-t border-[#E5E7EB]/60 pt-4">
                    Guru BK dapat masuk melalui tombol <strong>Login Sekarang</strong> di sudut kanan atas halaman beranda, lalu mengisikan <em>Username</em> dan <em>Password</em> akun petugas BK resmi yang telah didaftarkan pihak sekolah.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="border border-[#E5E7EB] rounded-2xl overflow-hidden transition-colors duration-200"
                 :class="activeFaq === 2 ? 'border-[#26652E]/40 bg-[#F5F7F5]/50 shadow-sm' : 'hover:border-gray-300'">
                <button @click="activeFaq = activeFaq === 2 ? null : 2"
                        type="button"
                        class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 focus:outline-none">
                    <span class="text-base sm:text-lg font-bold text-[#1A1A1A]">
                        Apakah data pelanggaran yang sudah dicatat bisa dicari kembali?
                    </span>
                    <span class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 transition-transform duration-200"
                          :class="activeFaq === 2 ? 'bg-[#26652E] text-white rotate-180' : 'bg-[#E9F0EA] text-[#26652E]'">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </button>
                <div x-show="activeFaq === 2"
                     x-cloak
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="px-6 pb-6 text-sm sm:text-base text-[#787373] leading-relaxed border-t border-[#E5E7EB]/60 pt-4">
                    Sangat bisa. SIPPS menyediakan filter pencarian instan berdasarkan Nama Siswa dan Nomor Induk Siswa (NIS), serta filter rentang waktu (misalnya 30 hari terakhir) untuk kemudahan penelusuran rekam jejak kedisiplinan secara real-time.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="border border-[#E5E7EB] rounded-2xl overflow-hidden transition-colors duration-200"
                 :class="activeFaq === 3 ? 'border-[#26652E]/40 bg-[#F5F7F5]/50 shadow-sm' : 'hover:border-gray-300'">
                <button @click="activeFaq = activeFaq === 3 ? null : 3"
                        type="button"
                        class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 focus:outline-none">
                    <span class="text-base sm:text-lg font-bold text-[#1A1A1A]">
                        Apakah riwayat lengkap tiap siswa dapat dilihat secara terpadu?
                    </span>
                    <span class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 transition-transform duration-200"
                          :class="activeFaq === 3 ? 'bg-[#26652E] text-white rotate-180' : 'bg-[#E9F0EA] text-[#26652E]'">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </button>
                <div x-show="activeFaq === 3"
                     x-cloak
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="px-6 pb-6 text-sm sm:text-base text-[#787373] leading-relaxed border-t border-[#E5E7EB]/60 pt-4">
                    Ya. Di halaman Detail Siswa (`/siswa/{id}`), Guru BK dapat melihat 4 tab menyeluruh: (1) Informasi Identitas, (2) Riwayat Pelanggaran & Akumulasi Poin, (3) Riwayat Pembinaan Konseling, dan (4) Tren Evaluasi Perkembangan Karakter Siswa.
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="border border-[#E5E7EB] rounded-2xl overflow-hidden transition-colors duration-200"
                 :class="activeFaq === 4 ? 'border-[#26652E]/40 bg-[#F5F7F5]/50 shadow-sm' : 'hover:border-gray-300'">
                <button @click="activeFaq = activeFaq === 4 ? null : 4"
                        type="button"
                        class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 focus:outline-none">
                    <span class="text-base sm:text-lg font-bold text-[#1A1A1A]">
                        Apakah data di SIPPS dapat digunakan untuk evaluasi tata tertib sekolah?
                    </span>
                    <span class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 transition-transform duration-200"
                          :class="activeFaq === 4 ? 'bg-[#26652E] text-white rotate-180' : 'bg-[#E9F0EA] text-[#26652E]'">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </button>
                <div x-show="activeFaq === 4"
                     x-cloak
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="px-6 pb-6 text-sm sm:text-base text-[#787373] leading-relaxed border-t border-[#E5E7EB]/60 pt-4">
                    Pasti. Dashboard menyajikan analitik visual berbasis data riil berupa grafik garis tren 7 hari, grafik horizontal kategori pelanggaran tertinggi, serta diagram batang per angkatan (X/XI/XII) sebagai rujukan Kepala Sekolah dan tim kesiswaan dalam mengevaluasi tata tertib.
                </div>
            </div>

            <!-- FAQ 5 -->
            <div class="border border-[#E5E7EB] rounded-2xl overflow-hidden transition-colors duration-200"
                 :class="activeFaq === 5 ? 'border-[#26652E]/40 bg-[#F5F7F5]/50 shadow-sm' : 'hover:border-gray-300'">
                <button @click="activeFaq = activeFaq === 5 ? null : 5"
                        type="button"
                        class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 focus:outline-none">
                    <span class="text-base sm:text-lg font-bold text-[#1A1A1A]">
                        Siapa yang membantu jika Guru BK mengalami kendala teknis?
                    </span>
                    <span class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 transition-transform duration-200"
                          :class="activeFaq === 5 ? 'bg-[#26652E] text-white rotate-180' : 'bg-[#E9F0EA] text-[#26652E]'">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </button>
                <div x-show="activeFaq === 5"
                     x-cloak
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="px-6 pb-6 text-sm sm:text-base text-[#787373] leading-relaxed border-t border-[#E5E7EB]/60 pt-4">
                    Pengguna dapat menghubungi tim pengembang sistem (<strong>Tim Nirwana</strong>) atau unit IT internal SMK PGRI Telagasari untuk bantuan reset kata sandi, panduan impor Excel, maupun penyesuaian master data sekolah.
                </div>
            </div>
        </div>
    </div>
</section>

