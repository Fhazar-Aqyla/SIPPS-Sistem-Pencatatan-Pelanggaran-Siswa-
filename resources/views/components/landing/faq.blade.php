<section id="pertanyaan" class="py-20 lg:py-28 bg-[#E5ECE6]" x-data="{ activeFaq: 1 }">
    <div class="max-w-[1320px] mx-auto px-6 lg:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
            <!-- Left Column: Title -->
            <div class="lg:col-span-5">
                <span class="text-xs font-medium tracking-[0.08em] text-[#787373] uppercase">
                    // PERTANYAAN
                </span>
                <h2 class="mt-3 font-serif font-normal text-3xl sm:text-4xl lg:text-[42px] leading-[1.2] text-[#1A1A1A]">
                    Temukan Jawaban yang Anda Butuhkan.
                </h2>
            </div>

            <!-- Right Column: 5 Accordion Cards -->
            <div class="lg:col-span-7 space-y-3.5">
                @php
                    $faqs = [
                        [
                            'id' => 1,
                            'question' => 'Bagaimana cara masuk ke dashboard SIPP?',
                            'answer' => 'Guru BK dapat masuk melalui tombol Login Sekarang di kanan atas halaman, lalu memasukkan Username dan Password akun petugas BK resmi yang telah terdaftar di sekolah.',
                        ],
                        [
                            'id' => 2,
                            'question' => 'Apakah data pelanggaran siswa dapat dicari kembali?',
                            'answer' => 'Ya. Seluruh data pelanggaran tersimpan terpusat dan dapat dicari secara instan berdasarkan Nama Siswa, NIS, kelas, maupun filter rentang waktu (misalnya 30 hari terakhir).',
                        ],
                        [
                            'id' => 3,
                            'question' => 'Apakah riwayat pelanggaran setiap siswa dapat dilihat?',
                            'answer' => 'Bisa. Halaman Detail Siswa menampilkan informasi lengkap dalam 4 tab terpadu: Informasi Umum, Riwayat Pelanggaran beserta akumulasi poin, Riwayat Pembinaan, dan Perkembangan Siswa.',
                        ],
                        [
                            'id' => 4,
                            'question' => 'Apakah data yang tercatat dapat digunakan untuk evaluasi?',
                            'answer' => 'Tentu. Dashboard menyediakan grafik tren 7 hari, kategori pelanggaran terbanyak, dan distribusi per angkatan (X, XI, XII), serta mendukung ekspor rekap Excel dan PDF untuk evaluasi sekolah.',
                        ],
                        [
                            'id' => 5,
                            'question' => 'Siapa yang dapat membantu jika mengalami kendala saat menggunakan SIPP?',
                            'answer' => 'Guru BK dapat menghubungi administrator sekolah atau tim pengembang Jasa Digital Nirwana / Tim Nirwana apabila membutuhkan bantuan akses akun, reset password, atau pengelolaan data master.',
                        ],
                    ];
                @endphp

                @foreach($faqs as $faq)
                    <div class="bg-white rounded-xl border border-[#DCE5DD] overflow-hidden shadow-xs transition-all duration-200">
                        <button @click="activeFaq = activeFaq === {{ $faq['id'] }} ? null : {{ $faq['id'] }}"
                                type="button"
                                class="w-full px-6 py-4.5 text-left flex items-center justify-between gap-4 focus:outline-none">
                            <span class="text-sm sm:text-base font-medium text-[#1A1A1A]">
                                {{ $faq['question'] }}
                            </span>
                            <span class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 transition-all duration-200"
                                  :class="activeFaq === {{ $faq['id'] }} ? 'bg-[#26652E] text-white' : 'bg-[#BCCFBE] text-[#4B5563] rotate-180'">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 15l7-7 7 7" />
                                </svg>
                            </span>
                        </button>
                        <div x-show="activeFaq === {{ $faq['id'] }}"
                             x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="px-6 pb-5 text-xs sm:text-sm text-[#787373] leading-relaxed">
                            {{ $faq['answer'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
