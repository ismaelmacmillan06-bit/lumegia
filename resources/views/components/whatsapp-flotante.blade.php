@php
    $numero = '525585537036';
@endphp

<div
    x-data="{ open: false }"
    x-init="setTimeout(() => open = true, 1000)"
    class="fixed bottom-5 right-5 z-40 flex items-center gap-3 sm:bottom-6 sm:right-6"
>
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-cloak
        class="relative rounded-2xl bg-white py-2.5 pl-4 pr-8 text-sm font-semibold text-navy-700 shadow-[0_8px_24px_rgba(11,42,107,0.18)]"
    >
        ¿Necesitas ayuda?
        <button
            type="button"
            @click="open = false"
            aria-label="Cerrar mensaje"
            class="absolute right-1.5 top-1.5 flex h-5 w-5 items-center justify-center rounded-full text-body-muted hover:bg-mist hover:text-navy-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-blue-500"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <a
        href="https://wa.me/{{ $numero }}"
        target="_blank"
        rel="noopener"
        aria-label="Chatea con nosotros por WhatsApp"
        class="relative flex h-14 w-14 flex-none items-center justify-center rounded-full bg-[#25D366] text-white shadow-[0_8px_24px_rgba(0,0,0,0.25)] transition-transform hover:scale-105 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500"
    >
        <span class="absolute inset-0 animate-ping rounded-full bg-[#25D366] opacity-75" aria-hidden="true"></span>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="relative h-8 w-8 fill-white" aria-hidden="true">
            <path d="M16.004 3C9.377 3 4 8.373 4 15c0 2.36.688 4.56 1.874 6.41L4 29l7.77-1.84A11.93 11.93 0 0 0 16.004 27C22.63 27 28 21.627 28 15S22.63 3 16.004 3Zm0 21.7a9.63 9.63 0 0 1-4.906-1.34l-.352-.21-4.61 1.09 1.106-4.49-.23-.365A9.63 9.63 0 0 1 5.3 15c0-5.905 4.8-10.7 10.704-10.7 5.905 0 10.7 4.795 10.7 10.7 0 5.905-4.795 10.7-10.7 10.7Zm5.86-8.014c-.32-.16-1.9-.938-2.194-1.045-.294-.107-.508-.16-.722.16-.213.32-.828 1.045-1.015 1.26-.187.213-.374.24-.694.08-.32-.16-1.352-.499-2.575-1.59-.952-.849-1.595-1.897-1.782-2.217-.187-.32-.02-.493.14-.652.144-.144.32-.374.48-.56.16-.187.213-.32.32-.534.107-.213.053-.4-.027-.56-.08-.16-.722-1.742-.99-2.386-.26-.626-.526-.541-.722-.55-.187-.008-.4-.01-.614-.01-.213 0-.56.08-.854.4-.294.32-1.12 1.095-1.12 2.67 0 1.574 1.147 3.096 1.307 3.31.16.213 2.257 3.446 5.468 4.833.764.33 1.36.527 1.825.674.767.244 1.464.21 2.016.127.615-.092 1.9-.777 2.168-1.526.267-.75.267-1.393.187-1.527-.08-.133-.294-.213-.614-.373Z"/>
        </svg>
    </a>
</div>
