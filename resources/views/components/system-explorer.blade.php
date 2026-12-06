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
