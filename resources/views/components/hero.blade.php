@php
    $beneficios = [
        ['titulo' => 'Asesoría personalizada', 'texto' => 'sin costo inicial'],
        ['titulo' => 'Trámites confiables', 'texto' => 'ante la institución oficial'],
        ['titulo' => 'Acompañamiento', 'texto' => 'de principio a fin'],
    ];
@endphp

<section id="inicio" class="mx-auto grid max-w-[1240px] grid-cols-1 items-center gap-10 px-5 pb-16 pt-10 sm:px-8 sm:pb-20 sm:pt-14 lg:grid-cols-[1.05fr_minmax(0,0.95fr)] lg:gap-14 lg:pb-[84px] lg:pt-[72px]">
    <div class="min-w-0">
        <span class="inline-block rounded-full bg-pill-blue px-3.5 py-2 font-display text-xs font-bold tracking-[0.14em] text-blue-500">SOLUCIONES QUE TRANSFORMAN</span>

        <h1 class="mt-5 text-4xl font-extrabold leading-[1.1] text-navy-700 sm:text-5xl lg:text-[56px] lg:leading-[1.06]">
            Te ayudamos a construir tu bienestar <span class="text-gold-500">financiero</span>
        </h1>

        <p class="mt-5 max-w-[520px] text-lg leading-relaxed text-body">
            En LUMEGIA Soluciones Financieras te asesoramos para que accedas a los beneficios que ya son tuyos: tu crédito Mejoravit de Infonavit y tu apoyo por desempleo de la Afore. Trámites seguros, claros y acompañados.
        </p>

        <div class="mt-8 flex flex-wrap gap-3.5">
            <a
                href="#mejoravit"
                class="rounded-[10px] bg-navy-700 px-6 py-4 font-display text-[15px] font-bold text-white transition-colors hover:bg-navy-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500"
            >Conoce nuestros servicios</a>
            <a
                href="#contacto"
                class="rounded-[10px] border-[1.5px] border-[#C9D6EA] bg-white px-6 py-4 font-display text-[15px] font-bold text-navy-700 transition-colors hover:border-navy-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500"
            >Habla con un asesor</a>
        </div>

        <div class="mt-11 grid grid-cols-1 gap-5 border-t border-line pt-6 sm:grid-cols-3">
            @foreach ($beneficios as $beneficio)
                <div class="text-sm leading-relaxed text-body">
                    <strong class="block font-display text-[15px] text-navy-700">{{ $beneficio['titulo'] }}</strong>
                    {{ $beneficio['texto'] }}
                </div>
            @endforeach
        </div>
    </div>

    <div class="relative min-w-0">
        <div class="relative h-[320px] overflow-hidden rounded-3xl bg-pill-blue sm:h-[400px] lg:h-[460px]">
            <img
                src="{{ asset('img/hero-placeholder.svg') }}"
                alt="Familia mexicana asesorada por LUMEGIA Soluciones Financieras"
                class="h-full w-full object-cover"
                width="800" height="460"
                loading="lazy"
            >
        </div>

        <div class="absolute -right-2 bottom-6 grid w-52 gap-3.5 rounded-2xl border border-line bg-white p-5 shadow-[0_18px_40px_rgba(11,42,107,0.12)] sm:-right-4 sm:bottom-[34px] sm:w-56">
            <div class="flex items-start gap-3">
                <span class="mt-1.5 h-2.5 w-2.5 flex-none rounded-full bg-blue-500" aria-hidden="true"></span>
                <span class="text-sm leading-tight text-body">
                    <strong class="block font-display text-navy-700">Confianza</strong>
                    y experiencia
                </span>
            </div>
            <div class="flex items-start gap-3">
                <span class="mt-1.5 h-2.5 w-2.5 flex-none rounded-full bg-gold-500" aria-hidden="true"></span>
                <span class="text-sm leading-tight text-body">
                    <strong class="block font-display text-navy-700">Resultados</strong>
                    que cambian tu vida
                </span>
            </div>
        </div>
    </div>
</section>
