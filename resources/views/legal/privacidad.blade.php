@extends('layouts.app')

@section('title', 'Aviso de privacidad · LUMEGIA Soluciones Financieras')
@section('description', 'Aviso de privacidad de LUMEGIA Soluciones Financieras sobre el uso de tus datos personales.')

@section('content')
    <x-navbar />

    <main>
        <section class="mx-auto max-w-[820px] px-5 py-16 sm:px-8 sm:py-20">
            <span class="inline-block rounded-full bg-pill-blue px-3.5 py-2 font-display text-xs font-bold tracking-[0.14em] text-blue-500">LUMEGIA SOLUCIONES FINANCIERAS</span>
            <h1 class="mt-[18px] text-3xl font-extrabold text-navy-700 sm:text-4xl">Aviso de privacidad</h1>
            <p class="mt-4 text-[17px] leading-relaxed text-body">Última actualización: {{ now()->translatedFormat('d \d\e F \d\e Y') }}</p>

            <div class="mt-8 grid gap-6 text-base leading-relaxed text-body">
                <p>
                    En LUMEGIA Soluciones Financieras ("LUMEGIA", "nosotros") protegemos los datos personales
                    que nos proporcionas al solicitar asesoría para tu trámite de crédito Mejoravit de Infonavit
                    o tu apoyo por desempleo de la Afore, de conformidad con la Ley Federal de Protección de
                    Datos Personales en Posesión de los Particulares.
                </p>

                <div>
                    <h2 class="font-display text-xl font-bold text-navy-700">Datos que recabamos</h2>
                    <p class="mt-2">Nombre completo, teléfono, correo electrónico, el trámite de tu interés y el mensaje que nos compartas a través de nuestro formulario de contacto.</p>
                </div>

                <div>
                    <h2 class="font-display text-xl font-bold text-navy-700">Uso de tus datos</h2>
                    <p class="mt-2">Utilizamos tus datos únicamente para contactarte, brindarte asesoría sobre tu trámite y darle seguimiento ante la institución correspondiente (Infonavit o tu Afore).</p>
                </div>

                <div>
                    <h2 class="font-display text-xl font-bold text-navy-700">Contacto</h2>
                    <p class="mt-2">
                        Para ejercer tus derechos de acceso, rectificación, cancelación u oposición (derechos ARCO)
                        escríbenos a <a href="mailto:lumegia@gmail.com" class="text-blue-500 hover:underline">lumegia@gmail.com</a>.
                    </p>
                </div>

                <div class="rounded-2xl border border-line-gold bg-pill-gold-soft p-5 text-sm text-gold-900">
                    Texto provisional. Pendiente de revisión y redacción final por parte del cliente o su asesor legal antes de publicar el sitio en producción.
                </div>
            </div>
        </section>
    </main>

    <x-footer />
@endsection
