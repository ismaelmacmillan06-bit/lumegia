@php
    $enlaces = [
        ['href' => '#inicio', 'label' => 'Inicio'],
        ['href' => '#mejoravit', 'label' => 'Mejoravit'],
        ['href' => '#afore', 'label' => 'Desempleo Afore'],
        ['href' => '#nosotros', 'label' => 'Quiénes somos'],
        ['href' => '#contacto', 'label' => 'Contáctanos'],
    ];
@endphp

<footer class="bg-navy-900 text-on-navy">
    <div class="mx-auto grid max-w-[1240px] grid-cols-1 gap-11 px-5 py-14 sm:grid-cols-2 sm:px-8 sm:py-16 lg:grid-cols-4">
        <div>
            <div class="font-display text-2xl font-extrabold tracking-[0.02em] text-white">LUMEGIA</div>
            <div class="mt-1.5 flex items-center gap-2.5">
                <span class="h-0.5 w-4.5 bg-gold-500" aria-hidden="true"></span>
                <span class="text-sm tracking-[0.06em] text-gold-500">Soluciones Financieras</span>
            </div>
            <p class="mt-4.5 max-w-[300px] text-[15px] leading-relaxed">Ayudamos a las personas a acceder a soluciones financieras que mejoran su calidad de vida.</p>

            <div class="mt-5.5 flex gap-2.5">
                {{-- TODO: reemplazar por la URL real de Facebook cuando el cliente la entregue --}}
                <a href="#" aria-label="Facebook" class="flex h-10 w-10 items-center justify-center rounded-[10px] bg-white/[0.08] font-display text-sm font-bold text-white transition-colors hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">f</a>
                {{-- TODO: reemplazar por la URL real de Instagram cuando el cliente la entregue --}}
                <a href="#" aria-label="Instagram" class="flex h-10 w-10 items-center justify-center rounded-[10px] bg-white/[0.08] font-display text-[13px] font-bold text-white transition-colors hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">ig</a>
                <a href="https://wa.me/525544332211" target="_blank" rel="noopener" aria-label="WhatsApp" class="flex h-10 w-10 items-center justify-center rounded-[10px] bg-white/[0.08] font-display text-xs font-bold text-white transition-colors hover:bg-[#25A34A] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">wa</a>
            </div>
        </div>

        <div>
            <h4 class="text-sm font-bold tracking-[0.1em] text-white">ENLACES</h4>
            <div class="mt-4 grid gap-2.5 text-[15px]">
                @foreach ($enlaces as $enlace)
                    <a href="{{ $enlace['href'] }}" class="text-on-navy transition-colors hover:text-gold-500">{{ $enlace['label'] }}</a>
                @endforeach
            </div>
        </div>

        <div>
            <h4 class="text-sm font-bold tracking-[0.1em] text-white">HORARIOS DE ATENCIÓN</h4>
            <div class="mt-4 grid gap-3 text-[15px]">
                <div class="flex justify-between gap-3 border-b border-white/10 pb-2.5">
                    <span>Lunes a viernes</span>
                    <strong class="text-white">9:00 a 6:00</strong>
                </div>
                <div class="flex justify-between gap-3 border-b border-white/10 pb-2.5">
                    <span>Sábados</span>
                    <strong class="text-white">9:00 a 2:00</strong>
                </div>
                <div class="flex justify-between gap-3">
                    <span>Domingos</span>
                    <span class="text-on-navy-muted">Cerrado</span>
                </div>
            </div>
        </div>

        <div>
            <h4 class="text-sm font-bold tracking-[0.1em] text-white">CONTACTO</h4>
            <div class="mt-4 grid gap-3 text-[15px]">
                <a href="tel:5544332211" class="text-on-navy transition-colors hover:text-gold-500">Teléfono: 55-44-33-22-11</a>
                <a href="mailto:lumegia@gmail.com" class="text-on-navy transition-colors hover:text-gold-500">lumegia@gmail.com</a>
                <a
                    href="https://wa.me/525544332211" target="_blank" rel="noopener"
                    class="mt-1 inline-flex items-center justify-center gap-2 rounded-[10px] bg-gold-500 px-4.5 py-3 font-display text-sm font-bold text-gold-text transition-colors hover:bg-gold-600"
                >Escríbenos por WhatsApp</a>
            </div>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-[1240px] flex-wrap justify-between gap-4 px-5 py-5 text-sm text-on-navy-muted sm:px-8">
            <span>© {{ date('Y') }} LUMEGIA Soluciones Financieras. Todos los derechos reservados.</span>
            <span class="flex gap-5">
                <a href="{{ route('privacidad') }}" class="transition-colors hover:text-gold-500">Aviso de privacidad</a>
                <a href="{{ route('terminos') }}" class="transition-colors hover:text-gold-500">Términos y condiciones</a>
            </span>
        </div>
    </div>
</footer>
