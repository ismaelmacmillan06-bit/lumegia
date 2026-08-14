# Prompt para Claude Code

Copia todo lo que está debajo de la línea y pégalo en Claude Code, dentro del directorio del proyecto,
con la carpeta `design_handoff_lumegia_web/` colocada en la raíz del repositorio.

---

Vas a construir el sitio web público de **LUMEGIA Soluciones Financieras**, una agencia mexicana que
gestiona trámites de Infonavit (crédito Mejoravit) y el apoyo por desempleo de la Afore.

**Stack:** Laravel 13 + Blade + Vite + Tailwind CSS 4. Sin SPA, sin React. Una sola página pública con
navegación por anclas, más las rutas legales.

**Fuente de verdad del diseño:** la carpeta `design_handoff_lumegia_web/`.

- `diseno/LUMEGIA Sitio Web.dc.html` es el diseño de alta fidelidad ya aprobado. Ábrelo en el navegador
  y respétalo al pixel: colores, tipografía, espaciados, radios, sombras y textos.
- `README.md` de esa carpeta tiene los tokens de diseño, la descripción de cada sección y los textos exactos.
- `diseno/logo-lumegia.png` es el logo (fondo blanco, úsalo solo sobre superficies claras).
- `diseno/infografia-*.png` y `diseno/boceto-referencia.png` son referencias de origen del contenido.

**No copies el HTML tal cual.** Ese archivo es un prototipo: usa sus valores visuales y su copy, pero
implementa la estructura como Blade + Tailwind idiomático.

## Lo que debes construir

1. **Estructura Laravel**
   - `resources/views/layouts/app.blade.php` con `<head>`, meta SEO en español, Open Graph y Google Fonts
     (Montserrat 600/700/800 y Source Sans 3 400/600/700).
   - `resources/views/home.blade.php` que componga los componentes de sección.
   - Un componente Blade por sección en `resources/views/components/`:
     `navbar`, `hero`, `servicios`, `pasos-mejoravit`, `pasos-afore`, `proceso`, `cifras`,
     `nosotros`, `faq`, `contacto`, `footer`.
   - Los pasos de Mejoravit y de Afore deben venir de arreglos de datos (config o clase dedicada, p. ej.
     `config/tramites.php`), no de markup duplicado; la vista itera sobre ellos.
   - Rutas: `/` (home), `/aviso-de-privacidad`, `/terminos-y-condiciones`.

2. **Tailwind**
   - Define los tokens del README como variables de tema en `resources/css/app.css` (`@theme`):
     `navy-900 #16233D`, `navy-700 #0B2A6B`, `navy-600 #0F3480`, `blue-500 #1B4FA0`, `gold-500 #F5B315`,
     `gold-700 #C98B00`, `mist #F7F9FC`, `line #E6EBF4`, `body #42506D`.
   - Fuentes: `font-display` = Montserrat, `font-sans` = Source Sans 3.

3. **Sliders de pasos** (Mejoravit y Afore)
   - Track horizontal con `overflow-x-auto`, `scroll-snap-type: x mandatory`, tarjetas de 336px con
     `scroll-snap-align: start`, scrollbar oculta, y un nodo numerado unido por una línea de 3px.
   - Botones ← / → que hacen `scrollBy({left: ±360, behavior:'smooth'})`.
   - Alpine.js está permitido para esto y para el acordeón; si prefieres, un módulo JS pequeño en
     `resources/js/`. Debe funcionar con teclado (los botones son `<button type="button">` con `aria-label`)
     y con swipe táctil.
   - Los botones se deshabilitan visualmente en los extremos del track.

4. **Formulario de contacto** (POST real, no maqueta)
   - Campos: nombre, teléfono, correo, trámite de interés (select con las tres opciones del diseño), mensaje.
   - `FormRequest` con validación en español: nombre requerido; teléfono requerido, 10 dígitos; correo
     requerido y válido; trámite dentro de las opciones permitidas; mensaje máx. 1000; honeypot + throttle
     (`throttle:5,1`) contra spam.
   - Guarda en la tabla `leads` (migración + modelo) y envía un correo (Mailable + queue) a
     `lumegia@gmail.com`.
   - Al enviar correctamente redirige a `/#contacto` con el mensaje de éxito que ya está en el diseño;
     con errores repinta los valores y muestra los mensajes bajo cada campo.

5. **Imágenes**
   - El diseño tiene tres marcadores de foto: hero (460px de alto), testimonio (avatar 48px circular) y
     Quiénes somos (420px de alto). Impleméntalos como `<img>` con `object-cover`, `loading="lazy"`,
     `width`/`height` y `alt` descriptivo, apuntando a `public/img/` con un placeholder gris sólido
     mientras el cliente entrega las fotos reales.

6. **FAQ**: `<details>/<summary>` accesible, con el marcador nativo oculto y un icono propio que rote al abrir.

7. **Detalles de calidad**
   - Responsive: mobile-first. El grid del hero, servicios, contacto y footer colapsa a una columna;
     verifica que `document.documentElement.scrollWidth === clientWidth` en 375px, 768px, 1024px y 1440px
     (no debe haber scroll horizontal en ningún punto). Cuida los grids de dos columnas dentro del
     formulario: usa `minmax(0,1fr)` y `w-full` en los inputs.
   - Accesibilidad: contraste AA, `focus-visible` visible en enlaces, botones y campos, orden de encabezados
     correcto (un solo `<h1>`), `aria-label` en los iconos de redes sociales.
   - `prefers-reduced-motion`: desactiva el scroll suave y las transiciones.
   - Enlaces reales: `tel:5544332211`, `mailto:lumegia@gmail.com`, `https://wa.me/525544332211`, y el botón
     flotante/nav de WhatsApp apuntando al mismo número. Facebook e Instagram quedan como `#` con un TODO.
   - Horarios en el footer: lunes a viernes de 9:00 a 6:00, sábados de 9:00 a 2:00, domingos cerrado.

## Entregable

Al terminar, deja el proyecto corriendo con `npm run build` sin errores y escribe en el README del repo
qué quedó pendiente (fotos reales, credenciales SMTP, URLs de redes sociales, logo con fondo transparente).
Explica cada decisión que se desvíe del diseño y por qué.
