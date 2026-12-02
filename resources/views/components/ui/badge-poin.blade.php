@props(['poin' => 5, 'plain' => false])
@php
    $val = (int) $poin;
    [$bgClass, $textClass] = match (true) {
        $val >= 20 => ['bg-[#FEE2E2]', 'text-[#DC2626]'],
        $val >= 10 => ['bg-[#FEF3C7]', 'text-[#92400E]'],
        default => ['bg-[#DCFCE7]', 'text-[#166534]'],
    };
    $badgeClasses = $plain
        ? "text-xs font-bold {$textClass}"
        : "inline-flex items-center justify-center min-w-[28px] px-2.5 py-0.5 rounded-lg text-xs font-bold {$bgClass} {$textClass}";
@endphp
<span {{ $attributes->merge(['class' => $badgeClasses]) }}>
    {{ $val }}
</span>
