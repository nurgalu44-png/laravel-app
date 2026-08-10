@props(['label', 'name', 'type' => 'text'])
<label class="block text-sm font-medium text-[#1b1b18]">
    {{ $label }}
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        {{ $attributes->class('mt-3 w-full rounded-[24px] border border-[#d8d1c8] bg-[#fbfaf8] px-4 py-3 text-sm text-[#1b1b18] outline-none transition duration-200 focus:border-[#1b1b18] focus:ring-2 focus:ring-[#f8b803]/30') }}
    />
</label>
