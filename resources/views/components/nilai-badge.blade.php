@props([
    'nilai' => null,
    'variant' => 'short', // 'short' for guru table, 'parent' for wali santri
])

@php
    $meta = match (trim((string) $nilai)) {
        'Mumtaz' => [
            'label' => $variant === 'parent' ? 'Mumtaz (Sangat Lancar)' : 'Mumtaz',
            'classes' => 'bg-[#EBF2ED] text-[#1E402B] border-[#C2D6C8]',
        ],
        'Jayyid Jiddan' => [
            'label' => $variant === 'parent' ? 'Jayyid Jiddan (Baik Sekali)' : 'Jayyid Jiddan',
            'classes' => 'bg-[#EBF2ED] text-[#2D5A3D] border-[#C2D6C8]',
        ],
        'Jayyid' => [
            'label' => $variant === 'parent' ? 'Jayyid (Lancar)' : 'Jayyid',
            'classes' => 'bg-[#F3F1EC] text-[#57534E] border-[#D6D2C9]',
        ],
        'Mengulang' => [
            'label' => 'Mengulang',
            'classes' => 'bg-[#FEF3C7] text-[#92400E] border-[#F5D08A]',
        ],
        default => [
            'label' => '-',
            'classes' => '',
        ],
    };
@endphp

@if($meta['label'] === '-')
    <span class="text-xs text-[#78716C]">-</span>
@else
    <span {{ $attributes->merge(['class' => 'inline-flex items-center px-2 py-0.5 rounded-md border text-[11px] font-semibold whitespace-nowrap ' . $meta['classes']]) }}>
        {{ $meta['label'] }}
    </span>
@endif
