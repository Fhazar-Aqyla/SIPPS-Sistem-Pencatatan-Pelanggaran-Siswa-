@props(['poin' => 5])
@php
    $val = (int) $poin;
    $classes = match (true) {
        $val >= 20 => 'bg-[#FEE2E2] text-[#DC2626]',
        $val >= 10 => 'bg-[#FEF3C7] text-[#92400E]',
        default => 'bg-[#DCFCE7] text-[#166534]',
    };
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center justify-center min-w-[28px] px-2.5 py-0.5 rounded-lg text-xs font-bold {$classes}"]) }}>
    {{ $val }}
</span>
