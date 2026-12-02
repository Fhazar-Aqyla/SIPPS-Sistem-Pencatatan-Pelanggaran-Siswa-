@props(['status' => 'Aktif', 'plain' => false])
@php
    $normalized = strtolower(trim((string) $status));
    $label = match ($normalized) {
        'berjalan', 'belum', 'dalam proses' => 'Dalam Proses',
        'belum mulai' => 'Belum mulai',
        'perhatian' => 'Perlu Pemantauan',
        default => $status,
    };
    [$bgClass, $textClass] = match ($normalized) {
        'aktif', 'selesai', 'membaik', 'aman' => ['bg-[#DCFCE7]', 'text-[#166534]'],
        'dalam proses', 'berjalan', 'belum', 'tindak lanjut', 'perhatian', 'perlu pemantauan' => ['bg-[#FEF3C7]', 'text-[#92400E]'],
        'stop', 'berat' => ['bg-[#FEE2E2]', 'text-[#DC2626]'],
        default => ['bg-[#F3F4F6]', 'text-[#4B5563]'],
    };
    $badgeClasses = $plain
        ? "text-xs font-semibold {$textClass}"
        : "inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {$bgClass} {$textClass}";
@endphp
<span {{ $attributes->merge(['class' => $badgeClasses]) }}>
    {{ $label }}
</span>
