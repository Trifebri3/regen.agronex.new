@extends('layouts.app')

@section('title', 'Aplikasi Sistem Modular & Otomatisasi | AGRONEX REGEN')
@section('meta_description', 'Contoh penerapan ekosistem modular AGRONEX REGEN: Smart Drip Irrigation, Smart Hydroponics, Smart Microgreen, Smart Water Treatment, Smart Greenhouse, dan Regenerative Agroforestry.')

@section('content')
    <section class="bg-mist-band py-16 sm:py-22 border-b border-[#174D37]/8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl space-y-5">
                <span class="inline-flex items-center gap-2 rounded-full bg-[#EDF3EC] px-3.5 py-1 text-xs font-bold text-[#174D37]">
                    Modular Agriculture System · Automation-Ready
                </span>
                <h1 class="text-4xl font-extrabold tracking-tight text-[#13251D] sm:text-5xl leading-[1.1]">
                    Satu Ekosistem Modular, Beragam Skenario Penerapan
                </h1>
                <p class="text-base leading-relaxed text-[#364F43] sm:text-lg">
                    Modul SoilSense, WaterSense, EnviroSense, dan EnergySense tidak hanya membaca data—keduanya dapat di-upgrade bertahap dan dihubungkan dengan pompa, solenoid valve, dosing nutrisi, kipas, misting, maupun lampu tumbuh.
                </p>
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($applications['flagship'] as $app)
                    <div class="flex flex-col justify-between rounded-3xl border border-[#174D37]/12 bg-white p-6 shadow-xs transition hover:border-[#174D37]/35 hover:shadow-md">
                        <div class="space-y-4">
                            <x-tech-illustration :type="$app['id']" class="w-full h-28" />
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-sm font-extrabold text-[#C5A36A]">{{ $app['number'] }}</span>
                                <span class="rounded-full bg-[#EDF3EC] px-3 py-1 text-[11px] font-semibold text-[#174D37]">Modular &amp; Scalable</span>
                            </div>
                            <h2 class="text-xl font-extrabold text-[#13251D]">{{ $app['name'] }}</h2>
                            <p class="text-sm leading-relaxed text-[#4D6257]">{{ $app['summary'] }}</p>

                            <div class="rounded-2xl bg-[#F8FAF7] p-4 border border-[#174D37]/8 space-y-2 text-xs">
                                <p><strong class="text-[#174D37]">Kombinasi Modul:</strong> <span class="font-mono text-[#2A3F35]">{{ $app['modules_label'] }}</span></p>
                                <p><strong class="text-[#174D37]">Dampak:</strong> <span class="text-[#4D6257]">{{ $app['impact'] }}</span></p>
                                <p><strong class="text-[#174D37]">Cocok untuk:</strong> <span class="text-[#4D6257]">{{ $app['use_case'] }}</span></p>
                            </div>
                        </div>

                        <div class="mt-5 flex flex-wrap gap-2 pt-3 border-t border-[#174D37]/8">
                            @foreach($app['modules'] as $m)
                                @if(isset($modules[$m]))
                                    <a href="{{ route('modul.show', $m) }}" class="rounded-full border border-[#174D37]/20 px-3 py-1 text-[11px] font-semibold text-[#174D37] hover:bg-[#EDF3EC]">
                                        {{ $modules[$m]['name'] }} →
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Expandable 8 Additional Applications --}}
            <div class="rounded-3xl border border-[#174D37]/12 bg-[#0F3526] p-7 text-white sm:p-10">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#9ED197]">Pengembangan Lanjutan (Expandable Ecosystem)</p>
                <h2 class="mt-2 text-2xl font-bold sm:text-3xl">Selain 6 Sistem Utama, Arsitektur Kami Siap Dikembangkan Untuk:</h2>
                <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($applications['expandable'] as $extra)
                        <div class="flex items-center gap-2.5 rounded-2xl border border-white/12 bg-white/6 px-4 py-3.5 text-sm font-medium text-[#E5EFE8]">
                            <span class="h-2 w-2 shrink-0 rounded-full bg-[#C5A36A]"></span>
                            <span>{{ $extra }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Interactive Explorer --}}
            <x-system-explorer />
        </div>
    </section>
@endsection
