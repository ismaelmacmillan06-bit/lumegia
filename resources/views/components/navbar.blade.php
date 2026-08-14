@php
    $links = [
        ['href' => '#inicio', 'label' => 'Inicio', 'active' => true],
        ['href' => '#mejoravit', 'label' => 'Mejoravit'],
        ['href' => '#afore', 'label' => 'Desempleo Afore'],
        ['href' => '#nosotros', 'label' => 'Quiénes somos'],
        ['href' => '#contacto', 'label' => 'Contáctanos'],
    ];
@endphp

<header
    x-data="{ open: false }"
    class="sticky top-0 z-50 border-b border-line bg-white/95 backdrop-blur-[10px]"
>
    <nav class="mx-auto flex max-w-[1240px] items-center gap-8 px-5 py-3.5 sm:px-8" aria-label="Navegación principal">
        <a href="#inicio" class="flex flex-none items-center">
            <img
                src="{{ asset('lumegialogo.png') }}"
                alt="LUMEGIA Soluciones Financieras"
                class="block h-10 w-auto mix-blend-multiply sm:h-[46px]"
                width="180" height="46"
            >
        </a>

        <div class="ml-auto hidden items-center gap-7 font-sans text-[15px] font-semibold lg:flex">
            @foreach ($links as $link)
                <a
                    href="{{ $link['href'] }}"
                    class="border-b-2 py-1.5 transition-colors {{ $link['active'] ?? false ? 'border-gold-500 text-navy-700' : 'border-transparent text-[#3C4A66] hover:border-gold-500 hover:text-navy-700' }} focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500"
                >{{ $link['label'] }}</a>
            @endforeach

            <a
                href="https://wa.me/525544332211"
                target="_blank"
                rel="noopener"
                class="flex items-center gap-2 rounded-full bg-navy-700 px-5 py-2.5 font-display text-sm font-bold text-white transition-colors hover:bg-navy-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500"
            >
                <span class="block h-2 w-2 rounded-full bg-gold-500" aria-hidden="true"></span>
                WhatsApp
            </a>
        </div>

        <button
            type="button"
            @click="open = !open"
            :aria-expanded="open"
            aria-label="Abrir menú de navegación"
            aria-controls="menu-movil"
            class="ml-auto flex h-10 w-10 flex-none items-center justify-center rounded-lg text-navy-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500 lg:hidden"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path x-cloak x-show="!open" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                <path x-cloak x-show="open" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </nav>

    <div
        id="menu-movil"
        x-cloak
        x-show="open"
        x-transition
        class="border-t border-line bg-white lg:hidden"
    >
        <div class="flex flex-col gap-1 px-5 py-4 font-sans text-[15px] font-semibold">
            @foreach ($links as $link)
                <a
                    href="{{ $link['href'] }}"
                    @click="open = false"
                    class="rounded-lg px-3 py-2.5 {{ $link['active'] ?? false ? 'text-navy-700' : 'text-[#3C4A66]' }} hover:bg-mist hover:text-navy-700"
                >{{ $link['label'] }}</a>
            @endforeach
            <a
                href="https://wa.me/525544332211"
                target="_blank"
                rel="noopener"
                class="mt-2 flex items-center justify-center gap-2 rounded-full bg-navy-700 px-5 py-3 font-display text-sm font-bold text-white"
            >
                <span class="block h-2 w-2 rounded-full bg-gold-500" aria-hidden="true"></span>
                WhatsApp
            </a>
        </div>
    </div>
</header>
