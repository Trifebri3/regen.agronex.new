@props([
    'sites' => [],
    'compact' => false,
])

@once
    @push('head')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    @endpush

    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    @endpush
@endonce

@php
    $total = count($sites);
    $first = $sites[0] ?? null;
@endphp

<div
    data-validation-map
    data-sites='@json($sites)'
    class="rounded-3xl border border-[#174D37]/15 bg-white p-4 shadow-md sm:p-6 text-[#13251D]"
>
    {{-- Top Controls: Filter Chips + Search + Map Style Toggle --}}
    <div class="flex flex-col gap-3 pb-4 border-b border-[#174D37]/10">
        <div class="flex flex-wrap items-center justify-between gap-2.5">
            <div class="flex flex-wrap items-center gap-1.5">
                @foreach([
                    'all' => 'Semua Titik ('.$total.')',
                    'soilsense' => 'Tanah & SoilSense',
                    'water' => 'Air & WaterSense',
                    'hardware' => 'Hardware & IoT Node',
                    'demplot' => 'Demplot & Pilot',
                    'pesantren' => 'Pesantren Agritech',
                    'komunitas' => 'Komunitas & FGD',
                ] as $key => $label)
                    <button
                        type="button"
                        data-map-filter="{{ $key }}"
                        class="rounded-full border border-[#174D37]/20 px-3 py-1.5 text-xs font-semibold transition cursor-pointer {{ $key === 'all' ? 'bg-[#174D37] text-white' : 'bg-white text-[#174D37] hover:bg-[#EDF3EC]' }}"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-1.5">
                <button type="button" data-map-layer="street" class="rounded-full bg-[#174D37] px-3 py-1 text-[11px] font-bold text-white cursor-pointer">
                    Peta Jalan
                </button>
                <button type="button" data-map-layer="satellite" class="rounded-full border border-[#174D37]/20 bg-white px-3 py-1 text-[11px] font-bold text-[#174D37] hover:bg-[#EDF3EC] cursor-pointer">
                    Satelit
                </button>
                <button type="button" data-map-fit class="rounded-full border border-[#C5A36A]/60 bg-[#FAF5E8] px-3 py-1 text-[11px] font-bold text-[#7A591C] hover:bg-[#F3EAD3] cursor-pointer">
                    Semua {{ $total }} Titik
                </button>
            </div>
        </div>

        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div class="relative flex-1 max-w-md">
                <input
                    type="search"
                    data-map-search
                    placeholder="Cari lokasi, desa, kecamatan, atau tipe node (mis. Garut, Ciamis, Pesantren)..."
                    class="w-full rounded-full border border-[#174D37]/20 bg-[#F8FAF7] px-4 py-2 text-xs text-[#13251D] placeholder:text-[#6B8276] focus:border-[#174D37] focus:bg-white focus:outline-none"
                >
            </div>
            <p class="text-[11px] font-medium text-[#4D6257]">
                Menampilkan <strong data-map-count class="font-mono text-[#174D37]">{{ $total }}</strong> dari {{ $total }} titik GPS validasi · Klik pin di peta untuk informasi lengkap.
            </p>
        </div>
    </div>

    <div class="mt-5 grid gap-6 lg:grid-cols-12">
        {{-- Left Column: Interactive Leaflet Map Canvas + Scrollable 21-Marker Directory --}}
        <div class="lg:col-span-7 space-y-4">
            <div class="relative overflow-hidden rounded-2xl border border-[#174D37]/15 bg-[#E7EFE6]">
                <div data-map-canvas class="{{ $compact ? 'h-[390px]' : 'h-[450px]' }} w-full z-0"></div>
            </div>

            <div class="flex items-center justify-between text-[11px] text-[#5A7165]">
                <span class="font-semibold text-[#174D37]">Daftar Lokasi GPS Interaktif (Klik untuk fokus di peta):</span>
                <div class="flex items-center gap-1.5">
                    <button type="button" data-map-prev class="rounded-full border border-[#174D37]/20 bg-white px-2.5 py-1 text-[11px] font-bold text-[#174D37] hover:bg-[#EDF3EC] cursor-pointer">← Sebelumnya</button>
                    <button type="button" data-map-next class="rounded-full border border-[#174D37]/20 bg-white px-2.5 py-1 text-[11px] font-bold text-[#174D37] hover:bg-[#EDF3EC] cursor-pointer">Selanjutnya →</button>
                </div>
            </div>

            <div data-map-list class="grid gap-2 sm:grid-cols-2 max-h-[280px] overflow-y-auto pr-1"></div>
        </div>

        {{-- Right Column: Interactive Marker Detail Panel --}}
        <div class="lg:col-span-5 flex flex-col justify-between rounded-2xl border border-[#174D37]/15 bg-[#F8FAF7] p-5 sm:p-6">
            <div class="space-y-4">
                <div class="relative overflow-hidden rounded-2xl aspect-[16/9] bg-[#DCE7DA]">
                    <img
                        data-detail="image"
                        src="{{ $first ? asset(ltrim($first['image'], '/')) : asset('images/dokumentasi/foto-06.webp') }}"
                        loading="lazy"
                        decoding="async"
                        alt="{{ $first['name'] ?? 'Dokumentasi lokasi validasi' }}"
                        class="h-full w-full object-cover"
                    >
                    <span data-detail="number-badge" class="absolute left-3 top-3 rounded-lg bg-[#0F3526]/90 px-2.5 py-1 font-mono text-xs font-extrabold text-[#E8D5B0]">
                        TITIK #{{ $first['number'] ?? '01' }}
                    </span>
                    <span data-detail="metrics-count" class="absolute right-3 top-3 rounded-full bg-white/95 px-2.5 py-1 font-mono text-[10px] font-bold text-[#174D37] shadow-xs">
                        {{ $first['metrics_count'] ?? 3 }} metrics
                    </span>
                </div>

                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span data-detail="type" class="rounded-full bg-[#F7F1E3] px-3 py-0.5 text-[11px] font-bold text-[#8A6118]">
                            {{ $first['type'] ?? 'Validasi Lapangan' }}
                        </span>
                        <span data-detail="status" class="rounded-full bg-[#174D37] px-3 py-0.5 text-[11px] font-semibold text-white">
                            {{ $first['status'] ?? 'Tervalidasi' }}
                        </span>
                    </div>

                    <p data-detail="region" class="text-[11px] font-bold uppercase tracking-wider text-[#6F9D69]">
                        {{ $first['region'] ?? 'Jawa Barat' }}
                    </p>
                    <h3 data-detail="name" class="text-lg font-extrabold leading-snug text-[#13251D] sm:text-xl">
                        {{ $first['name'] ?? 'Lokasi Validasi' }}
                    </h3>
                </div>

                {{-- Metric Pills --}}
                <div data-detail="metrics" class="flex flex-wrap gap-1.5"></div>

                {{-- GPS Coordinates Bar + Direct Google Maps Link --}}
                <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-[#174D37]/12 bg-white px-3.5 py-2.5 text-[11px]">
                    <div class="min-w-0">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-[#5A7165]">Koordinat GPS (Lat, Lng)</span>
                        <span data-detail="coords" class="font-mono font-bold text-[#13251D]"></span>
                    </div>
                    <a
                        data-detail="gmaps"
                        href="#"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="shrink-0 rounded-full bg-[#EDF3EC] px-3 py-1 font-bold text-[#174D37] transition hover:bg-[#174D37] hover:text-white"
                    >
                        Google Maps ↗
                    </a>
                </div>

                <dl class="space-y-2.5 text-xs">
                    <div class="rounded-xl bg-white p-3 border border-[#174D37]/8">
                        <dt class="font-bold uppercase tracking-wider text-[#5A7165] text-[10px]">Sistem &amp; Modul</dt>
                        <dd data-detail="system" class="mt-0.5 font-semibold text-[#174D37]"></dd>
                    </div>
                    <div class="rounded-xl bg-white p-3 border border-[#174D37]/8">
                        <dt class="font-bold uppercase tracking-wider text-[#5A7165] text-[10px]">Aktivitas Lapangan</dt>
                        <dd data-detail="activity" class="mt-0.5 leading-relaxed text-[#263C31]"></dd>
                    </div>
                    <div class="rounded-xl bg-white p-3 border border-[#174D37]/8">
                        <dt class="font-bold uppercase tracking-wider text-[#5A7165] text-[10px]">Parameter Terukur</dt>
                        <dd data-detail="parameters" class="mt-0.5 font-mono text-[11px] text-[#13251D]"></dd>
                    </div>
                    <div class="rounded-xl bg-[#EDF3EC] p-3 border border-[#174D37]/15">
                        <dt class="font-bold uppercase tracking-wider text-[#174D37] text-[10px]">Hasil &amp; Temuan Lapangan</dt>
                        <dd data-detail="result" class="mt-0.5 font-medium leading-relaxed text-[#13251D]"></dd>
                    </div>
                </dl>
            </div>

            <div class="mt-4 flex items-center justify-between border-t border-[#174D37]/10 pt-3 text-[11px] text-[#5A7165]">
                <span>Periode: <strong data-detail="date" class="text-[#13251D]">2025 – 2026</strong></span>
                <span class="font-mono text-[#174D37] font-semibold">AGRONEX GPS Registry</span>
            </div>
        </div>
    </div>
</div>
