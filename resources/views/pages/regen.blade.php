@extends('layouts.app')

@section('title', 'Pertanian Regeneratif — Transisi Bertahap & Komunitas | AGRONEX REGEN')
@section('meta_description', 'Pendekatan pertanian regeneratif AGRONEX REGEN: transisi bertahap, lima fondasi ekosistem, kearifan lokal, penguatan komunitas tani, dan positioning regeneratif.')

@section('content')
    {{-- Editorial Page Hero --}}
    <section class="bg-mist-band py-16 sm:py-22 border-b border-[#174D37]/8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl space-y-5">
                <span class="inline-flex items-center gap-2 rounded-full bg-[#EDF3EC] px-3.5 py-1 text-xs font-bold text-[#174D37]">
                    /regen · Pendekatan Pertanian Regeneratif AGRONEX REGEN
                </span>
                <h1 class="text-4xl font-extrabold tracking-tight text-[#13251D] sm:text-5xl leading-[1.1]">
                    Transisi Bertahap Menuju Lahan Pulih &amp; Komunitas Tangguh
                </h1>
                <p class="text-base leading-relaxed text-[#364F43] sm:text-lg">
                    {{ $brand['perspective'] }}
                </p>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-2">
                <div class="rounded-3xl border border-[#174D37]/12 bg-white p-7">
                    <p class="text-xs font-bold uppercase tracking-widest text-[#6F9D69]">Visi Kami (Our Vision)</p>
                    <p class="mt-3 text-sm leading-relaxed text-[#263C31]">{{ $brand['vision'] }}</p>
                </div>
                <div class="rounded-3xl border border-[#174D37]/12 bg-white p-7">
                    <p class="text-xs font-bold uppercase tracking-widest text-[#C5A36A]">Misi Kami (Our Mission)</p>
                    <p class="mt-3 text-sm leading-relaxed text-[#263C31]">{{ $brand['mission'] }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Gradual Transition Roadmap --}}
    <section class="py-16 sm:py-22">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="max-w-3xl reveal">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#6F9D69]">Prinsip Utama · Transisi Bertahap</p>
                <h2 class="mt-2 text-3xl font-extrabold text-[#13251D] sm:text-4xl">
                    Mengapa Kami Memilih Transisi Bertahap, Bukan Perubahan Mendadak?
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-[#4D6257] sm:text-base">
                    Memutus ketergantungan pupuk kimia secara tiba-tiba pada lahan yang sudah terdegradasi berisiko menurunkan hasil panen sementara dan menekan penghidupan keluarga petani. Karena itu, AGRONEX REGEN merancang perjalanan bertahap melalui <strong class="text-[#174D37]">Mode Hybrid</strong> di Terra AI.
                </p>
            </div>

            <div class="grid gap-6 lg:grid-cols-3 reveal">
                <div class="rounded-3xl border border-[#174D37]/12 bg-white p-7 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="rounded-full bg-[#F7F1E3] px-3 py-1 font-mono text-xs font-bold text-[#9E7428]">FASE 01 · MUSIM 1</span>
                        <span class="text-xs font-semibold text-[#6F9D69]">Mode Hybrid</span>
                    </div>
                    <h3 class="text-xl font-bold text-[#13251D]">Membaca Baseline &amp; Menekan Pemborosan</h3>
                    <p class="text-sm leading-relaxed text-[#4D6257]">
                        Petani bersama pendamping mengukur kondisi awal tanah dan air (pH, kelembapan, EC) dengan modul dasar. Dosis pupuk kimia mulai dipangkas dari pemborosan sambil mempertahankan produktivitas panen.
                    </p>
                </div>

                <div class="rounded-3xl border border-[#174D37]/12 bg-white p-7 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="rounded-full bg-[#EDF3EC] px-3 py-1 font-mono text-xs font-bold text-[#174D37]">FASE 02 · MUSIM 2–3</span>
                        <span class="text-xs font-semibold text-[#6F9D69]">Pemulihan Aktif</span>
                    </div>
                    <h3 class="text-xl font-bold text-[#13251D]">Substitusi Organik, Mulsa &amp; Efisiensi Air</h3>
                    <p class="text-sm leading-relaxed text-[#4D6257]">
                        Integrasi kompos lokal, pupuk hayati, mulsa penutup tanah, dan irigasi terukur (drip/WaterSense). Terra AI mengevaluasi tren perbaikan pH dan bahan organik lintas musim bersama kelompok belajar petani.
                    </p>
                </div>

                <div class="rounded-3xl border border-[#174D37] bg-[#0F3526] p-7 text-white space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="rounded-full bg-[#9ED197]/20 px-3 py-1 font-mono text-xs font-bold text-[#9ED197]">FASE 03 · BERKELANJUTAN</span>
                        <span class="text-xs font-semibold text-[#E8D5B0]">Mode Regeneratif</span>
                    </div>
                    <h3 class="text-xl font-bold text-white">Ekosistem Pulih &amp; Ekonomi Komunitas</h3>
                    <p class="text-sm leading-relaxed text-[#DCE8DF]">
                        Diversifikasi tanaman, agroforestri, rotasi komoditas, serta penguatan kelembagaan kelompok tani agar hasil panen sehat memperoleh nilai tambah ekonomi dan menular ke komunitas sekitar.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Five Foundations Detailed --}}
    <section class="bg-mist-band py-16 sm:py-22 border-y border-[#174D37]/8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="max-w-3xl reveal">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#6F9D69]">Lima Fondasi AGRONEX REGEN</p>
                <h2 class="mt-2 text-3xl font-extrabold text-[#13251D]">Identitas Inti di Balik Setiap Halaman &amp; Intervensi</h2>
            </div>

            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3 reveal">
                @foreach($foundations as $pillar)
                    <div class="rounded-3xl border border-[#174D37]/10 bg-white p-6 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-xs font-bold text-[#C5A36A]">{{ $pillar['number'] }}</span>
                            <span class="text-[11px] font-semibold text-[#6F9D69]">{{ $pillar['en_title'] }}</span>
                        </div>
                        <h3 class="text-lg font-bold text-[#13251D]">{{ $pillar['title'] }}</h3>
                        <p class="text-xs font-medium text-[#174D37]">{{ $pillar['short'] }}</p>
                        <p class="text-xs leading-relaxed text-[#4D6257]">{{ $pillar['detail'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Local Knowledge Living Science --}}
    <section id="kearifan-lokal" class="py-16 sm:py-22">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="grid gap-8 lg:grid-cols-12 items-end reveal">
                <div class="lg:col-span-7 space-y-3">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#C5A36A]">Local Knowledge, Living Science</p>
                    <h2 class="text-3xl font-extrabold text-[#13251D] sm:text-4xl">
                        Pengetahuan Lokal sebagai Kecerdasan Ekosistem
                    </h2>
                    <p class="text-sm leading-relaxed text-[#4D6257] sm:text-base">
                        Pengetahuan lokal bukan sekadar cerita masa lalu. Ia merupakan kumpulan observasi panjang masyarakat terhadap tanah, musim, air, dan tanaman yang kami hubungkan secara setara dengan data sensor dan ilmu agronomi modern.
                    </p>
                </div>
                <div class="lg:col-span-5 rounded-2xl border border-[#C5A36A]/40 bg-[#F7F1E3]/70 p-5 text-xs leading-relaxed text-[#4B3A1B]">
                    <p class="font-bold text-[#7A591C]">Prinsip Persetujuan &amp; Kepemilikan Komunitas</p>
                    <p class="mt-1.5">Setiap pengetahuan lokal yang didokumentasikan mencantumkan identitas sumber, wilayah asal, konteks penerapan, memperoleh persetujuan komunitas, serta tidak memublikasikan pengetahuan sakral/khusus yang perlu dijaga.</p>
                </div>
            </div>

            <div class="overflow-x-auto rounded-3xl border border-[#174D37]/12 bg-white shadow-xs reveal">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead class="bg-[#EDF3EC] text-xs font-bold uppercase tracking-wider text-[#174D37]">
                        <tr>
                            <th class="px-6 py-4">Pengetahuan &amp; Praktik Lokal</th>
                            <th class="px-6 py-4">Integrasi dengan Sistem AGRONEX REGEN</th>
                            <th class="px-6 py-4">Konteks / Asal Observasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#174D37]/10">
                        @foreach($localKnowledge as $item)
                            <tr class="hover:bg-[#F8FAF7]">
                                <td class="px-6 py-4 font-semibold text-[#13251D]">{{ $item['practice'] }}</td>
                                <td class="px-6 py-4 text-xs leading-relaxed text-[#3E5549]">{{ $item['integration'] }}</td>
                                <td class="px-6 py-4"><span class="rounded-full bg-[#F8FAF7] px-3 py-1 text-xs font-medium text-[#174D37] border border-[#174D37]/10">{{ $item['origin'] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- Community Development Model --}}
    <section id="komunitas" class="bg-[#0F3526] py-16 text-white sm:py-22">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="max-w-3xl reveal">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#9ED197]">A Living Community</p>
                <h2 class="mt-2 text-3xl font-extrabold sm:text-4xl">
                    Membangun Kelompok, Bukan Hanya Memasang Perangkat
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-[#DCE8DF] sm:text-base">
                    “Kami percaya, tanah yang pulih membutuhkan manusia yang saling menguatkan. Pertanian regeneratif tidak berhenti pada perubahan cara menanam, tetapi juga membangun hubungan baru antara manusia, lingkungan, dan komunitas.”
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
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5 reveal">
                @foreach($communityModel as $idx => $stage)
                    <div class="group overflow-hidden rounded-2xl border border-white/15 bg-white/8 flex flex-col transition hover:border-[#E8D5B0]/50">
                        <div class="relative aspect-[16/10] overflow-hidden bg-[#142D22]">
                            <img
                                src="{{ asset(ltrim($stagePhotos[$idx] ?? $stagePhotos[0], '/')) }}"
                                loading="lazy"
                                decoding="async"
                                alt="Tahap {{ $stage['step'] }} — {{ $stage['title'] }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                            >
                            <span class="absolute left-2.5 top-2.5 rounded-lg bg-[#0B2219]/90 px-2 py-0.5 font-mono text-[10px] font-extrabold text-[#E8D5B0]">
                                TAHAP {{ $stage['step'] }}
                            </span>
                        </div>
                        <div class="p-4 flex-1">
                            <h3 class="text-sm font-bold text-white">{{ $stage['title'] }}</h3>
                            <p class="mt-1.5 text-xs leading-relaxed text-[#C4D8CA]">{{ $stage['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Respectful Positioning Comparison vs Habibi Garden --}}
    <section id="positioning" class="py-16 sm:py-22">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="max-w-4xl space-y-3 reveal">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#6F9D69]">Positioning &amp; Orientasi Sistem</p>
                <h2 class="text-3xl font-extrabold text-[#13251D] sm:text-4xl">
                    Melampaui Digitalisasi Presisi Menuju Ekosistem Regeneratif
                </h2>
                <blockquote class="rounded-2xl border-l-4 border-[#174D37] bg-[#EDF3EC]/70 p-5 text-sm font-medium leading-relaxed text-[#13251D]">
                    “Jika pertanian presisi membantu kita mengelola produksi dengan lebih akurat, pertanian regeneratif membantu kita memastikan bahwa proses produksi tersebut juga memulihkan sumber daya yang menopangnya. AGRONEX REGEN tidak hanya bertanya bagaimana lahan menghasilkan lebih banyak, tetapi juga bagaimana lahan menjadi lebih sehat dan masyarakat menjadi lebih tangguh.”
                </blockquote>
                <p class="text-xs text-[#5A7165]">
                    Catatan: Perbandingan di bawah disusun berdasarkan positioning publik Habibi Garden dan arah pengembangan AGRONEX REGEN untuk menjelaskan perbedaan orientasi pendekatan, bukan penilaian kualitas kedua perusahaan.
                </p>
            </div>

            <div class="overflow-x-auto rounded-3xl border border-[#174D37]/12 bg-white shadow-xs reveal">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead class="bg-[#174D37] text-xs font-bold uppercase tracking-wider text-white">
                        <tr>
                            <th class="px-6 py-4">Aspek</th>
                            <th class="px-6 py-4">Habibi Garden (Positioning Publik)</th>
                            <th class="px-6 py-4 bg-[#0F3526] text-[#9ED197]">AGRONEX REGEN</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#174D37]/10">
                        @foreach($comparison as $row)
                            <tr>
                                <td class="px-6 py-4 font-bold text-[#13251D]">{{ $row['aspect'] }}</td>
                                <td class="px-6 py-4 text-xs leading-relaxed text-[#4D6257]">{{ $row['precision'] }}</td>
                                <td class="px-6 py-4 text-xs font-semibold leading-relaxed text-[#174D37] bg-[#F8FAF7]">{{ $row['regen'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
