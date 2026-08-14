@php
    $mejoravitBullets = [
        'Revisión y alta de tu cuenta Infonavit',
        'Revisión de elegibilidad y monto',
        'Gestión completa del trámite',
        'Acompañamiento hasta la autorización',
    ];

    $aforeBullets = [
        'Verificamos que seas candidato',
        'Cálculo del apoyo con tu estado de cuenta',
        'Gestión rápida y segura',
        'Depósito directo a tu cuenta',
    ];
@endphp

<section class="border-y border-line bg-mist">
    <div class="mx-auto max-w-[1240px] px-5 py-16 sm:px-8 sm:py-[72px]">
        <div class="mx-auto max-w-[660px] text-center">
            <span class="inline-block rounded-full bg-pill-blue px-3.5 py-2 font-display text-xs font-bold tracking-[0.14em] text-blue-500">NUESTROS SERVICIOS</span>
            <h2 class="mt-[18px] text-3xl font-extrabold text-navy-700 sm:text-4xl">Soluciones que se adaptan a tus necesidades</h2>
            <p class="mt-3 text-[17px] text-body">Te ayudamos a obtener los beneficios que por derecho te corresponden.</p>
        </div>

        <div class="mt-11 grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Mejoravit --}}
            <div class="rounded-[20px] border border-line-gold bg-pill-gold-soft p-7 sm:p-[34px]">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex h-16 w-16 flex-none items-center justify-center rounded-2xl bg-gold-500 font-display text-[22px] font-extrabold text-white">M</div>
                    <span class="rounded-full bg-gold-500 px-3 py-[7px] font-display text-[11px] font-bold tracking-[0.1em] text-gold-text">SERVICIO ESTRELLA</span>
                </div>

                <h3 class="mt-[22px] text-2xl font-extrabold text-navy-700 sm:text-[26px]">Trámite de <span class="text-gold-700">Mejoravit</span></h3>
                <p class="mt-3 text-base leading-relaxed text-body">Te ayudamos a utilizar tu crédito Mejoravit de Infonavit para mejorar, ampliar o remodelar tu vivienda.</p>

                <ul class="mt-5 grid gap-2.5 text-[15px] text-body-list">
                    @foreach ($mejoravitBullets as $bullet)
                        <li class="flex gap-2.5">
                            <span class="font-bold text-gold-700" aria-hidden="true">✓</span>
                            {{ $bullet }}
                        </li>
                    @endforeach
                </ul>

                <a
                    href="#mejoravit"
                    class="mt-[26px] inline-block rounded-[10px] bg-gold-500 px-5 py-3 font-display text-sm font-bold text-gold-text transition-colors hover:bg-gold-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500"
                >Ver los pasos →</a>
            </div>

            {{-- Afore --}}
            <div class="rounded-[20px] border border-line bg-white p-7 sm:p-[34px]">
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-navy-700 font-display text-[22px] font-extrabold text-gold-500">A</div>

                <h3 class="mt-[22px] text-2xl font-extrabold text-navy-700 sm:text-[26px]">Apoyo al <span class="text-blue-500">desempleo</span> de tu Afore</h3>
                <p class="mt-3 text-base leading-relaxed text-body">Te ayudamos a obtener el apoyo económico por desempleo al que tienes derecho con tu Afore.</p>

                <ul class="mt-5 grid gap-2.5 text-[15px] text-body-list">
                    @foreach ($aforeBullets as $bullet)
                        <li class="flex gap-2.5">
                            <span class="font-bold text-blue-500" aria-hidden="true">✓</span>
                            {{ $bullet }}
                        </li>
                    @endforeach
                </ul>

                <a
                    href="#afore"
                    class="mt-[26px] inline-block rounded-[10px] bg-navy-700 px-5 py-3 font-display text-sm font-bold text-white transition-colors hover:bg-navy-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500"
                >Ver los pasos →</a>
            </div>
        </div>
    </div>
</section>
