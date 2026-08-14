@props(['errors', 'old', 'enviado' => false])

@php
    $tramites = config('tramites.opciones');

    $inputClass = 'w-full min-w-0 rounded-[10px] border-[1.5px] border-line-soft px-3.5 py-3.25 font-sans text-base text-navy-900 outline-none transition-colors focus-visible:border-blue-500';
    $labelClass = 'grid gap-1.5 font-display text-[13px] font-bold text-navy-700';
    $errorClass = 'text-sm font-normal font-sans text-red-600';
@endphp

<section id="contacto" class="mx-auto grid max-w-[1240px] grid-cols-1 gap-10 px-5 py-16 sm:px-8 sm:py-20 lg:grid-cols-2 lg:gap-14">
    <div>
        <span class="inline-block rounded-full bg-pill-blue px-3.5 py-2 font-display text-xs font-bold tracking-[0.14em] text-blue-500">CONTÁCTANOS</span>
        <h2 class="mt-[18px] text-[28px] font-extrabold text-navy-700 sm:text-[34px]">¿Listo para obtener tu beneficio?</h2>
        <p class="mt-3.5 text-[17px] leading-relaxed text-body">Escríbenos y un asesor revisa tu caso sin costo. Cuéntanos qué trámite te interesa y cómo prefieres que te contactemos.</p>

        <div class="mt-7 grid gap-3.5">
            <a href="tel:5544332211" class="flex items-center gap-3.5 rounded-2xl bg-mist p-4.5 transition-colors hover:bg-pill-blue focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500">
                <span class="flex h-10 w-10 flex-none items-center justify-center rounded-[10px] bg-navy-700 font-display text-sm font-extrabold text-gold-500">Tel</span>
                <span class="text-base text-body">
                    <strong class="block font-display text-navy-700">55-44-33-22-11</strong>
                    Llámanos o escríbenos por WhatsApp
                </span>
            </a>
            <a href="mailto:lumegia@gmail.com" class="flex items-center gap-3.5 rounded-2xl bg-mist p-4.5 transition-colors hover:bg-pill-blue focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500">
                <span class="flex h-10 w-10 flex-none items-center justify-center rounded-[10px] bg-gold-500 font-display text-sm font-extrabold text-gold-text">@</span>
                <span class="text-base text-body">
                    <strong class="block font-display text-navy-700">lumegia@gmail.com</strong>
                    Te respondemos en horario de atención
                </span>
            </a>
            <div class="flex items-center gap-3.5 rounded-2xl bg-mist p-4.5">
                <span class="flex h-10 w-10 flex-none items-center justify-center rounded-[10px] bg-blue-500 font-display text-[13px] font-extrabold text-white">Hrs</span>
                <span class="text-base text-body">
                    <strong class="block font-display text-navy-700">Lunes a viernes de 9:00 a 6:00</strong>
                    Sábados de 9:00 a 2:00
                </span>
            </div>
        </div>
    </div>

    <form
        method="POST"
        action="{{ route('leads.store') }}"
        class="grid content-start gap-4 rounded-[20px] border border-line bg-white p-6 shadow-[0_18px_44px_rgba(11,42,107,0.07)] sm:p-8"
    >
        @csrf

        {{-- Honeypot anti-spam: campo oculto que un humano nunca llena --}}
        <div class="hidden" aria-hidden="true">
            <label for="sitio_web">No llenar este campo</label>
            <input type="text" id="sitio_web" name="sitio_web" tabindex="-1" autocomplete="off">
        </div>

        <label class="{{ $labelClass }}">
            Nombre completo
            <input
                type="text" name="nombre" placeholder="Tu nombre" value="{{ $old['nombre'] ?? '' }}"
                class="{{ $inputClass }} {{ $errors->has('nombre') ? 'border-red-400' : '' }}"
            >
            @error('nombre') <span class="{{ $errorClass }}">{{ $message }}</span> @enderror
        </label>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <label class="{{ $labelClass }}">
                Teléfono
                <input
                    type="tel" name="telefono" placeholder="10 dígitos" value="{{ $old['telefono'] ?? '' }}"
                    class="{{ $inputClass }} {{ $errors->has('telefono') ? 'border-red-400' : '' }}"
                >
                @error('telefono') <span class="{{ $errorClass }}">{{ $message }}</span> @enderror
            </label>
            <label class="{{ $labelClass }}">
                Correo
                <input
                    type="email" name="correo" placeholder="tucorreo@correo.com" value="{{ $old['correo'] ?? '' }}"
                    class="{{ $inputClass }} {{ $errors->has('correo') ? 'border-red-400' : '' }}"
                >
                @error('correo') <span class="{{ $errorClass }}">{{ $message }}</span> @enderror
            </label>
        </div>

        <label class="{{ $labelClass }}">
            Trámite de interés
            <select name="tramite" class="{{ $inputClass }} bg-white {{ $errors->has('tramite') ? 'border-red-400' : '' }}">
                @foreach ($tramites as $opcion)
                    <option value="{{ $opcion }}" @selected(($old['tramite'] ?? $tramites[0]) === $opcion)>{{ $opcion }}</option>
                @endforeach
            </select>
            @error('tramite') <span class="{{ $errorClass }}">{{ $message }}</span> @enderror
        </label>

        <label class="{{ $labelClass }}">
            Cuéntanos tu caso
            <textarea
                name="mensaje" rows="4" placeholder="Ej. Quiero saber si soy candidato al apoyo por desempleo."
                class="{{ $inputClass }} resize-y {{ $errors->has('mensaje') ? 'border-red-400' : '' }}"
            >{{ $old['mensaje'] ?? '' }}</textarea>
            @error('mensaje') <span class="{{ $errorClass }}">{{ $message }}</span> @enderror
        </label>

        <button
            type="submit"
            class="rounded-[10px] bg-navy-700 py-4 font-display text-[15px] font-bold text-white transition-colors hover:bg-navy-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500"
        >Solicitar mi asesoría</button>

        <p class="text-center text-[13px] text-body-muted">Al enviar aceptas que un asesor de LUMEGIA te contacte.</p>

        @if ($enviado)
            <div class="rounded-xl border border-success-border bg-success-bg p-3.5 text-center text-[15px] text-success-text" role="status">
                Gracias, recibimos tu solicitud. Te contactamos en horario de atención.
            </div>
        @endif
    </form>
</section>
