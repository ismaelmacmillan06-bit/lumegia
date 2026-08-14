# LUMEGIA Soluciones Financieras — Sitio web

Sitio público de una página para LUMEGIA Soluciones Financieras, agencia que gestiona el crédito
**Mejoravit** de Infonavit y el **apoyo por desempleo de la Afore**.

**Stack:** Laravel 13 · Blade · Vite · Tailwind CSS 4 · Alpine.js (solo para los sliders de pasos y el
menú móvil). Una sola página con navegación por anclas (`/`) más dos rutas legales.

## Puesta en marcha

```bash
composer install
npm install
cp .env.example .env   # si no existe ya un .env
php artisan key:generate
php artisan migrate
npm run build           # o `npm run dev` en desarrollo
php artisan serve
```

La base de datos por defecto es SQLite (`database/database.sqlite`), ya migrada. El envío del
formulario de contacto encola un correo (`QUEUE_CONNECTION=database`); para procesarlo en desarrollo
corre `php artisan queue:work` o cambia a `QUEUE_CONNECTION=sync` en `.env`.

## Estructura relevante

- `resources/views/layouts/app.blade.php` — layout base (SEO, Open Graph, Google Fonts).
- `resources/views/home.blade.php` — compone la página con los componentes de sección.
- `resources/views/components/*.blade.php` — un componente por sección del diseño (`navbar`, `hero`,
  `servicios`, `pasos-mejoravit`, `pasos-afore`, `proceso`, `cifras`, `nosotros`, `faq`, `contacto`,
  `footer`).
- `config/tramites.php` — fuente de datos de los pasos de Mejoravit y Afore (título, bullets, notas,
  costos, CTA) y de las opciones del select de contacto. Las vistas iteran sobre estos arreglos; no hay
  markup de pasos duplicado a mano.
- `resources/css/app.css` — tokens de diseño como variables `@theme` (colores, tipografías) y utilidades
  (scrollbar oculta, `[x-cloak]`, `prefers-reduced-motion`).
- `resources/js/app.js` — Alpine.js: componente `sliderTrack` reutilizado por ambos sliders (scroll,
  estado deshabilitado en los extremos) y el menú móvil.
- `app/Models/Lead.php`, `app/Http/Requests/StoreLeadRequest.php`, `app/Http/Controllers/LeadController.php`,
  `app/Mail/LeadRecibido.php` — flujo completo del formulario de contacto.

## Decisiones que se desvían del diseño (y por qué)

- **Menú móvil con hamburguesa.** El prototipo (`diseno/LUMEGIA Sitio Web.dc.html`) solo se documentó a
  ~916px; a 375px los cinco enlaces de la navbar más el botón de WhatsApp no caben en una fila. Se agregó
  un botón de menú (`<lg`) con panel desplegable vía Alpine, siguiendo los mismos textos y colores del
  nav de escritorio. No estaba en el diseño porque el diseño no cubre ese breakpoint.
- **Tamaños de fuente responsivos.** El h1 de 56px y los h2 de 34–38px del diseño son valores de
  escritorio. En `sm`/`base` se usan escalas menores (`text-4xl`, `text-3xl`, etc.) que crecen hasta el
  valor exacto del diseño en `lg`, para evitar que los títulos se rompan mal en pantallas angostas.
- **Tarjeta flotante del hero ("Confianza/Resultados").** El diseño la desplaza `right:-16px` de forma
  fija. En móvil ese valor se reduce (`-right-2`) para no comerse el padding lateral de 20px del
  contenedor en 375px; en `sm:` y superior se usa el valor exacto del diseño (`-16px`).
  Verificado con Playwright que no genera scroll horizontal en 375/768/1024/1440px.
- **Honeypot con `display:none` en vez de posición absoluta fuera de pantalla.** La técnica del prototipo
  no se especifica; se optó por `class="hidden"` porque es la forma más simple de ocultar el campo a
  humanos y bots simples sin arriesgar overflow horizontal por un posicionamiento absoluto mal contenido.
- **Locale de la aplicación en español (`APP_LOCALE=es`)** en vez del `en` por defecto de Laravel, para
  que fechas (`translatedFormat`) y validaciones nativas salgan en español. Los mensajes de validación
  del formulario de contacto además se sobrescriben explícitamente en `StoreLeadRequest` para controlar
  el texto exacto.
- **Sin botón flotante de WhatsApp adicional.** El diseño solo define el botón de WhatsApp en la navbar y
  en el footer; no se agregó una burbuja fija adicional para no introducir un elemento que no está en el
  diseño aprobado como "alta fidelidad".

## Pendientes conocidos (no se pueden completar sin información del cliente)

- **Fotografías reales.** Hero (460px alto), Quiénes somos (420px alto) y avatar del testimonio (48px)
  usan placeholders SVG grises sólidos en `public/img/`. Reemplazar los archivos:
  - `public/img/hero-placeholder.svg`
  - `public/img/nosotros-placeholder.svg`
  - `public/img/avatar-placeholder.svg`

  o actualizar las rutas `src` en `resources/views/components/hero.blade.php`,
  `nosotros.blade.php` y `cifras.blade.php`.
- **Logo con fondo transparente.** `lumegialogo.png` tiene fondo blanco; se usa `mix-blend-mode:multiply`
  en la navbar para disimularlo sobre fondo blanco/blur, igual que en el prototipo. No funcionará bien si
  en el futuro se coloca sobre un fondo oscuro o de color. Pendiente que el cliente entregue una versión
  PNG/SVG con transparencia.
- **Credenciales SMTP reales.** `.env` usa `MAIL_MAILER=log` (los correos se escriben en
  `storage/logs/laravel.log` en vez de enviarse). Configurar un proveedor real (SES, Postmark, Gmail
  SMTP, etc.) antes de producción para que las solicitudes lleguen efectivamente a `lumegia@gmail.com`.
- **URLs de Facebook e Instagram.** Los íconos del footer apuntan a `#` con un comentario `TODO` en
  `resources/views/components/footer.blade.php`. Reemplazar por las URLs reales cuando el cliente las
  entregue.
- **Textos definitivos de aviso de privacidad y términos.** `resources/views/legal/privacidad.blade.php`
  y `terminos.blade.php` incluyen texto provisional razonable (marcado visualmente con una nota ámbar)
  pendiente de revisión por el cliente o su asesor legal.
- **Confirmación de cifras de "¿Por qué elegir LUMEGIA?"** (+1,500 personas, 98%, +5 años, 100%): se
  tomaron literalmente del prototipo; confirmar con el cliente antes de publicar.
- **Bandera de costos.** `config('tramites.show_costs')` (env `TRAMITES_SHOW_COSTS`) controla si se
  muestran las pastillas de costo ($50/$90/$100 pesos). Está en `true` por defecto, igual que en el
  prototipo.

## Pruebas realizadas

Se verificó manualmente con un navegador headless (Playwright, dependencia temporal no incluida en el
proyecto final): las 4 páginas cargan sin errores de consola, ningún breakpoint (375/768/1024/1440px)
genera scroll horizontal, ambos sliders responden a los botones ←/→, el acordeón de FAQ abre y cierra,
y el formulario de contacto valida, guarda el `Lead` en base de datos y redirige a `/#contacto` con el
mensaje de éxito.
