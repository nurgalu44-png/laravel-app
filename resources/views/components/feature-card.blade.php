@props(['title'])
<div class="rounded-[28px] bg-white/90 p-6 shadow-[0_24px_80px_-40px_rgba(27,27,24,0.28)] border border-[#e8e3dd]">
    <p class="text-sm font-semibold">{{ $title }}</p>
    <p class="mt-2 text-sm text-[#706f6c]">{{ $slot }}</p>
</div>
