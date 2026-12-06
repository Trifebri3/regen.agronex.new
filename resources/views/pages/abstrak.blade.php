@extends('layouts.app')

@section('title', '11 Draft Abstrak Penelitian & Knowledge Hub | AGRONEX REGEN')
@section('meta_description', 'Presentasi visual 11 draft abstrak penelitian JTRDCS AGRONEX REGEN (Nomor 01–11): AIoT, Edge AI Tanah, Explainable AI, Irigasi Cerdas, RAG Kearifan Lokal, HCD, Bisnis Digital & Prediksi Iklim.')

@section('content')
    {{-- Hero + PPT Numbered Visual Roadmap (01 to 11) --}}
    <section class="bg-mist-band py-14 sm:py-20 border-b border-[#174D37]/8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-3xl space-y-4">
                    <span class="inline-flex items-center gap-2 rounded-full bg-[#E8F4F3] px-3.5 py-1 font-mono text-xs font-bold text-[#14585A]">
                        /abstrak · 11 Draft Publikasi Ilmiah JTRDCS (Yota Inovasi · 2026)
                    </span>
                    <h1 class="text-4xl font-extrabold tracking-tight text-[#13251D] sm:text-5xl">
                        Peta Riset &amp; 11 Draft Abstrak Penelitian
                    </h1>
                    <p class="text-base leading-relaxed text-[#364F43]">
                        Setiap penelitian diberi <strong>nomor urut (01–11)</strong> dan ringkasan visual seperti slide PPT agar langsung terlihat nomor berapa membahas topik apa. Klik setiap kartu untuk membaca abstrak dwibahasa sekaligus <strong>pratinjau PDF aslinya</strong>.
                    </p>
                </div>

                <button type="button" data-modal-open="abs-01" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-[#174D37] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#0F3526] cursor-pointer">
                    <span>Mulai Mode Presentasi (Slide 01 → 11)</span>
                    <span>▶</span>
                </button>
            </div>

            {{-- PPT Visual Index Grid: Nomor 01 sampai 11 tentang apa --}}
            <div class="rounded-3xl border border-[#174D37]/12 bg-white p-5 sm:p-6 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-[#174D37]/10">
                    <p class="text-xs font-bold uppercase tracking-widest text-[#6F9D69]">Daftar Isi Visual — Nomor 01 s/d 11</p>
                    <span class="text-[11px] text-[#5A7165]">Klik nomor untuk langsung melompat ke slide</span>
                </div>
                <div class="mt-4 grid gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($abstracts as $paper)
                        <a href="#{{ $paper['id'] }}" class="group flex items-start gap-3 rounded-2xl border border-[#174D37]/10 bg-[#F8FAF7] p-3 transition hover:border-[#174D37] hover:bg-[#EDF3EC]/60">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[#174D37] font-mono text-xs font-extrabold text-white">
                                {{ $paper['number'] }}
                            </span>
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-[#6F9D69]">{{ $paper['label'] }}</p>
                                <p class="text-xs font-bold leading-snug text-[#13251D] group-hover:text-[#174D37] line-clamp-2">
                                    {{ $paper['topic_summary'] }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Filterable PPT Slide Deck Cards --}}
    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" data-filter-group>
            @php
                $labels = array_values(array_unique(array_column($abstracts, 'label')));
            @endphp

            <div class="flex flex-wrap gap-2 pb-8">
                <button type="button" data-filter-btn="all" class="rounded-full border border-[#174D37]/20 bg-[#174D37] px-4 py-1.5 text-xs font-semibold text-white transition cursor-pointer">
                    Semua Riset ({{ count($abstracts) }})
                </button>
                @foreach($labels as $label)
                    <button type="button" data-filter-btn="{{ $label }}" class="rounded-full border border-[#174D37]/20 bg-white px-4 py-1.5 text-xs font-semibold text-[#174D37] transition hover:bg-[#EDF3EC] cursor-pointer">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                @foreach($abstracts as $index => $paper)
                    @php
                        $prevId = $abstracts[$index - 1]['id'] ?? $abstracts[count($abstracts) - 1]['id'];
                        $nextId = $abstracts[$index + 1]['id'] ?? $abstracts[0]['id'];
                    @endphp

                    <article id="{{ $paper['id'] }}" data-filter-item="{{ $paper['label'] }}" class="flex flex-col justify-between overflow-hidden rounded-3xl border border-[#174D37]/15 bg-white shadow-xs transition hover:border-[#174D37]/40 hover:shadow-lg">
                        {{-- PPT Top Bar --}}
                        <div class="flex items-center justify-between gap-2 bg-[#0F3526] px-5 py-3 text-white">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="rounded-lg bg-[#C5A36A] px-2.5 py-0.5 font-mono text-xs font-extrabold text-[#0F3526]">NO. {{ $paper['number'] }}</span>
                                <span class="truncate text-xs font-semibold text-[#E8F3EC]">{{ $paper['label'] }}</span>
                            </div>
                            <span class="shrink-0 rounded-full bg-white/10 px-2.5 py-0.5 text-[10px] font-semibold text-[#9ED197]">{{ $paper['data_badge'] }}</span>
                        </div>

                        <div class="flex flex-1 flex-col justify-between p-6 space-y-5">
                            <div class="space-y-3">
                                <p class="rounded-xl bg-[#EDF3EC]/70 px-3.5 py-2 text-xs font-bold text-[#174D37]">
                                    Nomor {{ $paper['number'] }} — Tentang {{ $paper['topic_summary'] }}
                                </p>

                                <h2 class="text-lg font-extrabold leading-snug text-[#13251D]">{{ $paper['title'] }}</h2>
                                <p class="text-[11px] italic text-[#5A7165]">{{ $paper['en_title'] }}</p>

                                {{-- Visual KPI Metric Boxes (PPT Style) --}}
                                <div class="grid grid-cols-3 gap-2 pt-1">
                                    @foreach($paper['metrics'] as $metric)
                                        <div class="rounded-2xl border border-[#174D37]/10 bg-[#F8FAF7] p-3 text-center">
                                            <p class="font-mono text-sm font-extrabold text-[#174D37] sm:text-base">{{ $metric['value'] }}</p>
                                            <p class="mt-0.5 text-[10px] leading-tight text-[#5A7165]">{{ $metric['label'] }}</p>
                                        </div>
                                    @endforeach
                                </div>

                                <p class="text-xs leading-relaxed text-[#3E5549] line-clamp-3">{{ $paper['abstract_id'] }}</p>

                                <p class="text-[11px] text-[#5A7165]">
                                    <strong class="text-[#13251D]">Penulis:</strong> {{ $paper['authors'] }} · {{ $paper['affiliation'] }}
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 border-t border-[#174D37]/10 pt-4">
                                <button type="button" data-modal-open="{{ $paper['id'] }}" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-full bg-[#174D37] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#0F3526] cursor-pointer">
                                    <span>Buka Slide &amp; PDF Asli</span>
                                    <span>↗</span>
                                </button>
                                <a href="{{ asset(ltrim($paper['pdf_url'], '/')) }}" target="_blank" rel="noopener noreferrer" class="rounded-full border border-[#174D37]/20 bg-white px-3.5 py-2.5 text-xs font-semibold text-[#174D37] transition hover:bg-[#EDF3EC]">
                                    PDF ↗
                                </a>
                                <button type="button" data-copy-text="{{ $paper['authors'] }} ({{ $paper['year'] }}). {{ $paper['title'] }}. {{ $paper['journal'] }}." class="rounded-full border border-[#174D37]/20 bg-white px-3.5 py-2.5 text-xs font-semibold text-[#174D37] transition hover:bg-[#EDF3EC] cursor-pointer">
                                    Sitasi
                                </button>
                            </div>
                        </div>
                    </article>

                    {{-- PPT Slide + Bilingual + Real PDF Modal --}}
                    <div data-modal="{{ $paper['id'] }}" class="hidden fixed inset-0 z-50 items-center justify-center bg-[#0B2219]/80 p-3 sm:p-5 backdrop-blur-xs">
                        <div data-modal-tabs class="flex max-h-[94vh] w-full max-w-5xl flex-col overflow-hidden rounded-3xl bg-white shadow-2xl">
                            <div class="flex items-start justify-between gap-4 border-b border-[#174D37]/12 px-5 py-4 sm:px-7">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-lg bg-[#174D37] px-2.5 py-0.5 font-mono text-xs font-extrabold text-white">SLIDE {{ $paper['number'] }} / {{ count($abstracts) }}</span>
                                        <span class="rounded-full bg-[#EDF3EC] px-2.5 py-0.5 text-[11px] font-semibold text-[#174D37]">{{ $paper['label'] }}</span>
                                        <span class="rounded-full bg-[#F7F1E3] px-2.5 py-0.5 text-[11px] font-semibold text-[#8A6118]">{{ $paper['data_badge'] }}</span>
                                    </div>
                                    <h3 class="mt-2 text-base font-extrabold leading-snug text-[#13251D] sm:text-xl">{{ $paper['title'] }}</h3>
                                    <p class="mt-0.5 text-xs text-[#5A7165]">{{ $paper['authors'] }} · {{ $paper['journal'] }}</p>
                                </div>
                                <button type="button" data-modal-close aria-label="Tutup" class="shrink-0 rounded-full bg-[#F8FAF7] p-2 text-[#174D37] hover:bg-[#EDF3EC] cursor-pointer">✕</button>
                            </div>

                            {{-- Tab Switcher --}}
                            <div class="flex flex-wrap items-center gap-2 border-b border-[#174D37]/10 bg-[#F8FAF7] px-5 py-2.5 sm:px-7">
                                <button type="button" data-tab-btn="summary" class="rounded-full bg-[#174D37] px-4 py-1.5 text-xs font-bold text-white cursor-pointer">
                                    Ringkasan Visual &amp; Abstrak
                                </button>
                                <button type="button" data-tab-btn="pdf" class="rounded-full bg-[#EDF3EC] px-4 py-1.5 text-xs font-bold text-[#174D37] cursor-pointer">
                                    Pratinjau PDF Asli (JTRDCS)
                                </button>
                            </div>

                            {{-- Tab 1: Visual Summary & Bilingual Abstract --}}
                            <div data-tab-panel="summary" class="flex-1 overflow-y-auto p-5 sm:p-7 space-y-5">
                                <div class="grid gap-3 sm:grid-cols-3">
                                    @foreach($paper['metrics'] as $metric)
                                        <div class="rounded-2xl bg-[#0F3526] p-4 text-center text-white">
                                            <p class="font-mono text-2xl font-extrabold text-[#E8D5B0]">{{ $metric['value'] }}</p>
                                            <p class="mt-1 text-xs text-[#C4D8CA]">{{ $metric['label'] }}</p>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="grid gap-5 md:grid-cols-2">
                                    <div class="rounded-2xl border border-[#174D37]/12 bg-[#F8FAF7] p-5">
                                        <p class="text-xs font-bold uppercase tracking-wider text-[#174D37]">Abstrak (Bahasa Indonesia)</p>
                                        <p class="mt-2 text-sm leading-relaxed text-[#263C31]">{{ $paper['abstract_id'] }}</p>
                                    </div>
                                    <div class="rounded-2xl border border-[#174D37]/12 bg-white p-5">
                                        <p class="text-xs font-bold uppercase tracking-wider text-[#6F9D69]">Abstract (English)</p>
                                        <p class="mt-2 text-sm leading-relaxed text-[#364F43]">{{ $paper['abstract_en'] }}</p>
                                    </div>
                                </div>

                                <div class="rounded-2xl bg-[#EDF3EC]/70 p-4 text-xs leading-relaxed text-[#1E352B]">
                                    <strong class="text-[#174D37]">Metodologi:</strong> {{ $paper['methodology'] }}
                                </div>

                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($paper['keywords'] as $kw)
                                        <span class="rounded-full bg-[#F8FAF7] px-3 py-1 text-xs font-medium text-[#174D37] border border-[#174D37]/12">#{{ $kw }}</span>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Tab 2: Live Embedded Real PDF --}}
                            <div data-tab-panel="pdf" class="hidden flex-1 overflow-y-auto bg-[#F4F7F4] p-4 sm:p-6">
                                <div class="overflow-hidden rounded-2xl border border-[#174D37]/15 bg-white shadow-sm">
                                    <iframe
                                        data-pdf-src="{{ asset(ltrim($paper['pdf_url'], '/')) }}"
                                        title="PDF {{ $paper['title'] }}"
                                        class="h-[62vh] w-full"
                                    ></iframe>
                                </div>
                            </div>

                            {{-- PPT Slide Footer Controls --}}
                            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#174D37]/12 bg-white px-5 py-3.5 sm:px-7">
                                <div class="flex items-center gap-2">
                                    <button type="button" data-slide-prev data-modal-open="{{ $prevId }}" class="rounded-full border border-[#174D37]/20 px-4 py-2 text-xs font-semibold text-[#174D37] hover:bg-[#EDF3EC] cursor-pointer">
                                        ← Slide {{ str_pad((string) ($index === 0 ? count($abstracts) : $index), 2, '0', STR_PAD_LEFT) }}
                                    </button>
                                    <button type="button" data-slide-next data-modal-open="{{ $nextId }}" class="rounded-full border border-[#174D37]/20 px-4 py-2 text-xs font-semibold text-[#174D37] hover:bg-[#EDF3EC] cursor-pointer">
                                        Slide {{ str_pad((string) ($index + 2 > count($abstracts) ? 1 : $index + 2), 2, '0', STR_PAD_LEFT) }} →
                                    </button>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ asset(ltrim($paper['pdf_url'], '/')) }}" target="_blank" rel="noopener noreferrer" class="rounded-full border border-[#174D37]/25 px-4 py-2 text-xs font-semibold text-[#174D37] hover:bg-[#EDF3EC]">
                                        Buka PDF Layar Penuh ↗
                                    </a>
                                    <button type="button" data-modal-close class="rounded-full bg-[#174D37] px-5 py-2 text-xs font-semibold text-white cursor-pointer">
                                        Tutup
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
