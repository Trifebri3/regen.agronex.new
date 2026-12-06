@props([
    'whatsappUrl' => 'https://wa.me/6282129711623',
    'whatsappDisplay' => '0821-2971-1623',
])

@php
    $waPrefill = $whatsappUrl.'?text='.rawurlencode('Halo AI Bot AGRONEX, saya ingin mencoba konsultasi pertanian regeneratif & melihat demo ekosistem AGRONEX REGEN.');
    $scenarios = [
        [
            'id' => 'soil',
            'icon_key' => 'soil',
            'tag' => 'SOILSENSE AI',
            'label' => 'Cek Tanah & Pupuk',
            'short' => 'SoilSense + Terra AI',
            'status' => 'membaca sensor SoilSense Blok A...',
            'time_in' => '08:14',
            'time_out' => '08:14',
            'farmer_name' => 'Pak Hendra · Cijayana, Garut',
            'farmer_msg' => 'Halo AGRONEX, pH tanah kebun semangka blok A pagi ini 5,90 dan EC masih 72 µS/cm. Bagusnya diapakan biar hemat pupuk tapi tanah makin subur?',
            'farmer_photo' => null,
            'bot_header' => 'Analisis SoilSense + Terra AI (Mode Regeneratif)',
            'bot_metrics' => [
                ['k' => 'pH Tanah', 'v' => '5,90 → Target 6,4'],
                ['k' => 'EC Larutan', 'v' => '72 µS/cm (Rendah)'],
                ['k' => 'Keyakinan AI', 'v' => '92% · Terkalibrasi'],
            ],
            'bot_body' => [
                'Mengapa: pH agak masam menghambat serapan Fosfor (P) & Kalium sehingga pupuk kimia sering terbuang.',
                'Rekomendasi Aksi: Tambah kompos matang lokal + dolomit bertahap 150 g/lubang, lalu pupuk susulan presisi (efisiensi pupuk tervalidasi hingga 74%).',
                'Evaluasi 7 Hari: Cek ulang pH & EC via SoilSense; uji lab tanah tetap dianjurkan tiap awal musim untuk karbon organik.',
            ],
            'quick_replies' => ['Catat Aksi Kebun', 'Grafik pH 7 Hari', 'Hubungi Pendamping'],
        ],
        [
            'id' => 'leaf',
            'icon_key' => 'camera',
            'tag' => 'VISION AI',
            'label' => 'Diagnosa Foto Daun',
            'short' => 'Kamera Visual AI',
            'status' => 'menganalisis foto daun dengan Vision AI...',
            'time_in' => '09:32',
            'time_out' => '09:32',
            'farmer_name' => 'Ibu Siti · Pangalengan',
            'farmer_msg' => 'Min, saya kirim foto bedengan kebun pagi ini. Beberapa daun mulai agak menguning di pinggirnya setelah hujan 2 hari, kenapa ya?',
            'farmer_photo' => '/images/dokumentasi/thumb/foto-29.webp',
            'bot_header' => 'Diagnosa Visual AI + Data EnviroSense',
            'bot_metrics' => [
                ['k' => 'Indikasi', 'v' => 'Stres Lembap & K-Def'],
                ['k' => 'RH Udara', 'v' => '87% (Tinggi)'],
                ['k' => 'Prioritas', 'v' => 'Tindakan Preventif'],
            ],
            'bot_body' => [
                'Mengapa: Curah hujan tinggi + kelembapan 87% menurunkan aerasi akar & menghambat serapan unsur hara mikro.',
                'Rekomendasi Aksi: Buka saluran drainase bedengan pagi ini, kurangi penyiraman sementara, dan semprot bio-stimulan organik sore saat cerah.',
                'Kearifan Lokal: Selaras pola tanam Pangalengan—hindari pemupukan daun saat kabut tebal.',
            ],
            'quick_replies' => ['Panduan Organik', 'Prakiraan Cuaca', 'Kirim Foto Lagi'],
        ],
        [
            'id' => 'water',
            'icon_key' => 'water',
            'tag' => 'WATERSENSE',
            'label' => 'Kontrol Irigasi WA',
            'short' => 'WaterSense Otomasi',
            'status' => 'memverifikasi interlock pompa WaterSense...',
            'time_in' => '15:05',
            'time_out' => '15:05',
            'farmer_name' => 'Pengelola Greenhouse · Sumedang',
            'farmer_msg' => 'Cek nutrisi hidroponik greenhouse & jalankan sirkulasi irigasi Blok B selama 15 menit.',
            'farmer_photo' => null,
            'bot_header' => 'Otomasi WaterSense Aktif · Fail-Safe Aman',
            'bot_metrics' => [
                ['k' => 'pH Air', 'v' => '6,10 (Optimal)'],
                ['k' => 'TDS / EC', 'v' => '980 ppm · Stabil'],
                ['k' => 'Hemat Air', 'v' => '14% vs Manual'],
            ],
            'bot_body' => [
                'Status Tandon: Volume air 78% (Aman), suhu air 23,4 °C, sensor quality_flag = VALID.',
                'Aksi Dijalankan: Pompa & solenoid valve Blok B AKTIF otomatis selama 15 menit (auto-off pukul 15:20 WIB).',
                'Keamanan Lapangan: Balas ketik STOP kapan saja untuk mematikan seluruh aktuator secara darurat.',
            ],
            'quick_replies' => ['STOP Darurat', 'Laporan Volume Air', 'Jadwal Otomatis'],
        ],
        [
            'id' => 'alert',
            'icon_key' => 'weather',
            'tag' => 'ENVIROSENSE',
            'label' => 'Peringatan Cuaca AI',
            'short' => 'Proaktif EnviroSense',
            'status' => 'mengirim peringatan dini mikroklimat...',
            'time_in' => '06:00',
            'time_out' => '06:00',
            'farmer_name' => 'Notifikasi Otomatis · Lahan >30 Ha Pamarican',
            'farmer_msg' => 'Laporan singkat kondisi pagi & daya panel surya hari ini bagaimana?',
            'farmer_photo' => null,
            'bot_header' => 'Briefing Pagi EnviroSense & EnergySense Surya',
            'bot_metrics' => [
                ['k' => 'Baterai Surya', 'v' => '94% LiFePO4'],
                ['k' => 'Node LoRa', 'v' => 'Online · 96% Sync'],
                ['k' => 'VPD Pagi', 'v' => '0,92 kPa (Ideal)'],
            ],
            'bot_body' => [
                'Kondisi Lahan: Kelembapan tanah rata-rata 61% dan mikroklimat pagi ideal untuk aktivitas perawatan tanaman.',
                'Peringatan Sore: Model Random Forest memprediksi potensi hujan ringan pukul 16:00—disarankan selesaikan pemupukan sebelum pukul 11:00.',
                'Status Off-Grid: Seluruh node bertenaga surya beroperasi mandiri tanpa listrik PLN & siap mode offline.',
            ],
            'quick_replies' => ['Detail Panel Surya', 'Peta 21 Titik GPS', 'Rekap Mingguan'],
        ],
    ];
@endphp

<section
    id="ai-whatsapp-bot"
    data-wa-bot-showcase
    data-wa-scenarios='@json($scenarios)'
    class="relative overflow-hidden border-y-2 border-[#25D366]/35 bg-gradient-to-br from-[#051811] via-[#0A2E20] to-[#061A13] py-20 text-white sm:py-26"
>
    {{-- High-Impact Luminous Stage Aura --}}
    <div class="pointer-events-none absolute -left-24 top-0 h-[26rem] w-[26rem] rounded-full bg-[#25D366]/20 blur-[110px]"></div>
    <div class="pointer-events-none absolute right-0 top-1/2 h-[28rem] w-[28rem] -translate-y-1/2 rounded-full bg-[#25D366]/14 blur-[120px]"></div>
    <div class="pointer-events-none absolute bottom-0 left-1/3 h-64 w-96 rounded-full bg-[#C5A36A]/18 blur-[100px]"></div>
    <div class="pointer-events-none absolute inset-0 opacity-[0.08]" style="background-image: radial-gradient(circle at 1px 1px, #9ED197 1px, transparent 0); background-size: 28px 28px;"></div>

    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        {{-- Elevated Glass Spotlight Frame to Make This Feature Truly Stand Out --}}
        <div class="rounded-[2.25rem] border border-[#25D366]/35 bg-gradient-to-br from-white/[0.06] via-[#0B2A1E]/80 to-[#061710]/90 p-6 shadow-[0_30px_90px_-20px_rgba(0,0,0,0.65)] ring-1 ring-white/10 backdrop-blur-md sm:p-10 lg:p-12">
            {{-- Top Highlight Ribbon --}}
            <div class="mb-8 flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-5">
                <div class="inline-flex flex-wrap items-center gap-3">
                    <span class="relative flex h-9 w-9 items-center justify-center rounded-2xl bg-[#25D366] text-[#051D13] shadow-lg shadow-[#25D366]/35">
                        <span class="wa-pulse-ring absolute inset-0 rounded-2xl bg-[#25D366]"></span>
                        <svg class="relative h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.59 5.95L0 24l6.33-1.66a11.84 11.84 0 005.72 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.44-8.42zM12.06 21.8h-.01a9.86 9.86 0 01-5.03-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.84 9.84 0 01-1.51-5.26c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 012.9 7c0 5.45-4.44 9.89-9.89 9.89zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/>
                        </svg>
                    </span>
                    <div>
                        <span class="block font-mono text-[11px] font-extrabold uppercase tracking-[0.2em] text-[#8EF5B1]">
                            Inovasi Unggulan · AI Bot AGRONEX di WhatsApp
                        </span>
                        <span class="block text-xs text-[#C4D8CA]">
                            Integrasi Langsung Terra AI + Sensor AIoT ke Aplikasi Pesan Harian Petani
                        </span>
                    </div>
                </div>

                <div class="inline-flex items-center gap-2 rounded-full border border-[#25D366]/45 bg-[#25D366]/15 px-3.5 py-1.5 font-mono text-[11px] font-extrabold text-[#9BF7BA]">
                    <span class="h-2 w-2 rounded-full bg-[#25D366] animate-pulse"></span>
                    <span>LIVE INTERACTIVE SIMULATION</span>
                </div>
            </div>

            <div class="grid items-center gap-12 lg:grid-cols-12">
                {{-- LEFT 6 COLS: BOLD VALUE PROP, VECTOR SCENARIO SWITCHER & GLOWING CTA --}}
                <div class="lg:col-span-6 space-y-6 reveal">
                    <div>
                        <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-[2.65rem] leading-[1.09]">
                            Konsultasi Lahan, Cek Sensor &amp; Kontrol Irigasi
                            <span class="bg-gradient-to-r from-[#25D366] via-[#8EF5B1] to-[#E8D5B0] bg-clip-text text-transparent">
                                Langsung Lewat WhatsApp
                            </span>
                        </h2>
                        <p class="mt-4 text-sm leading-relaxed text-[#D4E6DA] sm:text-base">
                            Petani tidak perlu membuka dasbor rumit atau menginstal aplikasi berat. Cukup chat <strong class="text-white">AI Bot AGRONEX (Terra AI)</strong> di WhatsApp—kirim pertanyaan, foto daun, atau perintah irigasi, dan AI langsung memadukan data sensor <strong class="text-[#9ED197]">SoilSense, WaterSense, EnviroSense</strong> serta <strong class="text-[#E8D5B0]">kearifan lokal</strong> dalam hitungan detik.
                        </p>
                    </div>

                    {{-- 3 High-Contrast Capability Cards with Crisp Vector Icons --}}
                    <div class="grid grid-cols-3 gap-2.5 sm:gap-3">
                        <div class="rounded-2xl border border-[#25D366]/25 bg-[#082218]/90 p-3.5 shadow-inner">
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-base font-extrabold text-[#25D366]">24/7</span>
                                <svg class="h-4 w-4 text-[#25D366]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/></svg>
                            </div>
                            <p class="mt-1.5 text-[11px] font-bold text-white">Asisten Petani</p>
                            <p class="text-[10px] text-[#A8C4B4]">Zero Ribet di WA</p>
                        </div>
                        <div class="rounded-2xl border border-[#C5A36A]/30 bg-[#082218]/90 p-3.5 shadow-inner">
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-base font-extrabold text-[#E8D5B0]">Vision</span>
                                <svg class="h-4 w-4 text-[#E8D5B0]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h2l1.5-2h7L17 7h2a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9zm9 7a3.5 3.5 0 100-7 3.5 3.5 0 000 7z"/></svg>
                            </div>
                            <p class="mt-1.5 text-[11px] font-bold text-white">Teks &amp; Foto</p>
                            <p class="text-[10px] text-[#A8C4B4]">Diagnosa Daun AI</p>
                        </div>
                        <div class="rounded-2xl border border-[#9ED197]/25 bg-[#082218]/90 p-3.5 shadow-inner">
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-base font-extrabold text-[#9ED197]">Live IoT</span>
                                <svg class="h-4 w-4 text-[#9ED197]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <p class="mt-1.5 text-[11px] font-bold text-white">Sensor &amp; STOP</p>
                            <p class="text-[10px] text-[#A8C4B4]">Interlock Aman</p>
                        </div>
                    </div>

                    {{-- Interactive Scenario Switcher with Custom Crisp SVG Icons (ZERO Emojis) --}}
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between">
                            <p class="font-mono text-[11px] font-bold uppercase tracking-widest text-[#8EF5B1]">
                                Pilih Skenario Live Demo di Layar HP →
                            </p>
                            <button type="button" data-wa-replay class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[11px] font-bold text-[#E8D5B0] transition hover:bg-white/20 cursor-pointer">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M20 20v-5h-5M5.07 15A8 8 0 0019 12.5M18.93 9A8 8 0 005 11.5"/></svg>
                                <span>Putar Ulang</span>
                            </button>
                        </div>

                        <div class="grid gap-2.5 sm:grid-cols-2">
                            @foreach($scenarios as $idx => $sc)
                                <button
                                    type="button"
                                    data-wa-scenario="{{ $idx }}"
                                    class="group relative flex items-center gap-3 overflow-hidden rounded-2xl border p-3.5 text-left transition cursor-pointer {{ $idx === 0 ? 'border-[#25D366] bg-[#25D366]/18 shadow-lg shadow-[#25D366]/15' : 'border-white/12 bg-[#071E15]/80 hover:border-[#25D366]/50 hover:bg-white/10' }}"
                                >
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/15 bg-[#0A2B1E] text-[#8EF5B1] transition group-hover:scale-105">
                                        @if($sc['icon_key'] === 'soil')
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21V9m0 0c-3.5 0-6-2.5-6-5 3.5 0 6 2.5 6 5zm0 4c3.5 0 6-2.5 6-5-3.5 0-6 2.5-6 5zM5 21h14"/></svg>
                                        @elseif($sc['icon_key'] === 'camera')
                                            <svg class="h-5 w-5 text-[#E8D5B0]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V6a2 2 0 012-2h2M4 16v2a2 2 0 002 2h2m8-16h2a2 2 0 012 2v2m-4 12h2a2 2 0 002-2v-2M9 12a3 3 0 106 0 3 3 0 00-6 0z"/></svg>
                                        @elseif($sc['icon_key'] === 'water')
                                            <svg class="h-5 w-5 text-[#7DE2E5]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3.5C8.5 8 6 11.2 6 14.5a6 6 0 1012 0c0-3.3-2.5-6.5-6-11z"/></svg>
                                        @else
                                            <svg class="h-5 w-5 text-[#F0C97D]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999A5.002 5.002 0 006 11.2 4 4 0 003 15z"/></svg>
                                        @endif
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <span class="block font-mono text-[9px] font-extrabold uppercase tracking-wider text-[#9ED197]">{{ $sc['tag'] }}</span>
                                        <p class="text-xs font-extrabold text-white truncate">{{ $sc['label'] }}</p>
                                        <p class="text-[10px] font-medium text-[#BBD0C2] truncate">{{ $sc['short'] }}</p>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- High-Visibility Shimmering WhatsApp Primary CTA --}}
                    <div class="flex flex-wrap items-center gap-3.5 pt-2">
                        <a
                            href="{{ $waPrefill }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="wa-cta-shimmer relative overflow-hidden inline-flex items-center gap-3 rounded-full bg-[#25D366] px-6 py-4 text-sm font-extrabold text-[#052014] shadow-[0_14px_35px_-6px_rgba(37,211,102,0.55)] ring-2 ring-[#8EF5B1]/60 transition hover:-translate-y-0.5 hover:bg-[#32E676]"
                        >
                            <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.59 5.95L0 24l6.33-1.66a11.84 11.84 0 005.72 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.44-8.42zM12.06 21.8h-.01a9.86 9.86 0 01-5.03-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.84 9.84 0 01-1.51-5.26c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 012.9 7c0 5.45-4.44 9.89-9.89 9.89zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/>
                            </svg>
                            <span>Chat AI Bot AGRONEX di WhatsApp</span>
                            <span>↗</span>
                        </a>

                        <div class="rounded-2xl border border-white/12 bg-white/5 px-3.5 py-2 leading-tight">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-[#9ED197]">Nomor Resmi WhatsApp</span>
                            <span class="font-mono text-xs font-extrabold text-white">{{ $whatsappDisplay }}</span>
                        </div>
                    </div>
                </div>

                {{-- RIGHT 6 COLS: REALISTIC ANIMATED SMARTPHONE WITH VECTOR TELEMETRY BADGES --}}
                <div class="lg:col-span-6 relative flex justify-center reveal">
                    {{-- Luminous Halo Behind Phone --}}
                    <div class="pointer-events-none absolute inset-6 rounded-full bg-[#25D366]/20 blur-3xl"></div>

                    {{-- Floating Orbiting Telemetry Cards with Clean Vector Icons (NO Emojis) --}}
                    <div class="wa-float-1 hidden xl:flex items-center gap-2.5 absolute -left-8 top-10 z-20 rounded-2xl border border-[#25D366]/45 bg-[#061C14]/95 px-3.5 py-2.5 shadow-2xl backdrop-blur-md">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#25D366]/20 text-[#25D366]">
                            <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/></svg>
                        </span>
                        <div class="leading-tight">
                            <p class="font-mono text-[10px] font-bold text-[#8EF5B1]">SOILSENSE LIVE</p>
                            <p class="text-xs font-extrabold text-white">pH 6,40 · EC 455 µS/cm</p>
                        </div>
                    </div>

                    <div class="wa-float-2 hidden xl:flex items-center gap-2.5 absolute -right-6 top-28 z-20 rounded-2xl border border-[#C5A36A]/50 bg-[#061C14]/95 px-3.5 py-2.5 shadow-2xl backdrop-blur-md">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#C5A36A]/20 text-[#E8D5B0]">
                            <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                        </span>
                        <div class="leading-tight">
                            <p class="font-mono text-[10px] font-bold text-[#E8D5B0]">TERRA AI ENGINE</p>
                            <p class="text-xs font-extrabold text-white">Respon &lt; 3 Detik</p>
                        </div>
                    </div>

                    <div class="wa-float-3 hidden xl:flex items-center gap-2.5 absolute -left-8 bottom-20 z-20 rounded-2xl border border-[#9ED197]/35 bg-[#061C14]/95 px-3.5 py-2.5 shadow-2xl backdrop-blur-md">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#174D37] text-[#9ED197]">
                            <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </span>
                        <div class="leading-tight">
                            <p class="font-mono text-[10px] font-bold text-[#9ED197]">VALIDASI PETANI</p>
                            <p class="text-xs font-extrabold text-white">Jujur &amp; Kontekstual</p>
                        </div>
                    </div>

                    {{-- Realistic Smartphone Frame --}}
                    <div class="relative z-10 w-full max-w-[400px] rounded-[2.6rem] border-[6px] border-[#25D366]/45 bg-[#05140E] p-2 shadow-[0_30px_80px_-15px_rgba(0,0,0,0.85)] ring-1 ring-white/20">
                        {{-- Dynamic Island / Speaker Notch --}}
                        <div class="pointer-events-none absolute left-1/2 top-4 z-30 flex h-5 w-24 -translate-x-1/2 items-center justify-end rounded-full bg-black/90 pr-2">
                            <span class="h-2 w-2 rounded-full bg-[#174D37] ring-1 ring-[#25D366]/60"></span>
                        </div>

                        {{-- Inner Screen --}}
                        <div class="flex h-[565px] flex-col overflow-hidden rounded-[2.1rem] bg-[#ECE5DD]">
                            {{-- Authentic WhatsApp Header --}}
                            <div class="bg-[#075E54] px-4 pt-8 pb-3 text-white shadow-md">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div class="relative flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white p-1.5 shadow-xs">
                                            <img src="{{ asset('images/brand/agronex-icon.webp') }}" alt="Avatar AI Bot AGRONEX" class="h-full w-full object-contain">
                                            <span class="absolute -bottom-0.5 -right-0.5 h-3 w-3 rounded-full border-2 border-[#075E54] bg-[#25D366]"></span>
                                        </div>
                                        <div class="min-w-0 leading-tight">
                                            <div class="flex items-center gap-1">
                                                <p class="truncate text-sm font-extrabold text-white">AI Bot AGRONEX</p>
                                                <svg class="h-3.5 w-3.5 shrink-0 text-[#25D366]" viewBox="0 0 20 20" fill="currentColor" aria-label="Terverifikasi">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                            <p data-wa-status class="truncate text-[11px] font-medium text-[#B8F3CD]">online · Terra AI Regeneratif</p>
                                        </div>
                                    </div>
                                    <span class="rounded-full bg-white/15 px-2.5 py-0.5 font-mono text-[9px] font-extrabold text-[#E8F4E6]">LIVE DEMO</span>
                                </div>
                            </div>

                            {{-- Animated WhatsApp Messages Viewport --}}
                            <div data-wa-chat-body class="wa-chat-wallpaper flex-1 overflow-y-auto px-3 py-3.5 space-y-2.5 text-[#13251D]">
                                <div class="mx-auto w-fit rounded-full bg-white/85 px-3 py-0.5 text-[10px] font-semibold text-[#4D6257] shadow-2xs">
                                    Hari ini · Terenkripsi End-to-End
                                </div>
                                <div class="ml-auto max-w-[85%] rounded-2xl rounded-tr-sm bg-[#D9FDD3] px-3 py-2 text-xs shadow-xs">
                                    <p class="text-[10px] font-bold text-[#174D37]">Pak Hendra · Cijayana, Garut</p>
                                    <p class="mt-0.5 leading-relaxed text-[#13251D]">Halo AGRONEX, pH tanah kebun semangka blok A pagi ini 5,90 dan EC masih 72 µS/cm. Bagusnya diapakan biar hemat pupuk?</p>
                                    <p class="mt-1 text-right text-[9px] text-[#4D6257]">08:14 <span class="font-bold text-[#34B7F1]">✓✓</span></p>
                                </div>
                                <div class="mr-auto max-w-[92%] rounded-2xl rounded-tl-sm border border-[#174D37]/10 bg-white px-3 py-2.5 text-xs shadow-xs">
                                    <p class="text-[11px] font-extrabold text-[#174D37]">[SOILSENSE AI] Analisis SoilSense + Terra AI</p>
                                    <p class="mt-1 leading-relaxed text-[#263C31]">Tambah kompos matang lokal + dolomit bertahap 150 g/lubang, lalu pupuk susulan presisi (efisiensi pupuk tervalidasi hingga 74%).</p>
                                    <p class="mt-1 text-right text-[9px] text-[#5A7165]">08:14</p>
                                </div>
                            </div>

                            {{-- Interactive Mini WhatsApp Composer inside Phone --}}
                            <form data-wa-form class="border-t border-[#174D37]/10 bg-[#F0F2F5] px-2.5 py-2">
                                <div class="flex items-center gap-1.5">
                                    <input
                                        type="text"
                                        data-wa-input
                                        placeholder="Coba ketik pertanyaan tani di sini..."
                                        class="flex-1 rounded-full border border-[#174D37]/15 bg-white px-3.5 py-2 text-xs text-[#13251D] placeholder:text-[#6B8276] focus:border-[#25D366] focus:outline-none"
                                    >
                                    <button
                                        type="submit"
                                        aria-label="Kirim simulasi chat"
                                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#25D366] text-white shadow-sm transition hover:bg-[#1EBA59] cursor-pointer"
                                    >
                                        <svg class="h-4 w-4 translate-x-[1px]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path d="M3.105 2.289a.75.75 0 00-.826.95l1.414 4.925A1.5 1.5 0 005.135 9.25h6.115a.75.75 0 010 1.5H5.135a1.5 1.5 0 00-1.442 1.086l-1.414 4.926a.75.75 0 00.826.95 28.896 28.896 0 0015.293-7.154.75.75 0 000-1.115A28.897 28.897 0 003.105 2.289z"/>
                                        </svg>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
