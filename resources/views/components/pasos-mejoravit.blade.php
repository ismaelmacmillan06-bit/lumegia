@props(['pasos', 'showCosts'])

<section id="mejoravit" class="mx-auto max-w-[1240px] px-5 pb-16 pt-16 sm:px-8 sm:pb-16 sm:pt-20" x-data="sliderTrack">
    <div class="flex flex-wrap items-end justify-between gap-8">
        <div class="max-w-[640px]">
            <span class="inline-block rounded-full bg-pill-gold px-3.5 py-2 font-display text-xs font-bold tracking-[0.14em] text-gold-900">MEJORAVIT · INFONAVIT</span>
            <h2 class="mt-[18px] text-3xl font-extrabold text-navy-700 sm:text-4xl">Así tramitamos tu crédito Mejoravit</h2>
            <p class="mt-3 text-[17px] leading-relaxed text-body">Cinco pasos, del acceso a tu cuenta Infonavit hasta la autorización de tu crédito para mejorar tu vivienda.</p>
        </div>

        <div class="flex gap-2.5">
            <button
                type="button"
                @click="scroll(-1)"
                :disabled="atStart"
                aria-label="Paso anterior"
                class="flex h-12 w-12 items-center justify-center rounded-full border-[1.5px] border-line-gold bg-white text-lg text-gold-900 transition-colors hover:bg-pill-gold disabled:cursor-not-allowed disabled:opacity-40 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500"
            >←</button>
            <button
                type="button"
                @click="scroll(1)"
                :disabled="atEnd"
                aria-label="Paso siguiente"
                class="flex h-12 w-12 items-center justify-center rounded-full border-[1.5px] border-line-gold bg-gold-500 text-lg text-gold-text transition-colors hover:bg-gold-600 disabled:cursor-not-allowed disabled:opacity-40 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500"
            >→</button>
        </div>
    </div>

    <div
        x-ref="track"
        @scroll.passive="update()"
        class="lm-track mt-10 flex gap-0 overflow-x-auto pb-2"
        style="scroll-snap-type: x mandatory;"
    >
        @foreach ($pasos as $paso)
            <div class="flex-none scroll-snap-start pr-6" style="width: 336px; scroll-snap-align: start;">
                <div class="flex h-11 items-center">
                    <span class="flex h-11 w-11 flex-none items-center justify-center rounded-full font-display font-extrabold {{ $paso['final'] ? 'bg-gold-500 text-gold-text' : 'bg-navy-700 text-gold-500' }}">{{ $paso['numero'] }}</span>
                    @unless ($paso['final'])
                        <span class="h-[3px] flex-1 bg-line" aria-hidden="true"></span>
                    @endunless
                </div>

                <div class="mt-[18px] rounded-[18px] border p-6.5 {{ $paso['final'] ? 'border-line-gold bg-pill-gold-soft' : 'border-line bg-white' }}" style="min-height: 330px;">
                    <h3 class="text-xl font-extrabold text-navy-700">{{ $paso['titulo'] }}</h3>
                    <p class="mt-2.5 text-[15px] leading-[1.55] text-body">{{ $paso['descripcion'] }}</p>

                    <ul class="mt-4 grid gap-2.25 text-[14.5px] text-body-list {{ $paso['bullets_columns'] === 2 ? 'grid-cols-2 gap-x-3.5' : '' }}">
                        @foreach ($paso['bullets'] as $bullet)
                            <li class="flex gap-2">
                                <span class="{{ $paso['final'] ? 'text-gold-700' : 'text-blue-500' }}" aria-hidden="true">•</span>
                                {{ $bullet['texto'] }}
                                @isset($bullet['destacado'])
                                    <strong>{{ $bullet['destacado'] }}</strong>
                                @endisset
                            </li>
                        @endforeach
                    </ul>

                    @if ($paso['nota'])
                        <div class="mt-[18px] rounded-xl bg-mist px-3.5 py-3 text-sm text-body">
                            {{ $paso['nota']['texto'] }}
                            @isset($paso['nota']['destacado'])
                                <strong>{{ $paso['nota']['destacado'] }}</strong>
                            @endisset
                        </div>
                    @endif

                    @if ($showCosts && $paso['costo'])
                        <div class="mt-[18px] inline-flex items-center gap-2 rounded-full bg-navy-700 px-4 py-2.25 font-display text-sm font-bold text-white">
                            Costo: {{ $paso['costo'] }}
                        </div>
                    @endif

                    @if ($paso['cta'])
                        <a
                            href="{{ $paso['cta']['href'] }}"
                            class="mt-[18px] inline-block rounded-[10px] bg-navy-700 px-5 py-3 font-display text-sm font-bold text-white transition-colors hover:bg-navy-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500"
                        >{{ $paso['cta']['label'] }}</a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</section>
