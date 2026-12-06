@extends('layouts.app')

@section('title', 'AGRONEX REGEN — Memulihkan Lahan, Menumbuhkan Masa Depan')

@section('content')
    {{-- SECTION 01: HERO + PRIORITY SHOWCASE STRIP (Regeneratif · 21 GPS · 16 Foto · 3 HAKI · 3 Buku & 11 Riset) --}}
    <section class="relative overflow-hidden bg-[#EAF1E9]">
        <div class="relative min-h-[86vh] flex flex-col justify-between">
            {{-- Background Editorial Photograph with Soft Morning Mist Sky Gradient --}}
            <div class="absolute inset-0">
                <img
                    src="{{ asset('images/field-solar-iot.webp') }}"
                    decoding="async"
                    alt="Lahan pertanian regeneratif berteras di Jawa Barat dengan modul AIoT bertenaga panel surya AGRONEX REGEN"
                    class="h-full w-full object-cover object-center"
                >
                <div class="absolute inset-0 bg-gradient-to-b from-[#F4F8F3]/95 via-[#F4F8F3]/74 via-44% to-[#0B2A1E]/90"></div>
            </div>

            {{-- Upper Editorial Headline Block --}}
            <div class="relative z-10 mx-auto w-full max-w-7xl px-4 pt-12 pb-14 sm:px-6 sm:pt-16 lg:px-8 lg:pt-20">
                <div class="max-w-3xl">
                    <div class="inline-flex flex-wrap items-center gap-2 rounded-full border border-[#174D37]/15 bg-white/90 px-3.5 py-1.5 text-xs font-semibold text-[#174D37] shadow-xs backdrop-blur-sm">
                        <img src="{{ asset('images/brand/agronex-icon.webp') }}" alt="AGRONEX" width="18" height="18" class="h-4.5 w-4.5 object-contain">
                        <span>{{ $brand['endorsement'] }}</span>
                    </div>

                    <h1 class="mt-6 text-4xl font-extrabold tracking-tight text-[#13251D] sm:text-5xl lg:text-6xl leading-[1.08]">
                        Memulihkan Lahan,<br>
                        <span class="text-[#174D37]">Menumbuhkan Masa Depan</span>
                    </h1>

                    <p class="mt-3 font-mono text-xs font-semibold uppercase tracking-[0.2em] text-[#4B6B5A]">
                        {{ $brand['tagline'] }} · {{ $brand['pitch_subtitle'] }}
                    </p>

                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-[#263C31] sm:text-lg">
                        {{ $brand['hero_quote'] }}
                    </p>

                    <div class="mt-8 space-y-3.5">
                        {{-- Primary Power CTA Row --}}
                        <div class="flex flex-wrap items-center gap-3">
                            <a href="{{ route('regen') }}" class="inline-flex items-center gap-2 rounded-full bg-[#174D37] px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#174D37]/25 transition hover:-translate-y-0.5 hover:bg-[#0F3526]">
                                <span>Jelajahi Pertanian Regeneratif</span>
                                <span aria-hidden="true">→</span>
                            </a>
                            <a href="#ai-whatsapp-bot" class="wa-cta-shimmer relative overflow-hidden inline-flex items-center gap-2.5 rounded-full bg-gradient-to-r from-[#1EBE5D] via-[#25D366] to-[#1FA855] px-6 py-3.5 text-sm font-extrabold text-[#041D11] shadow-[0_12px_30px_-6px_rgba(37,211,102,0.65)] ring-2 ring-white/80 transition hover:-translate-y-0.5 hover:shadow-[0_16px_36px_-6px_rgba(37,211,102,0.8)]">
                                <span class="relative flex h-6 w-6 items-center justify-center rounded-full bg-[#062216] text-[#25D366]">
                                    <span class="wa-pulse-ring absolute inset-0 rounded-full bg-[#062216]/50"></span>
                                    <svg class="relative h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.59 5.95L0 24l6.33-1.66a11.84 11.84 0 005.72 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.44-8.42zM12.06 21.8h-.01a9.86 9.86 0 01-5.03-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.84 9.84 0 01-1.51-5.26c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 012.9 7c0 5.45-4.44 9.89-9.89 9.89zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/></svg>
                                </span>
                                <span>AI Bot WhatsApp</span>
                                <span class="rounded-full bg-[#062216] px-2 py-0.5 font-mono text-[10px] font-extrabold tracking-wider text-[#8EF5B1]">LIVE</span>
                            </a>
                        </div>

                        {{-- Secondary Priority Quick-Jump Pills --}}
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="#peta-lapangan" class="inline-flex items-center gap-1.5 rounded-full border border-[#174D37]/20 bg-white/95 px-4 py-2 text-xs font-bold text-[#174D37] shadow-xs backdrop-blur-sm transition hover:border-[#174D37] hover:bg-white">
                                <svg class="h-3.5 w-3.5 text-[#174D37]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Peta 21 Titik GPS</span>
                            </a>
                            <a href="#bukti-riset" class="inline-flex items-center gap-1.5 rounded-full border border-[#C5A36A]/70 bg-[#FAF5E8]/95 px-4 py-2 text-xs font-bold text-[#7A591C] shadow-xs backdrop-blur-sm transition hover:bg-[#F3EAD3]">
                                <svg class="h-3.5 w-3.5 text-[#8A6118]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>3 HAKI · 3 Buku · 11 Riset</span>
                            </a>
                            <a href="{{ route('dampak') }}#galeri-foto" class="inline-flex items-center gap-1.5 rounded-full border border-[#174D37]/20 bg-white/90 px-4 py-2 text-xs font-bold text-[#174D37] shadow-xs backdrop-blur-sm transition hover:bg-white">
                                <svg class="h-3.5 w-3.5 text-[#6F9D69]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>16 Foto Lapangan</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Lower Priority Evidence & Value Strip (Always Visible Above the Fold) --}}
            <div class="relative z-10 mx-auto w-full max-w-7xl px-4 pb-16 pt-8 sm:px-6 lg:px-8">
                <div class="rounded-3xl border border-white/15 bg-[#0F3526]/82 p-5 text-white backdrop-blur-md sm:p-6 shadow-xl">
                    <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                        <div class="border-l-2 border-[#C5A36A] pl-4 shrink-0">
                            <p class="text-[11px] font-bold uppercase tracking-widest text-[#E8D5B0]">Sorotan Utama AGRONEX REGEN</p>
                            <p class="mt-0.5 text-xs text-[#DCE8DF]">Akses cepat 5 bukti inti: Regeneratif, Peta GPS, Dokumentasi, HAKI, Buku &amp; Riset</p>
                        </div>

                        <div class="grid grid-cols-2 gap-2 sm:grid-cols-5 lg:gap-0 lg:divide-x lg:divide-white/15 w-full lg:max-w-3xl">
                            <a href="{{ route('regen') }}" class="group flex flex-col items-center justify-center rounded-xl px-3 py-2.5 text-center transition hover:bg-white/10">
                                <span class="font-mono text-base font-extrabold text-[#9ED197] transition group-hover:scale-105">5 Pilar</span>
                                <span class="mt-0.5 text-xs font-bold text-white">Regeneratif</span>
                                <span class="text-[10px] text-[#BBD0C2]">Filosofi &amp; Transisi</span>
                            </a>
                            <a href="#peta-lapangan" class="group flex flex-col items-center justify-center rounded-xl px-3 py-2.5 text-center transition hover:bg-white/10">
                                <span class="font-mono text-base font-extrabold text-[#E8D5B0] transition group-hover:scale-105">21 Titik</span>
                                <span class="mt-0.5 text-xs font-bold text-white">Peta GPS</span>
                                <span class="text-[10px] text-[#BBD0C2]">Validasi Jawa Barat</span>
                            </a>
                            <a href="{{ route('dampak') }}#galeri-foto" class="group flex flex-col items-center justify-center rounded-xl px-3 py-2.5 text-center transition hover:bg-white/10">
                                <span class="font-mono text-base font-extrabold text-[#8CD3D5] transition group-hover:scale-105">16 Slide</span>
                                <span class="mt-0.5 text-xs font-bold text-white">Dokumentasi</span>
                                <span class="text-[10px] text-[#BBD0C2]">Foto Nyata Lapangan</span>
                            </a>
                            <a href="{{ route('haki') }}" class="group flex flex-col items-center justify-center rounded-xl px-3 py-2.5 text-center transition hover:bg-white/10">
                                <span class="font-mono text-base font-extrabold text-[#F0C97D] transition group-hover:scale-105">3 HAKI</span>
                                <span class="mt-0.5 text-xs font-bold text-white">DJKI Resmi</span>
                                <span class="text-[10px] text-[#BBD0C2]">Sertifikat PDF Asli</span>
                            </a>
                            <a href="#bukti-riset" class="group col-span-2 sm:col-span-1 flex flex-col items-center justify-center rounded-xl px-3 py-2.5 text-center transition hover:bg-white/10">
                                <span class="font-mono text-base font-extrabold text-[#A8D5A2] transition group-hover:scale-105">3 + 11</span>
                                <span class="mt-0.5 text-xs font-bold text-white">Buku &amp; Riset</span>
                                <span class="text-[10px] text-[#BBD0C2]">146 Hal. &amp; JTRDCS</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Smooth Organic Bottom Curve --}}
            <svg class="relative z-10 -mb-px block w-full text-[#F8FAF7]" viewBox="0 0 1440 56" fill="none" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 44C320 4 680 0 1080 28C1240 39 1360 44 1440 36V56H0V44Z" fill="currentColor"/>
            </svg>
        </div>
    </section>

    {{-- SECTION 02 (PRIORITAS #1): PERTANIAN REGENERATIF & 5 FONDASI EKOSISTEM --}}
    <section id="mengapa" class="py-16 sm:py-22">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-12">
                <div class="lg:col-span-6 reveal space-y-6">
                    <div class="flex items-center gap-3">
                        <span class="rounded-full bg-[#EDF3EC] px-3 py-1 font-mono text-[11px] font-extrabold text-[#174D37]">PRIORITAS 01 · PERTANIAN REGENERATIF</span>
                        <span class="h-px w-12 bg-[#6F9D69]/50"></span>
                    </div>

                    <h2 class="text-3xl font-extrabold tracking-tight text-[#13251D] sm:text-4xl lg:text-[2.75rem] leading-[1.12]">
                        Bukan Sekadar Produksi, Tapi Pemulihan Ekosistem
                    </h2>

                    <p class="text-base leading-relaxed text-[#3E5549]">
                        AGRONEX REGEN tidak sedang menawarkan sekumpulan sensor pertanian semata. Kami hadir menjawab kesenjangan antara kondisi aktual lahan dan keputusan budidaya petani melalui pendekatan pertanian regeneratif yang kontekstual.
                    </p>

                    <blockquote class="rounded-2xl border-l-4 border-[#174D37] bg-[#EDF3EC]/70 p-5 text-sm leading-relaxed text-[#1E352B]">
                        “{{ $brand['perspective'] }}”
                    </blockquote>

                    {{-- Grounded West Java Field Context Pills --}}
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 pt-1">
                        <div class="rounded-2xl border border-[#174D37]/10 bg-white p-3.5">
                            <p class="font-mono text-lg font-bold text-[#174D37]">1,28 Juta</p>
                            <p class="text-[11px] text-[#5A7165]">Usaha hortikultura Jabar (BPS ST2023)</p>
                        </div>
                        <div class="rounded-2xl border border-[#174D37]/10 bg-white p-3.5">
                            <p class="font-mono text-lg font-bold text-[#174D37]">~80%</p>
                            <p class="text-[11px] text-[#5A7165]">UTP Jabar memakai pupuk (2,62 juta)</p>
                        </div>
                        <div class="col-span-2 sm:col-span-1 rounded-2xl border border-[#174D37]/10 bg-white p-3.5">
                            <p class="font-mono text-lg font-bold text-[#9E7428]">1.873</p>
                            <p class="text-[11px] text-[#5A7165]">Kejadian bencana Jabar 2024 (BPBD)</p>
                        </div>
                    </div>
                </div>

                {{-- Signature 4-Leaf Botanical Collage --}}
                <div class="lg:col-span-6 reveal">
                    <div class="relative mx-auto max-w-lg">
                        <div class="pointer-events-none absolute -inset-6 rounded-full bg-[#DCE9D9]/50 blur-3xl"></div>
                        <div class="relative grid grid-cols-2 gap-3.5 sm:gap-4">
                            <div class="leaf-tl overflow-hidden aspect-square bg-[#174D37]/10 shadow-md">
                                <img src="{{ asset('images/leaf-sprout.webp') }}" loading="lazy" decoding="async" alt="Tunas muda regeneratif berembun" class="h-full w-full object-cover transition duration-700 hover:scale-105">
                            </div>
                            <div class="leaf-tr overflow-hidden aspect-square bg-[#C5A36A]/20 shadow-md">
                                <img src="{{ asset('images/leaf-soil.webp') }}" loading="lazy" decoding="async" alt="Tangan petani memeriksa kesuburan tanah organik" class="h-full w-full object-cover transition duration-700 hover:scale-105">
                            </div>
                            <div class="leaf-bl overflow-hidden aspect-square bg-[#174D37]/10 shadow-md">
                                <img src="{{ asset('images/dokumentasi/thumb/foto-15.webp') }}" loading="lazy" decoding="async" alt="Tim AGRONEX REGEN menguji SoilSense dan tablet di hamparan lahan Jawa Barat" class="h-full w-full object-cover transition duration-700 hover:scale-105">
                            </div>
                            <div class="leaf-br flex flex-col justify-between bg-[#174D37] p-5 sm:p-6 text-white shadow-md aspect-square">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#9ED197]">Validasi Lapangan</span>
                                <div>
                                    <p class="font-mono text-2xl sm:text-3xl font-extrabold text-white">21 Titik GPS</p>
                                    <p class="mt-1 text-xs text-[#DCE8DF]">±70 Petani · 8 Kabupaten Jabar · ±110 ha lahan dikunjungi sejak 2025</p>
                                </div>
                                <a href="#peta-lapangan" class="inline-flex items-center gap-1 text-xs font-semibold text-[#E8D5B0] hover:underline">
                                    <span>Lihat Peta Interaktif</span>
                                    <span>↓</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Five Foundations Strip --}}
            <div class="mt-16 rounded-[2rem] border border-[#174D37]/10 bg-mist-band p-6 sm:p-10 reveal">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#6F9D69]">Lima Fondasi Ekosistem Pertanian Regeneratif</p>
                    <h3 class="mt-2 text-2xl font-extrabold tracking-tight text-[#13251D] sm:text-3xl">
                        Healthy Land. Strong Communities. Living Ecosystems.
                    </h3>
                </div>

                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    @foreach($foundations as $pillar)
                        <div class="flex flex-col items-center rounded-3xl border border-[#174D37]/10 bg-white/95 p-5 text-center shadow-xs transition hover:-translate-y-1 hover:shadow-md">
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EDF3EC] text-[#174D37]">
                                @if($pillar['icon'] === 'sprout')
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21V9m0 0c-3.5 0-6-2.5-6-5 3.5 0 6 2.5 6 5zm0 4c3.5 0 6-2.5 6-5-3.5 0-6 2.5-6 5z"/></svg>
                                @elseif($pillar['icon'] === 'book')
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                @elseif($pillar['icon'] === 'cpu')
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                                @elseif($pillar['icon'] === 'layers')
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4.5-8 4.5-8-4.5L12 3zm0 9l8 4.5-8 4.5-8-4.5"/></svg>
                                @else
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                @endif
                            </div>
                            <span class="mt-2.5 font-mono text-[11px] font-bold text-[#C5A36A]">{{ $pillar['number'] }}</span>
                            <h4 class="mt-0.5 text-sm font-bold text-[#13251D]">{{ $pillar['title'] }}</h4>
                            <p class="mt-1.5 text-xs leading-relaxed text-[#4D6257]">{{ $pillar['short'] }}</p>
                        </div>
                    @endforeach
                </div>

                {{-- Core Philosophy Banner --}}
                <div class="mt-8 rounded-3xl bg-[#174D37] p-6 text-center text-white sm:p-7">
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#9ED197]">Fondasi Filosofi AGRONEX REGEN</p>
                    <p class="mx-auto mt-2.5 max-w-4xl text-sm font-medium leading-relaxed text-[#F2F7F3] sm:text-base">
                        “{{ $brand['core_philosophy'] }}”
                    </p>
                    <div class="mt-4">
                        <a href="{{ route('regen') }}" class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-5 py-2 text-xs font-semibold text-white transition hover:bg-white/20">
                            <span>Pelajari Transisi Bertahap &amp; Pembeda Pendekatan Kami (/regen)</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Six Root Problems Grid --}}
            <div class="mt-12 reveal">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-[#6F9D69]">The Problem · Realita di Lapangan</p>
                        <h3 class="mt-1 text-2xl font-bold text-[#13251D]">Pertanian Tidak Cukup Hanya Mengejar Produktivitas</h3>
                    </div>
                    <a href="{{ route('regen') }}" class="text-sm font-semibold text-[#174D37] hover:underline">Pelajari Akar Masalah &amp; Filosofi →</a>
                </div>
                <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($challenges as $idx => $item)
                        <div class="overflow-hidden rounded-2xl border border-[#174D37]/10 bg-white p-4 transition hover:border-[#174D37]/30 hover:shadow-md flex flex-col gap-3">
                            <x-narrative-illustration :type="'problem-'.$idx" class="w-full h-24" />
                            <div>
                                <span class="inline-block rounded-full bg-[#EDF3EC] px-2.5 py-0.5 font-mono text-[11px] font-semibold text-[#174D37]">{{ $item['metric'] }}</span>
                                <h4 class="mt-2.5 text-base font-bold text-[#13251D]">{{ $item['title'] }}</h4>
                                <p class="mt-1.5 text-xs leading-relaxed text-[#4D6257]">{{ $item['description'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 03 (PRIORITAS #2): PETA GPS INTERAKTIF 21 TITIK, BUKTI PILOT & 16 DOKUMENTASI FOTO --}}
    <section id="peta-lapangan" class="bg-[#0F3526] py-20 text-white sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between reveal">
                <div class="max-w-3xl">
                    <span class="inline-block rounded-full bg-[#C5A36A]/20 px-3 py-1 font-mono text-[11px] font-extrabold text-[#E8D5B0]">
                        PRIORITAS 02 · PETA GPS INTERAKTIF &amp; DOKUMENTASI LAPANGAN
                    </span>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                        21 Titik Validasi GPS Jawa Barat, Bukti Pilot &amp; Dokumentasi Nyata
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-[#C4D8CA]">
                        Klik setiap pin bernomor <strong>01–21</strong> pada peta interaktif di bawah untuk meninjau lokasi uji tanah, uji air, hardware panel surya, pesantren agritech, demplot, hingga konservasi komunitas beserta koordinat GPS dan temuannya.
                    </p>
                </div>
                <a href="{{ route('dampak') }}" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-[#C5A36A] px-6 py-3 text-sm font-bold text-[#0F3526] transition hover:bg-[#D8B982]">
                    <span>Buka Impact Observatory Lengkap</span>
                    <span>→</span>
                </a>
            </div>

            {{-- Live Interactive 21-Marker GPS Validation Map RIGHT AT THE TOP --}}
            <div class="reveal">
                <x-validation-map :sites="$impact['sites']" :compact="true" />
            </div>

            {{-- Validated Pilot Metrics --}}
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 reveal">
                @foreach($impact['validated_metrics'] as $metric)
                    <div class="rounded-3xl border border-white/12 bg-white/6 p-6 backdrop-blur-sm">
                        <span class="inline-block rounded-full bg-[#9ED197]/20 px-2.5 py-0.5 text-[11px] font-semibold text-[#9ED197]">{{ $metric['badge'] }}</span>
                        <p class="mt-4 font-mono text-3xl font-extrabold text-white sm:text-4xl">{{ $metric['value'] }}</p>
                        <p class="mt-1 text-sm font-bold text-[#E8D5B0]">{{ $metric['label'] }}</p>
                        <p class="mt-2 text-xs leading-relaxed text-[#BBD0C2]">{{ $metric['context'] }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Visual Numbered Real Field Documentation Showcase (01–06 of 16 WebP Photos) --}}
            <div class="space-y-4 reveal">
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#9ED197]">Dokumentasi Nyata di Lapangan (WebP Super Ringan)</p>
                        <h3 class="mt-1 text-xl font-bold text-white sm:text-2xl">Cuplikan Slide Foto 01–06 dari 16 Dokumentasi Lapangan</h3>
                    </div>
                    <a href="{{ route('dampak') }}#galeri-foto" class="inline-flex items-center gap-1.5 rounded-full border border-[#E8D5B0]/40 bg-white/10 px-4 py-2 text-xs font-bold text-[#E8D5B0] transition hover:bg-white/20">
                        <span>Buka Semua 16 Slide Foto Lapangan</span>
                        <span>→</span>
                    </a>
                </div>
                <div class="grid gap-3.5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach(array_slice($impact['photo_deck'], 0, 6) as $photo)
                        <a href="{{ route('dampak') }}#galeri-foto" class="group overflow-hidden rounded-2xl border border-white/12 bg-white/6 transition hover:border-[#E8D5B0]/50">
                            <div class="relative aspect-[16/10] overflow-hidden bg-[#162E23]">
                                <img src="{{ asset(ltrim($photo['thumb'], '/')) }}" loading="lazy" decoding="async" alt="Foto {{ $photo['number'] }} — {{ $photo['topic'] }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                <span class="absolute left-2.5 top-2.5 rounded-lg bg-[#0F3526]/90 px-2 py-0.5 font-mono text-[11px] font-extrabold text-[#E8D5B0]">NO. {{ $photo['number'] }}</span>
                            </div>
                            <div class="p-3.5">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-[#9ED197]">{{ $photo['category'] }}</p>
                                <p class="mt-0.5 text-xs font-bold text-white line-clamp-1">{{ $photo['topic'] }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Interactive Before & After Preview (Garut Watermelon) --}}
            <div class="grid items-center gap-8 rounded-3xl border border-white/12 bg-white/5 p-6 sm:p-8 lg:grid-cols-12 reveal">
                <div class="lg:col-span-6 space-y-4">
                    <span class="inline-block rounded-full bg-[#C5A36A]/20 px-3 py-1 text-xs font-semibold text-[#E8D5B0]">
                        Interactive Before &amp; After · Kebun Semangka Cijayana, Garut
                    </span>
                    <h3 class="text-2xl font-bold text-white">Pemulihan Tanah Pesisir dalam 1 Siklus Budidaya</h3>
                    <p class="text-xs leading-relaxed text-[#C4D8CA]">
                        Geser garis pembanding untuk melihat ilustrasi perubahan kondisi lahan sebelum dan sesudah intervensi pengelolaan tanah + pemupukan presisi berbasis SoilSense (hari ke-50 setelah tanam: buah semangka rata-rata &gt;4 kg/butir).
                    </p>

                    <div class="overflow-hidden rounded-2xl border border-white/12">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-white/10 text-[#9ED197]">
                                <tr>
                                    <th class="px-3.5 py-2.5">Parameter</th>
                                    <th class="px-3.5 py-2.5">Before</th>
                                    <th class="px-3.5 py-2.5">After</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10 font-mono">
                                @foreach($impact['garut_before_after'] as $row)
                                    <tr>
                                        <td class="px-3.5 py-2.5 font-sans font-medium text-white">{{ $row['parameter'] }}</td>
                                        <td class="px-3.5 py-2.5 text-[#D8B982]">{{ $row['before'] }}</td>
                                        <td class="px-3.5 py-2.5 font-bold text-[#9ED197]">{{ $row['after'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div data-before-after class="relative overflow-hidden rounded-2xl border border-white/15 aspect-[16/11] select-none bg-[#162920]">
                        <img src="{{ asset('images/leaf-soil.webp') }}" loading="lazy" decoding="async" alt="Kondisi tanah pulih dan subur setelah intervensi" class="absolute inset-0 h-full w-full object-cover">
                        <span class="absolute right-3 top-3 z-10 rounded-full bg-[#174D37]/90 px-3 py-1 text-[11px] font-bold text-white backdrop-blur-xs">
                            AFTER · pH 6,40 · EC 455 µS/cm
                        </span>

                        <div data-ba-overlay class="absolute inset-0" style="clip-path: inset(0 48% 0 0);">
                            <img src="{{ asset('images/leaf-soil.webp') }}" loading="lazy" decoding="async" alt="Ilustrasi baseline tanah awal sebelum intervensi" class="h-full w-full object-cover grayscale contrast-90 sepia-[.45] brightness-90">
                            <span class="absolute left-3 top-3 z-10 rounded-full bg-[#4A3B28]/90 px-3 py-1 text-[11px] font-bold text-[#F6E9D2] backdrop-blur-xs">
                                BEFORE · pH 5,90 · EC 72 µS/cm
                            </span>
                        </div>

                        <div data-ba-divider class="pointer-events-none absolute inset-y-0 z-20 w-0.5 bg-white shadow-lg" style="left: 52%;">
                            <div class="absolute top-1/2 -left-4 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full border-2 border-[#174D37] bg-white text-xs font-bold text-[#174D37] shadow-md">
                                ↔
                            </div>
                        </div>

                        <input type="range" min="5" max="95" value="52" data-ba-range aria-label="Geser perbandingan sebelum dan sesudah pemulihan lahan" class="absolute inset-0 z-30 h-full w-full cursor-ew-resize opacity-0">
                    </div>
                    <p class="mt-2 text-center text-[11px] text-[#9BB4A3]">
                        Geser kiri/kanan untuk membandingkan fase baseline vs pasca-intervensi (data aktual Kebun Semangka Garut).
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 04 (PRIORITAS #3): BUKTI LEGALITAS, BUKU & RISET ILMIAH (3 HAKI · 3 BUKU · 11 ABSTRAK) --}}
    <section id="bukti-riset" class="bg-mist-band py-20 sm:py-24 border-b border-[#174D37]/10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between reveal">
                <div class="max-w-3xl">
                    <span class="inline-block rounded-full bg-[#FAF5E8] border border-[#C5A36A]/50 px-3 py-1 font-mono text-[11px] font-extrabold text-[#7A591C]">
                        PRIORITAS 03 · HAKI RESMI, BUKU LENGKAP &amp; RISET ILMIAH
                    </span>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-[#13251D] sm:text-4xl">
                        Grounded in Knowledge. Protected by IP. Driven by Evidence.
                    </h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-[#4D6257] sm:text-base">
                        Seluruh bukti kekayaan intelektual (3 HAKI DJKI Kemenkum RI), 3 buku publikasi lengkap (146 halaman), dan 11 draft abstrak penelitian JTRDCS dapat dibuka, dilihat pratinjau visualnya, serta diunduh PDF aslinya secara langsung.
                    </p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-3 reveal">
                {{-- Card 1: 3 HAKI Resmi DJKI with Real Certificate Thumbnails --}}
                <div class="flex flex-col justify-between rounded-3xl border border-[#C5A36A]/45 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-full bg-[#FAF5E8] px-3 py-1 font-mono text-[11px] font-extrabold text-[#8A6118]">/haki · 3 Sertifikat PDF</span>
                            <span class="font-mono text-[10px] font-bold text-[#174D37]">DJKI · BSrE</span>
                        </div>
                        <div class="mt-4 grid grid-cols-3 gap-2">
                            @foreach($hakiDocuments as $haki)
                                <a href="{{ route('haki') }}#{{ $haki['id'] }}" class="group overflow-hidden rounded-xl border border-[#C5A36A]/50 bg-[#FAF5E8] shadow-xs">
                                    <img src="{{ asset(ltrim($haki['cover_image'], '/')) }}" loading="lazy" decoding="async" alt="Sertifikat HAKI {{ $haki['record_number'] }}" class="aspect-[210/297] w-full object-cover object-top transition duration-300 group-hover:scale-105">
                                </a>
                            @endforeach
                        </div>
                        <h3 class="mt-4 text-xl font-extrabold text-[#13251D]">3 Dokumen HAKI (Hak Cipta)</h3>
                        <ul class="mt-2.5 space-y-1.5 text-xs text-[#364F43]">
                            @foreach($hakiDocuments as $haki)
                                <li class="flex items-start gap-2">
                                    <span class="rounded bg-[#FAF5E8] px-1.5 py-0.5 font-mono text-[10px] font-extrabold text-[#8A6118] shrink-0">{{ $haki['number'] }}</span>
                                    <span class="line-clamp-1"><strong>{{ $haki['record_number'] }}</strong> · {{ $haki['topic_summary'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <a href="{{ route('haki') }}" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#174D37] px-5 py-3 text-xs font-bold text-white transition hover:bg-[#0F3526]">
                        <span>Buka 3 Slide &amp; PDF Sertifikat HAKI</span>
                        <span>→</span>
                    </a>
                </div>

                {{-- Card 2: 3 Real Books with Auto-Rendered Page 1 Covers --}}
                <div class="flex flex-col justify-between rounded-3xl border border-[#174D37]/15 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-full bg-[#EDF3EC] px-3 py-1 font-mono text-[11px] font-extrabold text-[#174D37]">/buku · 3 Buku PDF</span>
                            <span class="font-mono text-[10px] font-bold text-[#6F9D69]">146 HALAMAN</span>
                        </div>
                        <div class="mt-4 grid grid-cols-3 gap-2">
                            @foreach($books as $book)
                                <a href="{{ route('buku') }}#{{ $book['id'] }}" class="group overflow-hidden rounded-xl border border-[#174D37]/15 bg-[#F8FAF7] shadow-xs">
                                    <img src="{{ asset(ltrim($book['cover_image'], '/')) }}" loading="lazy" decoding="async" alt="Cover {{ $book['title'] }}" class="aspect-[210/297] w-full object-cover object-top transition duration-300 group-hover:scale-105">
                                </a>
                            @endforeach
                        </div>
                        <h3 class="mt-4 text-xl font-extrabold text-[#13251D]">3 Lampiran Buku &amp; Panduan</h3>
                        <ul class="mt-2.5 space-y-1.5 text-xs text-[#364F43]">
                            @foreach($books as $book)
                                <li class="flex items-start gap-2">
                                    <span class="rounded bg-[#EDF3EC] px-1.5 py-0.5 font-mono text-[10px] font-extrabold text-[#174D37] shrink-0">{{ $book['number'] }}</span>
                                    <span class="line-clamp-1"><strong>{{ $book['title'] }}</strong> ({{ $book['pages'] }})</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <a href="{{ route('buku') }}" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#174D37] px-5 py-3 text-xs font-bold text-white transition hover:bg-[#0F3526]">
                        <span>Buka 3 Cover &amp; PDF Buku Lengkap</span>
                        <span>→</span>
                    </a>
                </div>

                {{-- Card 3: 11 JTRDCS Research Abstracts Numbered Visual Deck --}}
                <div class="flex flex-col justify-between rounded-3xl border border-[#14585A]/20 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-full bg-[#E8F4F3] px-3 py-1 font-mono text-[11px] font-extrabold text-[#14585A]">/abstrak · 11 Draft PDF</span>
                            <span class="font-mono text-[10px] font-bold text-[#14585A]">JTRDCS 2026</span>
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-1.5">
                            @foreach(array_slice($abstracts, 0, 6) as $paper)
                                <a href="{{ route('abstrak') }}" class="rounded-xl border border-[#14585A]/15 bg-[#F4FAF9] px-2.5 py-2 transition hover:border-[#14585A] hover:bg-[#E8F4F3]">
                                    <span class="font-mono text-[10px] font-extrabold text-[#14585A]">NO. {{ $paper['number'] }} · {{ $paper['label'] }}</span>
                                    <p class="mt-0.5 text-[10px] font-semibold leading-snug text-[#13251D] line-clamp-2">{{ $paper['topic_summary'] }}</p>
                                </a>
                            @endforeach
                        </div>
                        <h3 class="mt-4 text-xl font-extrabold text-[#13251D]">11 Draft Abstrak Riset JTRDCS</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-[#4D6257]">
                            Presentasi bernomor <strong>01–11</strong> lengkap dengan PDF asli: AIoT Monitoring, Edge AI Tanah, XAI Agronomi, Irigasi Cerdas, RAG Kearifan Lokal, HCD, Bisnis Digital &amp; Prediksi Iklim Random Forest.
                        </p>
                    </div>
                    <a href="{{ route('abstrak') }}" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#14585A] px-5 py-3 text-xs font-bold text-white transition hover:bg-[#0E3F41]">
                        <span>Buka Semua 11 Slide &amp; PDF Riset</span>
                        <span>→</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- SPECIAL SHOWCASE: ANIMATED AI BOT AGRONEX ON WHATSAPP --}}
    <x-whatsapp-ai-showcase :whatsapp-url="$brand['whatsapp_url']" :whatsapp-display="$brand['whatsapp_display']" />

    {{-- SECTION 05: OUR TECHNOLOGY ECOSYSTEM (4 Modular Units + Terra AI) --}}
    <section class="py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between reveal">
                <div class="max-w-3xl">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#6F9D69]">Our Technology Ecosystem</p>
                    <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-[#13251D] sm:text-4xl">
                        Teknologi yang Memahami Lahan — Modular, Solar-Powered &amp; Offline-Ready
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-[#4D6257] sm:text-base">
                        <strong class="text-[#174D37]">Modular by Design. Integrated by Purpose. Scalable by Need.</strong> Perangkat kami hanyalah salah satu alat bantu paling penting untuk mengambil variabel kunci lapangan—keputusan utamanya tetap berpihak pada pemulihan tanah dan petani.
                    </p>
                </div>
                <a href="{{ route('teknologi') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-full border border-[#174D37]/25 px-5 py-2.5 text-sm font-semibold text-[#174D37] transition hover:bg-[#EDF3EC]">
                    <span>Arsitektur Lengkap</span>
                    <span>→</span>
                </a>
            </div>

            {{-- 4 Clickable Module Cards with Custom Technical Illustrations --}}
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4 reveal">
                @foreach($modules as $mod)
                    <a href="{{ route('modul.show', $mod['route_param']) }}" class="group flex flex-col justify-between rounded-3xl border border-[#174D37]/12 bg-white p-5 shadow-xs transition duration-300 hover:-translate-y-1 hover:border-[#174D37]/40 hover:shadow-lg">
                        <div>
                            <x-tech-illustration :type="$mod['route_param']" class="w-full h-32" />
                            <div class="mt-4 flex items-center justify-between gap-2">
                                <span class="rounded-full px-3 py-1 text-[11px] font-bold" style="background-color: {{ $mod['badge_bg'] }}; color: {{ $mod['accent'] }};">
                                    {{ explode('·', $mod['category'])[0] }}
                                </span>
                                <span class="font-mono text-xs text-[#6F9D69] transition group-hover:translate-x-1">Demo →</span>
                            </div>
                            <h3 class="mt-3 text-xl font-extrabold text-[#13251D]">{{ $mod['name'] }}</h3>
                            <p class="text-xs font-medium text-[#6F9D69]">{{ $mod['subtitle'] }}</p>
                            <p class="mt-3 text-xs leading-relaxed text-[#4D6257]">{{ $mod['tagline'] }}</p>

                            <div class="mt-4 flex flex-wrap gap-1.5">
                                @foreach(array_slice($mod['variables'], 0, 3) as $var)
                                    <span class="rounded-lg bg-[#F8FAF7] px-2 py-1 text-[11px] font-medium text-[#364F43] border border-[#174D37]/8">{{ $var['name'] }}</span>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-6 flex items-center justify-between border-t border-[#174D37]/8 pt-4 text-xs font-semibold text-[#174D37]">
                            <span>Jelajahi &amp; Coba Simulasi</span>
                            <span class="transition group-hover:translate-x-1">↗</span>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- Terra AI Interactive 3-Mode Panel --}}
            <div class="reveal">
                <x-terra-switcher :terra="$terra" />
            </div>
        </div>
    </section>

    {{-- SECTION 06: BEYOND MONITORING — MODULAR APPLICATIONS & SYSTEM EXPLORER --}}
    <section class="bg-[#EDF3EC]/55 py-20 sm:py-24 border-y border-[#174D37]/8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between reveal">
                <div class="max-w-3xl">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#6F9D69]">Beyond Monitoring · Integrated Applications</p>
                    <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-[#13251D] sm:text-4xl">
                        One Ecosystem. Multiple Possibilities.
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-[#4D6257] sm:text-base">
                        Setiap modul dapat dirangkai, di-upgrade bertahap, dan dihubungkan dengan pompa, solenoid valve, exhaust fan, misting, maupun sistem otomatisasi lainnya.
                    </p>
                </div>
                <a href="{{ route('aplikasi') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-[#174D37] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#0F3526]">
                    <span>Lihat Semua 14+ Aplikasi</span>
                    <span>→</span>
                </a>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 reveal">
                @foreach($applications['flagship'] as $app)
                    <div class="flex flex-col justify-between rounded-3xl border border-[#174D37]/10 bg-white p-5 transition hover:border-[#174D37]/30 hover:shadow-md">
                        <div>
                            <x-tech-illustration :type="$app['id']" class="w-full h-28" />
                            <div class="mt-4 flex items-center justify-between">
                                <span class="font-mono text-xs font-bold text-[#C5A36A]">{{ $app['number'] }}</span>
                                <span class="rounded-full bg-[#EDF3EC] px-2.5 py-0.5 text-[10px] font-semibold text-[#174D37]">Automation-Ready</span>
                            </div>
                            <h3 class="mt-2.5 text-lg font-bold text-[#13251D]">{{ $app['name'] }}</h3>
                            <p class="mt-1.5 text-xs leading-relaxed text-[#4D6257]">{{ $app['summary'] }}</p>
                        </div>
                        <p class="mt-4 rounded-xl bg-[#F8FAF7] px-3 py-2 font-mono text-[11px] font-semibold text-[#174D37] border border-[#174D37]/8">
                            {{ $app['modules_label'] }}
                        </p>
                    </div>
                @endforeach
            </div>

            <div class="reveal">
                <x-system-explorer />
            </div>
        </div>
    </section>

    {{-- SECTION 07: LOCAL KNOWLEDGE MEETS SCIENCE & LIVING COMMUNITY --}}
    <section class="py-20 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-16">
            <div class="grid items-center gap-10 lg:grid-cols-12 reveal">
                <div class="lg:col-span-5 space-y-5">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#C5A36A]">Local Knowledge, Living Science</p>
                    <h2 class="text-3xl font-extrabold tracking-tight text-[#13251D] sm:text-4xl">
                        Inovasi Dimulai dengan Mendengarkan Lahan &amp; Petani
                    </h2>
                    <p class="text-sm leading-relaxed text-[#4D6257] sm:text-base">
                        Petani telah mengenali karakter lahannya jauh sebelum sensor hadir. AGRONEX REGEN hadir bukan untuk menggantikan pengetahuan lokal tersebut, melainkan mendokumentasikan, menghubungkan, dan memperkuatnya secara etis melalui ilmu pengetahuan dan teknologi.
                    </p>
                    <div class="overflow-hidden rounded-2xl border border-[#174D37]/12 bg-white shadow-xs">
                        <div class="relative aspect-[16/9] overflow-hidden bg-[#DCE7DA]">
                            <img src="{{ asset('images/dokumentasi/thumb/foto-06.webp') }}" loading="lazy" decoding="async" alt="Dialog langsung tim AGRONEX REGEN bersama petani hortikultura Jawa Barat" class="h-full w-full object-cover">
                            <span class="absolute left-3 bottom-3 rounded-full bg-[#0F3526]/90 px-3 py-1 font-mono text-[10px] font-bold text-[#E8D5B0] backdrop-blur-xs">
                                Validasi ±70 Petani · 8 Kabupaten Jabar
                            </span>
                        </div>
                        <div class="bg-[#E9E7DB]/60 p-3.5 text-xs leading-relaxed text-[#3B4C43]">
                            <strong class="text-[#174D37]">Etika Kepemilikan Pengetahuan:</strong> Setiap dokumentasi kearifan lokal mencatat wilayah asal, persetujuan komunitas, serta menghormati pengetahuan yang perlu dijaga.
                        </div>
                    </div>
                    <a href="{{ route('regen') }}#kearifan-lokal" class="inline-flex items-center gap-2 text-sm font-semibold text-[#174D37] hover:underline">
                        <span>Jelajahi Integrasi Kearifan Lokal</span>
                        <span>→</span>
                    </a>
                </div>

                <div class="lg:col-span-7 grid gap-3.5 sm:grid-cols-2">
                    @foreach(array_slice($localKnowledge, 0, 6) as $idx => $lk)
                        <div class="rounded-2xl border border-[#174D37]/10 bg-white p-4 shadow-2xs transition hover:border-[#174D37]/30 hover:shadow-sm space-y-2.5">
                            <x-narrative-illustration :type="'local-'.$idx" class="w-full h-20" />
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#C5A36A]">{{ $lk['origin'] }}</span>
                                <h3 class="mt-0.5 text-sm font-bold text-[#13251D]">{{ $lk['practice'] }}</h3>
                                <p class="mt-1 text-xs leading-relaxed text-[#4D6257]">{{ $lk['integration'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="space-y-8 reveal">
                <div class="max-w-3xl">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#6F9D69]">Community &amp; Farmers · A Living Community</p>
                    <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-[#13251D] sm:text-4xl">
                        Regeneration Is a Collective Journey.
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-[#4D6257] sm:text-base">
                        Kami percaya, tanah yang pulih membutuhkan manusia yang saling menguatkan. AGRONEX REGEN mendampingi kelompok tani tumbuh menjadi komunitas belajar dan ekonomi bersama.
                    </p>
                </div>

                @php
                    $stagePhotos = [
                        '/images/dokumentasi/thumb/foto-06.webp',
                        '/images/dokumentasi/thumb/foto-19.webp',
                        '/images/dokumentasi/thumb/foto-15.webp',
                        '/images/dokumentasi/thumb/foto-04.webp',
                        '/images/dokumentasi/thumb/foto-02.webp',
                    ];
                @endphp
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    @foreach($communityModel as $idx => $stage)
                        <div class="group overflow-hidden rounded-2xl border border-[#174D37]/12 bg-white shadow-xs transition hover:-translate-y-1 hover:shadow-md flex flex-col">
                            <div class="relative aspect-[16/10] overflow-hidden bg-[#DCE7DA]">
                                <img
                                    src="{{ asset(ltrim($stagePhotos[$idx] ?? $stagePhotos[0], '/')) }}"
                                    loading="lazy"
                                    decoding="async"
                                    alt="Tahap {{ $stage['step'] }} — {{ $stage['title'] }}"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                >
                                <span class="absolute left-2.5 top-2.5 rounded-lg bg-[#0F3526]/90 px-2 py-0.5 font-mono text-[10px] font-extrabold text-[#E8D5B0]">
                                    TAHAP {{ $stage['step'] }}
                                </span>
                            </div>
                            <div class="p-4 flex-1">
                                <h3 class="text-sm font-bold text-[#13251D]">{{ $stage['title'] }}</h3>
                                <p class="mt-1.5 text-xs leading-relaxed text-[#4D6257]">{{ $stage['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="rounded-3xl border border-[#174D37]/12 bg-white p-6 sm:p-8 shadow-xs">
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-[#6F9D69]">Jejaring Mitra &amp; Ekosistem Kolaborasi</p>
                            <h3 class="mt-1 text-xl font-extrabold text-[#13251D]">Didukung Mitra Komunitas, Riset, Industri &amp; Pemerintah</h3>
                        </div>
                        <a href="{{ route('tim') }}#kolaborasi" class="text-xs font-bold text-[#174D37] hover:underline">Jadi Mitra Kolaborasi →</a>
                    </div>
                    <div class="mt-6 grid grid-cols-2 gap-3.5 sm:grid-cols-4">
                        @foreach($team['partners'] as $partner)
                            <div class="group relative flex flex-col items-center justify-between rounded-2xl border p-4 text-center transition hover:-translate-y-0.5 hover:bg-white hover:shadow-md {{ !empty($partner['featured']) ? 'border-[#C5A36A] bg-[#FAF5E8]/75 ring-1 ring-[#C5A36A]/35' : 'border-[#174D37]/10 bg-[#F8FAF7] hover:border-[#174D37]/30' }}">
                                @if(!empty($partner['featured']))
                                    <span class="mb-2 rounded-full bg-[#174D37] px-2.5 py-0.5 font-mono text-[9px] font-extrabold uppercase tracking-wider text-[#E8D5B0]">Ekosistem Induk</span>
                                @endif
                                <div class="flex h-20 w-full items-center justify-center rounded-xl bg-white p-2.5 border border-[#174D37]/8">
                                    <img
                                        src="{{ asset(ltrim($partner['logo'], '/')) }}"
                                        alt="Logo {{ $partner['name'] }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="max-h-full max-w-full object-contain transition duration-300 group-hover:scale-105"
                                    >
                                </div>
                                <div class="mt-3">
                                    <p class="text-xs font-extrabold leading-snug text-[#13251D]">{{ $partner['name'] }}</p>
                                    <p class="mt-0.5 text-[10px] font-medium leading-snug {{ !empty($partner['featured']) ? 'text-[#7A591C] font-semibold' : 'text-[#5A7165]' }}">{{ $partner['type'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 08: MANIFESTO & CLOSING CTA --}}
    <section class="pt-4 pb-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-[2rem] bg-[#174D37] p-8 text-white shadow-xl sm:p-12 lg:p-16 reveal">
                <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-[#6F9D69]/25 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-16 -left-16 h-64 w-64 rounded-full bg-[#C5A36A]/20 blur-3xl"></div>

                <div class="relative z-10 max-w-3xl space-y-6">
                    <span class="inline-block rounded-full border border-white/20 bg-white/10 px-4 py-1 text-xs font-semibold text-[#E8D5B0]">
                        Manifesto AGRONEX REGEN
                    </span>
                    <h2 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl leading-[1.12]">
                        We Don’t Just Build Smart Farms. We Build Regenerative Agricultural Ecosystems.
                    </h2>
                    <p class="text-sm leading-relaxed text-[#DCE8DF] sm:text-base">
                        The Future of Agriculture Is Something We Grow Together. Bergabunglah bersama petani, pesantren, akademisi, pemerintah, CSR, dan investor dalam memulihkan lahan serta membangun masa depan pangan yang lebih adil dan tangguh.
                    </p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <a href="{{ route('tim') }}#kolaborasi" class="inline-flex items-center gap-2 rounded-full bg-[#C5A36A] px-6 py-3.5 text-sm font-bold text-[#0F3526] transition hover:bg-[#D8B982]">
                            <span>Become a Partner · Jalin Kolaborasi</span>
                            <span>↗</span>
                        </a>
                        <a href="{{ route('tim') }}" class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/10 px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-white/20">
                            <span>Kenali Tim &amp; Pitch Deck</span>
                        </a>
                        <a href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full border border-white/20 px-5 py-3.5 text-sm font-semibold text-[#DCE8DF] transition hover:bg-white/10">
                            <span>WhatsApp: {{ $brand['whatsapp_display'] }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
