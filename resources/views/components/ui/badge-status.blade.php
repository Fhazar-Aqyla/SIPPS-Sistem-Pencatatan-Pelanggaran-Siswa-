@props(['status' => 'Aktif'])
@php
    $normalized = strtolower(trim((string) $status));
    $label = match ($normalized) {
        'berjalan', 'belum', 'dalam proses' => 'Dalam Proses',
        'belum mulai' => 'Belum mulai',
        'perhatian' => 'Perlu Pemantauan',
        default => $status,
    };
    $classes = match ($normalized) {
        'aktif', 'selesai', 'membaik', 'aman' => 'bg-[#DCFCE7] text-[#166534]',
        'dalam proses', 'berjalan', 'belum', 'tindak lanjut', 'perhatian', 'perlu pemantauan' => 'bg-[#FEF3C7] text-[#92400E]',
        'stop', 'berat' => 'bg-[#FEE2E2] text-[#DC2626]',
        default => 'bg-[#F3F4F6] text-[#4B5563]',
    };
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {$classes}"]) }}>
    {{ $label }}
</span>
