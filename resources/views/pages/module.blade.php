@extends('layouts.app')

@section('title', $module['name'].' — '.$module['subtitle'].' | AGRONEX REGEN')
@section('meta_description', $module['summary'])

@section('content')
    {{-- Module Quick Switcher Bar --}}
    <div class="border-b border-[#174D37]/10 bg-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center gap-2">
                @foreach($allModules as $key => $item)
                    <a
                        href="{{ route('modul.show', $item['route_param']) }}"
                        class="rounded-full px-4 py-1.5 text-xs font-semibold transition {{ $module['slug'] === $key ? 'bg-[#174D37] text-white shadow-xs' : 'bg-[#F8FAF7] text-[#364F43] hover:bg-[#EDF3EC]' }}"
                    >
                        {{ $item['name'] }}
                    </a>
                @endforeach
            </div>
            <a href="{{ $terra['app_url'] }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-[#174D37] hover:underline">
                Hubungkan ke Panel Kontrol app.agronex.id ↗
            </a>
        </div>
    </div>

    {{-- Module Hero --}}
    <section class="relative overflow-hidden bg-mist-band py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7 space-y-5">
                    <div class="inline-flex flex-wrap items-center gap-2">
                        <span class="rounded-full px-3.5 py-1 text-xs font-bold" style="background-color: {{ $module['badge_bg'] }}; color: {{ $module['accent'] }};">
                            {{ $module['category'] }}
                        </span>
                        <span class="rounded-full border border-[#174D37]/15 bg-white px-3 py-1 text-[11px] font-semibold text-[#4D6257]">
                            Modular · Offline-Ready · Upgradable
                        </span>
                    </div>

                    <h1 class="text-4xl font-extrabold tracking-tight text-[#13251D] sm:text-5xl">
                        {{ $module['name'] }} — <span style="color: {{ $module['accent'] }};">{{ $module['subtitle'] }}</span>
                    </h1>

                    <p class="text-base leading-relaxed text-[#334A3F] sm:text-lg">
                        {{ $module['summary'] }}
                    </p>

                    {{-- Explicit Positioning Philosophy Callout --}}
                    <div class="rounded-2xl border-l-4 bg-white p-5 shadow-xs" style="border-color: {{ $module['accent'] }};">
                        <p class="text-[11px] font-bold uppercase tracking-widest text-[#6F9D69]">Posisi Modul dalam Ekosistem Regeneratif</p>
                        <p class="mt-1.5 text-sm leading-relaxed text-[#263C31]">
                            {{ $module['tool_philosophy'] }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3 pt-1">
                        <a href="#simulasi" class="inline-flex items-center gap-2 rounded-full bg-[#174D37] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#0F3526]">
                            <span>Coba Demo &amp; Simulasi Interaktif</span>
                            <span>↓</span>
                        </a>
                        <a href="{{ route('teknologi') }}#explorer" class="inline-flex items-center gap-2 rounded-full border border-[#174D37]/25 bg-white px-5 py-3 text-sm font-semibold text-[#174D37] transition hover:bg-[#EDF3EC]">
                            <span>Rangkai di System Explorer</span>
                        </a>
                    </div>
                </div>

                {{-- Animated Technical Schematic Card --}}
                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-3xl border border-[#174D37]/12 bg-[#0F3526] p-6 text-white shadow-xl">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-mono font-semibold text-[#9ED197]">AGRONEX · {{ strtoupper($module['name']) }} NODE</span>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-2.5 py-0.5 text-[11px] text-[#E8D5B0]">
                                <span class="h-2 w-2 rounded-full bg-[#9ED197] animate-pulse"></span>
                                Active Telemetry
                            </span>
                        </div>

                        {{-- Animated SVG Architecture Flow --}}
                        <div class="my-5 rounded-2xl border border-white/10 bg-white/5 p-4">
                            <svg viewBox="0 0 360 150" class="w-full h-auto" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Diagram alur kerja {{ $module['name'] }}">
                                {{-- Flow Lines --}}
                                <path d="M88 75 H146" stroke="#9ED197" stroke-width="2.5" class="animate-flow"/>
                                <path d="M214 75 H272" stroke="#E8D5B0" stroke-width="2.5" class="animate-flow"/>

                                {{-- Node 1: Field Sensor / PV --}}
                                <rect x="10" y="34" width="78" height="82" rx="14" fill="#174D37" stroke="#9ED197" stroke-width="1.5"/>
                                <text x="49" y="68" text-anchor="middle" fill="#FFFFFF" font-size="11" font-weight="700">
                                    {{ $module['slug'] === 'energy' ? 'Solar PV' : $module['name'] }}
                                </text>
                                <text x="49" y="85" text-anchor="middle" fill="#BBD0C2" font-size="9">
                                    {{ $module['slug'] === 'energy' ? 'MPPT + LiFePO4' : 'Field Probe' }}
                                </text>
                                <circle cx="49" cy="100" r="3" fill="#9ED197"/>

                                {{-- Node 2: Edge / Offline Processor --}}
                                <rect x="146" y="34" width="68" height="82" rx="14" fill="#1B563E" stroke="#E8D5B0" stroke-width="1.5"/>
                                <text x="180" y="68" text-anchor="middle" fill="#FFFFFF" font-size="11" font-weight="700">Edge AIoT</text>
                                <text x="180" y="84" text-anchor="middle" fill="#E8D5B0" font-size="8.5">ESP32 · LoRa</text>
                                <text x="180" y="98" text-anchor="middle" fill="#BBD0C2" font-size="8">Offline-Ready</text>

                                {{-- Node 3: Terra AI / Actuator --}}
                                <rect x="272" y="34" width="78" height="82" rx="14" fill="#C5A36A" fill-opacity="0.2" stroke="#C5A36A" stroke-width="1.5"/>
                                <text x="311" y="68" text-anchor="middle" fill="#FFFFFF" font-size="11" font-weight="700">
                                    {{ $module['slug'] === 'energy' ? 'AIoT + Pump' : 'Terra AI' }}
                                </text>
                                <text x="311" y="85" text-anchor="middle" fill="#E8D5B0" font-size="8.5">
                                    {{ $module['slug'] === 'energy' ? '24/7 Off-Grid' : 'Keputusan' }}
                                </text>
                                <text x="311" y="99" text-anchor="middle" fill="#DCE8DF" font-size="8">Regeneratif</text>
                            </svg>
                        </div>

                        <div class="overflow-hidden rounded-2xl aspect-[16/9] border border-white/10">
                            <img src="{{ asset(ltrim($module['image'], '/')) }}" alt="Visualisasi lapangan {{ $module['name'] }}" class="h-full w-full object-cover">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- INTERACTIVE LIVE SIMULATOR & DEMO --}}
    <section id="simulasi" class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div data-module-simulator="{{ $module['slug'] }}" class="rounded-3xl border border-[#174D37]/15 bg-white p-6 shadow-md sm:p-8 lg:p-10">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <span class="inline-flex items-center gap-2 rounded-full bg-[#EDF3EC] px-3 py-1 text-xs font-bold text-[#174D37]">
                            <span class="h-2 w-2 rounded-full bg-[#6F9D69] animate-pulse"></span>
                            Interactive Lab Demo · Simulasi {{ $module['name'] }} + Terra AI
                        </span>
                        <h2 class="mt-2.5 text-2xl font-extrabold text-[#13251D] sm:text-3xl">
                            @if($module['slug'] === 'soilsense')
                                Simulasikan Kondisi Tanah &amp; Lihat Rekomendasi Regeneratif
                            @elseif($module['slug'] === 'water')
                                Simulasikan Kualitas Air &amp; Respons Pengelolaan Irigasi
                            @elseif($module['slug'] === 'enviro')
                                Simulasikan Mikroklimat, Hitung VPD &amp; Deteksi Risiko Cuaca
                            @else
                                Kalkulator Daya Panel Surya untuk AIoT hingga Pompa Irigasi
                            @endif
                        </h2>
                    </div>

                    @if($module['slug'] === 'soilsense')
                        <div class="flex flex-wrap gap-2">
                            <button type="button" data-soil-preset="before-garut" class="rounded-full border border-[#C5A36A] bg-[#F7F1E3] px-3.5 py-1.5 text-xs font-semibold text-[#7A591C] transition hover:bg-[#EFE2C6] cursor-pointer">
                                Muat Data Baseline Garut (Before)
                            </button>
                            <button type="button" data-soil-preset="after-garut" class="rounded-full border border-[#174D37] bg-[#EDF3EC] px-3.5 py-1.5 text-xs font-semibold text-[#174D37] transition hover:bg-[#DCE9D9] cursor-pointer">
                                Muat Data Pulih Garut (After)
                            </button>
                        </div>
                    @endif
                </div>

                <div class="mt-8 grid gap-8 lg:grid-cols-12">
                    {{-- Controls Column --}}
                    <div class="lg:col-span-6 space-y-5 rounded-2xl bg-[#F8FAF7] p-5 border border-[#174D37]/10">
                        @if($module['slug'] === 'soilsense')
                            <div>
                                <div class="flex justify-between text-sm font-semibold">
                                    <label for="sim-ph" class="text-[#13251D]">Derajat Keasaman (pH Tanah)</label>
                                    <span data-val="ph" class="font-mono text-[#174D37]">6.4</span>
                                </div>
                                <input id="sim-ph" data-sim="ph" type="range" min="4.0" max="8.5" step="0.1" value="6.4" class="regen-slider mt-2 w-full">
                                <div class="mt-1 flex justify-between text-[11px] text-[#5A7165]"><span>4,0 (Masam)</span><span>6,2–6,8 (Ideal)</span><span>8,5 (Basa)</span></div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm font-semibold">
                                    <label for="sim-moist" class="text-[#13251D]">Kelembapan Tanah (% VWC)</label>
                                    <span data-val="moisture" class="font-mono text-[#174D37]">58%</span>
                                </div>
                                <input id="sim-moist" data-sim="moisture" type="range" min="10" max="95" step="1" value="58" class="regen-slider mt-2 w-full">
                                <div class="mt-1 flex justify-between text-[11px] text-[#5A7165]"><span>10% (Kering)</span><span>45–70% (Optimal)</span><span>95% (Jenuh)</span></div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm font-semibold">
                                    <label for="sim-ec" class="text-[#13251D]">Electrical Conductivity (EC)</label>
                                    <span data-val="ec" class="font-mono text-[#174D37]">455 µS/cm</span>
                                </div>
                                <input id="sim-ec" data-sim="ec" type="range" min="30" max="1600" step="10" value="455" class="regen-slider mt-2 w-full">
                            </div>
                            <div>
                                <div class="flex justify-between text-sm font-semibold">
                                    <label for="sim-n" class="text-[#13251D]">Indikator Nitrogen (N)</label>
                                    <span data-val="nitrogen" class="font-mono text-[#174D37]">56 mg/kg</span>
                                </div>
                                <input id="sim-n" data-sim="nitrogen" type="range" min="0" max="150" step="1" value="56" class="regen-slider mt-2 w-full">
                            </div>

                        @elseif($module['slug'] === 'water')
                            <div>
                                <div class="flex justify-between text-sm font-semibold">
                                    <label for="sim-wph" class="text-[#13251D]">pH Air Irigasi / Larutan Nutrisi</label>
                                    <span data-val="wph" class="font-mono text-[#14585A]">6.2</span>
                                </div>
                                <input id="sim-wph" data-sim="wph" type="range" min="4.0" max="9.0" step="0.1" value="6.2" class="regen-slider mt-2 w-full">
                            </div>
                            <div>
                                <div class="flex justify-between text-sm font-semibold">
                                    <label for="sim-tds" class="text-[#13251D]">TDS / Kepekatan Nutrisi</label>
                                    <span data-val="tds" class="font-mono text-[#14585A]">820 ppm</span>
                                </div>
                                <input id="sim-tds" data-sim="tds" type="range" min="50" max="2000" step="10" value="820" class="regen-slider mt-2 w-full">
                            </div>
                            <div>
                                <div class="flex justify-between text-sm font-semibold">
                                    <label for="sim-turb" class="text-[#13251D]">Kekeruhan Air (Turbidity)</label>
                                    <span data-val="turbidity" class="font-mono text-[#14585A]">12 NTU</span>
                                </div>
                                <input id="sim-turb" data-sim="turbidity" type="range" min="0" max="150" step="1" value="12" class="regen-slider mt-2 w-full">
                            </div>
                            <div>
                                <div class="flex justify-between text-sm font-semibold">
                                    <label for="sim-do" class="text-[#13251D]">Dissolved Oxygen (DO)</label>
                                    <span data-val="do" class="font-mono text-[#14585A]">6.8 mg/L</span>
                                </div>
                                <input id="sim-do" data-sim="do" type="range" min="2.0" max="12.0" step="0.1" value="6.8" class="regen-slider mt-2 w-full">
                            </div>

                        @elseif($module['slug'] === 'enviro')
                            <div class="flex items-center justify-between rounded-xl bg-[#EDF3EC] px-4 py-2.5">
                                <span class="text-xs font-semibold text-[#174D37]">Kalkulasi Real-Time Vapor Pressure Deficit (VPD)</span>
                                <span data-val="vpd" class="font-mono text-sm font-extrabold text-[#174D37]">1.12 kPa</span>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm font-semibold">
                                    <label for="sim-temp" class="text-[#13251D]">Suhu Udara Tajuk</label>
                                    <span data-val="temp" class="font-mono text-[#174D37]">26.5 °C</span>
                                </div>
                                <input id="sim-temp" data-sim="temp" type="range" min="12" max="42" step="0.5" value="26.5" class="regen-slider mt-2 w-full">
                            </div>
                            <div>
                                <div class="flex justify-between text-sm font-semibold">
                                    <label for="sim-rh" class="text-[#13251D]">Kelembapan Udara (RH)</label>
                                    <span data-val="rh" class="font-mono text-[#174D37]">68% RH</span>
                                </div>
                                <input id="sim-rh" data-sim="rh" type="range" min="25" max="98" step="1" value="68" class="regen-slider mt-2 w-full">
                            </div>
                            <div>
                                <div class="flex justify-between text-sm font-semibold">
                                    <label for="sim-lux" class="text-[#13251D]">Intensitas Cahaya</label>
                                    <span data-val="lux" class="font-mono text-[#174D37]">32.000 Lux</span>
                                </div>
                                <input id="sim-lux" data-sim="lux" type="range" min="1000" max="80000" step="1000" value="32000" class="regen-slider mt-2 w-full">
                            </div>
                            <div>
                                <div class="flex justify-between text-sm font-semibold">
                                    <label for="sim-rain" class="text-[#13251D]">Curah Hujan Lokal</label>
                                    <span data-val="rain" class="font-mono text-[#174D37]">0 mm/jam</span>
                                </div>
                                <input id="sim-rain" data-sim="rain" type="range" min="0" max="60" step="1" value="0" class="regen-slider mt-2 w-full">
                            </div>

                        @else
                            <div>
                                <label for="sim-profile" class="block text-sm font-semibold text-[#13251D]">Pilih Profil Beban Lapangan</label>
                                <select id="sim-profile" data-sim="profile" class="mt-2 w-full rounded-xl border border-[#174D37]/20 bg-white px-3.5 py-2.5 text-sm font-medium text-[#13251D]">
                                    <option value="node">Node Sensor AIoT (Soil + Enviro + LoRa)</option>
                                    <option value="drip" selected>AIoT + Solenoid Valve Irigasi Tetes</option>
                                    <option value="pump">AIoT + Pompa Air DC Tenaga Surya (1 Ha)</option>
                                    <option value="industrial">Stasiun Gateway &amp; Pompa Lahan &gt;30 Ha (Pamarican)</option>
                                </select>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm font-semibold">
                                    <label for="sim-sun" class="text-[#13251D]">Rata-rata Penyinaran Efektif (Peak Sun Hours)</label>
                                    <span data-val="sun" class="font-mono text-[#9E7428]">4.5 jam/hari</span>
                                </div>
                                <input id="sim-sun" data-sim="sun" type="range" min="2.5" max="6.5" step="0.5" value="4.5" class="regen-slider mt-2 w-full">
                            </div>
                            <div>
                                <div class="flex justify-between text-sm font-semibold">
                                    <label for="sim-days" class="text-[#13251D]">Cadangan Otonomi Cuaca Mendung</label>
                                    <span data-val="days" class="font-mono text-[#9E7428]">3 hari mendung</span>
                                </div>
                                <input id="sim-days" data-sim="days" type="range" min="1" max="5" step="1" value="3" class="regen-slider mt-2 w-full">
                            </div>

                            <div class="grid grid-cols-2 gap-3 pt-2">
                                <div class="rounded-xl bg-white p-3.5 border border-[#174D37]/10">
                                    <p class="text-[11px] text-[#5A7165]">Kebutuhan Energi</p>
                                    <p data-out="wh" class="mt-0.5 font-mono text-base font-bold text-[#13251D]">140 Wh/hari</p>
                                </div>
                                <div class="rounded-xl bg-white p-3.5 border border-[#174D37]/10">
                                    <p class="text-[11px] text-[#5A7165]">Panel Surya Minimal</p>
                                    <p data-out="wp" class="mt-0.5 font-mono text-base font-bold text-[#9E7428]">50 Wp</p>
                                </div>
                                <div class="rounded-xl bg-white p-3.5 border border-[#174D37]/10">
                                    <p class="text-[11px] text-[#5A7165]">Kapasitas Baterai</p>
                                    <p data-out="ah" class="mt-0.5 font-mono text-sm font-bold text-[#174D37]">45 Ah (12,8V)</p>
                                </div>
                                <div class="rounded-xl bg-white p-3.5 border border-[#174D37]/10">
                                    <p class="text-[11px] text-[#5A7165]">Estimasi Panen Surya</p>
                                    <p data-out="yield" class="mt-0.5 font-mono text-base font-bold text-[#174D37]">~169 Wh/hari</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Live Terra Output Column --}}
                    <div class="lg:col-span-6 flex flex-col justify-between rounded-2xl border border-[#174D37]/12 bg-[#EDF3EC]/45 p-6">
                        <div class="space-y-5">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-widest text-[#6F9D69]">Indeks Evaluasi Simulasi</p>
                                    <p data-sim-status class="mt-0.5 text-lg font-extrabold text-[#174D37]">Sehat / Stabil</p>
                                </div>
                                <div class="text-right">
                                    <span data-sim-score class="font-mono text-4xl font-extrabold text-[#174D37]">92</span>
                                    <span class="font-mono text-xs text-[#5A7165]">/100</span>
                                </div>
                            </div>

                            <div class="h-3 w-full overflow-hidden rounded-full bg-[#DCE7DA]">
                                <div data-sim-bar class="h-full rounded-full bg-gradient-to-r from-[#6F9D69] to-[#174D37] transition-all duration-300" style="width: 92%;"></div>
                            </div>

                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-[#174D37]">Rekomendasi Kontekstual Terra AI:</p>
                                <ul data-sim-actions class="mt-3 space-y-2.5"></ul>
                            </div>
                        </div>

                        <div class="mt-6 border-t border-[#174D37]/10 pt-4 text-xs text-[#4D6257]">
                            Simulasi edukatif ini menggambarkan alur pembacaan {{ $module['name'] }} menuju keputusan regeneratif di <a href="{{ $terra['app_url'] }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#174D37] underline">app.agronex.id</a>. Validasi langsung bersama petani dan pendamping tetap menjadi penentu utama di lapangan.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- HOW IT WORKS + VARIABLES + FIELD EVIDENCE --}}
    <section class="pb-16 sm:pb-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-14">
            {{-- 4-Step Workflow --}}
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#6F9D69]">Cara Kerja Sistem</p>
                <h2 class="mt-2 text-2xl font-extrabold text-[#13251D] sm:text-3xl">Alur {{ $module['name'] }} Menuju Keputusan Regeneratif</h2>
                <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($module['workflow'] as $wf)
                        <div class="rounded-2xl border border-[#174D37]/10 bg-white p-5">
                            <span class="font-mono text-xs font-bold text-[#C5A36A]">LANGKAH {{ $wf['step'] }}</span>
                            <h3 class="mt-2 text-base font-bold text-[#13251D]">{{ $wf['title'] }}</h3>
                            <p class="mt-1.5 text-xs leading-relaxed text-[#4D6257]">{{ $wf['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Variables & Regenerative Value --}}
            <div class="grid gap-8 lg:grid-cols-12">
                <div class="lg:col-span-7 rounded-3xl border border-[#174D37]/12 bg-white p-6 sm:p-8">
                    <h3 class="text-xl font-bold text-[#13251D]">Variabel &amp; Spesifikasi yang Dipantau</h3>
                    <div class="mt-5 divide-y divide-[#174D37]/10">
                        @foreach($module['variables'] as $var)
                            <div class="py-3.5 first:pt-0 last:pb-0">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="text-sm font-bold text-[#13251D]">{{ $var['name'] }}</p>
                                    <span class="rounded-full bg-[#F8FAF7] px-2.5 py-0.5 font-mono text-[11px] font-semibold text-[#174D37] border border-[#174D37]/10">
                                        {{ $var['range'] }} · {{ $var['unit'] }}
                                    </span>
                                </div>
                                <p class="mt-1 text-xs leading-relaxed text-[#4D6257]">{{ $var['role'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-5 space-y-6">
                    <div class="rounded-3xl border border-[#174D37]/12 bg-[#EDF3EC]/60 p-6 sm:p-8">
                        <h3 class="text-xl font-bold text-[#13251D]">Kontribusi untuk Pertanian Regeneratif</h3>
                        <ul class="mt-4 space-y-3">
                            @foreach($module['regenerative_values'] as $val)
                                <li class="flex items-start gap-2.5 text-sm leading-relaxed text-[#263C31]">
                                    <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#174D37]"></span>
                                    <span>{{ $val }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="rounded-3xl border border-[#C5A36A]/40 bg-[#F7F1E3]/70 p-6 text-xs leading-relaxed text-[#4B3A1B]">
                        <p class="font-bold uppercase tracking-wider text-[#7A591C]">Kejujuran Metodologi &amp; Batasan Sensor</p>
                        <p class="mt-2">{{ $module['lab_note'] }}</p>
                    </div>
                </div>
            </div>

            {{-- Field Evidence Card --}}
            <div class="rounded-3xl bg-[#0F3526] p-6 text-white sm:p-8 lg:p-10">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <span class="rounded-full bg-[#9ED197]/20 px-3 py-1 text-xs font-semibold text-[#9ED197]">Bukti &amp; Konteks Validasi Lapangan</span>
                        <h3 class="mt-3 text-2xl font-bold">{{ $module['field_evidence']['title'] }}</h3>
                        <p class="mt-1 text-xs text-[#BBD0C2]">{{ $module['field_evidence']['duration'] }} · <strong class="text-[#E8D5B0]">{{ $module['field_evidence']['highlight'] }}</strong></p>
                    </div>
                    <a href="{{ route('dampak') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-white/10 px-4 py-2 text-xs font-semibold text-white transition hover:bg-white/20">
                        <span>Lihat di Impact Observatory</span>
                        <span>→</span>
                    </a>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($module['field_evidence']['metrics'] as $m)
                        <div class="rounded-2xl border border-white/12 bg-white/6 p-4">
                            <p class="text-xs font-semibold text-[#9ED197]">{{ $m['label'] }}</p>
                            <div class="mt-2 flex items-baseline gap-2 font-mono">
                                <span class="text-xs text-[#C4D8CA] line-through opacity-75">{{ $m['before'] }}</span>
                                <span class="text-lg font-extrabold text-white">{{ $m['after'] }}</span>
                            </div>
                            <p class="mt-1.5 text-[11px] text-[#E8D5B0]">{{ $m['delta'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs text-[#BBD0C2]">Terintegrasi dengan:</span>
                        @foreach($module['integrations'] as $int)
                            <a href="{{ route('aplikasi') }}" class="rounded-full border border-white/15 bg-white/5 px-3 py-1 text-xs font-medium text-white hover:bg-white/15">{{ $int }}</a>
                        @endforeach
                    </div>
                    <a href="{{ route('tim') }}#kolaborasi" class="text-xs font-bold text-[#E8D5B0] hover:underline">Diskusikan Implementasi {{ $module['name'] }} →</a>
                </div>
            </div>
        </div>
    </section>
@endsection
