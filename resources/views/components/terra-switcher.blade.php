@props(['terra'])

<div data-terra-switcher class="rounded-3xl border border-[#174D37]/12 bg-white p-6 shadow-sm sm:p-8">
    <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <span class="inline-flex items-center gap-2 rounded-full bg-[#EDF3EC] px-3 py-1 text-xs font-semibold text-[#174D37]">
                <span class="h-2 w-2 rounded-full bg-[#6F9D69]"></span>
                Panel Kontrol Utama · app.agronex.id
            </span>
            <h3 class="mt-3 text-2xl font-bold tracking-tight text-[#13251D]">Terra AI — Tiga Mode Keputusan Kontekstual</h3>
            <p class="mt-1.5 max-w-2xl text-sm text-[#4D6257]">
                {{ $terra['tagline'] }} Pilih mode di bawah untuk melihat bagaimana Terra AI bekerja di <a href="{{ $terra['app_url'] }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#174D37] underline">app.agronex.id</a>.
            </p>
        </div>
        <a href="{{ $terra['app_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-[#174D37] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#0F3526]">
            <span>Buka app.agronex.id</span>
            <span aria-hidden="true">↗</span>
        </a>
    </div>

    <div class="mt-6">
        <x-tech-illustration type="terra-pipeline" class="w-full p-2.5 sm:p-3" />
    </div>

    <div class="mt-6 flex flex-wrap gap-2.5">
        @foreach($terra['modes'] as $index => $mode)
            <button
                type="button"
                data-terra-btn="{{ $mode['id'] }}"
                class="rounded-full border border-[#174D37]/20 px-4 py-2 text-sm font-semibold transition cursor-pointer {{ $index === 0 ? 'bg-[#174D37] text-white shadow-md' : 'bg-white text-[#174D37] hover:bg-[#EDF3EC]' }}"
            >
                {{ $mode['name'] }}
            </button>
        @endforeach
    </div>

    @foreach($terra['modes'] as $index => $mode)
        <div data-terra-panel="{{ $mode['id'] }}" class="mt-6 {{ $index === 0 ? '' : 'hidden' }}">
            <div class="grid gap-6 lg:grid-cols-12">
                <div class="lg:col-span-5 rounded-2xl bg-[#F8FAF7] p-5 border border-[#174D37]/10 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-widest text-[#6F9D69]">{{ $mode['badge'] }}</span>
                        <span class="rounded-full bg-[#EDF3EC] px-2.5 py-0.5 font-mono text-[11px] font-semibold text-[#174D37]">{{ $mode['confidence'] }}</span>
                    </div>
                    <p class="text-sm leading-relaxed text-[#2A3F35]">{{ $mode['description'] }}</p>
                    <div class="rounded-xl bg-white p-3.5 border border-[#174D37]/10">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#5A7165]">Input Data Lapangan &amp; Observasi</p>
                        <p class="mt-1 font-mono text-xs text-[#174D37]">{{ $mode['sample_input'] }}</p>
                    </div>
                </div>

                <div class="lg:col-span-7 rounded-2xl bg-[#0F3526] p-6 text-white space-y-4">
                    <div class="flex items-center justify-between border-b border-white/10 pb-3">
                        <span class="text-xs font-bold uppercase tracking-widest text-[#9ED197]">Output Rekomendasi Terra AI</span>
                        <span class="text-xs text-[#C5A36A]">Explainable · Dapat Divalidasi Petani</span>
                    </div>
                    <p class="text-sm leading-relaxed text-white">{{ $mode['sample_output'] }}</p>
                    <div class="grid gap-3 sm:grid-cols-2 pt-1">
                        <div class="rounded-xl bg-white/8 p-3.5">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#9ED197]">Mengapa Rekomendasi Ini?</p>
                            <p class="mt-1 text-xs leading-relaxed text-[#DCE8DF]">{{ $mode['why'] }}</p>
                        </div>
                        <div class="rounded-xl bg-white/8 p-3.5">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#E8D5B0]">Konteks Pengetahuan Lokal</p>
                            <p class="mt-1 text-xs leading-relaxed text-[#DCE8DF]">{{ $mode['local_context'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <p class="mt-5 rounded-2xl bg-[#E9E7DB]/60 px-4 py-3 text-xs leading-relaxed text-[#3E5046]">
        <strong class="text-[#174D37]">Prinsip Etika Terra AI:</strong> {{ $terra['guardrails'] }}
    </p>
</div>
