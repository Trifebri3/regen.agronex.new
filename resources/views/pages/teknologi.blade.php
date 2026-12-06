@extends('layouts.app')

@section('title', 'Our Technology Ecosystem — Modular AIoT & Terra AI | AGRONEX REGEN')
@section('meta_description', 'Arsitektur teknologi modular AGRONEX REGEN: SoilSense, WaterSense, EnviroSense, EnergySense (Panel Surya), Terra AI (app.agronex.id), dan Regenerative System Explorer.')

@section('content')
    <section class="bg-mist-band py-16 sm:py-22 border-b border-[#174D37]/8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl space-y-5">
                <span class="inline-flex items-center gap-2 rounded-full bg-[#EDF3EC] px-3.5 py-1 text-xs font-bold text-[#174D37]">
                    Our Technology Ecosystem · Modular by Design. Integrated by Purpose.
                </span>
                <h1 class="text-4xl font-extrabold tracking-tight text-[#13251D] sm:text-5xl leading-[1.1]">
                    Teknologi yang Tumbuh Bersama Kebutuhan Lahan
                </h1>
                <p class="text-base leading-relaxed text-[#364F43] sm:text-lg">
                    Kami merancang teknologi untuk memahami lahan, bukan menggantikan kebijaksanaan petani yang merawatnya. Setiap modul bersifat portabel, hemat daya tenaga surya, tetap berjalan secara offline, dan dapat digabungkan dengan sistem otomatisasi.
                </p>
                <div class="flex flex-wrap gap-2 pt-1 text-xs font-semibold text-[#174D37]">
                    @foreach(['Modular', 'Interoperable', 'Scalable', 'Solar-Powered', 'Offline-Ready', 'Automation-Ready', 'Portable'] as $pill)
                        <span class="rounded-full border border-[#174D37]/15 bg-white px-3.5 py-1.5">{{ $pill }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Four Modular Units --}}
    <section class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#6F9D69]">Empat Modul Perangkat Lapangan</p>
                    <h2 class="mt-1 text-3xl font-extrabold text-[#13251D]">Klik Setiap Modul untuk Membuka Demo &amp; Simulasi</h2>
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                @foreach($modules as $mod)
                    <div class="flex flex-col justify-between rounded-3xl border border-[#174D37]/12 bg-white p-6 shadow-xs transition hover:border-[#174D37]/35 hover:shadow-md">
                        <div class="space-y-4">
                            <x-tech-illustration :type="$mod['route_param']" class="w-full h-36" />
                            <div class="flex items-center justify-between">
                                <span class="rounded-full px-3 py-1 text-xs font-bold" style="background-color: {{ $mod['badge_bg'] }}; color: {{ $mod['accent'] }};">
                                    {{ $mod['category'] }}
                                </span>
                                <span class="font-mono text-xs text-[#6F9D69]">/modul/{{ $mod['route_param'] }}</span>
                            </div>
                            <div>
                                <h3 class="text-2xl font-extrabold text-[#13251D]">{{ $mod['name'] }}</h3>
                                <p class="text-xs font-semibold text-[#6F9D69]">{{ $mod['subtitle'] }}</p>
                            </div>
                            <p class="text-sm leading-relaxed text-[#4D6257]">{{ $mod['summary'] }}</p>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($mod['variables'] as $v)
                                    <span class="rounded-lg bg-[#F8FAF7] px-2.5 py-1 text-[11px] font-medium text-[#2E463B] border border-[#174D37]/8">{{ $v['name'] }}</span>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-6 flex items-center justify-between border-t border-[#174D37]/10 pt-4">
                            <span class="text-xs font-medium text-[#5A7165]">Dilengkapi simulator interaktif &amp; bukti lapangan</span>
                            <a href="{{ route('modul.show', $mod['route_param']) }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#174D37] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#0F3526]">
                                <span>Buka {{ $mod['name'] }}</span>
                                <span>→</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Terra AI Section --}}
    <section id="terra" class="bg-mist-band py-16 sm:py-20 border-y border-[#174D37]/8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-10">
            <x-terra-switcher :terra="$terra" />

            <div class="rounded-3xl border border-[#174D37]/12 bg-white p-6 sm:p-8">
                <h3 class="text-xl font-bold text-[#13251D]">6 Pertanyaan yang Selalu Dijawab oleh Terra AI</h3>
                <p class="mt-1 text-sm text-[#4D6257]">Terra tidak berhenti memberi instruksi mentah—setiap rekomendasi disusun agar transparan, ilmiah, dan dapat divalidasi oleh petani maupun pendamping.</p>
                <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($terra['explainable_pillars'] as $idx => $q)
                        <div class="flex items-start gap-3 rounded-2xl bg-[#F8FAF7] p-4 border border-[#174D37]/8">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#174D37] font-mono text-xs font-bold text-white">{{ $idx + 1 }}</span>
                            <p class="text-xs font-semibold leading-relaxed text-[#13251D]">{{ $q }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Special Animated AI Bot AGRONEX on WhatsApp --}}
    <x-whatsapp-ai-showcase :whatsapp-url="$brand['whatsapp_url']" :whatsapp-display="$brand['whatsapp_display']" />

    {{-- 4-Layer Open Modular Architecture --}}
    <section class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="max-w-3xl">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#6F9D69]">Open Interoperable Architecture</p>
                <h2 class="mt-2 text-3xl font-extrabold text-[#13251D]">Bagaimana Perangkat Berbeda Disatukan Tanpa Mengunci Pengguna</h2>
                <p class="mt-2 text-sm leading-relaxed text-[#4D6257]">
                    Arsitektur teknis AGRONEX REGEN dibangun dalam empat lapis terbuka sehingga modul dapat terhubung dengan sensor maupun aktuator lain melalui standar komunikasi yang jelas (dengan verifikasi adapter dan protokol sebelum implementasi).
                </p>
            </div>

            <div class="grid gap-4 lg:grid-cols-4">
                @foreach($applications['architecture_layers'] as $layer)
                    <div class="rounded-3xl border border-[#174D37]/12 bg-white p-6 flex flex-col justify-between">
                        <div>
                            <span class="font-mono text-[11px] font-bold text-[#C5A36A]">{{ $layer['layer'] }}</span>
                            <h3 class="mt-2 text-base font-bold text-[#13251D]">{{ $layer['title'] }}</h3>
                            <ul class="mt-4 space-y-2">
                                @foreach($layer['items'] as $item)
                                    <li class="rounded-xl bg-[#F8FAF7] px-3 py-2 text-xs font-semibold text-[#174D37] border border-[#174D37]/8">{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Interactive Regenerative System Explorer --}}
    <section id="explorer" class="pb-16 sm:pb-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-system-explorer />
        </div>
    </section>
@endsection
