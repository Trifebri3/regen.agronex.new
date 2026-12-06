@props([
    'number' => 7,
    'size' => 'md',
])

@php
    $num = (int) $number;
    $meta = match ($num) {
        7 => [
            'bg' => '#FCC30B',
            'label' => 'ENERGI BERSIH & TERJANGKAU',
            'en' => 'AFFORDABLE AND CLEAN ENERGY',
        ],
        8 => [
            'bg' => '#A21942',
            'label' => 'PEKERJAAN LAYAK & EKONOMI',
            'en' => 'DECENT WORK AND ECONOMIC GROWTH',
        ],
        12 => [
            'bg' => '#BF8B2E',
            'label' => 'KONSUMSI & PRODUKSI',
            'en' => 'RESPONSIBLE CONSUMPTION AND PRODUCTION',
        ],
        13 => [
            'bg' => '#3F7E44',
            'label' => 'PENANGANAN IKLIM',
            'en' => 'CLIMATE ACTION',
        ],
        default => [
            'bg' => '#174D37',
            'label' => 'SUSTAINABLE GOAL',
            'en' => 'SUSTAINABLE DEVELOPMENT GOAL',
        ],
    };

    $boxClasses = match ($size) {
        'sm' => 'h-12 w-12 rounded-xl',
        'lg' => 'h-20 w-20 rounded-2xl',
        default => 'h-16 w-16 rounded-2xl',
    };
@endphp

<div
    class="relative shrink-0 overflow-hidden shadow-sm select-none {{ $boxClasses }}"
    style="background-color: {{ $meta['bg'] }};"
    title="SDG {{ $num }} — {{ $meta['en'] }}"
    aria-label="Logo SDG {{ $num }}: {{ $meta['en'] }}"
>
    <svg viewBox="0 0 100 100" class="h-full w-full" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-hidden="true">
        {{-- Top Official Number + Goal Title --}}
        <text x="9" y="25" fill="#FFFFFF" font-family="system-ui, -apple-system, sans-serif" font-weight="900" font-size="{{ $num >= 10 ? '20' : '22' }}">{{ $num }}</text>
        @if($num === 7)
            <text x="27" y="15" fill="#FFFFFF" font-family="system-ui, -apple-system, sans-serif" font-weight="800" font-size="6.4">AFFORDABLE AND</text>
            <text x="27" y="23" fill="#FFFFFF" font-family="system-ui, -apple-system, sans-serif" font-weight="800" font-size="6.4">CLEAN ENERGY</text>
            {{-- Official SDG 7 Sun + Power Icon --}}
            <g stroke="#FFFFFF" stroke-width="3.2" stroke-linecap="round">
                <line x1="50" y1="36" x2="50" y2="43"/>
                <line x1="50" y1="83" x2="50" y2="90"/>
                <line x1="23" y1="63" x2="30" y2="63"/>
                <line x1="70" y1="63" x2="77" y2="63"/>
                <line x1="31" y1="44" x2="36" y2="49"/>
                <line x1="64" y1="77" x2="69" y2="82"/>
                <line x1="69" y1="44" x2="64" y2="49"/>
                <line x1="36" y1="77" x2="31" y2="82"/>
            </g>
            <circle cx="50" cy="63" r="15.5" fill="#FFFFFF"/>
            <path d="M44.5 57.5A8 8 0 1 0 55.5 57.5" stroke="#FCC30B" stroke-width="3.2" stroke-linecap="round"/>
            <line x1="50" y1="53.5" x2="50" y2="62.5" stroke="#FCC30B" stroke-width="3.2" stroke-linecap="round"/>
        @elseif($num === 8)
            <text x="27" y="14" fill="#FFFFFF" font-family="system-ui, -apple-system, sans-serif" font-weight="800" font-size="6">DECENT WORK AND</text>
            <text x="27" y="21.5" fill="#FFFFFF" font-family="system-ui, -apple-system, sans-serif" font-weight="800" font-size="6">ECONOMIC GROWTH</text>
            {{-- Official SDG 8 Growth Arrow & Stepped Bars --}}
            <rect x="23" y="69" width="10" height="19" rx="1.2" fill="#FFFFFF"/>
            <rect x="38" y="61" width="10" height="27" rx="1.2" fill="#FFFFFF"/>
            <rect x="53" y="54" width="10" height="34" rx="1.2" fill="#FFFFFF"/>
            <rect x="68" y="45" width="10" height="43" rx="1.2" fill="#FFFFFF"/>
            <path d="M22 57L42 46L52 50L75 34" stroke="#FFFFFF" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M66.5 34H75.5V43" stroke="#FFFFFF" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/>
        @elseif($num === 12)
            <text x="35" y="13.5" fill="#FFFFFF" font-family="system-ui, -apple-system, sans-serif" font-weight="800" font-size="5.5">RESPONSIBLE</text>
            <text x="35" y="20" fill="#FFFFFF" font-family="system-ui, -apple-system, sans-serif" font-weight="800" font-size="5.5">CONSUMPTION</text>
            <text x="35" y="26.5" fill="#FFFFFF" font-family="system-ui, -apple-system, sans-serif" font-weight="800" font-size="5.5">AND PRODUCTION</text>
            {{-- Official SDG 12 Infinity Loop with Arrow --}}
            <path d="M35 49C24 49 18 55.5 18 63.5C18 71.5 24 78 35 78C44 78 49.5 70 55 63.5C60.5 57 65 49 74 49C82 49 87 55.5 87 63.5C87 71.5 82 78 73 78C65 78 60 73 56 68" stroke="#FFFFFF" stroke-width="6.2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M62 64L53.5 64.5L56.5 73" fill="#FFFFFF"/>
        @elseif($num === 13)
            <text x="35" y="16" fill="#FFFFFF" font-family="system-ui, -apple-system, sans-serif" font-weight="800" font-size="6.8">CLIMATE</text>
            <text x="35" y="24" fill="#FFFFFF" font-family="system-ui, -apple-system, sans-serif" font-weight="800" font-size="6.8">ACTION</text>
            {{-- Official SDG 13 Eye Framing Earth Globe --}}
            <path d="M12 63C22 46 37 39 50 39C63 39 78 46 88 63C78 80 63 87 50 87C37 87 22 80 12 63Z" stroke="#FFFFFF" stroke-width="4.2" stroke-linejoin="round"/>
            <circle cx="50" cy="63" r="16.5" fill="#FFFFFF"/>
            <path d="M41 53C45 55 47 59 44 63C41 66 43 72 47 75M54 48C58 51 61 54 60 58C59 61 55 62 56 66C57 69 61 70 63 68" stroke="#3F7E44" stroke-width="3.2" stroke-linecap="round"/>
        @endif
    </svg>
</div>
