@extends('layouts.app')

@section('title', 'Lampiran 3 Dokumen HAKI (Hak Cipta DJKI) | AGRONEX REGEN')
@section('meta_description', 'Arsip visual resmi 3 Surat Pencatatan Ciptaan Kementerian Hukum Republik Indonesia (DJKI) untuk ekosistem AGRONEX REGEN, WaterSense AIoT, dan Platform AGRONEX.')

@section('content')
    {{-- PPT-Style Header + Numbered Slide Index --}}
    <section class="bg-mist-band py-14 sm:py-20 border-b border-[#174D37]/8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="max-w-4xl space-y-4">
                <span class="inline-flex items-center gap-2 rounded-full bg-[#EDF3EC] px-3.5 py-1 font-mono text-xs font-bold text-[#174D37]">
                    /haki · 3 Sertifikat Resmi DJKI Kementerian Hukum RI · BSrE
                </span>
                <h1 class="text-4xl font-extrabold tracking-tight text-[#13251D] sm:text-5xl">
                    Lampiran Dokumen HAKI (Hak Cipta)
                </h1>
                <p class="text-base leading-relaxed text-[#364F43]">
                    Disajikan secara visual bernomor layaknya slide presentasi. Klik setiap nomor untuk melihat ringkasan cakupan perlindungan sekaligus membuka berkas <strong>PDF asli Surat Pencatatan Ciptaan</strong>.
                </p>
            </div>

            {{-- Visual Numbered Index Bar (Nomor 01, 02, 03 tentang apa) --}}
            <div class="grid gap-3 md:grid-cols-3">
                @foreach($documents as $doc)
                    <a href="#{{ $doc['id'] }}" class="group flex items-start gap-3.5 rounded-2xl border border-[#174D37]/15 bg-white p-4 shadow-xs transition hover:-translate-y-0.5 hover:border-[#174D37] hover:shadow-md">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl font-mono text-sm font-extrabold text-white" style="background-color: {{ $doc['accent'] }};">
                            {{ $doc['number'] }}
                        </span>
                        <div class="min-w-0">
                            <p class="font-mono text-[11px] font-bold text-[#6F9D69]">HAKI NOMOR {{ $doc['number'] }} · No. {{ $doc['record_number'] }}</p>
                            <p class="mt-0.5 text-xs font-bold leading-snug text-[#13251D] group-hover:text-[#174D37]">
                                Tentang {{ $doc['topic_summary'] }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PPT-Style Slide Cards for All 3 HAKI Certificates --}}
    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-10">
            @foreach($documents as $index => $doc)
                @php
                    $prevId = $documents[$index - 1]['id'] ?? $documents[count($documents) - 1]['id'];
                    $nextId = $documents[$index + 1]['id'] ?? $documents[0]['id'];
                @endphp

                <article id="{{ $doc['id'] }}" class="overflow-hidden rounded-[2rem] border border-[#174D37]/15 bg-white shadow-md">
                    {{-- Top Slide Banner --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 px-6 py-4 text-white sm:px-8" style="background-color: {{ $doc['accent'] }};">
                        <div class="flex items-center gap-3">
                            <span class="rounded-xl bg-white/15 px-3 py-1 font-mono text-sm font-extrabold">NOMOR {{ $doc['number'] }}</span>
                            <span class="text-xs font-semibold text-white/90 sm:text-sm">Tentang {{ $doc['topic_summary'] }}</span>
                        </div>
                        <span class="rounded-full bg-white/15 px-3 py-1 font-mono text-[11px] font-bold text-[#F5E6C8]">
                            No. Pencatatan: {{ $doc['record_number'] }}
                        </span>
                    </div>

                    <div class="grid gap-8 p-6 sm:p-8 lg:grid-cols-12">
                        {{-- Left Column: Visual PPT Breakdown --}}
                        <div class="lg:col-span-7 space-y-5">
                            <div>
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="rounded-full bg-[#EDF3EC] px-3 py-0.5 font-semibold text-[#174D37]">{{ $doc['type'] }}</span>
                                    <span class="rounded-full bg-[#F7F1E3] px-3 py-0.5 font-mono font-bold text-[#8A6118]">{{ $doc['application_number'] }}</span>
                                    <span class="text-[#5A7165]">· {{ $doc['application_date'] }}</span>
                                </div>
                                <h2 class="mt-3 text-xl font-extrabold leading-snug text-[#13251D] sm:text-2xl">
                                    {{ $doc['title'] }}
                                </h2>
                                <p class="mt-2 text-sm leading-relaxed text-[#4D6257]">{{ $doc['relevance'] }}</p>
                            </div>

                            {{-- Key Visual Highlights --}}
                            <div class="grid gap-2.5 sm:grid-cols-3">
                                <div class="rounded-2xl bg-[#F8FAF7] p-3.5 border border-[#174D37]/10">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#5A7165]">Pencipta</p>
                                    <p class="mt-1 text-xs font-bold text-[#13251D]">{{ $doc['creators'] }}</p>
                                </div>
                                <div class="rounded-2xl bg-[#F8FAF7] p-3.5 border border-[#174D37]/10">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#5A7165]">Diumumkan Pertama</p>
                                    <p class="mt-1 text-xs font-bold text-[#13251D]">{{ $doc['first_published'] }}</p>
                                </div>
                                <div class="rounded-2xl bg-[#EDF3EC]/70 p-3.5 border border-[#174D37]/12">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#174D37]">Masa Pelindungan</p>
                                    <p class="mt-1 font-mono text-xs font-extrabold text-[#174D37]">50 Tahun</p>
                                </div>
                            </div>

                            <div class="rounded-2xl border border-[#174D37]/10 bg-[#F8FAF7] p-4 space-y-2">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-[#174D37]">Pemegang Hak Cipta</p>
                                <p class="text-xs font-semibold text-[#13251D]">{{ $doc['holder'] }}</p>
                                <ul class="mt-2 space-y-1.5 pt-2 border-t border-[#174D37]/10">
                                    @foreach($doc['key_points'] as $kp)
                                        <li class="flex items-start gap-2 text-xs text-[#364F43]">
                                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#6F9D69]"></span>
                                            <span>{{ $kp }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="flex flex-wrap gap-1.5">
                                @foreach($doc['modules_covered'] as $mc)
                                    <span class="rounded-full bg-[#EDF3EC] px-3 py-1 text-[11px] font-semibold text-[#174D37]">{{ $mc }}</span>
                                @endforeach
                            </div>
                        </div>

                        {{-- Right Column: Interactive Certificate Card + Direct PDF Actions --}}
                        <div class="lg:col-span-5 flex flex-col justify-between rounded-3xl border border-[#C5A36A]/45 bg-gradient-to-b from-[#FAF5E8] to-[#F3EAD3] p-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="font-mono text-[10px] font-bold uppercase tracking-widest text-[#7A591C]">Kementerian Hukum RI</span>
                                    <span class="rounded-full bg-[#174D37] px-2.5 py-0.5 text-[10px] font-bold text-white">{{ $doc['status'] }}</span>
                                </div>

                                <button type="button" data-modal-open="{{ $doc['id'] }}" class="group block w-full overflow-hidden rounded-2xl border-2 border-[#C5A36A]/70 bg-white shadow-sm transition hover:shadow-md cursor-pointer">
                                    <div class="aspect-[210/297] max-h-72 w-full overflow-hidden bg-[#FAF5E8]">
                                        <img
                                            src="{{ asset(ltrim($doc['cover_image'], '/')) }}"
                                            alt="Sertifikat HAKI No. {{ $doc['record_number'] }} — {{ $doc['title'] }}"
                                            loading="lazy"
                                            decoding="async"
                                            class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-[1.03]"
                                        >
                                    </div>
                                    <div class="flex items-center justify-between border-t border-[#C5A36A]/40 bg-white px-3.5 py-2 text-[10px] font-bold text-[#7A591C]">
                                        <span class="font-mono">No. {{ $doc['record_number'] }} · {{ $doc['application_number'] }}</span>
                                        <span>Perbesar PDF ↗</span>
                                    </div>
                                </button>

                                <p class="text-[11px] leading-relaxed text-[#5A4620]">
                                    <strong>Pejabat Penandatangan:</strong> {{ $doc['signatory'] }}
                                </p>
                            </div>

                            <div class="mt-6 space-y-2.5">
                                <button type="button" data-modal-open="{{ $doc['id'] }}" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#174D37] px-5 py-3 text-xs font-bold text-white shadow-sm transition hover:bg-[#0F3526] cursor-pointer">
                                    <span>Buka Pratinjau PDF Asli (Mode Slide)</span>
                                    <span>↗</span>
                                </button>
                                <div class="grid grid-cols-2 gap-2">
                                    <a href="{{ asset(ltrim($doc['pdf_url'], '/')) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-1 rounded-full border border-[#174D37]/25 bg-white px-3.5 py-2 text-xs font-semibold text-[#174D37] transition hover:bg-[#EDF3EC]">
                                        <span>Tab PDF Asli ↗</span>
                                    </a>
                                    <button type="button" data-copy-text="HAKI {{ $doc['number'] }} — No. Pencatatan {{ $doc['record_number'] }} ({{ $doc['application_number'] }}): {{ $doc['title'] }}" class="rounded-full border border-[#174D37]/25 bg-white px-3.5 py-2 text-xs font-semibold text-[#174D37] transition hover:bg-[#EDF3EC] cursor-pointer">
                                        Salin Nomor
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>

                {{-- Full Slide & Live PDF Modal --}}
                <div data-modal="{{ $doc['id'] }}" class="hidden fixed inset-0 z-50 items-center justify-center bg-[#0B2219]/80 p-3 sm:p-5 backdrop-blur-xs">
                    <div class="flex max-h-[94vh] w-full max-w-5xl flex-col overflow-hidden rounded-3xl bg-white shadow-2xl">
                        <div class="flex items-center justify-between gap-4 border-b border-[#174D37]/12 px-5 py-4 sm:px-7">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-lg px-2.5 py-0.5 font-mono text-xs font-extrabold text-white" style="background-color: {{ $doc['accent'] }};">HAKI {{ $doc['number'] }} / {{ str_pad((string) count($documents), 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="font-mono text-xs font-bold text-[#174D37]">No. {{ $doc['record_number'] }}</span>
                                </div>
                                <h3 class="mt-1 truncate text-base font-extrabold text-[#13251D] sm:text-lg">{{ $doc['title'] }}</h3>
                            </div>
                            <button type="button" data-modal-close aria-label="Tutup" class="shrink-0 rounded-full bg-[#F8FAF7] p-2 text-[#174D37] hover:bg-[#EDF3EC] cursor-pointer">✕</button>
                        </div>

                        <div class="flex-1 overflow-y-auto bg-[#F4F7F4] p-4 sm:p-6">
                            <div class="overflow-hidden rounded-2xl border border-[#174D37]/15 bg-white shadow-sm">
                                <iframe
                                    data-pdf-src="{{ asset(ltrim($doc['pdf_url'], '/')) }}"
                                    title="PDF Surat Pencatatan Ciptaan {{ $doc['record_number'] }}"
                                    class="h-[66vh] w-full"
                                ></iframe>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#174D37]/12 bg-white px-5 py-3.5 sm:px-7">
                            <div class="flex items-center gap-2">
                                <button type="button" data-slide-prev data-modal-open="{{ $prevId }}" class="rounded-full border border-[#174D37]/20 px-4 py-2 text-xs font-semibold text-[#174D37] hover:bg-[#EDF3EC] cursor-pointer">
                                    ← HAKI Sebelumnya
                                </button>
                                <button type="button" data-slide-next data-modal-open="{{ $nextId }}" class="rounded-full border border-[#174D37]/20 px-4 py-2 text-xs font-semibold text-[#174D37] hover:bg-[#EDF3EC] cursor-pointer">
                                    HAKI Selanjutnya →
                                </button>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ asset(ltrim($doc['pdf_url'], '/')) }}" download="{{ $doc['pdf_filename'] }}" class="rounded-full border border-[#174D37]/25 px-4 py-2 text-xs font-semibold text-[#174D37] hover:bg-[#EDF3EC]">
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

            <div class="flex flex-wrap items-center justify-between gap-4 rounded-3xl border border-[#174D37]/10 bg-[#EDF3EC]/60 p-6">
                <p class="text-xs text-[#263C31]">Lanjutkan ke arsip presentasi riset &amp; dokumentasi foto lapangan:</p>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('abstrak') }}" class="rounded-full bg-white px-4 py-2 text-xs font-bold text-[#174D37] hover:bg-[#174D37] hover:text-white transition">11 Draft Abstrak Riset (/abstrak) →</a>
                    <a href="{{ route('dampak') }}#galeri-foto" class="rounded-full bg-white px-4 py-2 text-xs font-bold text-[#174D37] hover:bg-[#174D37] hover:text-white transition">Galeri Foto Lapangan (/dampak) →</a>
                </div>
            </div>
        </div>
    </section>
@endsection
