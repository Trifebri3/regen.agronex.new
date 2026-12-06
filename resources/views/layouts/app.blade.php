<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AGRONEX REGEN — Regenerating Land. Sustaining Life.')</title>
    <meta name="description" content="@yield('meta_description', 'AGRONEX REGEN adalah ekosistem pertanian regeneratif terintegrasi oleh AGRONEX Nusantara yang memadukan teknologi presisi modular, Terra AI, ilmu ekologi, kearifan lokal, dan penguatan komunitas petani.')">
    <meta property="og:title" content="@yield('title', 'AGRONEX REGEN — Regenerating Land. Sustaining Life.')">
    <meta property="og:description" content="@yield('meta_description', 'Dari pemulihan lahan menuju ekosistem pangan yang tangguh. Integrated Regenerative Agriculture Ecosystem by AGRONEX Nusantara.')">
    <meta property="og:type" content="website">
    <link rel="icon" type="image/png" href="{{ asset('images/brand/agronex-icon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/agronex-icon.png') }}">
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#F8FAF7] text-[#13251D] selection:bg-[#174D37] selection:text-white">
    <header data-site-header class="sticky top-0 z-50 border-b border-transparent bg-[#F8FAF7]/80 backdrop-blur-md transition-all duration-300">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="focus:outline-none">
                <x-brand-logo />
            </a>

            <nav class="hidden lg:flex items-center gap-0.5 text-[13px] font-medium text-[#2A3F35]" aria-label="Navigasi Utama">
                <a href="{{ route('home') }}" class="rounded-full px-3 py-2 transition hover:bg-[#EDF3EC] hover:text-[#174D37] {{ request()->routeIs('home') ? 'bg-[#EDF3EC] text-[#174D37] font-bold' : '' }}">
                    Beranda
                </a>
                <a href="{{ route('regen') }}" class="rounded-full px-3 py-2 transition hover:bg-[#EDF3EC] hover:text-[#174D37] {{ request()->routeIs('regen') ? 'bg-[#174D37] text-white font-bold' : 'font-semibold text-[#174D37]' }}">
                    Regeneratif
                </a>
                <a href="{{ route('dampak') }}" class="inline-flex items-center gap-1 rounded-full px-3 py-2 transition hover:bg-[#EDF3EC] hover:text-[#174D37] {{ request()->routeIs('dampak') ? 'bg-[#174D37] text-white font-bold' : 'font-semibold text-[#174D37]' }}">
                    <span>Peta &amp; Foto</span>
                    <span class="rounded-full px-1.5 py-0.5 font-mono text-[10px] font-extrabold {{ request()->routeIs('dampak') ? 'bg-white/20 text-white' : 'bg-[#EDF3EC] text-[#174D37]' }}">21</span>
                </a>
                <a href="{{ route('haki') }}" class="inline-flex items-center gap-1 rounded-full px-3 py-2 transition hover:bg-[#FAF5E8] hover:text-[#7A591C] {{ request()->routeIs('haki') ? 'bg-[#174D37] text-white font-bold' : 'font-semibold text-[#13251D]' }}">
                    <span>HAKI</span>
                    <span class="rounded-full px-1.5 py-0.5 font-mono text-[10px] font-extrabold {{ request()->routeIs('haki') ? 'bg-[#C5A36A] text-[#0F3526]' : 'bg-[#F7F1E3] text-[#8A6118]' }}">3</span>
                </a>
                <a href="{{ route('buku') }}" class="inline-flex items-center gap-1 rounded-full px-3 py-2 transition hover:bg-[#EDF3EC] hover:text-[#174D37] {{ request()->routeIs('buku') ? 'bg-[#174D37] text-white font-bold' : 'font-semibold text-[#13251D]' }}">
                    <span>Buku</span>
                    <span class="rounded-full px-1.5 py-0.5 font-mono text-[10px] font-extrabold {{ request()->routeIs('buku') ? 'bg-white/20 text-white' : 'bg-[#EDF3EC] text-[#174D37]' }}">3</span>
                </a>
                <a href="{{ route('abstrak') }}" class="inline-flex items-center gap-1 rounded-full px-3 py-2 transition hover:bg-[#E8F4F3] hover:text-[#14585A] {{ request()->routeIs('abstrak') ? 'bg-[#174D37] text-white font-bold' : 'font-semibold text-[#13251D]' }}">
                    <span>Riset</span>
                    <span class="rounded-full px-1.5 py-0.5 font-mono text-[10px] font-extrabold {{ request()->routeIs('abstrak') ? 'bg-white/20 text-white' : 'bg-[#E8F4F3] text-[#14585A]' }}">11</span>
                </a>

                <div class="relative" data-dropdown>
                    <button type="button" data-dropdown-toggle aria-expanded="false" class="inline-flex items-center gap-1 rounded-full px-3 py-2 transition hover:bg-[#EDF3EC] hover:text-[#174D37] cursor-pointer {{ request()->routeIs('teknologi', 'aplikasi', 'modul.show', 'tim') ? 'bg-[#EDF3EC] text-[#174D37] font-bold' : '' }}">
                        <span>Teknologi</span>
                        <svg class="h-3.5 w-3.5 opacity-70" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                    </button>
                    <div data-dropdown-panel class="hidden absolute right-0 mt-2 w-80 rounded-2xl border border-[#174D37]/12 bg-white p-2.5 shadow-xl shadow-[#0F3526]/10">
                        <a href="{{ route('teknologi') }}" class="block rounded-xl px-3.5 py-2.5 transition hover:bg-[#EDF3EC]">
                            <p class="text-sm font-semibold text-[#13251D]">Ekosistem Teknologi &amp; Terra AI</p>
                            <p class="text-xs text-[#5A7165]">Arsitektur modular &amp; System Explorer</p>
                        </a>
                        <div class="my-1.5 border-t border-[#174D37]/10"></div>
                        <p class="px-3.5 py-1 text-[10px] font-bold uppercase tracking-widest text-[#6F9D69]">Modul Perangkat</p>
                        <a href="{{ route('modul.show', 'soilsense') }}" class="flex items-center justify-between rounded-xl px-3.5 py-2 text-sm transition hover:bg-[#EDF3EC]">
                            <span><strong class="text-[#174D37]">SoilSense</strong> <span class="text-xs text-[#5A7165]">· Tanah</span></span>
                            <span class="text-xs text-[#6F9D69]">→</span>
                        </a>
                        <a href="{{ route('modul.show', 'water') }}" class="flex items-center justify-between rounded-xl px-3.5 py-2 text-sm transition hover:bg-[#EDF3EC]">
                            <span><strong class="text-[#174D37]">WaterSense</strong> <span class="text-xs text-[#5A7165]">· Air</span></span>
                            <span class="text-xs text-[#6F9D69]">→</span>
                        </a>
                        <a href="{{ route('modul.show', 'enviro') }}" class="flex items-center justify-between rounded-xl px-3.5 py-2 text-sm transition hover:bg-[#EDF3EC]">
                            <span><strong class="text-[#174D37]">EnviroSense</strong> <span class="text-xs text-[#5A7165]">· Lingkungan</span></span>
                            <span class="text-xs text-[#6F9D69]">→</span>
                        </a>
                        <a href="{{ route('modul.show', 'energy') }}" class="flex items-center justify-between rounded-xl px-3.5 py-2 text-sm transition hover:bg-[#EDF3EC]">
                            <span><strong class="text-[#9E7428]">EnergySense</strong> <span class="text-xs text-[#5A7165]">· Panel Surya</span></span>
                            <span class="text-xs text-[#C5A36A]">→</span>
                        </a>
                        <div class="my-1.5 border-t border-[#174D37]/10"></div>
                        <a href="{{ route('aplikasi') }}" class="block rounded-xl px-3.5 py-2 text-sm font-medium text-[#13251D] transition hover:bg-[#EDF3EC]">
                            Implementasi Modular (14+ Solusi)
                        </a>
                        <a href="{{ route('tim') }}" class="block rounded-xl px-3.5 py-2 text-sm font-medium text-[#13251D] transition hover:bg-[#EDF3EC]">
                            Tim, Mitra &amp; Kolaborasi (/tim)
                        </a>
                        <a href="https://app.agronex.id" target="_blank" rel="noopener noreferrer" class="mt-1 flex items-center justify-between rounded-xl bg-[#174D37] px-3.5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#0F3526]">
                            <span>Buka Panel Kontrol app.agronex.id</span>
                            <span>↗</span>
                        </a>
                    </div>
                </div>
            </nav>

            <div class="hidden lg:flex items-center gap-2">
                <button
                    type="button"
                    data-auto-demo-start
                    title="Aktifkan Tayangan Auto Demo Semua Menu & Halaman"
                    aria-label="Mulai Auto Demo"
                    class="group inline-flex items-center gap-1.5 rounded-full border border-[#C5A36A]/65 bg-[#FAF5E8] px-3.5 py-2 text-xs font-bold text-[#7A591C] shadow-xs transition hover:bg-[#174D37] hover:border-[#174D37] hover:text-white cursor-pointer"
                >
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#174D37] text-[10px] text-white transition group-hover:bg-[#C5A36A] group-hover:text-[#0F3526]">
                        <svg class="h-2.5 w-2.5 translate-x-[0.5px]" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M4 2.8v10.4a.8.8 0 001.24.67l8.2-5.2a.8.8 0 000-1.34l-8.2-5.2A.8.8 0 004 2.8z"/></svg>
                    </span>
                    <span>Auto Demo</span>
                </button>
                <a href="{{ route('tim') }}#kolaborasi" class="inline-flex items-center gap-1.5 rounded-full bg-[#174D37] px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#0F3526]">
                    <span>Kolaborasi</span>
                    <span aria-hidden="true">↗</span>
                </a>
            </div>

            <div class="flex items-center gap-2 lg:hidden">
                <button
                    type="button"
                    data-auto-demo-start
                    title="Mulai Auto Demo"
                    aria-label="Mulai Auto Demo"
                    class="inline-flex items-center gap-1.5 rounded-full border border-[#C5A36A]/70 bg-[#FAF5E8] px-3 py-2 text-xs font-bold text-[#7A591C] cursor-pointer"
                >
                    <svg class="h-3 w-3 text-[#174D37]" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M4 2.8v10.4a.8.8 0 001.24.67l8.2-5.2a.8.8 0 000-1.34l-8.2-5.2A.8.8 0 004 2.8z"/></svg>
                    <span>Demo</span>
                </button>
                <button type="button" data-mobile-toggle aria-expanded="false" aria-label="Buka Menu" class="inline-flex items-center justify-center rounded-xl border border-[#174D37]/15 bg-white p-2.5 text-[#174D37]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/>
                    </svg>
                </button>
            </div>
        </div>

        <div data-mobile-menu class="hidden lg:hidden border-t border-[#174D37]/10 bg-white px-4 pb-6 pt-4 shadow-lg">
            <div class="space-y-1 text-sm font-medium">
                <a href="{{ route('home') }}" class="block rounded-xl px-3.5 py-2.5 hover:bg-[#EDF3EC]">Beranda</a>
                <p class="px-3.5 pt-2 pb-1 text-[10px] font-bold uppercase tracking-widest text-[#6F9D69]">Prioritas Utama (Nilai &amp; Bukti)</p>
                <a href="{{ route('regen') }}" class="block rounded-xl bg-[#EDF3EC]/70 px-3.5 py-2.5 font-bold text-[#174D37] hover:bg-[#EDF3EC]">Pendekatan Regeneratif (/regen)</a>
                <a href="{{ route('dampak') }}" class="block rounded-xl bg-[#EDF3EC]/70 px-3.5 py-2.5 font-bold text-[#174D37] hover:bg-[#EDF3EC]">Peta 21 Titik GPS &amp; 16 Foto (/dampak)</a>
                <div class="grid grid-cols-3 gap-1.5 px-1 py-1">
                    <a href="{{ route('haki') }}" class="rounded-xl bg-[#FAF5E8] px-2.5 py-2 text-center text-xs font-extrabold text-[#7A591C]">HAKI (3)</a>
                    <a href="{{ route('buku') }}" class="rounded-xl bg-[#EDF3EC] px-2.5 py-2 text-center text-xs font-extrabold text-[#174D37]">Buku (3)</a>
                    <a href="{{ route('abstrak') }}" class="rounded-xl bg-[#E8F4F3] px-2.5 py-2 text-center text-xs font-extrabold text-[#14585A]">Riset (11)</a>
                </div>
                <p class="px-3.5 pt-2 pb-1 text-[10px] font-bold uppercase tracking-widest text-[#5A7165]">Teknologi &amp; Tim</p>
                <a href="{{ route('teknologi') }}" class="block rounded-xl px-3.5 py-2.5 hover:bg-[#EDF3EC]">Ekosistem Teknologi &amp; Terra AI</a>
                <div class="grid grid-cols-2 gap-1.5 px-2 py-1.5">
                    <a href="{{ route('modul.show', 'soilsense') }}" class="rounded-lg bg-[#EDF3EC] px-3 py-2 text-xs font-semibold text-[#174D37]">SoilSense</a>
                    <a href="{{ route('modul.show', 'water') }}" class="rounded-lg bg-[#E8F4F3] px-3 py-2 text-xs font-semibold text-[#14585A]">WaterSense</a>
                    <a href="{{ route('modul.show', 'enviro') }}" class="rounded-lg bg-[#ECF5EE] px-3 py-2 text-xs font-semibold text-[#2E6244]">EnviroSense</a>
                    <a href="{{ route('modul.show', 'energy') }}" class="rounded-lg bg-[#F7F1E3] px-3 py-2 text-xs font-semibold text-[#9E7428]">EnergySense</a>
                </div>
                <a href="{{ route('aplikasi') }}" class="block rounded-xl px-3.5 py-2.5 hover:bg-[#EDF3EC]">Implementasi Modular</a>
                <a href="{{ route('tim') }}" class="block rounded-xl px-3.5 py-2.5 hover:bg-[#EDF3EC]">Tim &amp; Kolaborasi (/tim)</a>
            </div>
            <div class="mt-4 flex flex-col gap-2">
                <a href="https://app.agronex.id" target="_blank" rel="noopener noreferrer" class="rounded-full border border-[#174D37] px-4 py-2.5 text-center text-sm font-semibold text-[#174D37]">
                    Buka App Terra AI (app.agronex.id) ↗
                </a>
                <a href="{{ route('tim') }}#kolaborasi" class="rounded-full bg-[#174D37] px-4 py-2.5 text-center text-sm font-semibold text-white">
                    Jalin Kolaborasi ↗
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-20 bg-[#0F3526] text-[#DCE8DF]">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="grid gap-12 lg:grid-cols-12">
                <div class="lg:col-span-4 space-y-5">
                    <x-brand-logo :dark="true" />
                    <p class="text-sm leading-relaxed text-[#BBD0C2]">
                        An Integrated Regenerative Agriculture Ecosystem by <strong class="text-white">AGRONEX Nusantara</strong>. Memadukan teknologi presisi modular, kecerdasan buatan Terra, ilmu ekologi, kearifan lokal, dan kekuatan komunitas.
                    </p>
                    <div class="inline-flex items-center rounded-2xl bg-white px-4 py-2.5 shadow-sm">
                        <img
                            src="{{ asset('images/brand/agronex-nusantara-lockup.webp') }}"
                            alt="AGRONEX Nusantara — Smart Agriculture Ecosystem for Better Farming"
                            loading="lazy"
                            decoding="async"
                            class="h-9 w-auto object-contain"
                        >
                    </div>
                    <p class="text-xs italic text-[#C5A36A]">
                        “We measure progress not only by what the land produces, but also by what the land regains.”
                    </p>
                    <div class="space-y-2 pt-1">
                        <p class="font-mono text-[10px] font-bold uppercase tracking-widest text-[#9ED197]">Kontribusi Tujuan Pembangunan Berkelanjutan (SDGs)</p>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-sdg-badge :number="7" size="sm" />
                            <x-sdg-badge :number="8" size="sm" />
                            <x-sdg-badge :number="12" size="sm" />
                            <x-sdg-badge :number="13" size="sm" />
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-widest text-[#9ED197]">Ekosistem</h3>
                    <ul class="space-y-2.5 text-sm text-[#C7D9CC]">
                        <li><a href="{{ route('home') }}" class="transition hover:text-white">Beranda</a></li>
                        <li><a href="{{ route('regen') }}" class="transition hover:text-white">Pertanian Regeneratif</a></li>
                        <li><a href="{{ route('teknologi') }}" class="transition hover:text-white">Teknologi &amp; Terra AI</a></li>
                        <li><a href="{{ route('aplikasi') }}" class="transition hover:text-white">Aplikasi Modular</a></li>
                        <li><a href="{{ route('dampak') }}" class="transition hover:text-white">Impact Observatory</a></li>
                        <li><a href="{{ route('tim') }}" class="transition hover:text-white">Tim &amp; Kolaborasi</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-3 space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-widest text-[#9ED197]">Modul &amp; Platform</h3>
                    <ul class="space-y-2.5 text-sm text-[#C7D9CC]">
                        <li><a href="{{ route('modul.show', 'soilsense') }}" class="transition hover:text-white">SoilSense · Monitoring Tanah</a></li>
                        <li><a href="{{ route('modul.show', 'water') }}" class="transition hover:text-white">WaterSense · Manajemen Air</a></li>
                        <li><a href="{{ route('modul.show', 'enviro') }}" class="transition hover:text-white">EnviroSense · Mikroklimat</a></li>
                        <li><a href="{{ route('modul.show', 'energy') }}" class="transition hover:text-white">EnergySense · Panel Surya AIoT</a></li>
                        <li>
                            <a href="https://app.agronex.id" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-semibold text-[#E8D5B0] transition hover:text-white">
                                <span>app.agronex.id (Panel Terra AI)</span>
                                <span>↗</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="lg:col-span-3 space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-widest text-[#9ED197]">Dokumen &amp; Kontak</h3>
                    <ul class="space-y-2.5 text-sm text-[#C7D9CC]">
                        <li><a href="{{ route('haki') }}" class="transition hover:text-white">Lampiran Dokumen HAKI</a></li>
                        <li><a href="{{ route('buku') }}" class="transition hover:text-white">Lampiran Buku &amp; Panduan</a></li>
                        <li><a href="{{ route('abstrak') }}" class="transition hover:text-white">Draft Abstrak &amp; Riset</a></li>
                    </ul>
                    <div class="mt-4 rounded-2xl border border-white/10 bg-white/5 p-4 text-xs space-y-1.5">
                        <p class="font-semibold text-white">UIN Sunan Gunung Djati Bandung</p>
                        <p class="text-[#BBD0C2]">Green Champions · Green Democracy Institute</p>
                        <p class="pt-1 text-[#DCE8DF]">Email: <a href="mailto:hello@agronex.id" class="underline hover:text-white">hello@agronex.id</a></p>
                        <p class="text-[#DCE8DF]">WhatsApp: <a href="https://wa.me/6282129711623" target="_blank" rel="noopener noreferrer" class="underline hover:text-white">0821-2971-1623</a></p>
                    </div>
                </div>
            </div>

            <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-white/10 pt-8 text-xs text-[#9BB4A3] sm:flex-row">
                <p>&copy; {{ date('Y') }} AGRONEX REGEN — Sub-ekosistem Pertanian Regeneratif oleh AGRONEX Nusantara.</p>
                <p>regen.agronex.id · From Depleted Land to Resilient Land</p>
            </div>
        </div>
    </footer>

    @php
        $autoDemoRoutes = [
            ['path' => '/', 'url' => route('home'), 'title' => 'Beranda Utama', 'subtitle' => 'Regeneratif, Peta 21 GPS, HAKI, Buku & Riset'],
            ['path' => '/regen', 'url' => route('regen'), 'title' => 'Pendekatan Regeneratif', 'subtitle' => '5 Fondasi, Transisi Bertahap & Pembeda'],
            ['path' => '/dampak', 'url' => route('dampak'), 'title' => 'Peta 21 GPS & 16 Foto', 'subtitle' => 'Impact Observatory, Data Pilot & Dokumentasi'],
            ['path' => '/haki', 'url' => route('haki'), 'title' => '3 Sertifikat HAKI DJKI', 'subtitle' => 'Hak Cipta Resmi Kemenkum RI (PDF Asli)'],
            ['path' => '/buku', 'url' => route('buku'), 'title' => '3 Buku & Panduan Lengkap', 'subtitle' => '146 Halaman PDF & Cover Halaman Pertama'],
            ['path' => '/abstrak', 'url' => route('abstrak'), 'title' => '11 Draft Abstrak Riset', 'subtitle' => 'Publikasi Ilmiah JTRDCS & Pratinjau PDF'],
            ['path' => '/teknologi', 'url' => route('teknologi'), 'title' => 'Ekosistem Teknologi & Terra AI', 'subtitle' => 'Arsitektur Modular & System Explorer'],
            ['path' => '/aplikasi', 'url' => route('aplikasi'), 'title' => 'Implementasi Modular', 'subtitle' => '14+ Solusi Pertanian & Otomasi'],
            ['path' => '/modul/soilsense', 'url' => route('modul.show', 'soilsense'), 'title' => 'Modul SoilSense', 'subtitle' => 'Pemantauan Tanah & Simulasi Interaktif'],
            ['path' => '/modul/water', 'url' => route('modul.show', 'water'), 'title' => 'Modul WaterSense', 'subtitle' => 'Kualitas & Efisiensi Air Otomatis'],
            ['path' => '/modul/enviro', 'url' => route('modul.show', 'enviro'), 'title' => 'Modul EnviroSense', 'subtitle' => 'Mikroklimat, VPD & Cuaca Lapangan'],
            ['path' => '/modul/energy', 'url' => route('modul.show', 'energy'), 'title' => 'Modul EnergySense', 'subtitle' => 'Panel Surya Off-Grid & Baterai LiFePO4'],
            ['path' => '/tim', 'url' => route('tim'), 'title' => 'Tim, Mitra & Kolaborasi', 'subtitle' => 'Profil Tim, TAM/SAM/SOM & Kemitraan'],
        ];
    @endphp

    {{-- Floating Start Icon Button for Live Cross-Page Auto Demo --}}
    <button
        type="button"
        data-auto-demo-fab
        data-auto-demo-start
        aria-label="Mulai Tayangan Auto Demo Semua Menu & Halaman"
        title="Klik untuk memulai Tayangan Auto Demo otomatis ke seluruh menu & halaman"
        class="fixed bottom-5 right-5 z-40 group flex items-center gap-2.5 rounded-full border-2 border-[#C5A36A] bg-[#0F3526] pl-2.5 pr-4 py-2 text-white shadow-2xl shadow-[#0B2219]/40 transition duration-300 hover:-translate-y-0.5 hover:bg-[#174D37] cursor-pointer"
    >
        <span class="relative flex h-9 w-9 items-center justify-center rounded-full bg-[#C5A36A] text-[#0F3526] shadow-sm transition group-hover:scale-105">
            <span class="absolute inset-0 rounded-full bg-[#C5A36A]/50 animate-ping"></span>
            <svg class="relative h-4 w-4 translate-x-[1px]" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                <path d="M4 2.6v10.8a.8.8 0 001.24.67l8.5-5.4a.8.8 0 000-1.34l-8.5-5.4A.8.8 0 004 2.6z"/>
            </svg>
        </span>
        <span class="text-left leading-tight">
            <span class="block text-xs font-extrabold tracking-wide text-white">Mulai Auto Demo</span>
            <span class="block text-[10px] font-medium text-[#C4D8CA]">Tayang Otomatis 13 Menu</span>
        </span>
    </button>

    {{-- Floating Live Auto-Demo Broadcast Control Dock (Persists Across Every Page) --}}
    <div
        data-auto-demo-dock
        data-demo-routes='@json($autoDemoRoutes)'
        class="hidden fixed bottom-4 left-1/2 z-50 w-[calc(100%-1.5rem)] max-w-4xl -translate-x-1/2"
    >
        {{-- Expandable 13-Page Tour Drawer --}}
        <div data-demo-drawer class="hidden mb-2.5 max-h-72 overflow-y-auto rounded-2xl border border-white/15 bg-[#081A13]/95 p-3 text-white shadow-2xl backdrop-blur-md">
            <div class="mb-2 flex items-center justify-between px-1">
                <span class="font-mono text-[10px] font-bold uppercase tracking-[0.2em] text-[#9ED197]">Urutan Tayangan Auto Demo (13 Halaman)</span>
                <button type="button" data-demo-drawer-close class="rounded-full bg-white/10 px-2.5 py-0.5 text-[10px] font-bold text-[#C4D8CA] hover:bg-white/20 cursor-pointer">Tutup ✕</button>
            </div>
            <div class="grid gap-1.5 sm:grid-cols-2 md:grid-cols-3">
                @foreach($autoDemoRoutes as $idx => $item)
                    <button
                        type="button"
                        data-demo-jump="{{ $idx }}"
                        class="flex items-start gap-2 rounded-xl border border-white/10 bg-white/5 px-2.5 py-2 text-left transition hover:border-[#C5A36A] hover:bg-[#174D37] cursor-pointer"
                    >
                        <span class="mt-0.5 rounded bg-white/10 px-1.5 py-0.5 font-mono text-[10px] font-extrabold text-[#E8D5B0]">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="min-w-0">
                            <span class="block truncate text-[11px] font-bold text-white">{{ $item['title'] }}</span>
                            <span class="block truncate text-[10px] text-[#A8C2B2]">{{ $item['subtitle'] }}</span>
                        </span>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Main Broadcast Bar --}}
        <div class="overflow-hidden rounded-2xl border border-[#C5A36A]/55 bg-[#0B2219]/95 text-white shadow-2xl shadow-black/50 backdrop-blur-md">
            {{-- Live Scroll Progress Bar --}}
            <div class="h-1 w-full bg-white/10">
                <div data-demo-progress class="h-full w-0 bg-gradient-to-r from-[#6F9D69] via-[#9ED197] to-[#E8D5B0]" style="will-change: width;"></div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2.5 px-3.5 py-2.5 sm:px-5">
                {{-- Left: Live Status, Page Index & Active Section --}}
                <div class="min-w-0 flex-1 space-y-0.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#174D37] px-2.5 py-0.5 text-[10px] font-extrabold text-[#E8F4E6]">
                            <span data-demo-dot class="h-2 w-2 rounded-full bg-[#7EE081] animate-pulse"></span>
                            <span data-demo-status>AUTO DEMO AKTIF</span>
                        </span>
                        <span class="font-mono text-[11px] font-extrabold text-[#E8D5B0]">
                            <span data-demo-page-index>01</span> / {{ str_pad((string) count($autoDemoRoutes), 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <span data-demo-page-title class="truncate text-xs font-extrabold text-white">Beranda Utama</span>
                    </div>
                    <p data-demo-section-label class="truncate text-[11px] text-[#BBD0C2]">
                        Menampilkan bagian halaman secara otomatis...
                    </p>
                </div>

                {{-- Right: Controls --}}
                <div class="flex flex-wrap items-center gap-1.5">
                    <label class="inline-flex items-center gap-1 rounded-full border border-white/15 bg-white/8 px-2.5 py-1 text-[11px] font-semibold text-[#C4D8CA]">
                        <span class="hidden sm:inline">Kecepatan:</span>
                        <select data-demo-speed aria-label="Kecepatan scroll Auto Demo" class="bg-transparent font-mono text-[11px] font-bold text-[#E8D5B0] focus:outline-none cursor-pointer">
                            <option value="slow" class="bg-[#0B2219] text-white">Pelan</option>
                            <option value="normal" class="bg-[#0B2219] text-white" selected>Normal</option>
                            <option value="fast" class="bg-[#0B2219] text-white">Cepat</option>
                        </select>
                    </label>

                    <button type="button" data-demo-prev title="Halaman Sebelumnya (←)" aria-label="Halaman Sebelumnya" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/15 bg-white/8 text-xs font-bold text-white transition hover:bg-white/20 cursor-pointer">
                        ⏮
                    </button>
                    <button type="button" data-demo-pause title="Jeda / Lanjut (Spasi)" aria-label="Jeda atau Lanjut Auto Demo" class="inline-flex items-center gap-1 rounded-full bg-[#C5A36A] px-3 py-1.5 text-[11px] font-extrabold text-[#0B2219] transition hover:bg-[#D8B982] cursor-pointer">
                        <span data-demo-pause-icon>⏸</span>
                        <span data-demo-pause-label>Jeda</span>
                    </button>
                    <button type="button" data-demo-next title="Halaman Berikutnya (→)" aria-label="Halaman Berikutnya" class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/15 bg-white/8 text-xs font-bold text-white transition hover:bg-white/20 cursor-pointer">
                        ⏭
                    </button>
                    <button type="button" data-demo-drawer-toggle title="Daftar 13 Halaman Auto Demo" aria-label="Daftar Halaman" class="inline-flex items-center gap-1 rounded-full border border-white/15 bg-white/8 px-2.5 py-1.5 text-[11px] font-bold text-[#DCE8DF] transition hover:bg-white/20 cursor-pointer">
                        <span>☰</span>
                        <span class="hidden md:inline">Menu</span>
                    </button>
                    <button type="button" data-demo-fullscreen title="Mode Layar Penuh (F)" aria-label="Layar Penuh" class="hidden sm:inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/15 bg-white/8 text-xs font-bold text-white transition hover:bg-white/20 cursor-pointer">
                        ⛶
                    </button>
                    <button type="button" data-demo-stop title="Hentikan Auto Demo (Esc)" aria-label="Hentikan Auto Demo" class="inline-flex items-center gap-1 rounded-full border border-red-400/40 bg-red-500/20 px-2.5 py-1.5 text-[11px] font-bold text-red-100 transition hover:bg-red-500/35 cursor-pointer">
                        <span>✕</span>
                        <span class="hidden sm:inline">Stop</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
