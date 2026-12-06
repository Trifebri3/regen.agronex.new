@props([
    'whatsappUrl' => 'https://wa.me/6282129711623',
    'whatsappDisplay' => '0821-2971-1623',
])

@php
    $waPrefill = $whatsappUrl.'?text='.rawurlencode('Halo AI Bot AGRONEX, saya ingin mencoba konsultasi pertanian regeneratif & melihat demo ekosistem AGRONEX REGEN.');
    $scenarios = [
        [
            'id' => 'soil',
            'icon' => '🌱',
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
                'Rekomendasi Aksi: Tambah kompos matang lokal + dolomit bertahap 150 g/lubang, lalu pupuk susulan presisi (hemat hingga 74% dibanding dosis berlebih).',
                'Evaluasi 7 Hari: Cek ulang pH & EC via SoilSense; uji lab tanah tetap dianjurkan tiap awal musim untuk karbon organik.',
            ],
            'quick_replies' => ['✅ Catat Aksi Kebun', '📊 Grafik pH 7 Hari', '👨‍🌾 Hubungi Pendamping'],
        ],
        [
            'id' => 'leaf',
            'icon' => '📸',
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
            'quick_replies' => ['🧪 Panduan Organik', '🌧️ Cek Prakiraan Cuaca', '📸 Kirim Foto Lagi'],
        ],
        [
            'id' => 'water',
            'icon' => '💧',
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
            'quick_replies' => ['🛑 STOP Darurat', '💧 Laporan Volume Air', '⏱️ Jadwal Otomatis'],
        ],
        [
            'id' => 'alert',
            'icon' => '🌦️',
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
            'quick_replies' => ['☀️ Detail Panel Surya', '📍 Peta 21 Titik GPS', '📋 Rekap Mingguan'],
        ],
    ];
@endphp

<section
    id="ai-whatsapp-bot"
    data-wa-bot-showcase
    data-wa-scenarios='@json($scenarios)'
    class="relative overflow-hidden bg-gradient-to-br from-[#071D15] via-[#0C2F21] to-[#081F17] py-20 text-white sm:py-24"
>
    {{-- Ambient Animated Background Glows --}}
    <div class="pointer-events-none absolute -left-24 top-12 h-80 w-80 rounded-full bg-[#25D366]/15 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-20 bottom-10 h-96 w-96 rounded-full bg-[#C5A36A]/15 blur-3xl"></div>
    <div class="pointer-events-none absolute inset-0 opacity-[0.07]" style="background-image: radial-gradient(circle at 1px 1px, #9ED197 1px, transparent 0); background-size: 30px 30px;"></div>

    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid items-center gap-12 lg:grid-cols-12">
            {{-- LEFT 6 COLS: SPECIAL HEADLINE, INTERACTIVE SCENARIO CONTROLS & WHATSAPP CTA --}}
            <div class="lg:col-span-6 space-y-6 reveal">
                <div class="inline-flex flex-wrap items-center gap-2.5 rounded-full border border-[#25D366]/40 bg-[#25D366]/12 px-4 py-1.5 backdrop-blur-xs">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="wa-pulse-ring absolute inline-flex h-full w-full rounded-full bg-[#25D366]"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-[#25D366]"></span>
                    </span>
                    <span class="font-mono text-[11px] font-extrabold uppercase tracking-wider text-[#8EF5B1]">
                        Tampilan Spesial · AI Bot AGRONEX di WhatsApp
                    </span>
                </div>

                <div>
                    <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-[2.65rem] leading-[1.1]">
                        Konsultasi Lahan, Cek Sensor &amp; Kontrol Irigasi
                        <span class="bg-gradient-to-r from-[#25D366] via-[#8EF5B1] to-[#E8D5B0] bg-clip-text text-transparent">
                            Langsung Lewat WhatsApp
                        </span>
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-[#CDE0D3] sm:text-base">
                        Petani tidak harus membuka dasbor rumit atau menginstal aplikasi berat. Cukup chat <strong class="text-white">AI Bot AGRONEX (Terra AI)</strong> di WhatsApp—kirim pertanyaan, foto daun, atau perintah irigasi, dan AI langsung memadukan data sensor <strong class="text-[#9ED197]">SoilSense, WaterSense, EnviroSense</strong> serta <strong class="text-[#E8D5B0]">kearifan lokal</strong> dalam hitungan detik.
                    </p>
                </div>

                {{-- 3 Crisp Feature Badges --}}
                <div class="grid grid-cols-3 gap-2.5">
                    <div class="rounded-2xl border border-white/12 bg-white/6 p-3.5 backdrop-blur-xs">
                        <p class="font-mono text-base font-extrabold text-[#25D366]">24/7</p>
                        <p class="mt-0.5 text-[11px] font-semibold text-white">Asisten Petani</p>
                        <p class="text-[10px] text-[#A8C4B4]">Langsung di WA</p>
                    </div>
                    <div class="rounded-2xl border border-white/12 bg-white/6 p-3.5 backdrop-blur-xs">
                        <p class="font-mono text-base font-extrabold text-[#E8D5B0]">Multi-Input</p>
                        <p class="mt-0.5 text-[11px] font-semibold text-white">Teks &amp; Foto</p>
                        <p class="text-[10px] text-[#A8C4B4]">Diagnosa Visual AI</p>
                    </div>
                    <div class="rounded-2xl border border-white/12 bg-white/6 p-3.5 backdrop-blur-xs">
                        <p class="font-mono text-base font-extrabold text-[#9ED197]">Live IoT</p>
                        <p class="mt-0.5 text-[11px] font-semibold text-white">Sensor &amp; STOP</p>
                        <p class="text-[10px] text-[#A8C4B4]">Interlock Aman</p>
                    </div>
                </div>

                {{-- Interactive Live Scenario Selector (Drives the Animated Phone) --}}
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between">
                        <p class="font-mono text-[11px] font-bold uppercase tracking-widest text-[#9ED197]">
                            Pilih Skenario Live Demo di Layar HP →
                        </p>
                        <button type="button" data-wa-replay class="inline-flex items-center gap-1 rounded-full border border-white/15 bg-white/8 px-3 py-1 text-[11px] font-bold text-[#E8D5B0] transition hover:bg-white/15 cursor-pointer">
                            <span>↻</span>
                            <span>Putar Ulang</span>
                        </button>
                    </div>

                    <div class="grid gap-2 sm:grid-cols-2">
                        @foreach($scenarios as $idx => $sc)
                            <button
                                type="button"
                                data-wa-scenario="{{ $idx }}"
                                class="group flex items-center gap-3 rounded-2xl border p-3 text-left transition cursor-pointer {{ $idx === 0 ? 'border-[#25D366] bg-[#25D366]/15 shadow-lg shadow-[#25D366]/10' : 'border-white/12 bg-white/5 hover:border-white/30 hover:bg-white/10' }}"
                            >
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#071D15]/80 text-lg border border-white/10">
                                    {{ $sc['icon'] }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs font-extrabold text-white truncate">{{ $sc['label'] }}</p>
                                    <p class="text-[10px] font-medium text-[#A8C4B4] truncate">{{ $sc['short'] }}</p>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Shimmering WhatsApp Primary CTA --}}
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a
                        href="{{ $waPrefill }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="wa-cta-shimmer relative overflow-hidden inline-flex items-center gap-3 rounded-full bg-[#25D366] px-6 py-3.5 text-sm font-extrabold text-[#062216] shadow-xl shadow-[#25D366]/25 transition hover:-translate-y-0.5 hover:bg-[#2EE372]"
                    >
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.59 5.95L0 24l6.33-1.66a11.84 11.84 0 005.72 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.44-8.42zM12.06 21.8h-.01a9.86 9.86 0 01-5.03-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.84 9.84 0 01-1.51-5.26c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 012.9 7c0 5.45-4.44 9.89-9.89 9.89zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/>
                        </svg>
                        <span>Chat AI Bot AGRONEX di WhatsApp</span>
                        <span>↗</span>
                    </a>

                    <span class="font-mono text-xs text-[#A8C4B4]">
                        Nomor Resmi: <strong class="text-white">{{ $whatsappDisplay }}</strong>
                    </span>
                </div>
            </div>

            {{-- RIGHT 6 COLS: ANIMATED REALISTIC SMARTPHONE WHATSAPP AI BOT STAGE --}}
            <div class="lg:col-span-6 relative flex justify-center reveal">
                {{-- Floating Orbiting Telemetry Cards (Desktop Showcase Flair) --}}
                <div class="wa-float-1 hidden sm:flex items-center gap-2.5 absolute -left-2 top-8 z-20 rounded-2xl border border-[#25D366]/35 bg-[#082118]/92 px-3.5 py-2.5 shadow-xl backdrop-blur-md">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#25D366]/20 text-sm">📡</span>
                    <div class="leading-tight">
                        <p class="font-mono text-[10px] font-bold text-[#8EF5B1]">SOILSENSE LIVE</p>
                        <p class="text-xs font-extrabold text-white">pH 6,40 · EC 455 µS/cm</p>
                    </div>
                </div>

                <div class="wa-float-2 hidden sm:flex items-center gap-2.5 absolute -right-2 top-24 z-20 rounded-2xl border border-[#C5A36A]/45 bg-[#082118]/92 px-3.5 py-2.5 shadow-xl backdrop-blur-md">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#C5A36A]/20 text-sm">🧠</span>
                    <div class="leading-tight">
                        <p class="font-mono text-[10px] font-bold text-[#E8D5B0]">TERRA AI ENGINE</p>
                        <p class="text-xs font-extrabold text-white">Respon &lt; 3 Detik</p>
                    </div>
                </div>

                <div class="wa-float-3 hidden sm:flex items-center gap-2.5 absolute -left-3 bottom-14 z-20 rounded-2xl border border-white/15 bg-[#082118]/92 px-3.5 py-2.5 shadow-xl backdrop-blur-md">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-[#174D37] text-sm">🛡️</span>
                    <div class="leading-tight">
                        <p class="font-mono text-[10px] font-bold text-[#9ED197]">VALIDASI PETANI</p>
                        <p class="text-xs font-extrabold text-white">Jujur &amp; Kontekstual</p>
                    </div>
                </div>

                {{-- Realistic Smartphone Frame --}}
                <div class="relative w-full max-w-[390px] rounded-[2.6rem] border-[6px] border-[#1D3E2F] bg-[#06150F] p-2 shadow-[0_25px_70px_-15px_rgba(0,0,0,0.75)] ring-1 ring-white/15">
                    {{-- Dynamic Island / Speaker Notch --}}
                    <div class="pointer-events-none absolute left-1/2 top-4 z-30 h-5 w-24 -translate-x-1/2 rounded-full bg-black/90 flex items-center justify-end pr-2">
                        <span class="h-2 w-2 rounded-full bg-[#174D37] ring-1 ring-[#25D366]/60"></span>
                    </div>

                    {{-- Inner Screen --}}
                    <div class="flex h-[560px] flex-col overflow-hidden rounded-[2.1rem] bg-[#ECE5DD]">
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
                                <span class="rounded-full bg-white/15 px-2 py-0.5 font-mono text-[9px] font-bold text-[#E8F4E6]">LIVE DEMO</span>
                            </div>
                        </div>

                        {{-- Animated WhatsApp Messages Viewport --}}
                        <div data-wa-chat-body class="wa-chat-wallpaper flex-1 overflow-y-auto px-3 py-3.5 space-y-2.5 text-[#13251D]">
                            {{-- Populated & animated dynamically by JS, with SSR fallback for initial render --}}
                            <div class="mx-auto w-fit rounded-full bg-white/85 px-3 py-0.5 text-[10px] font-semibold text-[#4D6257] shadow-2xs">
                                Hari ini · Terenkripsi End-to-End
                            </div>
                            <div class="ml-auto max-w-[85%] rounded-2xl rounded-tr-sm bg-[#D9FDD3] px-3 py-2 text-xs shadow-xs">
                                <p class="text-[10px] font-bold text-[#174D37]">Pak Hendra · Cijayana, Garut</p>
                                <p class="mt-0.5 leading-relaxed text-[#13251D]">Halo AGRONEX, pH tanah kebun semangka blok A pagi ini 5,90 dan EC masih 72 µS/cm. Bagusnya diapakan biar hemat pupuk?</p>
                                <p class="mt-1 text-right text-[9px] text-[#4D6257]">08:14 <span class="text-[#34B7F1] font-bold">✓✓</span></p>
                            </div>
                            <div class="mr-auto max-w-[92%] rounded-2xl rounded-tl-sm bg-white px-3 py-2.5 text-xs shadow-xs border border-[#174D37]/10">
                                <p class="text-[11px] font-extrabold text-[#174D37]">🌱 Analisis SoilSense + Terra AI (Mode Regeneratif)</p>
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
</section>
