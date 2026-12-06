@props(['dark' => false, 'compact' => false])

<div class="inline-flex items-center gap-2.5">
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $dark ? 'bg-white p-1.5 shadow-sm ring-1 ring-white/20' : 'bg-white/90 p-1 shadow-xs ring-1 ring-[#174D37]/12' }}">
        <img
            src="{{ asset('images/brand/agronex-icon.webp') }}"
            alt="Logo AGRONEX REGEN"
            width="40"
            height="40"
            decoding="async"
            class="h-full w-full object-contain"
        >
    </span>
    <div class="leading-tight">
        <span class="block text-base font-extrabold tracking-tight {{ $dark ? 'text-white' : 'text-[#13251D]' }}">
            AGRONEX <span class="{{ $dark ? 'text-[#9ED197]' : 'text-[#174D37]' }}">REGEN</span>
        </span>
        @unless($compact)
            <span class="block text-[10px] font-semibold tracking-wider uppercase {{ $dark ? 'text-[#BBD3C6]' : 'text-[#5A7165]' }}">
                by AGRONEX Nusantara
            </span>
        @endunless
    </div>
</div>
