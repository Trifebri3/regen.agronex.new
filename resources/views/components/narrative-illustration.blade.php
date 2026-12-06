@props([
    'type' => 'problem-0',
    'class' => 'w-full h-24',
])

<div {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-xl border border-[#174D37]/10 bg-gradient-to-br from-[#F7F6F0] via-[#F2F6F1] to-[#FFFFFF]']) }}>
    @if($type === 'problem-0')
        {{-- 1. Degradasi Lahan & Kesehatan Tanah --}}
        <svg viewBox="0 0 320 96" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi degradasi lahan dan kesehatan tanah">
            <path d="M0 54 Q80 48 160 56 T320 52 V96 H0 Z" fill="#E6D8C3"/>
            <path d="M0 72 Q110 68 220 74 T320 70 V96 H0 Z" fill="#D2BEA0"/>
            {{-- Cracked dry soil lines --}}
            <path d="M46 56 L58 72 L52 86 M58 72 L72 78 M142 56 L134 74 L146 88 M234 54 L246 70 L238 86" stroke="#8C6B43" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            {{-- Wilting stem --}}
            <path d="M98 54 C98 40 104 30 116 28" stroke="#7A591C" stroke-width="2.2" stroke-linecap="round"/>
            <path d="M116 28 C124 28 128 34 126 40 C118 39 114 34 116 28 Z" fill="#C5A36A"/>
            {{-- Declining trend badge --}}
            <rect x="192" y="14" width="112" height="28" rx="8" fill="#FFFFFF" stroke="#C5A36A" stroke-opacity="0.5"/>
            <path d="M204 24 L214 26 L224 32 L234 36" stroke="#9E4A28" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <text x="242" y="31" fill="#7A4F2B" font-family="monospace" font-size="8.5" font-weight="800">pH &amp; C-Org ↓</text>
        </svg>

    @elseif($type === 'problem-1')
        {{-- 2. Pengelolaan Air Belum Efisien --}}
        <svg viewBox="0 0 320 96" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi pengelolaan air belum efisien">
            <path d="M0 72 Q100 66 200 74 T320 68 V96 H0 Z" fill="#E6DFCE"/>
            {{-- Uncontrolled pipe spill on left, dry soil on right --}}
            <path d="M18 34 H82" stroke="#14585A" stroke-width="6" stroke-linecap="round"/>
            <path d="M84 36 C104 42 108 58 106 72" stroke="#6DB7B9" stroke-width="4" stroke-linecap="round" stroke-dasharray="4 4"/>
            <ellipse cx="104" cy="76" rx="34" ry="8" fill="#8CD3D5" fill-opacity="0.7"/>
            {{-- Dry root area on right --}}
            <path d="M214 72 V48 M214 56 L204 48 M214 54 L224 46" stroke="#8C6B43" stroke-width="2" stroke-linecap="round"/>
            <path d="M196 80 L204 90 M228 78 L220 90" stroke="#A6875D" stroke-width="1.5"/>
            <rect x="180" y="14" width="124" height="24" rx="8" fill="#FFFFFF" stroke="#14585A" stroke-opacity="0.3"/>
            <text x="190" y="29" fill="#14585A" font-family="monospace" font-size="8.2" font-weight="800">IRIGASI TAK TERUKUR</text>
        </svg>

    @elseif($type === 'problem-2')
        {{-- 3. Ketergantungan Input Eksternal --}}
        <svg viewBox="0 0 320 96" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi ketergantungan input pupuk eksternal">
            {{-- Fertilizer bags silhouette --}}
            <rect x="28" y="34" width="38" height="46" rx="8" fill="#E9DFC9" stroke="#8A6118" stroke-width="1.8"/>
            <rect x="74" y="42" width="34" height="38" rx="8" fill="#F3EAD3" stroke="#8A6118" stroke-width="1.6"/>
            <text x="36" y="61" fill="#7A591C" font-family="monospace" font-size="8.5" font-weight="800">NPK</text>
            <text x="81" y="65" fill="#7A591C" font-family="monospace" font-size="8" font-weight="800">IN</text>
            {{-- Rising cost bars --}}
            <rect x="148" y="60" width="16" height="20" rx="3" fill="#DCE7DA"/>
            <rect x="172" y="48" width="16" height="32" rx="3" fill="#C5A36A"/>
            <rect x="196" y="34" width="16" height="46" rx="3" fill="#9E7428"/>
            <path d="M152 54 L180 40 L204 24" stroke="#9E4A28" stroke-width="2.2" stroke-linecap="round"/>
            <path d="M198 24 H205 V31" stroke="#9E4A28" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            <rect x="226" y="26" width="80" height="40" rx="9" fill="#FFFFFF" stroke="#C5A36A" stroke-opacity="0.45"/>
            <text x="236" y="43" fill="#7A4F2B" font-family="monospace" font-size="10" font-weight="900">~80%</text>
            <text x="236" y="56" fill="#5A7165" font-family="sans-serif" font-size="7.5" font-weight="700">Biaya Input ↑</text>
        </svg>

    @elseif($type === 'problem-3')
        {{-- 4. Risiko Iklim & Cuaca Ekstrem --}}
        <svg viewBox="0 0 320 96" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi risiko iklim dan cuaca ekstrem">
            {{-- Storm Cloud + Lightning + Heat Sun --}}
            <path d="M40 50 H108 A12 12 0 0 0 108 26 A17 17 0 0 0 74 22 A13 13 0 0 0 40 50 Z" fill="#CBD8D0" stroke="#4D6257" stroke-width="1.6"/>
            <path d="M68 52 L60 66 H70 L64 80" stroke="#C5A36A" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
            <line x1="48" y1="56" x2="43" y2="70" stroke="#14585A" stroke-width="1.8" stroke-linecap="round"/>
            <line x1="88" y1="56" x2="83" y2="70" stroke="#14585A" stroke-width="1.8" stroke-linecap="round"/>
            {{-- Heat wave sun on right --}}
            <circle cx="242" cy="36" r="15" fill="#FCC30B" fill-opacity="0.35" stroke="#C5A36A" stroke-width="1.8"/>
            <path d="M168 62 Q184 52 200 62 T232 62 T264 62" stroke="#9E7428" stroke-width="2" stroke-linecap="round"/>
            <rect x="134" y="16" width="84" height="22" rx="7" fill="#FFFFFF" stroke="#174D37" stroke-opacity="0.18"/>
            <text x="142" y="30" fill="#7A4F2B" font-family="monospace" font-size="8" font-weight="800">1.873 BENCANA</text>
        </svg>

    @elseif($type === 'problem-4')
        {{-- 5. Fragmentasi & Hilangnya Pengetahuan Lokal --}}
        <svg viewBox="0 0 320 96" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi fragmentasi pengetahuan lokal dan teknologi">
            {{-- Left: Local Tradition Node --}}
            <rect x="24" y="24" width="96" height="48" rx="12" fill="#FAF5E8" stroke="#C5A36A" stroke-width="1.8"/>
            <text x="38" y="45" fill="#7A591C" font-family="sans-serif" font-size="9.5" font-weight="800">Kearifan Lokal</text>
            <text x="38" y="59" fill="#8A6118" font-family="monospace" font-size="7.5">Pengalaman Tani</text>
            {{-- Broken disconnected gap --}}
            <line x1="126" y1="48" x2="148" y2="48" stroke="#9E7428" stroke-width="2" stroke-dasharray="3 3"/>
            <circle cx="160" cy="48" r="9" fill="#FFFFFF" stroke="#9E4A28" stroke-width="1.6"/>
            <path d="M156 44 L164 52 M164 44 L156 52" stroke="#9E4A28" stroke-width="1.8" stroke-linecap="round"/>
            <line x1="172" y1="48" x2="194" y2="48" stroke="#174D37" stroke-width="2" stroke-dasharray="3 3"/>
            {{-- Right: Digital Science Node --}}
            <rect x="200" y="24" width="96" height="48" rx="12" fill="#EDF3EC" stroke="#174D37" stroke-width="1.8"/>
            <text x="214" y="45" fill="#174D37" font-family="sans-serif" font-size="9.5" font-weight="800">Data &amp; Sains</text>
            <text x="214" y="59" fill="#4D6257" font-family="monospace" font-size="7.5">Belum Terhubung</text>
        </svg>

    @elseif($type === 'problem-5')
        {{-- 6. Kesenjangan Akses Teknologi --}}
        <svg viewBox="0 0 320 96" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi kesenjangan akses teknologi petani kecil">
            {{-- Smallholder hill on left --}}
            <path d="M0 72 Q74 54 148 76 V96 H0 Z" fill="#DCE9D9"/>
            <path d="M52 64 V46 L68 38 L84 46 V64 Z" fill="#FFFFFF" stroke="#174D37" stroke-width="1.8"/>
            <text x="32" y="86" fill="#174D37" font-family="monospace" font-size="8" font-weight="800">LAHAN PEDESAAN</text>
            {{-- Weak signal / cloud gap on right --}}
            <path d="M150 50 H198" stroke="#C5A36A" stroke-width="2" stroke-dasharray="4 4"/>
            <path d="M214 54 H276 A11 11 0 0 0 276 32 A15 15 0 0 0 246 28 A11 11 0 0 0 214 54 Z" fill="#FFFFFF" stroke="#4D6257" stroke-width="1.6"/>
            <text x="224" y="45" fill="#4D6257" font-family="monospace" font-size="8" font-weight="800">CLOUD ONLY</text>
            <text x="206" y="76" fill="#7A4F2B" font-family="monospace" font-size="7.5" font-weight="700">NO SIGNAL · MAHAL</text>
        </svg>

    @elseif($type === 'local-0')
        {{-- Local 1: Kalender Tanam Lokal (Pranata Mangsa) --}}
        <svg viewBox="0 0 320 88" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi kalender tanam lokal pranata mangsa">
            <circle cx="62" cy="44" r="28" fill="#FAF5E8" stroke="#C5A36A" stroke-width="2"/>
            <path d="M62 16 A28 28 0 0 1 90 44" stroke="#174D37" stroke-width="4" stroke-linecap="round"/>
            <circle cx="62" cy="44" r="7" fill="#174D37"/>
            <line x1="62" y1="44" x2="78" y2="32" stroke="#174D37" stroke-width="2.2" stroke-linecap="round"/>
            <rect x="114" y="18" width="186" height="52" rx="12" fill="#FFFFFF" stroke="#174D37" stroke-opacity="0.16"/>
            <text x="128" y="37" fill="#6F9D69" font-family="monospace" font-size="8.5" font-weight="800">SIKLUS MUSIM + TERRA AI</text>
            <text x="128" y="54" fill="#13251D" font-family="sans-serif" font-size="10" font-weight="700">Pranata Mangsa → Fase Tanam</text>
        </svg>

    @elseif($type === 'local-1')
        {{-- Local 2: Indikator Alam Sebelum Hujan --}}
        <svg viewBox="0 0 320 88" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi indikator alam sebelum hujan">
            <path d="M22 68 L62 28 L96 58 L120 40 L152 68 Z" fill="#DCE9D9"/>
            <path d="M44 36 C56 30 68 30 82 36" stroke="#174D37" stroke-width="2" stroke-linecap="round"/>
            <path d="M36 46 C52 40 72 40 90 46" stroke="#6F9D69" stroke-width="2" stroke-linecap="round"/>
            <rect x="164" y="18" width="138" height="52" rx="12" fill="#FFFFFF" stroke="#174D37" stroke-opacity="0.16"/>
            <text x="176" y="37" fill="#14585A" font-family="monospace" font-size="8.5" font-weight="800">ANGIN + BAROMETER</text>
            <text x="176" y="54" fill="#13251D" font-family="sans-serif" font-size="10" font-weight="700">Peringatan Dini Lokal</text>
        </svg>

    @elseif($type === 'local-2')
        {{-- Local 3: Pola Pengelolaan & Pembagian Air Tradisional --}}
        <svg viewBox="0 0 320 88" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi pembagian air irigasi tradisional">
            <path d="M24 44 H96 L132 24 H204 M96 44 L132 64 H204" stroke="#14585A" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M28 44 H94 L132 24 H200 M96 44 L132 64 H200" stroke="#8CD3D5" stroke-width="1.6" class="animate-flow"/>
            <circle cx="96" cy="44" r="8" fill="#174D37"/>
            <rect x="214" y="16" width="88" height="22" rx="7" fill="#EDF3EC"/><text x="226" y="30" fill="#174D37" font-family="monospace" font-size="8" font-weight="800">BLOK TANI A</text>
            <rect x="214" y="50" width="88" height="22" rx="7" fill="#E8F4F3"/><text x="226" y="64" fill="#14585A" font-family="monospace" font-size="8" font-weight="800">BLOK TANI B</text>
        </svg>

    @elseif($type === 'local-3')
        {{-- Local 4: Varietas & Tanaman Lokal Adaptif --}}
        <svg viewBox="0 0 320 88" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi varietas dan tanaman lokal adaptif">
            <rect x="0" y="68" width="320" height="20" fill="#E6DFCE"/>
            {{-- 3 distinct polyculture plants --}}
            <path d="M56 68 V34 M56 46 C44 44 40 34 44 26 C52 28 56 38 56 46 Z M56 42 C68 40 72 30 68 22 C60 24 56 34 56 42 Z" fill="#174D37" stroke="#174D37" stroke-width="1.8"/>
            <path d="M120 68 V42" stroke="#6F9D69" stroke-width="2.5"/><circle cx="120" cy="36" r="14" fill="#6F9D69"/>
            <path d="M184 68 V38 M184 50 C172 48 168 38 174 32 C180 34 184 42 184 50 Z" fill="#C5A36A" stroke="#8A6118" stroke-width="1.8"/>
            <rect x="216" y="18" width="90" height="40" rx="10" fill="#FFFFFF" stroke="#174D37" stroke-opacity="0.16"/>
            <text x="226" y="35" fill="#174D37" font-family="monospace" font-size="8" font-weight="800">TUMPANG SARI</text>
            <text x="226" y="49" fill="#6F9D69" font-family="monospace" font-size="7.5" font-weight="700">AGROEKOLOGI</text>
        </svg>

    @elseif($type === 'local-4')
        {{-- Local 5: Praktik Kompos & Pupuk Organik Tradisional --}}
        <svg viewBox="0 0 320 88" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi praktik kompos organik tradisional">
            {{-- Organic compost mound --}}
            <path d="M24 72 C36 38 78 32 104 44 C122 52 134 62 142 72 Z" fill="#9E7428" fill-opacity="0.35" stroke="#7A591C" stroke-width="1.8"/>
            <path d="M74 36 C74 22 86 16 96 18 C94 28 86 36 74 36 Z" fill="#6F9D69"/>
            <path d="M150 52 H194" stroke="#174D37" stroke-width="2.4" class="animate-flow"/>
            <rect x="200" y="20" width="104" height="48" rx="12" fill="#EDF3EC" stroke="#174D37" stroke-width="1.5"/>
            <text x="212" y="40" fill="#174D37" font-family="monospace" font-size="8.5" font-weight="800">BAHAN ORGANIK</text>
            <text x="212" y="55" fill="#4D6257" font-family="sans-serif" font-size="9" font-weight="700">Tanah Hidup Pulih</text>
        </svg>

    @elseif($type === 'local-5')
        {{-- Local 6: Pengalaman Petani Membaca Warna, Bau & Tekstur Tanah --}}
        <svg viewBox="0 0 320 88" class="{{ $class }}" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi pengalaman petani membaca tanah bersama SoilSense">
            {{-- Soil sample cluster + magnifying lens + SoilSense bridge --}}
            <ellipse cx="64" cy="60" rx="34" ry="14" fill="#BFA682"/>
            <circle cx="52" cy="52" r="5" fill="#7A591C"/><circle cx="68" cy="48" r="6" fill="#5A4620"/><circle cx="80" cy="55" r="4.5" fill="#7A591C"/>
            <circle cx="66" cy="48" r="20" stroke="#174D37" stroke-width="2.2" fill="#FFFFFF" fill-opacity="0.2"/>
            <line x1="80" y1="62" x2="94" y2="74" stroke="#174D37" stroke-width="3" stroke-linecap="round"/>
            <path d="M104 46 H154" stroke="#6F9D69" stroke-width="2.4" class="animate-flow"/>
            <rect x="160" y="18" width="144" height="52" rx="12" fill="#FFFFFF" stroke="#174D37" stroke-width="1.6"/>
            <text x="172" y="38" fill="#174D37" font-family="monospace" font-size="8.5" font-weight="800">VALIDASI BERSAMA</text>
            <text x="172" y="54" fill="#4D6257" font-family="sans-serif" font-size="9.5" font-weight="700">Indra Petani + SoilSense</text>
        </svg>
    @endif
</div>
