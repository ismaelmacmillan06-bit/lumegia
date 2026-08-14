@php
    $cifras = [
        ['valor' => '+1,500', 'texto' => 'Personas asesoradas'],
        ['valor' => '98%', 'texto' => 'Trámites exitosos'],
        ['valor' => '+5 años', 'texto' => 'De experiencia'],
        ['valor' => '100%', 'texto' => 'Compromiso contigo'],
    ];
@endphp

<section class="bg-navy-700">
    <div class="mx-auto grid max-w-[1240px] grid-cols-1 items-center gap-10 px-5 py-14 sm:px-8 sm:py-[66px] lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)] lg:gap-12">
        <div>
            <h2 class="text-[28px] font-extrabold text-white sm:text-[32px]">¿Por qué elegir <span class="text-gold-500">LUMEGIA</span>?</h2>

            <div class="mt-8 grid grid-cols-2 gap-5 sm:grid-cols-4">
                @foreach ($cifras as $cifra)
                    <div>
                        <div class="font-display text-3xl font-extrabold text-gold-500">{{ $cifra['valor'] }}</div>
                        <p class="mt-1.5 text-sm text-on-navy">{{ $cifra['texto'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl bg-white p-7">
            <div class="flex gap-1 text-lg text-gold-500" aria-label="Calificación de 5 de 5 estrellas">★★★★★</div>
            <p class="mt-3.5 text-base leading-relaxed text-body-list">&ldquo;Gracias a LUMEGIA pude obtener mi apoyo cuando más lo necesitaba. El proceso fue fácil y me acompañaron en todo momento.&rdquo;</p>
            <div class="mt-5 flex items-center gap-3">
                <img
                    src="{{ asset('img/avatar-placeholder.svg') }}"
                    alt="Cliente satisfecho de LUMEGIA"
                    class="h-12 w-12 flex-none rounded-full object-cover"
                    width="48" height="48"
                    loading="lazy"
                >
                <span class="font-display text-sm font-bold text-navy-700">
                    Cliente satisfecho
                    <span class="block font-sans text-sm font-normal text-body-muted">Apoyo por desempleo Afore</span>
                </span>
            </div>
        </div>
    </div>
</section>
