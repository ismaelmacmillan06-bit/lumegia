@extends('layouts.app')

@section('title', 'Términos y condiciones · LUMEGIA Soluciones Financieras')
@section('description', 'Términos y condiciones de uso de los servicios de LUMEGIA Soluciones Financieras.')

@section('content')
    <x-navbar />

    <main>
        <section class="mx-auto max-w-[820px] px-5 py-16 sm:px-8 sm:py-20">
            <span class="inline-block rounded-full bg-pill-blue px-3.5 py-2 font-display text-xs font-bold tracking-[0.14em] text-blue-500">LUMEGIA SOLUCIONES FINANCIERAS</span>
            <h1 class="mt-[18px] text-3xl font-extrabold text-navy-700 sm:text-4xl">Términos y condiciones</h1>
            <p class="mt-4 text-[17px] leading-relaxed text-body">Última actualización: {{ now()->translatedFormat('d \d\e F \d\e Y') }}</p>

            <div class="mt-8 grid gap-6 text-base leading-relaxed text-body">
                <p>
                    Al usar el sitio web de LUMEGIA Soluciones Financieras y solicitar asesoría a través de
                    nuestro formulario de contacto, aceptas los siguientes términos.
                </p>

                <div>
                    <h2 class="font-display text-xl font-bold text-navy-700">Naturaleza del servicio</h2>
                    <p class="mt-2">LUMEGIA brinda asesoría y gestión para el trámite del crédito Mejoravit de Infonavit y el apoyo por desempleo de la Afore. No somos Infonavit ni ninguna Afore; somos una agencia independiente que te acompaña ante dichas instituciones.</p>
                </div>

                <div>
                    <h2 class="font-display text-xl font-bold text-navy-700">Costos</h2>
                    <p class="mt-2">La primera orientación no tiene costo. Los pagos corresponden a trámites y reportes específicos que se solicitan durante el proceso; se informan antes de realizarlos.</p>
                </div>

                <div>
                    <h2 class="font-display text-xl font-bold text-navy-700">Sin garantía de resultado</h2>
                    <p class="mt-2">La autorización final de tu crédito o apoyo depende de la institución correspondiente (Infonavit o tu Afore) y del cumplimiento de sus requisitos.</p>
                </div>

                <div class="rounded-2xl border border-line-gold bg-pill-gold-soft p-5 text-sm text-gold-900">
                    Texto provisional. Pendiente de revisión y redacción final por parte del cliente o su asesor legal antes de publicar el sitio en producción.
                </div>
            </div>
        </section>
    </main>

    <x-footer />
@endsection
