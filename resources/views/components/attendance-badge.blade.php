@props([
    'percentage' => 0,
    'size' => 'sm', // 'sm' | 'lg'
])

@php
    $pct = (float) $percentage;
    if ($pct >= 90) {
        $classes = 'bg-[#EBF2ED] text-[#1E402B] border-[#C2D6C8]';
        $textColor = 'text-[#2D5A3D]';
    } elseif ($pct >= 75) {
        $classes = 'bg-[#F3F1EC] text-[#292524] border-[#D6D2C9]';
        $textColor = 'text-[#292524]';
    } elseif ($pct >= 60) {
        $classes = 'bg-[#FEF3C7] text-[#92400E] border-[#F5D08A]';
        $textColor = 'text-[#B45309]';
    } else {
        $classes = 'bg-[#FEE2E2] text-[#991B1B] border-[#FCA5A5]';
        $textColor = 'text-[#B91C1C]';
    }
@endphp

@if($size === 'lg')
    <span {{ $attributes->merge(['class' => 'tabular-nums font-bold ' . $textColor]) }}>{{ $pct }}%</span>
@else
    <span {{ $attributes->merge(['class' => 'inline-flex items-center px-2 py-0.5 rounded-md border text-xs font-semibold tabular-nums whitespace-nowrap ' . $classes]) }}>
        {{ $pct }}%
    </span>
@endif
