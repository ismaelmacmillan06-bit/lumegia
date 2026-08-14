@props(['pasos', 'showCosts'])

<section id="afore" class="bg-navy-700">
    <div class="mx-auto max-w-[1240px] px-5 py-16 sm:px-8 sm:py-20" x-data="sliderTrack">
        <div class="flex flex-wrap items-end justify-between gap-8">
            <div class="max-w-[640px]">
                <span class="inline-block rounded-full bg-[rgba(245,179,21,0.16)] px-3.5 py-2 font-display text-xs font-bold tracking-[0.14em] text-gold-500">APOYO POR DESEMPLEO · AFORE</span>
                <h2 class="mt-[18px] text-3xl font-extrabold text-white sm:text-4xl">Requisitos y pasos de tu apoyo por desempleo</h2>
                <p class="mt-3 text-[17px] leading-relaxed text-on-navy">Estos son los requisitos clave para iniciar tu trámite de apoyo por desempleo de tu Afore. Sigue los pasos con tu asesor.</p>
            </div>

            <div class="flex gap-2.5">
                <button
                    type="button"
                    @click="scroll(-1)"
                    :disabled="atStart"
                    aria-label="Paso anterior"
                    class="flex h-12 w-12 items-center justify-center rounded-full border-[1.5px] border-white/30 bg-transparent text-lg text-white transition-colors hover:bg-white/10 disabled:cursor-not-allowed disabled:opacity-40 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                >←</button>
                <button
                    type="button"
                    @click="scroll(1)"
                    :disabled="atEnd"
                    aria-label="Paso siguiente"
                    class="flex h-12 w-12 items-center justify-center rounded-full border-[1.5px] border-gold-500 bg-gold-500 text-lg text-gold-text transition-colors hover:bg-gold-600 disabled:cursor-not-allowed disabled:opacity-40 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                >→</button>
            </div>
        </div>

        <div
            x-ref="track"
            @scroll.passive="update()"
            class="lm-track mt-10 flex overflow-x-auto pb-2"
            style="scroll-snap-type: x mandatory;"
        >
            @foreach ($pasos as $paso)
                <div class="flex-none pr-6" style="width: 336px; scroll-snap-align: start;">
                    <div class="flex h-11 items-center">
                        <span class="flex h-11 w-11 flex-none items-center justify-center rounded-full font-display font-extrabold {{ $paso['final'] ? 'bg-white text-navy-700' : 'bg-gold-500 text-gold-text' }}">{{ $paso['numero'] }}</span>
                        @unless ($paso['final'])
                            <span class="h-[3px] flex-1 bg-white/[0.18]" aria-hidden="true"></span>
                        @endunless
                    </div>

                    <div class="mt-[18px] rounded-[18px] p-6.5 {{ $paso['final'] ? 'bg-white' : 'border border-white/[0.14] bg-navy-600' }}" style="min-height: 352px;">
                        <h3 class="text-xl font-extrabold {{ $paso['final'] ? 'text-navy-700' : 'text-white' }}">{{ $paso['titulo'] }}</h3>
                        <p class="mt-1.5 text-sm font-semibold {{ $paso['final'] ? 'text-gold-700' : 'text-gold-500' }}">{{ $paso['subtitulo'] }}</p>

                        <ul class="mt-4 grid gap-2.25 text-[14.5px] {{ $paso['final'] ? 'text-body-list' : 'text-on-navy-soft' }}">
                            @foreach ($paso['bullets'] as $bullet)
                                <li class="flex gap-2">
                                    <span class="{{ $paso['final'] ? 'text-blue-500' : 'text-gold-500' }}" aria-hidden="true">•</span>
                                    <span>
                                        {{ $bullet['texto'] }}
                                        @isset($bullet['destacado'])
                                            <strong class="{{ $paso['final'] ? 'text-navy-700' : 'text-white' }}">{{ $bullet['destacado'] }}</strong>
                                        @endisset
                                    </span>
                                </li>
                            @endforeach
                        </ul>

                        @if ($paso['nota'])
                            <div class="mt-[18px] rounded-xl px-3.5 py-3 text-sm {{ $paso['final'] ? 'bg-mist text-body' : 'bg-white/[0.08] text-on-navy-soft' }}">
                                {{ $paso['nota']['texto'] }}
                                @isset($paso['nota']['destacado'])
                                    <strong class="{{ $paso['final'] ? 'text-gold-700' : 'text-gold-500' }}">{{ $paso['nota']['destacado'] }}</strong>
                                @endisset
                            </div>
                        @endif

                        @if ($showCosts && $paso['costo'])
                            <div class="mt-[18px] inline-flex items-center gap-2 rounded-full bg-gold-500 px-4 py-2.25 font-display text-sm font-bold text-gold-text">
                                Costo: {{ $paso['costo'] }}
                            </div>
                        @endif

                        @if ($paso['cta'])
                            <a
                                href="{{ $paso['cta']['href'] }}"
                                class="mt-[18px] inline-block rounded-[10px] bg-gold-500 px-5 py-3 font-display text-sm font-bold text-gold-text transition-colors hover:bg-gold-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                            >{{ $paso['cta']['label'] }}</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
