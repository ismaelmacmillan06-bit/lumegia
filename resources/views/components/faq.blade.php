@php
    $preguntas = [
        [
            'pregunta' => '¿Cómo sé si soy candidato al apoyo por desempleo?',
            'respuesta' => 'Revisamos tu reporte de semanas cotizadas y tu estado de cuenta Afore. Necesitas tener tu baja registrada, semanas cotizadas suficientes (aproximadamente 150 para el apoyo máximo) y saldo en tus subcuentas.',
        ],
        [
            'pregunta' => '¿Para qué puedo usar el crédito Mejoravit?',
            'respuesta' => 'Para mejorar, ampliar o remodelar tu vivienda: pisos, techos, baño, cocina, impermeabilización y materiales, entre otros trabajos.',
        ],
        [
            'pregunta' => '¿Qué pasa si no recuerdo mi contraseña de Infonavit?',
            'respuesta' => 'Gestionamos el restablecimiento contigo. Solo necesitas acceso a tu correo y a tu teléfono para recibir el código de confirmación.',
        ],
        [
            'pregunta' => '¿Cuánto cuesta la asesoría?',
            'respuesta' => 'La primera orientación no tiene costo. Los pagos corresponden a los trámites y reportes que se solicitan durante el proceso; te los informamos antes de realizarlos.',
        ],
        [
            'pregunta' => '¿Cuánto tiempo tarda mi trámite?',
            'respuesta' => 'Depende de la institución y de tu caso. Al revisar tus documentos te damos un tiempo estimado y te informamos cada avance.',
        ],
    ];
@endphp

<section class="border-t border-line bg-mist">
    <div class="mx-auto max-w-[920px] px-5 py-16 sm:px-8 sm:py-[76px]">
        <h2 class="text-center text-3xl font-extrabold text-navy-700 sm:text-[32px]">Preguntas frecuentes</h2>

        <div class="mt-9 grid gap-3">
            @foreach ($preguntas as $item)
                <details class="group rounded-2xl border border-line bg-white p-5 sm:px-[22px] sm:py-5">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-base font-bold text-navy-700 sm:text-[17px]">
                        {{ $item['pregunta'] }}
                        <svg
                            class="h-5 w-5 flex-none text-blue-500 transition-transform duration-200 group-open:rotate-180"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </summary>
                    <p class="mt-3 text-base leading-relaxed text-body">{{ $item['respuesta'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
