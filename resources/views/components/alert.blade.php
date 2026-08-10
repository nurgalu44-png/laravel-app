@props(['variant' => 'info'])
@php
    $variants = [
        'info' => 'border-[#f1d4ba] bg-[#fff6ed] text-[#7a4c1b]',
        'error' => 'border-[#f5c2c7] bg-[#fff1f2] text-[#991b1b]',
    ];
@endphp
<div {{ $attributes->class(['mb-5 rounded-3xl border px-4 py-4 text-sm', $variants[$variant] ?? $variants['info']]) }}>
    {{ $slot }}
</div>
