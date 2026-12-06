<div data-system-explorer class="rounded-3xl border border-[#174D37]/12 bg-white p-6 shadow-sm sm:p-8 lg:p-10">
    <div class="max-w-3xl">
        <span class="inline-flex items-center gap-2 rounded-full bg-[#EDF3EC] px-3 py-1 text-xs font-semibold text-[#174D37]">
            Interactive Concept · Modular Configurator
        </span>
        <h3 class="mt-3 text-2xl font-bold tracking-tight text-[#13251D] sm:text-3xl">
            Regenerative System Explorer — Rangkai Sistem Sesuai Kebutuhan Lahan
        </h3>
        <p class="mt-2 text-sm leading-relaxed text-[#4D6257]">
            Perangkat AGRONEX REGEN tidak harus dibeli sekaligus. Pilih skenario implementasi, lalu nyalakan atau matikan modul teknologi untuk melihat bagaimana ekosistem bekerja bersama.
        </p>
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-7 space-y-6">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-[#6F9D69]">1. Pilih Aplikasi Utama</p>
                <div class="mt-3 grid gap-2.5 sm:grid-cols-2">
                    <button type="button" data-explorer-app="drip-irrigation" class="rounded-2xl border px-4 py-3 text-left text-sm font-semibold transition cursor-pointer">
                        01. Smart Drip Irrigation
                    </button>
                    <button type="button" data-explorer-app="hydroponics" class="rounded-2xl border px-4 py-3 text-left text-sm font-semibold transition cursor-pointer">
                        02. Smart Hydroponics
                    </button>
                    <button type="button" data-explorer-app="microgreen" class="rounded-2xl border px-4 py-3 text-left text-sm font-semibold transition cursor-pointer">
                        03. Smart Microgreen
                    </button>
                    <button type="button" data-explorer-app="water-treatment" class="rounded-2xl border px-4 py-3 text-left text-sm font-semibold transition cursor-pointer">
                        04. Smart Water Treatment
                    </button>
                    <button type="button" data-explorer-app="greenhouse" class="rounded-2xl border px-4 py-3 text-left text-sm font-semibold transition cursor-pointer">
                        05. Smart Greenhouse
                    </button>
                    <button type="button" data-explorer-app="agroforestry" class="rounded-2xl border px-4 py-3 text-left text-sm font-semibold transition cursor-pointer">
                        06. Regenerative Agroforestry
                    </button>
                </div>
            </div>

            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-[#6F9D69]">2. Tentukan Modul yang Diintegrasikan (Klik untuk Toggle)</p>
                <div class="mt-3 grid gap-2.5 sm:grid-cols-2">
                    @foreach([
                        ['id' => 'soilsense', 'name' => 'SoilSense', 'sub' => 'Sensor pH, kelembapan, EC, N-P-K'],
                        ['id' => 'water', 'name' => 'WaterSense', 'sub' => 'Sensor pH air, TDS, DO, debit & level'],
                        ['id' => 'enviro', 'name' => 'EnviroSense', 'sub' => 'Sensor suhu, RH, cahaya, hujan, angin'],
                        ['id' => 'energy', 'name' => 'EnergySense (Solar)', 'sub' => 'Panel surya & baterai LiFePO4 off-grid'],
                        ['id' => 'terra', 'name' => 'Terra AI', 'sub' => 'Analisis kontekstual & rekomendasi'],
                        ['id' => 'actuator', 'name' => 'Actuator & Control', 'sub' => 'Pompa, solenoid valve, fan, misting'],
                    ] as $mod)
                        <button type="button" data-explorer-mod="{{ $mod['id'] }}" class="flex items-center justify-between gap-3 rounded-2xl border p-3.5 text-left transition cursor-pointer">
                            <div>
                                <p class="text-sm font-bold">{{ $mod['name'] }}</p>
                                <p class="text-xs opacity-80">{{ $mod['sub'] }}</p>
                            </div>
                            <span data-mod-check class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-xs font-bold">✓</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 flex flex-col justify-between rounded-3xl bg-[#0F3526] p-6 text-white">
            <div class="space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#9ED197]">3. Konfigurasi Sistem</span>
                    <span data-explorer-count class="rounded-full bg-white/10 px-3 py-1 font-mono text-xs font-semibold text-[#E8D5B0]">4 modul aktif</span>
                </div>
                <h4 data-explorer-title class="text-xl font-bold text-white">Smart Drip Irrigation</h4>
                <p data-explorer-desc class="text-xs leading-relaxed text-[#DCE8DF]"></p>

                {{-- Live Reactive SVG System Blueprint (Nodes light up as modules are toggled) --}}
                <div class="overflow-hidden rounded-2xl border border-white/15 bg-[#081D15] p-3">
                    <div class="mb-1.5 flex items-center justify-between text-[10px] font-mono">
                        <span class="font-bold uppercase tracking-wider text-[#9ED197]">Skema Interkoneksi Live</span>
                        <span class="text-[#C4D8CA]">Aktif = Terang</span>
                    </div>
                    <svg viewBox="0 0 380 156" class="w-full h-auto" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Diagram interkoneksi modul sistem AGRONEX REGEN">
                        {{-- Animated Connector Lines to Terra AI Hub --}}
                        <path data-diagram-link="soilsense" d="M98 32 H138 V78 H148" stroke="#8EF5B1" stroke-width="2.2" class="animate-flow transition-opacity duration-300"/>
                        <path data-diagram-link="water" d="M98 78 H148" stroke="#7DE2E5" stroke-width="2.2" class="animate-flow transition-opacity duration-300"/>
                        <path data-diagram-link="enviro" d="M98 124 H138 V78 H148" stroke="#9ED197" stroke-width="2.2" class="animate-flow transition-opacity duration-300"/>
                        <path data-diagram-link="energy" d="M190 42 V54" stroke="#F0C97D" stroke-width="2.2" class="animate-flow transition-opacity duration-300"/>
                        <path data-diagram-link="actuator" d="M234 78 H274" stroke="#C5A36A" stroke-width="2.5" class="animate-flow transition-opacity duration-300"/>

                        {{-- Left Sensor Nodes --}}
                        <g data-diagram-node="soilsense" class="transition-opacity duration-300">
                            <rect x="8" y="16" width="90" height="32" rx="9" fill="#174D37" stroke="#8EF5B1" stroke-width="1.5"/>
                            <text x="18" y="31" fill="#FFFFFF" font-family="sans-serif" font-size="9.5" font-weight="800">SoilSense</text>
                            <text x="18" y="42" fill="#BBD0C2" font-family="monospace" font-size="7.5">pH · EC · NPK</text>
                        </g>
                        <g data-diagram-node="water" class="transition-opacity duration-300">
                            <rect x="8" y="62" width="90" height="32" rx="9" fill="#14585A" stroke="#7DE2E5" stroke-width="1.5"/>
                            <text x="18" y="77" fill="#FFFFFF" font-family="sans-serif" font-size="9.5" font-weight="800">WaterSense</text>
                            <text x="18" y="88" fill="#BCE3E2" font-family="monospace" font-size="7.5">pH · TDS · Debit</text>
                        </g>
                        <g data-diagram-node="enviro" class="transition-opacity duration-300">
                            <rect x="8" y="108" width="90" height="32" rx="9" fill="#2E6244" stroke="#9ED197" stroke-width="1.5"/>
                            <text x="18" y="123" fill="#FFFFFF" font-family="sans-serif" font-size="9.5" font-weight="800">EnviroSense</text>
                            <text x="18" y="134" fill="#C4D8CA" font-family="monospace" font-size="7.5">RH · VPD · Hujan</text>
                        </g>

                        {{-- Top Solar Energy Node --}}
                        <g data-diagram-node="energy" class="transition-opacity duration-300">
                            <rect x="142" y="10" width="96" height="32" rx="9" fill="#5A4216" stroke="#F0C97D" stroke-width="1.5"/>
                            <text x="155" y="25" fill="#F6E9D2" font-family="sans-serif" font-size="9.5" font-weight="800">EnergySense</text>
                            <text x="155" y="36" fill="#E8D5B0" font-family="monospace" font-size="7.5">Solar LiFePO4</text>
                        </g>

                        {{-- Center Terra AI Hub --}}
                        <g data-diagram-node="terra" class="transition-opacity duration-300">
                            <rect x="148" y="54" width="86" height="50" rx="12" fill="#0F3526" stroke="#25D366" stroke-width="2"/>
                            <text x="167" y="75" fill="#FFFFFF" font-family="sans-serif" font-size="11" font-weight="900">Terra AI</text>
                            <text x="160" y="90" fill="#8EF5B1" font-family="monospace" font-size="7.5">EDGE &amp; CLOUD</text>
                        </g>

                        {{-- Right Actuator Node --}}
                        <g data-diagram-node="actuator" class="transition-opacity duration-300">
                            <rect x="274" y="54" width="98" height="50" rx="12" fill="#1D4433" stroke="#C5A36A" stroke-width="1.8"/>
                            <text x="286" y="74" fill="#FFFFFF" font-family="sans-serif" font-size="9.5" font-weight="800">Actuator</text>
                            <text x="286" y="86" fill="#E8D5B0" font-family="monospace" font-size="7.5">Pompa · Valve</text>
                            <text x="286" y="96" fill="#C4D8CA" font-family="monospace" font-size="7.5">Fan · Misting</text>
                        </g>

                        {{-- Bottom Field Output Label --}}
                        <rect x="148" y="120" width="224" height="22" rx="8" fill="#174D37" fill-opacity="0.5"/>
                        <text x="160" y="134" fill="#DCE8DF" font-family="monospace" font-size="8" font-weight="700">OUTPUT: IRIGASI · NUTRISI · PEMULIHAN TANAH</text>
                    </svg>
                </div>

                <div data-explorer-list class="space-y-2 pt-1"></div>

                <div class="rounded-2xl border border-white/10 bg-white/5 p-4 space-y-2 text-xs">
                    <p><strong class="text-[#E8D5B0]">Profil Energi:</strong> <span data-explorer-power class="text-[#DCE8DF]"></span></p>
                    <p><strong class="text-[#9ED197]">Dampak Utama:</strong> <span data-explorer-benefit class="text-[#DCE8DF]"></span></p>
                </div>
            </div>

            <div class="mt-6 space-y-3 border-t border-white/10 pt-4">
                <p class="text-[11px] leading-relaxed text-[#9BB4A3]">
                    * Konfigurasi ini merupakan simulasi konsep. Kompatibilitas sensor, aktuator pihak ketiga, dan kebutuhan teknis lokasi tetap diverifikasi sebelum implementasi.
                </p>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('tim') }}#kolaborasi" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-full bg-[#C5A36A] px-4 py-2.5 text-xs font-bold text-[#0F3526] transition hover:bg-[#D8B982]">
                        <span>Konsultasi Konfigurasi Ini</span>
                        <span>→</span>
                    </a>
                    <a href="https://app.agronex.id" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center rounded-full border border-white/25 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-white/10">
                        Coba di App ↗
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
