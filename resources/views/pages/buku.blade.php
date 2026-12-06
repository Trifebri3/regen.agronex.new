@extends('layouts.app')

@section('title', 'Lampiran 3 Buku & Panduan Ekosistem | AGRONEX REGEN')
@section('meta_description', 'Katalog visual bernomor 01–03 buku resmi AGRONEX REGEN: Tanah yang Mengingat (65 hal.), Panduan Lengkap Menggunakan APP AGRONEX (21 hal.), dan AGRONEX Technical Implementation Guide (60 hal.), lengkap dengan cover halaman pertama PDF dan pratinjau dokumen asli.')

@section('content')
    {{-- PPT-Style Header + Visual Numbered Book Index --}}
    <section class="bg-mist-band py-14 sm:py-20 border-b border-[#174D37]/8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-4xl space-y-4">
                    <span class="inline-flex items-center gap-2 rounded-full bg-[#F7F1E3] px-3.5 py-1 font-mono text-xs font-bold text-[#9E7428]">
                        /buku · 3 Buku PDF Lengkap · Cover Otomatis Halaman Pertama
                    </span>
                    <h1 class="text-4xl font-extrabold tracking-tight text-[#13251D] sm:text-5xl">
                        Lampiran Buku &amp; Panduan Ekosistem
                    </h1>
                    <p class="text-base leading-relaxed text-[#364F43]">
                        Disajikan secara visual bernomor layaknya presentasi slide—lengkap dengan <strong>cover asli halaman pertama setiap PDF</strong> (dikonversi ke WebP super ringan), daftar isi, serta pratinjau naskah PDF penuh yang dapat dibaca langsung atau diunduh.
                    </p>
                </div>
                <button type="button" data-modal-open="buku-01" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-[#174D37] px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-[#0F3526] cursor-pointer">
                    <span>Mulai Mode Presentasi (Buku 01 → 03)</span>
                    <span>▶</span>
                </button>
            </div>

            {{-- Visual Numbered Index Bar (Nomor 01, 02, 03 + Mini Real Cover) --}}
            <div class="grid gap-3.5 md:grid-cols-3">
                @foreach($books as $book)
                    <a href="#{{ $book['id'] }}" class="group flex items-center gap-3.5 rounded-2xl border border-[#174D37]/15 bg-white p-3.5 shadow-xs transition hover:-translate-y-0.5 hover:border-[#174D37] hover:shadow-md">
                        <div class="relative h-16 w-12 shrink-0 overflow-hidden rounded-lg border border-[#174D37]/15 bg-[#F4F7F4] shadow-xs">
                            <img
                                src="{{ asset(ltrim($book['cover_image'], '/')) }}"
                                alt="Cover {{ $book['title'] }}"
                                loading="lazy"
                                decoding="async"
                                class="h-full w-full object-cover object-top transition duration-300 group-hover:scale-105"
                            >
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="rounded-md px-2 py-0.5 font-mono text-[10px] font-extrabold text-white" style="background-color: {{ $book['accent'] }};">
                                    NO. {{ $book['number'] }}
                                </span>
                                <span class="font-mono text-[11px] font-semibold text-[#5A7165]">{{ $book['pages'] }}</span>
                            </div>
                            <p class="mt-1 text-xs font-extrabold text-[#13251D] group-hover:text-[#174D37] line-clamp-1">
                                {{ $book['title'] }}
                            </p>
                            <p class="mt-0.5 text-[11px] leading-snug text-[#4D6257] line-clamp-2">
                                Tentang {{ $book['topic_summary'] }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PPT-Style Full Book Showcase Cards (Nomor 01 – 03) --}}
    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-12">
            @foreach($books as $index => $book)
                @php
                    $prevId = $books[$index - 1]['id'] ?? $books[count($books) - 1]['id'];
                    $nextId = $books[$index + 1]['id'] ?? $books[0]['id'];
                    $prevNum = str_pad((string) ($index === 0 ? count($books) : $index), 2, '0', STR_PAD_LEFT);
                    $nextNum = str_pad((string) ($index + 2 > count($books) ? 1 : $index + 2), 2, '0', STR_PAD_LEFT);
                @endphp

                <article id="{{ $book['id'] }}" class="overflow-hidden rounded-[2rem] border border-[#174D37]/15 bg-white shadow-md">
                    {{-- Top Slide Banner --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 text-white sm:px-8" style="background-color: {{ $book['accent'] }};">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="rounded-xl bg-white/15 px-3 py-1 font-mono text-sm font-extrabold">
                                BUKU NOMOR {{ $book['number'] }}
                            </span>
                            <span class="text-xs font-semibold text-white/95 sm:text-sm">
                                Tentang {{ $book['topic_summary'] }}
                            </span>
                        </div>
                        <span class="rounded-full bg-white/15 px-3 py-1 font-mono text-[11px] font-bold text-[#F5E6C8]">
                            {{ $book['code'] }} · {{ $book['pages'] }}
                        </span>
                    </div>

                    <div class="grid gap-8 p-6 sm:p-8 lg:grid-cols-12 items-start">
                        {{-- Left Column: Auto-Rendered Page 1 Real Book Cover --}}
                        <div class="lg:col-span-4 space-y-3">
                            <button
                                type="button"
                                data-modal-open="{{ $book['id'] }}"
                                class="group relative block w-full overflow-hidden rounded-2xl border border-[#174D37]/15 bg-[#F4F7F4] text-left shadow-lg transition duration-300 hover:-translate-y-1 hover:shadow-xl cursor-pointer"
                            >
                                {{-- Subtle Book Spine Highlight --}}
                                <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-3 bg-gradient-to-r from-black/15 via-white/20 to-transparent"></div>

                                <div class="aspect-[210/297] w-full overflow-hidden bg-white">
                                    <img
                                        src="{{ asset(ltrim($book['cover_image'], '/')) }}"
                                        alt="Cover Halaman 1 — {{ $book['title'] }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-[1.03]"
                                    >
                                </div>

                                <div class="flex items-center justify-between border-t border-[#174D37]/10 bg-[#F8FAF7] px-4 py-2.5 text-[11px] font-bold text-[#174D37]">
                                    <span>Cover Halaman 1 PDF Asli</span>
                                    <span class="transition group-hover:translate-x-0.5">Pratinjau ↗</span>
                                </div>
                            </button>

                            <p class="text-center font-mono text-[10px] text-[#5A7165]">
                                {{ $book['status'] }} · Tahun {{ $book['year'] }}
                            </p>
                        </div>

                        {{-- Right Column: Editorial Slide Breakdown, KPI Metrics & TOC --}}
                        <div class="lg:col-span-8 space-y-5">
                            <div>
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="rounded-full bg-[#EDF3EC] px-3 py-0.5 font-semibold text-[#174D37]">{{ $book['category'] }}</span>
                                    <span class="rounded-full bg-[#F7F1E3] px-3 py-0.5 font-mono font-bold text-[#8A6118]">{{ $book['pages'] }}</span>
                                    <span class="text-[#5A7165]">· {{ $book['authors'] }}</span>
                                </div>

                                <h2 class="mt-3 text-2xl font-extrabold leading-snug text-[#13251D] sm:text-3xl">
                                    {{ $book['title'] }}
                                </h2>
                                <p class="mt-1 text-sm font-medium text-[#174D37]">
                                    {{ $book['subtitle'] }}
                                </p>
                                <p class="mt-3 text-sm leading-relaxed text-[#4D6257]">
                                    {{ $book['summary'] }}
                                </p>
                            </div>

                            {{-- 3 PPT Visual KPI Boxes --}}
                            <div class="grid gap-2.5 sm:grid-cols-3">
                                @foreach($book['metrics'] as $metric)
                                    <div class="rounded-2xl border border-[#174D37]/12 bg-[#F8FAF7] p-3.5 text-center">
                                        <p class="font-mono text-lg font-extrabold text-[#174D37]">{{ $metric['value'] }}</p>
                                        <p class="mt-0.5 text-[11px] font-medium text-[#4D6257]">{{ $metric['label'] }}</p>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Quote Callout --}}
                            <blockquote class="rounded-2xl border-l-4 bg-[#EDF3EC]/60 px-4 py-3 text-xs italic leading-relaxed text-[#1E352B]" style="border-left-color: {{ $book['accent'] }};">
                                “{{ $book['quote'] }}”
                            </blockquote>

                            {{-- Structured Table of Contents Preview --}}
                            <div class="rounded-2xl border border-[#174D37]/10 bg-[#F8FAF7] p-4 sm:p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#174D37]">
                                        Struktur &amp; Daftar Isi Asli ({{ count($book['chapters']) }} Bagian/Bab)
                                    </p>
                                    <span class="font-mono text-[10px] font-bold text-[#6F9D69]">ISI LENGKAP DI PDF</span>
                                </div>
                                <ol class="mt-3 grid gap-2 sm:grid-cols-2 text-xs text-[#263C31]">
                                    @foreach($book['chapters'] as $ch)
                                        <li class="flex items-start gap-2 rounded-xl bg-white px-3 py-2 border border-[#174D37]/8">
                                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#6F9D69]"></span>
                                            <span class="leading-snug">{{ $ch }}</span>
                                        </li>
                                    @endforeach
                                </ol>
                            </div>

                            {{-- Direct Action Buttons --}}
                            <div class="flex flex-wrap items-center gap-2.5 pt-1">
                                <button type="button" data-modal-open="{{ $book['id'] }}" class="inline-flex items-center gap-2 rounded-full bg-[#174D37] px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-[#0F3526] cursor-pointer">
                                    <span>Baca Buku &amp; PDF Asli (Mode Slide)</span>
                                    <span>↗</span>
                                </button>
                                <a href="{{ asset(ltrim($book['pdf_url'], '/')) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-full border border-[#174D37]/25 bg-white px-4 py-2.5 text-xs font-semibold text-[#174D37] transition hover:bg-[#EDF3EC]">
                                    <span>Buka PDF Layar Penuh ↗</span>
                                </a>
                                <a href="{{ asset(ltrim($book['pdf_url'], '/')) }}" download="{{ $book['pdf_filename'] }}" class="inline-flex items-center gap-1.5 rounded-full border border-[#C5A36A]/60 bg-[#FAF5E8] px-4 py-2.5 text-xs font-bold text-[#7A591C] transition hover:bg-[#F3EAD3]">
                                    <span>Unduh PDF</span>
                                    <span>↓</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>

                {{-- Interactive Book Slide & Live PDF Modal --}}
                <div data-modal="{{ $book['id'] }}" data-modal-tabs class="hidden fixed inset-0 z-50 items-center justify-center bg-[#0B2219]/80 p-3 sm:p-5 backdrop-blur-xs">
                    <div class="flex max-h-[94vh] w-full max-w-5xl flex-col overflow-hidden rounded-3xl bg-white shadow-2xl">
                        {{-- Modal Header --}}
                        <div class="flex items-start justify-between gap-4 border-b border-[#174D37]/12 px-5 py-4 sm:px-7">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-lg px-2.5 py-0.5 font-mono text-xs font-extrabold text-white" style="background-color: {{ $book['accent'] }};">
                                        BUKU {{ $book['number'] }} / {{ str_pad((string) count($books), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <span class="rounded-full bg-[#EDF3EC] px-2.5 py-0.5 font-mono text-[11px] font-bold text-[#174D37]">
                                        {{ $book['code'] }} · {{ $book['pages'] }}
                                    </span>
                                    <span class="hidden sm:inline text-xs text-[#5A7165]">{{ $book['status'] }}</span>
                                </div>
                                <h3 class="mt-2 text-base font-extrabold leading-snug text-[#13251D] sm:text-xl">{{ $book['title'] }}</h3>
                                <p class="mt-0.5 text-xs text-[#5A7165]">{{ $book['authors'] }} · {{ $book['year'] }}</p>
                            </div>
                            <button type="button" data-modal-close aria-label="Tutup" class="shrink-0 rounded-full bg-[#F8FAF7] p-2 text-[#174D37] hover:bg-[#EDF3EC] cursor-pointer">✕</button>
                        </div>

                        {{-- Modal Tab Switcher --}}
                        <div class="flex flex-wrap items-center gap-2 border-b border-[#174D37]/10 bg-[#F8FAF7] px-5 py-2.5 sm:px-7">
                            <button type="button" data-tab-btn="summary" class="rounded-full bg-[#174D37] px-4 py-1.5 text-xs font-bold text-white cursor-pointer">
                                Ringkasan, Cover &amp; Daftar Isi
                            </button>
                            <button type="button" data-tab-btn="pdf" class="rounded-full bg-[#EDF3EC] px-4 py-1.5 text-xs font-bold text-[#174D37] cursor-pointer">
                                Pratinjau PDF Asli ({{ $book['pages'] }})
                            </button>
                        </div>

                        {{-- Tab 1: Cover + Visual Summary + Complete TOC --}}
                        <div data-tab-panel="summary" class="flex-1 overflow-y-auto p-5 sm:p-7 space-y-6">
                            <div class="grid gap-6 md:grid-cols-12 items-start">
                                <div class="md:col-span-4">
                                    <div class="overflow-hidden rounded-2xl border border-[#174D37]/15 bg-white shadow-md">
                                        <img
                                            src="{{ asset(ltrim($book['cover_image'], '/')) }}"
                                            alt="Cover {{ $book['title'] }}"
                                            loading="lazy"
                                            decoding="async"
                                            class="w-full h-auto object-cover"
                                        >
                                    </div>
                                </div>

                                <div class="md:col-span-8 space-y-4">
                                    <div class="grid gap-2.5 sm:grid-cols-3">
                                        @foreach($book['metrics'] as $metric)
                                            <div class="rounded-2xl bg-[#0F3526] p-3.5 text-center text-white">
                                                <p class="font-mono text-xl font-extrabold text-[#E8D5B0]">{{ $metric['value'] }}</p>
                                                <p class="mt-0.5 text-[11px] text-[#C4D8CA]">{{ $metric['label'] }}</p>
                                            </div>
                                        @endforeach
                                    </div>

                                    <p class="text-sm leading-relaxed text-[#263C31]">{{ $book['summary'] }}</p>

                                    <div class="rounded-2xl bg-[#EDF3EC]/70 p-4">
                                        <p class="text-xs font-bold uppercase tracking-wider text-[#174D37]">Sorotan Utama Buku</p>
                                        <ul class="mt-2 space-y-1.5 text-xs text-[#1E352B]">
                                            @foreach($book['highlights'] as $hl)
                                                <li class="flex items-start gap-2">
                                                    <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#174D37]"></span>
                                                    <span>{{ $hl }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-2xl border border-[#174D37]/12 bg-[#F8FAF7] p-5">
                                <p class="text-xs font-bold uppercase tracking-wider text-[#174D37]">Daftar Isi Lengkap</p>
                                <ol class="mt-3 grid gap-2 sm:grid-cols-2 text-xs text-[#263C31]">
                                    @foreach($book['chapters'] as $ch)
                                        <li class="flex items-start gap-2 rounded-xl bg-white px-3 py-2 border border-[#174D37]/8">
                                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#6F9D69]"></span>
                                            <span>{{ $ch }}</span>
                                        </li>
                                    @endforeach
                                </ol>
                            </div>
                        </div>

                        {{-- Tab 2: Live Embedded Real Book PDF --}}
                        <div data-tab-panel="pdf" class="hidden flex-1 overflow-y-auto bg-[#F4F7F4] p-4 sm:p-6">
                            <div class="overflow-hidden rounded-2xl border border-[#174D37]/15 bg-white shadow-sm">
                                <iframe
                                    data-pdf-src="{{ asset(ltrim($book['pdf_url'], '/')) }}"
                                    title="PDF {{ $book['title'] }}"
                                    class="h-[64vh] w-full"
                                ></iframe>
                            </div>
                        </div>

                        {{-- PPT Slide Modal Footer --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#174D37]/12 bg-white px-5 py-3.5 sm:px-7">
                            <div class="flex items-center gap-2">
                                <button type="button" data-slide-prev data-modal-open="{{ $prevId }}" class="rounded-full border border-[#174D37]/20 px-4 py-2 text-xs font-semibold text-[#174D37] hover:bg-[#EDF3EC] cursor-pointer">
                                    ← Buku {{ $prevNum }}
                                </button>
                                <button type="button" data-slide-next data-modal-open="{{ $nextId }}" class="rounded-full border border-[#174D37]/20 px-4 py-2 text-xs font-semibold text-[#174D37] hover:bg-[#EDF3EC] cursor-pointer">
                                    Buku {{ $nextNum }} →
                                </button>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ asset(ltrim($book['pdf_url'], '/')) }}" target="_blank" rel="noopener noreferrer" class="rounded-full border border-[#174D37]/25 px-4 py-2 text-xs font-semibold text-[#174D37] hover:bg-[#EDF3EC]">
                                    Buka PDF ↗
                                </a>
                                <a href="{{ asset(ltrim($book['pdf_url'], '/')) }}" download="{{ $book['pdf_filename'] }}" class="rounded-full border border-[#C5A36A]/60 bg-[#FAF5E8] px-4 py-2 text-xs font-bold text-[#7A591C] hover:bg-[#F3EAD3]">
                                    Unduh PDF
                                </a>
                                <button type="button" data-modal-close class="rounded-full bg-[#174D37] px-5 py-2 text-xs font-semibold text-white cursor-pointer">
                                    Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Cross-Navigation Bar to Other Document Archives --}}
            <div class="flex flex-wrap items-center justify-between gap-4 rounded-3xl border border-[#174D37]/10 bg-[#EDF3EC]/60 p-6">
                <p class="text-xs text-[#263C31]">Jelajahi arsip visual bernomor lainnya dari ekosistem AGRONEX REGEN:</p>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('haki') }}" class="rounded-full bg-white px-4 py-2 text-xs font-bold text-[#174D37] hover:bg-[#174D37] hover:text-white transition">3 Sertifikat HAKI (/haki) →</a>
                    <a href="{{ route('abstrak') }}" class="rounded-full bg-white px-4 py-2 text-xs font-bold text-[#174D37] hover:bg-[#174D37] hover:text-white transition">11 Draft Abstrak Riset (/abstrak) →</a>
                    <a href="{{ route('dampak') }}#galeri-foto" class="rounded-full bg-white px-4 py-2 text-xs font-bold text-[#174D37] hover:bg-[#174D37] hover:text-white transition">Galeri Foto Lapangan (/dampak) →</a>
                </div>
            </div>
        </div>
    </section>
@endsection
