@extends('layouts.app')

@section('title', 'Tim, Mitra & Kolaborasi | AGRONEX REGEN')
@section('meta_description', 'Profil tim AGRONEX REGEN (UIN Sunan Gunung Djati Bandung – Green Champions), peluang pasar TAM/SAM/SOM, mitra strategis, dan formulir kolaborasi.')

@section('content')
    <section class="bg-mist-band py-16 sm:py-22 border-b border-[#174D37]/8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-4xl space-y-4">
                    <span class="inline-flex flex-wrap items-center gap-2 rounded-full bg-[#EDF3EC] px-3.5 py-1 text-xs font-bold text-[#174D37]">
                        /tim · {{ $brand['program'] }} · {{ $brand['institution'] }}
                    </span>
                    <h1 class="text-4xl font-extrabold tracking-tight text-[#13251D] sm:text-5xl leading-[1.1]">
                        Tiga Perspektif, Satu Misi untuk Pertanian yang Adil &amp; Berkelanjutan
                    </h1>
                    <p class="text-base leading-relaxed text-[#364F43] sm:text-lg">
                        Menyatukan teknologi, ilmu kehidupan, dan nilai ekonomi agar teknologi tidak hanya membuat hidup lebih mudah, tetapi membuat kehidupan petani dan ekosistem lebih adil.
                    </p>
                </div>

                <div class="shrink-0 rounded-2xl border border-[#174D37]/12 bg-white px-5 py-3.5 shadow-xs">
                    <p class="mb-2 font-mono text-[10px] font-bold uppercase tracking-widest text-[#6F9D69]">Ekosistem Induk</p>
                    <img
                        src="{{ asset('images/brand/agronex-nusantara-lockup.webp') }}"
                        alt="AGRONEX Nusantara — Smart Agriculture Ecosystem for Better Farming"
                        loading="lazy"
                        decoding="async"
                        class="h-10 w-auto object-contain"
                    >
                </div>
            </div>

            {{-- SDGs Strip with Official UN SDG Color Tiles --}}
            <div class="grid gap-3.5 pt-2 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($brand['sdgs'] as $sdg)
                    <div class="flex items-start gap-3.5 rounded-2xl border border-[#174D37]/12 bg-white p-4 shadow-xs transition hover:-translate-y-0.5 hover:shadow-md">
                        <x-sdg-badge :number="$sdg['number']" size="md" />
                        <div class="min-w-0">
                            <span class="font-mono text-[10px] font-extrabold uppercase tracking-wider text-[#6F9D69]">SDG {{ $sdg['number'] }}</span>
                            <p class="mt-0.5 text-sm font-bold leading-snug text-[#13251D]">{{ $sdg['title'] }}</p>
                            <p class="mt-1 text-xs leading-relaxed text-[#4D6257]">{{ $sdg['note'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Core Team & Advisor --}}
    <section class="py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="grid gap-6 md:grid-cols-3">
                @foreach($team['members'] as $member)
                    <article class="group overflow-hidden rounded-3xl border border-[#174D37]/12 bg-white shadow-xs transition hover:-translate-y-1 hover:shadow-lg flex flex-col">
                        <div class="relative flex h-72 items-end justify-center overflow-hidden bg-gradient-to-b from-[#EDF3EC]/70 via-[#F8FAF7] to-white px-4 pt-5 border-b border-[#174D37]/8">
                            <img
                                src="{{ asset(ltrim($member['photo'], '/')) }}"
                                alt="{{ $member['name'] }} — {{ $member['role'] }}"
                                loading="lazy"
                                decoding="async"
                                class="h-full w-auto max-w-full object-contain object-bottom transition duration-500 group-hover:scale-[1.03]"
                            >
                        </div>
                        <div class="flex-1 p-6 space-y-3">
                            <div>
                                <h2 class="text-lg font-extrabold text-[#13251D]">{{ $member['name'] }}</h2>
                                <p class="text-xs font-bold text-[#174D37]">{{ $member['role'] }}</p>
                            </div>
                            <span class="inline-block rounded-full bg-[#EDF3EC] px-3 py-1 font-mono text-[11px] font-semibold text-[#174D37]">{{ $member['focus'] }}</span>
                            <p class="text-xs leading-relaxed text-[#4D6257]">{{ $member['bio'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Advisor Banner --}}
            <div class="rounded-3xl border border-[#C5A36A]/40 bg-[#F7F1E3]/65 p-6 sm:p-8 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="space-y-1.5 max-w-3xl">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#9E7428]">{{ $team['advisor']['role'] }}</span>
                    <h3 class="text-2xl font-extrabold text-[#13251D]">{{ $team['advisor']['name'] }}</h3>
                    <p class="text-xs font-semibold text-[#174D37]">{{ $team['advisor']['institution'] }}</p>
                    <p class="text-xs leading-relaxed text-[#4B3A1B] pt-1">{{ $team['advisor']['note'] }}</p>
                </div>
                <div class="flex flex-wrap gap-2 shrink-0">
                    <a href="{{ route('haki') }}" class="rounded-full bg-white px-4 py-2 text-xs font-bold text-[#174D37] border border-[#174D37]/15 hover:bg-[#EDF3EC]">{{ $hakiCount }} HAKI →</a>
                    <a href="{{ route('buku') }}" class="rounded-full bg-white px-4 py-2 text-xs font-bold text-[#174D37] border border-[#174D37]/15 hover:bg-[#EDF3EC]">{{ $bookCount }} Buku →</a>
                    <a href="{{ route('abstrak') }}" class="rounded-full bg-white px-4 py-2 text-xs font-bold text-[#174D37] border border-[#174D37]/15 hover:bg-[#EDF3EC]">{{ $abstractCount }} Abstrak →</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Market Opportunity (TAM / SAM / SOM) & Business Model --}}
    <section class="bg-[#0F3526] py-16 text-white sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-12">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#9ED197]">Opportunity · Potensi Pasar Jawa Barat</p>
                <h2 class="mt-2 text-3xl font-extrabold">TAM, SAM &amp; SOM (Basis BPS Sensus Pertanian 2023)</h2>
                <div class="mt-6 grid gap-5 md:grid-cols-3">
                    @foreach($team['market'] as $m)
                        <div class="rounded-3xl border border-white/12 bg-white/6 p-6 space-y-2">
                            <span class="rounded-full bg-[#C5A36A]/20 px-3 py-1 font-mono text-xs font-bold text-[#E8D5B0]">{{ $m['label'] }} · {{ $m['title'] }}</span>
                            <p class="pt-2 font-mono text-3xl font-extrabold text-white">{{ $m['value'] }}</p>
                            <p class="text-xs leading-relaxed text-[#C4D8CA]">{{ $m['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid gap-8 lg:grid-cols-12">
                <div class="lg:col-span-7 space-y-4">
                    <h3 class="text-2xl font-bold">Model Bisnis &amp; Akses Inklusif</h3>
                    <p class="text-xs leading-relaxed text-[#C4D8CA]">
                        Tidak seluruh program regeneratif harus dibeli petani secara langsung. Kami menggabungkan model komersial modular dengan skema kolaborasi pemerintah, desa, pesantren, dan CSR/ESG agar teknologi tetap terjangkau.
                    </p>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach($team['revenue_streams'] as $rev)
                            <div class="rounded-2xl border border-white/12 bg-white/5 p-4">
                                <h4 class="text-sm font-bold text-[#9ED197]">{{ $rev['title'] }}</h4>
                                <p class="mt-1.5 text-xs leading-relaxed text-[#DCE8DF]">{{ $rev['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-5 rounded-3xl border border-white/12 bg-white/5 p-6 space-y-4">
                    <h3 class="text-xl font-bold text-[#E8D5B0]">Mitra Strategis &amp; Lapangan</h3>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach($team['partners'] as $partner)
                            <div class="flex items-center gap-3 rounded-2xl border p-3 transition hover:bg-white/12 {{ !empty($partner['featured']) ? 'border-[#C5A36A] bg-[#C5A36A]/15 sm:col-span-2' : 'border-white/12 bg-white/8' }}">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white p-1.5 shadow-xs">
                                    <img
                                        src="{{ asset(ltrim($partner['logo'], '/')) }}"
                                        alt="Logo {{ $partner['name'] }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="max-h-full max-w-full object-contain"
                                    >
                                </div>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <p class="text-xs font-bold leading-snug text-white truncate">{{ $partner['name'] }}</p>
                                        @if(!empty($partner['featured']))
                                            <span class="rounded-full bg-[#C5A36A] px-2 py-0.5 font-mono text-[9px] font-extrabold text-[#0F3526]">EKOSISTEM INDUK</span>
                                        @endif
                                    </div>
                                    <p class="mt-0.5 text-[10px] leading-snug {{ !empty($partner['featured']) ? 'text-[#F5E6C8]' : 'text-[#9ED197] line-clamp-2' }}">{{ $partner['type'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Collaboration Pathways & Form --}}
    <section id="kolaborasi" class="py-16 sm:py-22">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12">
                <div class="lg:col-span-5 space-y-6">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#6F9D69]">Jalin Kolaborasi · Let’s Connect</p>
                        <h2 class="mt-2 text-3xl font-extrabold text-[#13251D]">Tumbuh Bersama Ekosistem AGRONEX REGEN</h2>
                        <p class="mt-2 text-sm leading-relaxed text-[#4D6257]">
                            Terbuka bagi kelompok tani, pesantren, pemerintah daerah, mitra CSR/ESG, universitas, NGO, dan investor yang ingin membangun pertanian regeneratif nyata.
                        </p>
                    </div>

                    <div class="space-y-2.5">
                        @foreach($team['collaboration_segments'] as $seg)
                            <div class="rounded-2xl border border-[#174D37]/10 bg-white p-3.5">
                                <p class="text-xs font-bold text-[#174D37]">{{ $seg['segment'] }}</p>
                                <p class="mt-0.5 text-xs text-[#4D6257]">{{ $seg['model'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="rounded-2xl bg-[#EDF3EC] p-5 text-xs space-y-1.5 text-[#1E352B]">
                        <p class="font-bold text-[#174D37]">Kontak Langsung Tim</p>
                        <p>Email: <a href="mailto:{{ $brand['email'] }}" class="font-semibold underline">{{ $brand['email'] }}</a></p>
                        <p>WhatsApp: <a href="{{ $brand['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="font-semibold underline">{{ $brand['whatsapp_display'] }}</a></p>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="rounded-3xl border border-[#174D37]/15 bg-white p-6 shadow-md sm:p-8">
                        <h3 class="text-xl font-extrabold text-[#13251D]">Formulir Inisiasi Kolaborasi &amp; Kemitraan</h3>
                        <p class="mt-1 text-xs text-[#5A7165]">Isi formulir berikut untuk menjadwalkan diskusi demplot, riset bersama, presentasi investor, atau implementasi modul.</p>

                        @if(session('collaboration_success'))
                            <div class="mt-5 rounded-2xl border border-[#174D37]/25 bg-[#EDF3EC] p-4 text-sm font-medium text-[#174D37]">
                                {{ session('collaboration_success') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="mt-5 rounded-2xl border border-red-200 bg-red-50 p-4 text-xs text-red-800 space-y-1">
                                <p class="font-bold">Mohon periksa kembali isian berikut:</p>
                                <ul class="list-disc pl-4">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('kolaborasi.store') }}" class="mt-6 space-y-4">
                            @csrf
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="name" class="block text-xs font-bold text-[#13251D]">Nama Lengkap *</label>
                                    <input id="name" name="name" type="text" required value="{{ old('name') }}" placeholder="Contoh: Budi Santoso" class="mt-1.5 w-full rounded-xl border border-[#174D37]/20 bg-[#F8FAF7] px-4 py-2.5 text-sm focus:border-[#174D37] focus:bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label for="organization" class="block text-xs font-bold text-[#13251D]">Instansi / Komunitas / Perusahaan</label>
                                    <input id="organization" name="organization" type="text" value="{{ old('organization') }}" placeholder="Contoh: Gapoktan / Pesantren / CSR" class="mt-1.5 w-full rounded-xl border border-[#174D37]/20 bg-[#F8FAF7] px-4 py-2.5 text-sm focus:border-[#174D37] focus:bg-white focus:outline-none">
                                </div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="email" class="block text-xs font-bold text-[#13251D]">Alamat Email *</label>
                                    <input id="email" name="email" type="email" required value="{{ old('email') }}" placeholder="nama@instansi.id" class="mt-1.5 w-full rounded-xl border border-[#174D37]/20 bg-[#F8FAF7] px-4 py-2.5 text-sm focus:border-[#174D37] focus:bg-white focus:outline-none">
                                </div>
                                <div>
                                    <label for="phone" class="block text-xs font-bold text-[#13251D]">Nomor WhatsApp</label>
                                    <input id="phone" name="phone" type="text" value="{{ old('phone') }}" placeholder="08xx-xxxx-xxxx" class="mt-1.5 w-full rounded-xl border border-[#174D37]/20 bg-[#F8FAF7] px-4 py-2.5 text-sm focus:border-[#174D37] focus:bg-white focus:outline-none">
                                </div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="segment" class="block text-xs font-bold text-[#13251D]">Kategori Mitra *</label>
                                    <select id="segment" name="segment" required class="mt-1.5 w-full rounded-xl border border-[#174D37]/20 bg-[#F8FAF7] px-4 py-2.5 text-sm focus:border-[#174D37] focus:bg-white focus:outline-none">
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($team['collaboration_segments'] as $seg)
                                            <option value="{{ $seg['segment'] }}" @selected(old('segment') === $seg['segment'])>{{ $seg['segment'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="interest_area" class="block text-xs font-bold text-[#13251D]">Fokus Minat</label>
                                    <input id="interest_area" name="interest_area" type="text" value="{{ old('interest_area') }}" placeholder="Mis. Demplot SoilSense, Smart Hidroponik, Riset" class="mt-1.5 w-full rounded-xl border border-[#174D37]/20 bg-[#F8FAF7] px-4 py-2.5 text-sm focus:border-[#174D37] focus:bg-white focus:outline-none">
                                </div>
                            </div>

                            <div>
                                <label for="message" class="block text-xs font-bold text-[#13251D]">Pesan &amp; Rencana Kolaborasi *</label>
                                <textarea id="message" name="message" rows="4" required placeholder="Ceritakan lokasi lahan, kebutuhan modul, atau bentuk kemitraan yang ingin didiskusikan..." class="mt-1.5 w-full rounded-xl border border-[#174D37]/20 bg-[#F8FAF7] px-4 py-2.5 text-sm focus:border-[#174D37] focus:bg-white focus:outline-none">{{ old('message') }}</textarea>
                            </div>

                            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#174D37] px-6 py-3.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#0F3526] cursor-pointer">
                                <span>Kirim Permintaan Kolaborasi</span>
                                <span>→</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
