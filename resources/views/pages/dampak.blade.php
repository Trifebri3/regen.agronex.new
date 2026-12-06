@extends('layouts.app')

@section('title', 'Impact Observatory — Peta 21 Titik Validasi, Data & Field Journal | AGRONEX REGEN')
@section('meta_description', 'Observatorium dampak publik AGRONEX REGEN: peta GPS interaktif 21 titik validasi Jawa Barat (±70 petani, 8 kabupaten, ±110 ha), bukti uji awal Garut & Sumedang, Before-After, dan Field Journal.')

@section('content')
    <section class="bg-[#0F3526] py-16 text-white sm:py-22">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl space-y-5">
                <span class="inline-flex items-center gap-2 rounded-full bg-[#9ED197]/15 px-3.5 py-1 text-xs font-bold text-[#9ED197]">
                    Impact Observatory · From Ideas to Evidence
                </span>
                <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl leading-[1.1]">
                    Bukti Nyata di Lapangan yang Dapat Dilihat Publik
                </h1>
                <p class="text-base leading-relaxed text-[#C4D8CA] sm:text-lg">
                    Eksplorasi lokasi pemetaan, demplot, dan validasi teknologi AGRONEX REGEN di Jawa Barat. Kami secara tegas memisahkan <strong class="text-white">hasil pengujian awal yang tervalidasi</strong> dari <strong class="text-[#E8D5B0]">target dampak 1–5 tahun</strong> demi transparansi ilmiah.
                </p>
            </div>
        </div>
    </section>

    {{-- INTERACTIVE VALIDATION MAP (21 REAL GPS MARKERS) --}}
    <section id="peta-validasi" class="py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#6F9D69]">Interactive Validation Map · {{ count($impact['sites']) }} Titik GPS Nyata Jawa Barat</p>
                    <h2 class="mt-1 text-2xl font-extrabold text-[#13251D] sm:text-3xl">Peta Interaktif Lokasi Pengujian, Demplot &amp; Pemetaan Petani</h2>
                </div>
                <p class="text-xs text-[#5A7165]">Klik setiap pin bernomor 01–21 di peta atau daftar lokasi untuk melihat informasi rinci, koordinat GPS, tipe node, dan temuan lapangan.</p>
            </div>

            <x-validation-map :sites="$impact['sites']" />
        </div>
    </section>

    {{-- IMPACT DASHBOARD: STRICT SEPARATION OF VALIDATED VS TARGETS --}}
    <section class="bg-mist-band py-16 sm:py-20 border-y border-[#174D37]/8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-12">
            {{-- A. Validated Pilot Results --}}
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <span class="inline-block rounded-full bg-[#174D37] px-3 py-1 text-[11px] font-bold text-white">A · TERVALIDASI LAPANGAN (UJI AWAL)</span>
                        <h2 class="mt-2 text-2xl font-extrabold text-[#13251D] sm:text-3xl">Hasil Pengujian Awal &amp; Pemetaan Aktif</h2>
                    </div>
                    <span class="text-xs text-[#5A7165]">Durasi pilot: 1 bulan / 1 siklus budidaya (2025–2026)</span>
                </div>
                <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($impact['validated_metrics'] as $m)
                        <div class="rounded-3xl border border-[#174D37]/15 bg-white p-6 shadow-xs">
                            <span class="rounded-full bg-[#EDF3EC] px-2.5 py-0.5 text-[11px] font-bold text-[#174D37]">{{ $m['badge'] }}</span>
                            <p class="mt-4 font-mono text-3xl font-extrabold text-[#174D37]">{{ $m['value'] }}</p>
                            <p class="mt-1 text-sm font-bold text-[#13251D]">{{ $m['label'] }}</p>
                            <p class="mt-2 text-xs leading-relaxed text-[#4D6257]">{{ $m['context'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- B. Target Impact 1-5 Years + Beneficiaries --}}
            <div class="grid gap-8 lg:grid-cols-12">
                <div class="lg:col-span-7 rounded-3xl border border-[#C5A36A]/35 bg-white p-6 sm:p-8">
                    <span class="inline-block rounded-full bg-[#F7F1E3] px-3 py-1 text-[11px] font-bold text-[#9E7428]">B · TARGET PENGEMBANGAN (1–5 TAHUN)</span>
                    <h3 class="mt-3 text-xl font-extrabold text-[#13251D]">Proyeksi Target Dampak Lingkungan, Sosial &amp; Ekonomi</h3>
                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        @foreach($impact['target_metrics'] as $t)
                            <div class="rounded-2xl bg-[#F8FAF7] p-4 border border-[#174D37]/10">
                                <p class="font-mono text-2xl font-extrabold text-[#9E7428]">{{ $t['value'] }}</p>
                                <p class="mt-1 text-xs font-bold text-[#13251D]">{{ $t['label'] }}</p>
                                <p class="text-[11px] text-[#5A7165]">{{ $t['horizon'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-5 rounded-3xl border border-[#174D37]/12 bg-[#0F3526] p-6 text-white sm:p-8 flex flex-col justify-between">
                    <div>
                        <span class="inline-block rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold text-[#9ED197]">C · TARGET PENERIMA MANFAAT</span>
                        <h3 class="mt-3 text-xl font-bold">Skala Jangkauan Komunitas</h3>
                        <div class="mt-5 overflow-hidden rounded-2xl border border-white/12">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-white/10 text-[#E8D5B0]">
                                    <tr>
                                        <th class="px-4 py-3">Kelompok</th>
                                        <th class="px-4 py-3">Target 3 Tahun</th>
                                        <th class="px-4 py-3">Target 5 Tahun</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-white/10 font-mono">
                                    @foreach($impact['beneficiaries'] as $b)
                                        <tr>
                                            <td class="px-4 py-3 font-sans font-semibold text-white">{{ $b['group'] }}</td>
                                            <td class="px-4 py-3 text-[#DCE8DF]">{{ $b['year_3'] }}</td>
                                            <td class="px-4 py-3 font-bold text-[#9ED197]">{{ $b['year_5'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <p class="mt-5 text-[11px] leading-relaxed text-[#BBD0C2]">
                        Metode evaluasi dampak: perbandingan air sebelum-sesudah, efisiensi pupuk &amp; input, pengukuran pH/kondisi tanah berkala, catatan penggunaan bahan kimia, dan perbandingan pendapatan petani.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- BEFORE & AFTER GARUT DETAIL --}}
    <section class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-8 rounded-3xl border border-[#174D37]/12 bg-white p-6 shadow-sm sm:p-8 lg:grid-cols-12">
                <div class="lg:col-span-6 space-y-4">
                    <span class="rounded-full bg-[#EDF3EC] px-3 py-1 text-xs font-bold text-[#174D37]">Before &amp; After · Dokumentasi Kebun Semangka Garut</span>
                    <h2 class="text-2xl font-extrabold text-[#13251D] sm:text-3xl">Perubahan Parameter Tanah Sebelum &amp; Sesudah Intervensi</h2>
                    <p class="text-sm leading-relaxed text-[#4D6257]">
                        Pada hari ke-50 setelah masa tanam di Cijayana, Garut, buah semangka tumbuh berkualitas dengan bobot rata-rata lebih dari <strong>4 kg/butir</strong> disertai efisiensi penggunaan input pupuk sebesar <strong>74%</strong>.
                    </p>
                    <div class="space-y-2.5">
                        @foreach($impact['garut_before_after'] as $row)
                            <div class="rounded-2xl bg-[#F8FAF7] p-3.5 border border-[#174D37]/8">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-[#13251D]">{{ $row['parameter'] }}</span>
                                    <span class="font-mono text-xs font-bold text-[#174D37]">{{ $row['before'] }} → {{ $row['after'] }}</span>
                                </div>
                                <p class="mt-1 text-[11px] text-[#5A7165]">{{ $row['note'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div data-before-after class="relative overflow-hidden rounded-2xl border border-[#174D37]/15 aspect-[4/3] select-none bg-[#162920]">
                        <img src="{{ asset('images/leaf-soil.webp') }}" loading="lazy" decoding="async" alt="Kondisi tanah pulih setelah intervensi Garut" class="absolute inset-0 h-full w-full object-cover">
                        <span class="absolute right-3 top-3 z-10 rounded-full bg-[#174D37]/90 px-3 py-1 text-[11px] font-bold text-white">AFTER · pH 6,40 · EC 455 µS/cm</span>
                        <div data-ba-overlay class="absolute inset-0" style="clip-path: inset(0 50% 0 0);">
                            <img src="{{ asset('images/leaf-soil.webp') }}" loading="lazy" decoding="async" alt="Baseline tanah sebelum intervensi Garut" class="h-full w-full object-cover grayscale contrast-90 sepia-[.45] brightness-90">
                            <span class="absolute left-3 top-3 z-10 rounded-full bg-[#4A3B28]/90 px-3 py-1 text-[11px] font-bold text-[#F6E9D2]">BEFORE · pH 5,90 · EC 72 µS/cm</span>
                        </div>
                        <div data-ba-divider class="pointer-events-none absolute inset-y-0 z-20 w-0.5 bg-white shadow-lg" style="left: 50%;">
                            <div class="absolute top-1/2 -left-4 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full border-2 border-[#174D37] bg-white text-xs font-bold text-[#174D37] shadow-md">↔</div>
                        </div>
                        <input type="range" min="5" max="95" value="50" data-ba-range aria-label="Slider perbandingan before after Garut" class="absolute inset-0 z-30 h-full w-full cursor-ew-resize opacity-0">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- PPT-STYLE NUMBERED FIELD PHOTO DOCUMENTATION GALLERY (ULTRA-LIGHTWEIGHT WEBP) --}}
    <section id="galeri-foto" class="bg-mist-band py-16 sm:py-20 border-y border-[#174D37]/8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8" data-filter-group>
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-3xl space-y-2">
                    <span class="inline-flex items-center gap-2 rounded-full bg-[#EDF3EC] px-3 py-1 font-mono text-[11px] font-bold text-[#174D37]">
                        Dokumentasi Lapangan Bernomor (01–16) · WebP Super Ringan (~28 KB/thumb)
                    </span>
                    <h2 class="text-2xl font-extrabold text-[#13251D] sm:text-3xl">
                        Galeri Visual Lapangan AGRONEX REGEN
                    </h2>
                    <p class="text-sm text-[#4D6257]">
                        Setiap foto diberi nomor urut dan keterangan singkat layaknya slide presentasi agar juri, investor, dan mitra dapat mengikuti perjalanan lapangan secara runtut. Klik foto mana saja untuk membuka mode presentasi layar penuh.
                    </p>
                </div>
                <button type="button" data-modal-open="photo-01" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-[#174D37] px-5 py-2.5 text-xs font-bold text-white transition hover:bg-[#0F3526] cursor-pointer">
                    <span>Putar Slide Foto (01 → 16)</span>
                    <span>▶</span>
                </button>
            </div>

            @php
                $photoCategories = array_values(array_unique(array_column($impact['photo_deck'], 'category')));
            @endphp

            <div class="flex flex-wrap gap-2">
                <button type="button" data-filter-btn="all" class="rounded-full border border-[#174D37]/20 bg-[#174D37] px-4 py-1.5 text-xs font-semibold text-white transition cursor-pointer">
                    Semua Foto ({{ count($impact['photo_deck']) }})
                </button>
                @foreach($photoCategories as $cat)
                    <button type="button" data-filter-btn="{{ $cat }}" class="rounded-full border border-[#174D37]/20 bg-white px-4 py-1.5 text-xs font-semibold text-[#174D37] transition hover:bg-[#EDF3EC] cursor-pointer">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($impact['photo_deck'] as $pIdx => $photo)
                    @php
                        $prevPhotoId = 'photo-'.($impact['photo_deck'][$pIdx - 1]['number'] ?? $impact['photo_deck'][count($impact['photo_deck']) - 1]['number']);
                        $nextPhotoId = 'photo-'.($impact['photo_deck'][$pIdx + 1]['number'] ?? $impact['photo_deck'][0]['number']);
                    @endphp

                    <article data-filter-item="{{ $photo['category'] }}" class="group flex flex-col overflow-hidden rounded-3xl border border-[#174D37]/12 bg-white shadow-xs transition hover:-translate-y-1 hover:border-[#174D37]/40 hover:shadow-lg">
                        <button type="button" data-modal-open="photo-{{ $photo['number'] }}" class="relative block aspect-[4/3] w-full overflow-hidden bg-[#E7EFE6] text-left cursor-pointer">
                            <img
                                src="{{ asset(ltrim($photo['thumb'], '/')) }}"
                                loading="lazy"
                                decoding="async"
                                alt="Foto {{ $photo['number'] }} — {{ $photo['topic'] }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                            >
                            <span class="absolute left-3 top-3 rounded-xl bg-[#0F3526]/90 px-2.5 py-1 font-mono text-xs font-extrabold text-[#E8D5B0] backdrop-blur-xs">
                                NO. {{ $photo['number'] }}
                            </span>
                            <span class="absolute bottom-2.5 right-2.5 rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-bold text-[#174D37] backdrop-blur-xs">
                                {{ $photo['category'] }}
                            </span>
                        </button>
                        <div class="flex flex-1 flex-col justify-between p-4 space-y-2">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-[#6F9D69]">{{ $photo['location'] }}</p>
                                <h3 class="mt-1 text-sm font-extrabold leading-snug text-[#13251D]">
                                    {{ $photo['number'] }}. {{ $photo['topic'] }}
                                </h3>
                                <p class="mt-1 text-xs leading-relaxed text-[#4D6257] line-clamp-2">{{ $photo['caption'] }}</p>
                            </div>
                            <button type="button" data-modal-open="photo-{{ $photo['number'] }}" class="pt-1 text-left text-[11px] font-bold text-[#174D37] hover:underline cursor-pointer">
                                Perbesar Slide Foto →
                            </button>
                        </div>
                    </article>

                    {{-- PPT Lightbox Slide Modal (Lazy-loads full WebP only when clicked) --}}
                    <div data-modal="photo-{{ $photo['number'] }}" class="hidden fixed inset-0 z-50 items-center justify-center bg-[#0B2219]/85 p-3 sm:p-6 backdrop-blur-xs">
                        <div class="flex max-h-[94vh] w-full max-w-4xl flex-col overflow-hidden rounded-3xl bg-white shadow-2xl">
                            <div class="flex items-center justify-between gap-4 bg-[#0F3526] px-5 py-3.5 text-white sm:px-7">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="rounded-lg bg-[#C5A36A] px-2.5 py-0.5 font-mono text-xs font-extrabold text-[#0F3526]">FOTO {{ $photo['number'] }} / {{ count($impact['photo_deck']) }}</span>
                                    <span class="truncate text-xs font-semibold text-[#DCE8DF]">{{ $photo['category'] }} · {{ $photo['location'] }}</span>
                                </div>
                                <button type="button" data-modal-close aria-label="Tutup" class="shrink-0 rounded-full bg-white/10 p-1.5 text-white hover:bg-white/20 cursor-pointer">✕</button>
                            </div>

                            <div class="flex-1 overflow-y-auto bg-[#13251D] flex items-center justify-center p-2 sm:p-4">
                                <img
                                    src="{{ asset(ltrim($photo['thumb'], '/')) }}"
                                    data-full-src="{{ asset(ltrim($photo['full'], '/')) }}"
                                    alt="Foto {{ $photo['number'] }} — {{ $photo['topic'] }}"
                                    class="max-h-[60vh] w-auto rounded-2xl object-contain shadow-lg"
                                >
                            </div>

                            <div class="space-y-3 bg-white p-5 sm:px-7">
                                <div>
                                    <h3 class="text-base font-extrabold text-[#13251D] sm:text-lg">Nomor {{ $photo['number'] }} — {{ $photo['topic'] }}</h3>
                                    <p class="mt-1 text-xs leading-relaxed text-[#4D6257] sm:text-sm">{{ $photo['caption'] }}</p>
                                </div>
                                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-[#174D37]/10 pt-3">
                                    <div class="flex items-center gap-2">
                                        <button type="button" data-slide-prev data-modal-open="{{ $prevPhotoId }}" class="rounded-full border border-[#174D37]/20 px-4 py-1.5 text-xs font-semibold text-[#174D37] hover:bg-[#EDF3EC] cursor-pointer">
                                            ← Sebelumnya
                                        </button>
                                        <button type="button" data-slide-next data-modal-open="{{ $nextPhotoId }}" class="rounded-full border border-[#174D37]/20 px-4 py-1.5 text-xs font-semibold text-[#174D37] hover:bg-[#EDF3EC] cursor-pointer">
                                            Selanjutnya →
                                        </button>
                                    </div>
                                    <button type="button" data-modal-close class="rounded-full bg-[#174D37] px-5 py-1.5 text-xs font-semibold text-white cursor-pointer">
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

    {{-- FIELD JOURNAL --}}
    <section class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#6F9D69]">Field Journal · Dokumentasi Lapangan Editorial</p>
                <h2 class="mt-1 text-2xl font-extrabold text-[#13251D] sm:text-3xl">Catatan Lapangan Tim AGRONEX REGEN</h2>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                @foreach($impact['field_journals'] as $idx => $journal)
                    <article class="flex flex-col justify-between rounded-3xl border border-[#174D37]/12 bg-white overflow-hidden shadow-xs transition hover:shadow-md">
                        <div class="aspect-[16/9] overflow-hidden bg-[#EDF3EC]">
                            <img src="{{ asset(ltrim($journal['image'], '/')) }}" alt="{{ $journal['title'] }}" class="h-full w-full object-cover transition duration-500 hover:scale-105">
                        </div>
                        <div class="flex flex-1 flex-col justify-between p-6 space-y-4">
                            <div class="space-y-2">
                                <div class="flex flex-wrap items-center gap-2 text-[11px]">
                                    <span class="rounded-full bg-[#EDF3EC] px-2.5 py-0.5 font-mono font-bold text-[#174D37]">{{ $journal['code'] }}</span>
                                    <span class="font-semibold text-[#C5A36A]">{{ $journal['category'] }}</span>
                                    <span class="text-[#5A7165]">· {{ $journal['date'] }}</span>
                                </div>
                                <h3 class="text-lg font-bold text-[#13251D]">{{ $journal['title'] }}</h3>
                                <p class="text-xs leading-relaxed text-[#4D6257]">{{ $journal['summary'] }}</p>
                            </div>
                            <button type="button" data-modal-open="journal-{{ $idx }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#174D37] hover:underline cursor-pointer">
                                <span>Baca Catatan Lengkap</span>
                                <span>→</span>
                            </button>
                        </div>
                    </article>

                    {{-- Journal Modal --}}
                    <div data-modal="journal-{{ $idx }}" class="hidden fixed inset-0 z-50 items-center justify-center bg-[#0B2219]/75 p-4 backdrop-blur-xs">
                        <div class="max-h-[88vh] w-full max-w-2xl overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl sm:p-8">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <span class="rounded-full bg-[#EDF3EC] px-3 py-1 font-mono text-xs font-bold text-[#174D37]">{{ $journal['code'] }} · {{ $journal['category'] }}</span>
                                    <h3 class="mt-3 text-2xl font-extrabold text-[#13251D]">{{ $journal['title'] }}</h3>
                                    <p class="mt-1 text-xs text-[#5A7165]">Lokasi: {{ $journal['location'] }} · {{ $journal['date'] }}</p>
                                </div>
                                <button type="button" data-modal-close aria-label="Tutup" class="rounded-full bg-[#F8FAF7] p-2 text-[#174D37] hover:bg-[#EDF3EC] cursor-pointer">✕</button>
                            </div>
                            <div class="mt-5 overflow-hidden rounded-2xl aspect-[16/9]">
                                <img src="{{ asset(ltrim($journal['image'], '/')) }}" alt="{{ $journal['title'] }}" class="h-full w-full object-cover">
                            </div>
                            <p class="mt-5 text-sm leading-relaxed text-[#263C31]">{{ $journal['body'] }}</p>
                            <div class="mt-6 flex justify-end">
                                <button type="button" data-modal-close class="rounded-full bg-[#174D37] px-5 py-2 text-xs font-semibold text-white cursor-pointer">Tutup Catatan</button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
