@php
    $pasos = [
        ['borde' => 'border-navy-700', 'label' => 'text-blue-500', 'numero' => 'PASO 01', 'titulo' => 'Evaluamos tu caso', 'texto' => 'Revisamos tu situación y te orientamos sin compromiso.'],
        ['borde' => 'border-blue-500', 'label' => 'text-blue-500', 'numero' => 'PASO 02', 'titulo' => 'Reunimos requisitos', 'texto' => 'Te indicamos exactamente qué documentos necesitas y te ayudamos a reunirlos.'],
        ['borde' => 'border-blue-300', 'label' => 'text-blue-500', 'numero' => 'PASO 03', 'titulo' => 'Gestionamos tu trámite', 'texto' => 'Nos encargamos del proceso ante la institución correspondiente.'],
        ['borde' => 'border-gold-500', 'label' => 'text-gold-700', 'numero' => 'PASO 04', 'titulo' => 'Obtienes tu beneficio', 'texto' => 'Recibes tu apoyo o crédito de forma segura y en el menor tiempo posible.'],
    ];
@endphp

<section class="mx-auto max-w-[1240px] px-5 py-16 sm:px-8 sm:py-20">
    <div class="mx-auto max-w-[640px] text-center">
        <span class="inline-block rounded-full bg-pill-blue px-3.5 py-2 font-display text-xs font-bold tracking-[0.14em] text-blue-500">¿CÓMO LO HACEMOS?</span>
        <h2 class="mt-[18px] text-[28px] font-extrabold text-navy-700 sm:text-[34px]">Un proceso simple, claro y acompañado</h2>
    </div>

    <div class="mt-11 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($pasos as $paso)
            <div class="border-t-[3px] {{ $paso['borde'] }} pt-5">
                <span class="font-display text-[13px] font-extrabold tracking-[0.1em] {{ $paso['label'] }}">{{ $paso['numero'] }}</span>
                <h4 class="mt-2 text-lg font-bold text-navy-700">{{ $paso['titulo'] }}</h4>
                <p class="mt-2 text-[15px] leading-[1.55] text-body">{{ $paso['texto'] }}</p>
            </div>
        @endforeach
    </div>
</section>
