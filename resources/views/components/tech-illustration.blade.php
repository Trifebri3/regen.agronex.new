@props([
    'type' => 'soilsense',
    'class' => 'w-full h-36',
])

<div {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-2xl border border-[#174D37]/10 bg-gradient-to-br from-[#F4F8F3] via-[#EDF3EC]/70 to-[#F9FBF8]']) }}>
    @if($type === 'soilsense')
        {{-- SoilSense: Soil Cross-Section + Multi-Probe + Roots + Telemetry Wave --}}
        <svg viewBox="0 0 360 150" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Modul SoilSense pemantauan tanah">
            {{-- Sky / Ambient grid --}}
            <circle cx="305" cy="30" r="34" fill="#6F9D69" fill-opacity="0.1"/>
            {{-- Soil layers --}}
            <path d="M0 92 Q90 84 180 90 T360 88 V150 H0 Z" fill="#E9E0CE"/>
            <path d="M0 112 Q110 105 220 114 T360 110 V150 H0 Z" fill="#D4C2A3"/>
            <path d="M0 132 Q130 128 240 134 T360 130 V150 H0 Z" fill="#BFA682"/>
            {{-- Healthy plant & roots --}}
            <path d="M108 90 V50" stroke="#174D37" stroke-width="2.6" stroke-linecap="round"/>
            <path d="M108 66 C92 64 82 52 84 40 C98 40 108 50 108 66 Z" fill="#6F9D69"/>
            <path d="M108 56 C124 54 134 42 132 30 C118 30 108 40 108 56 Z" fill="#174D37"/>
            <path d="M108 90 C100 104 90 112 82 126 M108 90 C112 106 118 116 126 128 M108 92 C106 110 102 122 100 136" stroke="#7A591C" stroke-width="1.8" stroke-linecap="round"/>
            {{-- SoilSense IoT Node & Multi-Probe --}}
            <rect x="192" y="34" width="44" height="32" rx="7" fill="#174D37"/>
            <rect x="199" y="41" width="30" height="12" rx="3" fill="#EDF3EC"/>
            <path d="M203 48 L208 45 L213 49 L219 43 L225 46" stroke="#174D37" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="204" cy="59" r="2.2" fill="#8EF5B1"/>
            <circle cx="212" cy="59" r="2.2" fill="#C5A36A"/>
            {{-- Probe shaft + 3 metallic tines --}}
            <rect x="210" y="66" width="8" height="26" fill="#0F3526"/>
            <line x1="205" y1="92" x2="205" y2="132" stroke="#174D37" stroke-width="2.5" stroke-linecap="round"/>
            <line x1="214" y1="92" x2="214" y2="136" stroke="#174D37" stroke-width="2.5" stroke-linecap="round"/>
            <line x1="223" y1="92" x2="223" y2="132" stroke="#174D37" stroke-width="2.5" stroke-linecap="round"/>
            {{-- Sensing radius rings underground --}}
            <circle cx="214" cy="116" r="18" stroke="#174D37" stroke-opacity="0.3" stroke-dasharray="4 4"/>
            <circle cx="214" cy="116" r="30" stroke="#6F9D69" stroke-opacity="0.28" stroke-dasharray="3 4"/>
            {{-- Wireless signal arcs --}}
            <path d="M244 36 C252 42 252 54 244 60" stroke="#6F9D69" stroke-width="2" stroke-linecap="round"/>
            <path d="M251 29 C263 39 263 57 251 67" stroke="#6F9D69" stroke-opacity="0.55" stroke-width="2" stroke-linecap="round"/>
            {{-- Telemetry Pill --}}
            <rect x="268" y="30" width="76" height="40" rx="10" fill="#FFFFFF" stroke="#174D37" stroke-opacity="0.18"/>
            <text x="278" y="46" fill="#5A7165" font-family="monospace" font-size="8.5" font-weight="700">pH 6,40</text>
            <text x="278" y="60" fill="#174D37" font-family="monospace" font-size="8.5" font-weight="800">EC 455 µS</text>
        </svg>

    @elseif($type === 'water')
        {{-- WaterSense: Reservoir + Submerged Probe + Flow Valve + Telemetry --}}
        <svg viewBox="0 0 360 150" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Modul WaterSense pemantauan air">
            {{-- Tank --}}
            <rect x="44" y="34" width="118" height="92" rx="14" fill="#FFFFFF" stroke="#14585A" stroke-width="2.2"/>
            <path d="M46 74 Q75 66 103 74 T160 72 V124 C160 125 159 125 158 125 H48 C47 125 46 125 46 124 Z" fill="#BCE3E2"/>
            <path d="M46 92 Q80 86 112 93 T160 90 V125 H46 Z" fill="#8CD3D5" fill-opacity="0.65"/>
            {{-- WaterSense Probe inside tank --}}
            <rect x="92" y="20" width="24" height="18" rx="5" fill="#14585A"/>
            <line x1="104" y1="38" x2="104" y2="106" stroke="#14585A" stroke-width="2.6"/>
            <rect x="98" y="96" width="12" height="16" rx="4" fill="#0F3526"/>
            <circle cx="104" cy="104" r="14" stroke="#14585A" stroke-opacity="0.35" stroke-dasharray="3 3"/>
            {{-- Animated Flow Pipe + Solenoid Valve --}}
            <path d="M162 100 H268" stroke="#14585A" stroke-width="8" stroke-linecap="round"/>
            <path d="M166 100 H264" stroke="#9BF7BA" stroke-width="2.2" class="animate-flow"/>
            {{-- Valve unit --}}
            <rect x="202" y="74" width="26" height="22" rx="5" fill="#174D37"/>
            <rect x="210" y="96" width="10" height="8" fill="#0F3526"/>
            <circle cx="215" cy="85" r="4" fill="#C5A36A"/>
            {{-- Droplets out --}}
            <path d="M278 100 C278 100 286 112 286 117 A8 8 0 1 1 270 117 C270 112 278 100 278 100 Z" fill="#14585A"/>
            <path d="M298 106 C298 106 304 115 304 119 A6 6 0 1 1 292 119 C292 115 298 106 298 106 Z" fill="#6F9D69"/>
            {{-- Telemetry Pill --}}
            <rect x="226" y="24" width="106" height="40" rx="10" fill="#FFFFFF" stroke="#14585A" stroke-opacity="0.25"/>
            <text x="236" y="40" fill="#5A7165" font-family="monospace" font-size="8.5" font-weight="700">pH 6,1 · TDS 980</text>
            <text x="236" y="54" fill="#14585A" font-family="monospace" font-size="8.5" font-weight="800">HEMAT AIR 14%</text>
        </svg>

    @elseif($type === 'enviro')
        {{-- EnviroSense: Weather Station Mast + Sun + Anemometer + Radiation Shield --}}
        <svg viewBox="0 0 360 150" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Modul EnviroSense mikroklimat">
            {{-- Sun & Cloud --}}
            <circle cx="78" cy="44" r="16" fill="#E8D5B0"/>
            <g stroke="#C5A36A" stroke-width="2" stroke-linecap="round">
                <line x1="78" y1="20" x2="78" y2="24"/><line x1="78" y1="64" x2="78" y2="68"/>
                <line x1="54" y1="44" x2="58" y2="44"/><line x1="98" y1="44" x2="102" y2="44"/>
                <line x1="61" y1="27" x2="64" y2="30"/><line x1="92" y1="58" x2="95" y2="61"/>
            </g>
            <path d="M56 76 H112 A12 12 0 0 0 112 52 A16 16 0 0 0 82 48 A11 11 0 0 0 56 76 Z" fill="#FFFFFF" stroke="#174D37" stroke-opacity="0.2" stroke-width="1.5"/>
            {{-- Rain drops --}}
            <line x1="72" y1="84" x2="69" y2="92" stroke="#6F9D69" stroke-width="2" stroke-linecap="round"/>
            <line x1="86" y1="84" x2="83" y2="92" stroke="#6F9D69" stroke-width="2" stroke-linecap="round"/>
            <line x1="100" y1="84" x2="97" y2="92" stroke="#6F9D69" stroke-width="2" stroke-linecap="round"/>
            {{-- Ground hill --}}
            <path d="M0 124 Q180 108 360 124 V150 H0 Z" fill="#DCE9D9"/>
            {{-- Weather Station Mast --}}
            <line x1="184" y1="30" x2="184" y2="128" stroke="#174D37" stroke-width="4" stroke-linecap="round"/>
            <line x1="150" y1="46" x2="218" y2="46" stroke="#174D37" stroke-width="3" stroke-linecap="round"/>
            {{-- Anemometer cups --}}
            <circle cx="150" cy="40" r="6" fill="#6F9D69"/>
            <circle cx="218" cy="40" r="6" fill="#174D37"/>
            <line x1="150" y1="46" x2="150" y2="40" stroke="#174D37" stroke-width="2"/>
            <line x1="218" y1="46" x2="218" y2="40" stroke="#174D37" stroke-width="2"/>
            {{-- Radiation Shield (Stevenson Louvers) --}}
            <rect x="171" y="62" width="26" height="28" rx="5" fill="#FFFFFF" stroke="#174D37" stroke-width="2"/>
            <line x1="174" y1="69" x2="194" y2="69" stroke="#6F9D69" stroke-width="1.8"/>
            <line x1="174" y1="76" x2="194" y2="76" stroke="#6F9D69" stroke-width="1.8"/>
            <line x1="174" y1="83" x2="194" y2="83" stroke="#6F9D69" stroke-width="1.8"/>
            {{-- Telemetry Pill --}}
            <rect x="240" y="34" width="96" height="52" rx="11" fill="#FFFFFF" stroke="#174D37" stroke-opacity="0.18"/>
            <text x="250" y="50" fill="#5A7165" font-family="monospace" font-size="8.5" font-weight="700">26,4 °C · RH 72%</text>
            <text x="250" y="64" fill="#174D37" font-family="monospace" font-size="8.5" font-weight="800">VPD 0,96 kPa</text>
            <text x="250" y="77" fill="#6F9D69" font-family="monospace" font-size="8" font-weight="700">MIKROKLIMAT IDEAL</text>
        </svg>

    @elseif($type === 'energy')
        {{-- EnergySense: Solar PV Panel + Sun Rays + LiFePO4 Battery + Off-Grid Flow --}}
        <svg viewBox="0 0 360 150" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Modul EnergySense panel surya">
            {{-- Sun --}}
            <circle cx="64" cy="36" r="18" fill="#FCC30B" fill-opacity="0.85"/>
            <circle cx="64" cy="36" r="28" fill="#FCC30B" fill-opacity="0.18"/>
            <path d="M88 46 L118 58 M82 58 L108 76" stroke="#C5A36A" stroke-width="2" stroke-dasharray="4 4" class="animate-flow"/>
            {{-- Ground --}}
            <path d="M0 124 Q180 112 360 124 V150 H0 Z" fill="#E9E2CE"/>
            {{-- Tilted Solar Panel --}}
            <polygon points="104,54 186,40 198,86 116,100" fill="#174D37" stroke="#0F3526" stroke-width="2.2"/>
            <line x1="132" y1="49" x2="144" y2="95" stroke="#9ED197" stroke-opacity="0.45" stroke-width="1.3"/>
            <line x1="160" y1="44" x2="172" y2="90" stroke="#9ED197" stroke-opacity="0.45" stroke-width="1.3"/>
            <line x1="110" y1="77" x2="192" y2="63" stroke="#9ED197" stroke-opacity="0.45" stroke-width="1.3"/>
            <line x1="154" y1="94" x2="154" y2="124" stroke="#0F3526" stroke-width="4" stroke-linecap="round"/>
            {{-- Power flow line to Battery --}}
            <path d="M196 76 H244" stroke="#C5A36A" stroke-width="2.8" class="animate-flow"/>
            {{-- LiFePO4 Battery Box --}}
            <rect x="246" y="48" width="76" height="58" rx="10" fill="#FFFFFF" stroke="#9E7428" stroke-width="2.2"/>
            <rect x="266" y="42" width="36" height="6" rx="2" fill="#9E7428"/>
            <rect x="256" y="58" width="56" height="16" rx="4" fill="#EDF3EC"/>
            <rect x="258" y="60" width="46" height="12" rx="3" fill="#25D366"/>
            <text x="256" y="88" fill="#13251D" font-family="monospace" font-size="8.5" font-weight="800">LiFePO4 94%</text>
            <text x="256" y="99" fill="#9E7428" font-family="monospace" font-size="7.5" font-weight="700">OFF-GRID · SDG 7</text>
        </svg>

    @elseif($type === 'drip-irrigation')
        {{-- 01. Smart Drip Irrigation --}}
        <svg viewBox="0 0 360 120" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Smart Drip Irrigation">
            <rect x="18" y="24" width="48" height="58" rx="8" fill="#FFFFFF" stroke="#14585A" stroke-width="2"/>
            <rect x="20" y="46" width="44" height="34" rx="6" fill="#BCE3E2"/>
            <text x="25" y="66" fill="#14585A" font-family="monospace" font-size="8" font-weight="800">TANDON</text>
            {{-- Drip mainline --}}
            <path d="M66 70 H332" stroke="#174D37" stroke-width="5" stroke-linecap="round"/>
            <path d="M70 70 H328" stroke="#8EF5B1" stroke-width="1.8" class="animate-flow"/>
            {{-- Valve --}}
            <rect x="92" y="56" width="22" height="14" rx="3" fill="#C5A36A"/>
            {{-- 3 Plant Root Zones with Emitters --}}
            @foreach([154, 224, 294] as $x)
                <path d="M{{ $x }} 73 V86" stroke="#14585A" stroke-width="2" stroke-dasharray="2 3"/>
                <circle cx="{{ $x }}" cy="90" r="3" fill="#14585A"/>
                <path d="M{{ $x }} 98 V78" stroke="#174D37" stroke-width="2"/>
                <path d="M{{ $x }} 82 C{{ $x - 12 }} 80 {{ $x - 16 }} 70 {{ $x - 12 }} 62 C{{ $x - 2 }} 64 {{ $x }} 74 {{ $x }} 82 Z" fill="#6F9D69"/>
                <path d="M{{ $x }} 82 C{{ $x + 12 }} 80 {{ $x + 16 }} 70 {{ $x + 12 }} 62 C{{ $x + 2 }} 64 {{ $x }} 74 {{ $x }} 82 Z" fill="#174D37"/>
            @endforeach
            <rect x="0" y="98" width="360" height="22" fill="#E4D6BE"/>
            {{-- Soil probe --}}
            <rect x="184" y="88" width="10" height="24" rx="2" fill="#0F3526"/>
            <rect x="198" y="18" width="138" height="24" rx="8" fill="#FFFFFF" stroke="#174D37" stroke-opacity="0.18"/>
            <text x="208" y="33" fill="#174D37" font-family="monospace" font-size="8.5" font-weight="800">SoilSense → Valve Otomatis</text>
        </svg>

    @elseif($type === 'hydroponics')
        {{-- 02. Smart Hydroponics --}}
        <svg viewBox="0 0 360 120" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Smart Hydroponics">
            {{-- 2 NFT Gullies --}}
            <rect x="34" y="38" width="210" height="14" rx="7" fill="#FFFFFF" stroke="#14585A" stroke-width="2"/>
            <rect x="34" y="72" width="210" height="14" rx="7" fill="#FFFFFF" stroke="#14585A" stroke-width="2"/>
            <path d="M40 45 H238" stroke="#8CD3D5" stroke-width="2.5" class="animate-flow"/>
            <path d="M238 79 H40" stroke="#8CD3D5" stroke-width="2.5" class="animate-flow"/>
            {{-- Leafy greens on gullies --}}
            @foreach([68, 118, 168, 214] as $x)
                <path d="M{{ $x }} 38 C{{ $x - 10 }} 30 {{ $x - 8 }} 20 {{ $x }} 20 C{{ $x + 8 }} 20 {{ $x + 10 }} 30 {{ $x }} 38 Z" fill="#6F9D69"/>
                <path d="M{{ $x }} 72 C{{ $x - 10 }} 64 {{ $x - 8 }} 54 {{ $x }} 54 C{{ $x + 8 }} 54 {{ $x + 10 }} 64 {{ $x }} 72 Z" fill="#174D37"/>
            @endforeach
            {{-- Nutrient Reservoir + Dosing --}}
            <rect x="270" y="42" width="66" height="58" rx="10" fill="#FFFFFF" stroke="#14585A" stroke-width="2"/>
            <rect x="272" y="64" width="62" height="34" rx="8" fill="#BCE3E2"/>
            <path d="M244 45 H270 M244 79 H270" stroke="#14585A" stroke-width="2.5"/>
            <text x="278" y="80" fill="#14585A" font-family="monospace" font-size="8" font-weight="800">pH · EC</text>
            <text x="278" y="91" fill="#174D37" font-family="monospace" font-size="7.5" font-weight="700">AB-MIX</text>
        </svg>

    @elseif($type === 'microgreen')
        {{-- 03. Smart Microgreen --}}
        <svg viewBox="0 0 360 120" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Smart Microgreen">
            {{-- Indoor Rack Frame --}}
            <rect x="52" y="16" width="256" height="92" rx="10" fill="#FFFFFF" stroke="#174D37" stroke-width="2"/>
            {{-- Shelf 1 Grow Light + Trays --}}
            <rect x="70" y="24" width="220" height="5" rx="2.5" fill="#C5A36A"/>
            <polygon points="78,29 282,29 292,54 68,54" fill="#FCC30B" fill-opacity="0.14"/>
            <rect x="74" y="48" width="96" height="10" rx="3" fill="#174D37"/>
            <rect x="190" y="48" width="96" height="10" rx="3" fill="#174D37"/>
            <path d="M78 48 Q84 36 90 48 Q96 36 102 48 Q108 36 114 48 Q120 36 126 48 Q132 36 138 48 Q144 36 150 48 Q156 36 164 48" stroke="#6F9D69" stroke-width="2.2" fill="none"/>
            <path d="M194 48 Q200 36 206 48 Q212 36 218 48 Q224 36 230 48 Q236 36 242 48 Q248 36 254 48 Q260 36 266 48 Q272 36 280 48" stroke="#6F9D69" stroke-width="2.2" fill="none"/>
            {{-- Shelf 2 Grow Light + Trays --}}
            <rect x="70" y="68" width="220" height="5" rx="2.5" fill="#C5A36A"/>
            <polygon points="78,73 282,73 292,98 68,98" fill="#FCC30B" fill-opacity="0.14"/>
            <rect x="74" y="92" width="212" height="10" rx="3" fill="#0F3526"/>
            <path d="M82 92 Q92 80 102 92 Q112 80 122 92 Q132 80 142 92 Q152 80 162 92 Q172 80 182 92 Q192 80 202 92 Q212 80 222 92 Q232 80 242 92 Q252 80 262 92 Q272 80 280 92" stroke="#25D366" stroke-width="2.2" fill="none"/>
        </svg>

    @elseif($type === 'water-treatment')
        {{-- 04. Smart Water Treatment --}}
        <svg viewBox="0 0 360 120" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Smart Water Treatment">
            {{-- Raw water -> 3 filter vessels -> clean output --}}
            <path d="M20 62 H340" stroke="#14585A" stroke-width="4" stroke-linecap="round"/>
            <path d="M24 62 H336" stroke="#8EF5B1" stroke-width="1.6" class="animate-flow"/>
            {{-- 3 Filtration columns --}}
            <rect x="74" y="26" width="44" height="68" rx="10" fill="#E9DFC9" stroke="#14585A" stroke-width="2"/>
            <rect x="158" y="26" width="44" height="68" rx="10" fill="#D4ECEB" stroke="#14585A" stroke-width="2"/>
            <rect x="242" y="26" width="44" height="68" rx="10" fill="#BCE3E2" stroke="#174D37" stroke-width="2"/>
            <text x="82" y="64" fill="#7A591C" font-family="monospace" font-size="8" font-weight="800">PRE</text>
            <text x="167" y="64" fill="#14585A" font-family="monospace" font-size="8" font-weight="800">BIO</text>
            <text x="249" y="64" fill="#174D37" font-family="monospace" font-size="8" font-weight="800">CLEAN</text>
            {{-- Sensor badges --}}
            <circle cx="44" cy="40" r="10" fill="#C5A36A"/>
            <circle cx="316" cy="40" r="10" fill="#174D37"/>
            <text x="30" y="108" fill="#5A7165" font-family="monospace" font-size="8" font-weight="700">Input Sensor (Turbidity)</text>
            <text x="220" y="108" fill="#174D37" font-family="monospace" font-size="8" font-weight="800">Output Bersih (pH · DO)</text>
        </svg>

    @elseif($type === 'greenhouse')
        {{-- 05. Smart Greenhouse --}}
        <svg viewBox="0 0 360 120" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Smart Greenhouse">
            {{-- Arch Greenhouse Canopy --}}
            <path d="M46 102 V56 C46 24 114 14 180 14 C246 14 314 24 314 56 V102 Z" fill="#FFFFFF" stroke="#174D37" stroke-width="2.2"/>
            <path d="M108 18 V102 M180 14 V102 M252 18 V102" stroke="#174D37" stroke-opacity="0.14" stroke-width="1.5"/>
            {{-- Exhaust Fan on Left + Misting Nozzles on Top --}}
            <circle cx="72" cy="56" r="12" fill="#EDF3EC" stroke="#174D37" stroke-width="1.8"/>
            <path d="M72 48 V64 M64 56 H80" stroke="#174D37" stroke-width="2"/>
            <line x1="138" y1="30" x2="222" y2="30" stroke="#14585A" stroke-width="2.5"/>
            <path d="M154 34 L148 48 M154 34 L160 48 M206 34 L200 48 M206 34 L212 48" stroke="#6F9D69" stroke-width="1.5" stroke-dasharray="2 2"/>
            {{-- Crops inside --}}
            @foreach([126, 162, 198, 234, 270] as $x)
                <path d="M{{ $x }} 100 V76" stroke="#174D37" stroke-width="2"/>
                <circle cx="{{ $x }}" cy="74" r="8" fill="#6F9D69"/>
            @endforeach
            <rect x="0" y="102" width="360" height="18" fill="#DCE9D9"/>
        </svg>

    @elseif($type === 'agroforestry')
        {{-- 06. Regenerative Agroforestry --}}
        <svg viewBox="0 0 360 120" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Regenerative Agroforestry">
            {{-- Terraced green hills --}}
            <path d="M0 90 Q110 74 220 88 T360 80 V120 H0 Z" fill="#DCE9D9"/>
            <path d="M0 104 Q140 94 260 104 T360 98 V120 H0 Z" fill="#C7DEC4"/>
            {{-- Tall Canopy Trees (Aren / Shade Trees) --}}
            @foreach([68, 152, 290] as $tx)
                <line x1="{{ $tx }}" y1="96" x2="{{ $tx }}" y2="42" stroke="#5A4620" stroke-width="4" stroke-linecap="round"/>
                <circle cx="{{ $tx }}" cy="38" r="22" fill="#174D37"/>
                <circle cx="{{ $tx - 14 }}" cy="46" r="14" fill="#2F6849"/>
                <circle cx="{{ $tx + 14 }}" cy="46" r="14" fill="#6F9D69"/>
            @endforeach
            {{-- Understory Coffee / Horticulture --}}
            @foreach([110, 194, 248] as $cx)
                <circle cx="{{ $cx }}" cy="86" r="10" fill="#6F9D69"/>
            @endforeach
            {{-- Solar LoRa Node in Forest --}}
            <line x1="224" y1="98" x2="224" y2="62" stroke="#0F3526" stroke-width="3"/>
            <rect x="214" y="54" width="20" height="10" rx="2" fill="#C5A36A"/>
            <path d="M238 48 C245 53 245 62 238 67" stroke="#174D37" stroke-width="1.8" stroke-linecap="round"/>
        </svg>

    @elseif($type === 'terra-pipeline')
        {{-- Terra AI Animated Decision Flow Illustration --}}
        <svg viewBox="0 0 920 138" class="w-full h-auto" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Diagram Alur Kerja Kecerdasan Kontekstual Terra AI">
            {{-- Column 1: INPUT --}}
            <rect x="10" y="14" width="248" height="110" rx="18" fill="#FFFFFF" stroke="#174D37" stroke-opacity="0.2" stroke-width="1.5"/>
            <text x="28" y="36" fill="#6F9D69" font-family="monospace" font-size="10" font-weight="800">01 · INPUT LAPANGAN</text>
            <rect x="26" y="46" width="104" height="28" rx="8" fill="#EDF3EC"/><text x="38" y="64" fill="#174D37" font-family="sans-serif" font-size="11" font-weight="700">SoilSense</text>
            <rect x="138" y="46" width="104" height="28" rx="8" fill="#E8F4F3"/><text x="150" y="64" fill="#14585A" font-family="sans-serif" font-size="11" font-weight="700">WaterSense</text>
            <rect x="26" y="82" width="104" height="28" rx="8" fill="#ECF5EE"/><text x="36" y="100" fill="#2E6244" font-family="sans-serif" font-size="11" font-weight="700">EnviroSense</text>
            <rect x="138" y="82" width="104" height="28" rx="8" fill="#FAF5E8"/><text x="148" y="100" fill="#8A6118" font-family="sans-serif" font-size="10.5" font-weight="700">Observasi Tani</text>

            {{-- Animated Flow Connector 1 --}}
            <path d="M262 69 H326" stroke="#174D37" stroke-width="3" class="animate-flow"/>
            <path d="M320 62 L330 69 L320 76" stroke="#174D37" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>

            {{-- Column 2: TERRA AI CORE --}}
            <rect x="334" y="10" width="252" height="118" rx="20" fill="#0F3526" stroke="#C5A36A" stroke-width="2"/>
            <text x="354" y="34" fill="#E8D5B0" font-family="monospace" font-size="10" font-weight="800">02 · TERRA AI ENGINE</text>
            <text x="354" y="57" fill="#FFFFFF" font-family="sans-serif" font-size="15" font-weight="800">Contextual Intelligence</text>
            <text x="354" y="77" fill="#C4D8CA" font-family="sans-serif" font-size="11">Data Sensor + Ilmu Agronomi +</text>
            <text x="354" y="93" fill="#C4D8CA" font-family="sans-serif" font-size="11">Kearifan Lokal + Validasi Petani</text>
            <rect x="354" y="102" width="212" height="16" rx="8" fill="#174D37"/>
            <text x="368" y="113" fill="#8EF5B1" font-family="monospace" font-size="9" font-weight="700">EXPLAINABLE · CONFIDENCE SCORE</text>

            {{-- Animated Flow Connector 2 --}}
            <path d="M590 69 H654" stroke="#C5A36A" stroke-width="3" class="animate-flow"/>
            <path d="M648 62 L658 69 L648 76" stroke="#C5A36A" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>

            {{-- Column 3: OUTPUT --}}
            <rect x="662" y="14" width="248" height="110" rx="18" fill="#FFFFFF" stroke="#174D37" stroke-opacity="0.2" stroke-width="1.5"/>
            <text x="680" y="36" fill="#174D37" font-family="monospace" font-size="10" font-weight="800">03 · OUTPUT REGENERATIF</text>
            <rect x="678" y="46" width="104" height="28" rx="8" fill="#EDF3EC"/><text x="687" y="64" fill="#174D37" font-family="sans-serif" font-size="10.5" font-weight="700">Pemulihan Tanah</text>
            <rect x="790" y="46" width="104" height="28" rx="8" fill="#E8F4F3"/><text x="802" y="64" fill="#14585A" font-family="sans-serif" font-size="10.5" font-weight="700">Manajemen Air</text>
            <rect x="678" y="82" width="104" height="28" rx="8" fill="#ECF5EE"/><text x="689" y="100" fill="#2E6244" font-family="sans-serif" font-size="10.5" font-weight="700">Strategi Tanam</text>
            <rect x="790" y="82" width="104" height="28" rx="8" fill="#FAF5E8"/><text x="800" y="100" fill="#8A6118" font-family="sans-serif" font-size="10.5" font-weight="700">Aksi Komunitas</text>
        </svg>
    @endif
</div>
