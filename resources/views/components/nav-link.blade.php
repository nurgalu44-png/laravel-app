@props(['href', 'variant' => 'outlined'])
@php
    $variants = [
        'outlined' => 'border-[#19140035] hover:border-[#1915014a] border dark:border-[#3E3E3A] dark:hover:border-[#62605b]',
        'ghost' => 'border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A]',
    ];
@endphp
<a
    href="{{ $href }}"
    {{ $attributes->class(['inline-block px-5 py-1.5 text-[#1b1b18] dark:text-[#EDEDEC] rounded-sm text-sm leading-normal', $variants[$variant] ?? $variants['outlined']]) }}
>
    {{ $slot }}
</a>
