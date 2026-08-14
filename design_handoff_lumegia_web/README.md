# Handoff: Sitio web LUMEGIA Soluciones Financieras

## Resumen
Sitio público de una página para LUMEGIA Soluciones Financieras, agencia que gestiona el crédito
**Mejoravit** de Infonavit y el **apoyo por desempleo de la Afore**. Objetivo: explicar los dos trámites
paso a paso, generar confianza y capturar contactos (teléfono, WhatsApp, correo y formulario).

Contenido: navbar fija, hero, dos tarjetas de servicio, dos sliders de pasos numerados (uno por trámite),
proceso de 4 pasos, cifras + testimonio, Quiénes somos, FAQ, formulario de contacto y footer con redes,
horarios y datos de contacto.

## Sobre los archivos de diseño
Los archivos de `diseno/` son **referencias de diseño hechas en HTML**: un prototipo que muestra el aspecto
y el comportamiento buscados, no código de producción para copiar. La tarea es **recrear ese diseño en
Laravel 13 + Blade + Tailwind CSS 4**, siguiendo los patrones idiomáticos del framework.

`LUMEGIA Sitio Web.dc.html` se abre directamente en el navegador (necesita `image-slot.js` y
`logo-lumegia.png` como hermanos). Los marcadores punteados de imagen son placeholders del prototipo;
en producción son `<img>` normales.

## Fidelidad
**Alta fidelidad (hifi).** Colores, tipografía, tamaños, espaciados, radios, sombras y textos son finales.
Reprodúcelos con exactitud. Los textos en español deben copiarse literalmente del prototipo.

## Tokens de diseño

### Color
| Uso | Hex |
|---|---|
| Azul marino profundo (footer, texto fuerte) | `#16233D` |
| Azul marino primario (botones, títulos) | `#0B2A6B` |
| Azul marino tarjetas sobre fondo oscuro | `#0F3480` |
| Azul medio (acentos, viñetas, links) | `#1B4FA0` |
| Azul claro decorativo | `#6C93D6` |
| Amarillo marca | `#F5B315` |
| Amarillo hover | `#DFA00A` |
| Amarillo texto/acento oscuro | `#C98B00` · `#9A6A00` |
| Texto sobre amarillo | `#3A2A00` |
| Fondo suave | `#F7F9FC` |
| Fondo pastilla azul claro | `#EEF3FB` |
| Fondo pastilla amarilla | `#FFF6E0` · `#FFFDF6` |
| Bordes | `#E6EBF4` · `#DCE4F0` · `#F3DFA8` (amarillo) |
| Texto cuerpo | `#42506D` · `#2C3A56` (listas) · `#6B7894` (secundario) |
| Texto sobre azul marino | `#FFFFFF`, `#C3D2EC`, `#D8E3F5`, `#8697B8` |
| Éxito formulario | fondo `#EDF7EE`, borde `#BEE0C1`, texto `#1E5B29` |

### Tipografía
- **Montserrat** (600/700/800) — títulos, botones, etiquetas, cifras. `letter-spacing:-0.01em` en headings.
- **Source Sans 3** (400/600/700) — cuerpo, listas, campos de formulario.
- Escala: h1 56px/1.06 · h2 sección 34–38px · h3 tarjeta 20–26px · h4 18px · cuerpo 15–19px ·
  etiquetas 11–13px con `letter-spacing:0.1–0.14em` en mayúsculas.

### Espaciado y forma
- Contenedor: `max-width:1240px`, padding lateral 32px.
- Padding vertical de sección: 72–84px (footer 64px).
- Radios: pastillas `999px` · botones y campos `10px` · tarjetas 14/18/20/22/24px.
- Sombras: `0 18px 40px rgba(11,42,107,0.12)` (tarjeta flotante del hero) y
  `0 18px 44px rgba(11,42,107,0.07)` (formulario).
- Bordes de campo: `1.5px solid #DCE4F0`; en foco `#1B4FA0`.

## Secciones

### 1. Navbar (`#inicio` como ancla de inicio)
Sticky, `background:rgba(255,255,255,0.94)` con `backdrop-filter:blur(10px)`, borde inferior `#E6EBF4`,
padding 14px 32px. Logo a la izquierda (46px de alto). Enlaces a la derecha, 15px/600, color `#3C4A66`,
con subrayado inferior de 2px `#F5B315` en hover y en el activo: **Inicio · Mejoravit · Desempleo Afore ·
Quiénes somos · Contáctanos**. Botón pastilla azul marino "WhatsApp" con punto amarillo.

### 2. Hero
Grid 1.05fr / 0.95fr, gap 56px. Izquierda: pastilla `SOLUCIONES QUE TRANSFORMAN`, h1 56px con la palabra
"financiero" en amarillo, párrafo, dos botones (azul marino sólido + blanco con borde) y tres micro-beneficios
sobre una línea superior. Derecha: imagen 460px de alto, radio 24px, con tarjeta blanca flotante
("Confianza / Resultados") desplazada 16px hacia fuera a la derecha, 34px desde abajo.

### 3. Servicios (fondo `#F7F9FC`)
Encabezado centrado + dos tarjetas. Mejoravit: fondo `#FFFDF6`, borde `#F3DFA8`, icono cuadrado amarillo,
badge "SERVICIO ESTRELLA", 4 bullets con ✓ ámbar, botón amarillo. Afore: tarjeta blanca, icono azul marino
con letra amarilla, 4 bullets con ✓ azul, botón azul marino.

### 4. Slider Mejoravit (`#mejoravit`)
Encabezado a la izquierda + dos botones circulares de 48px a la derecha (← blanco con borde ámbar,
→ amarillo sólido). Track horizontal con scroll-snap; tarjetas de 336px (24px de separación),
altura mínima 330px. Cada tarjeta lleva arriba un círculo de 44px azul marino con número amarillo y una
línea de 3px `#E6EBF4` que se extiende a la derecha (la última no lleva línea, y su círculo es amarillo).

Pasos (título · contenido):
1. **Verificamos tu cuenta Infonavit** — NSS, contraseña del portal, acceso a correo y teléfono. Nota:
   "El asesor ingresa los datos contigo, nunca por tu cuenta."
2. **No recuerdas tu contraseña** — solicitud de "olvidé mi contraseña", código, nueva contraseña,
   confirmación por link. **Costo: $100 pesos** (pastilla azul marino).
3. **Nunca has creado tu cuenta** — requisitos en dos columnas: NSS, CURP, RFC, correo, teléfono, domicilio.
   Nota sobre confirmación por link.
4. **Revisión de elegibilidad y monto** — puntos Infonavit, bimestres continuos, monto estimado.
5. **Solicitud y acompañamiento** (tarjeta ámbar) — firma y seguimiento, avisos de avance, uso de la
   tarjeta Mejoravit + botón "Iniciar mi trámite".

### 5. Slider Apoyo Afore (`#afore`, fondo `#0B2A6B`)
Misma mecánica, invertida en color: pastilla amarilla translúcida, títulos en blanco, tarjetas `#0F3480`
con borde `rgba(255,255,255,0.14)`, altura mínima 352px, círculos amarillos, línea
`rgba(255,255,255,0.18)`. La última tarjeta es blanca.

Pasos:
1. **Verificar que seas candidato** — subtítulo "Reporte de Semanas Cotizadas (SISEC)"; semanas cotizadas
   (aprox. 150 para el apoyo máximo), fecha de baja, último salario cotizado. **Costo: $50 pesos**.
2. **Estado de cuenta Afore** — saldo mínimo para el apoyo máximo **$36,000 pesos**; suma de subcuentas
   Cesantía y Vejez + Ahorro para el Retiro. Nota: saldo total mínimo aprox. $36 mil.
3. **Retiros anteriores (SINDO)** — más de 5 años cumplidos desde el último retiro. **Costo: $90 pesos**.
4. **Cálculo de tu apoyo** — monto estimado, qué se descuenta, documentos. Nota: los requisitos anteriores
   son solo para verificar la viabilidad del trámite inicial.
5. **Gestión y depósito** (tarjeta blanca) — solicitud ante la Afore, seguimiento, depósito directo +
   botón amarillo "Consulta con tu asesor".

### 6. Proceso
Cuatro columnas con borde superior de 3px en degradado de marca (`#0B2A6B`, `#1B4FA0`, `#6C93D6`, `#F5B315`),
etiqueta `PASO 01`–`04`, título y descripción.

### 7. Cifras y testimonio (fondo `#0B2A6B`)
Izquierda: título "¿Por qué elegir LUMEGIA?" y cuatro cifras en amarillo (+1,500 personas asesoradas ·
98% trámites exitosos · +5 años de experiencia · 100% compromiso contigo). Derecha: tarjeta blanca con
5 estrellas amarillas, la cita del cliente y avatar circular de 48px.

### 8. Quiénes somos (`#nosotros`)
Imagen 420px a la izquierda (radio 22px), texto a la derecha: dos párrafos + dos tarjetas
"Transparencia" y "Trato humano" sobre `#F7F9FC`.

### 9. FAQ (fondo `#F7F9FC`, ancho 920px)
Cinco `<details>` en tarjetas blancas, radio 14px, padding 20px 22px, `summary` en Montserrat 700/17px
azul marino sin marcador nativo. Preguntas: candidatura al apoyo por desempleo · usos del Mejoravit ·
contraseña de Infonavit olvidada · costo de la asesoría · tiempos del trámite.

### 10. Contacto (`#contacto`)
Dos columnas. Izquierda: encabezado + tres bloques sobre `#F7F9FC` (teléfono **55-44-33-22-11**,
correo **lumegia@gmail.com**, horarios). Derecha: formulario en tarjeta blanca con sombra: nombre,
fila de teléfono + correo, select de trámite, textarea, botón azul marino "Solicitar mi asesoría",
nota legal y mensaje de éxito verde tras el envío.

### 11. Footer (fondo `#16233D`)
Cuatro columnas: marca (nombre en Montserrat 800 blanco + "Soluciones Financieras" en amarillo con guion,
descripción, tres iconos cuadrados de 40px para Facebook, Instagram y WhatsApp) · Enlaces · Horarios de
atención (lunes a viernes 9:00 a 6:00 · sábados 9:00 a 2:00 · domingos cerrado) · Contacto con botón
amarillo de WhatsApp. Barra inferior con copyright y enlaces legales.

## Interacciones y comportamiento
- **Sliders**: `scrollBy({left: ±360, behavior:'smooth'})` sobre el track; scroll-snap en cada tarjeta;
  swipe táctil nativo; scrollbar oculta. Deshabilitar visualmente los botones en los extremos.
- **Hover**: enlaces de nav ganan subrayado ámbar; botones oscurecen (azul `#16233D`, amarillo `#DFA00A`);
  enlaces del footer pasan a `#F5B315`.
- **Formulario**: validación en servidor con mensajes en español, repintado de valores, mensaje de éxito
  al volver a `/#contacto`. Estados de foco con borde `#1B4FA0`.
- **FAQ**: apertura/cierre nativo, marcador propio.
- **Responsive**: mobile-first; los grids de hero, servicios, contacto y footer colapsan a una columna;
  los sliders ya son horizontales por naturaleza. Sin scroll horizontal en 375/768/1024/1440px.
- **prefers-reduced-motion**: sin scroll suave ni transiciones.

## Estado y datos
- Pasos de cada trámite: arreglo de datos (`config/tramites.php`) con `titulo`, `subtitulo`, `bullets`,
  `costo`, `nota`, `cta`.
- Bandera para mostrar u ocultar los costos ($50, $90, $100) — el prototipo la expone como prop `showCosts`;
  en Laravel puede ser una variable de configuración.
- Formulario: modelo `Lead` (nombre, teléfono, correo, trámite, mensaje, timestamps) + Mailable en cola.

## Assets
- `diseno/logo-lumegia.png` — logo entregado por el cliente. **Fondo blanco, no transparente**: úsalo solo
  sobre superficies claras. En el footer el diseño usa el nombre en tipografía. Pendiente: versión PNG/SVG
  con transparencia.
- Fotografías: pendientes del cliente (hero, equipo/oficina, avatar de testimonio).
- Iconografía: el prototipo usa marcadores tipográficos simples; en producción usa un set de iconos SVG
  (Heroicons o similar) y los logotipos oficiales de las redes sociales.
- `diseno/infografia-afore.png` y `diseno/infografia-infonavit.png` — origen del contenido de los pasos.
- `diseno/boceto-referencia.png` — boceto inicial aportado por el cliente.

## Archivos de este paquete
- `PROMPT.md` — prompt listo para pegar en Claude Code.
- `capturas/01–10-seccion.png` — recorrido del diseño de arriba a abajo (referencia visual rápida;
  tomadas a ~916px de ancho, el diseño está pensado para un contenedor de 1240px).
- `diseno/LUMEGIA Sitio Web.dc.html` — diseño de referencia (abrir en el navegador).
- `diseno/image-slot.js`, `diseno/logo-lumegia.png` — dependencias del prototipo.
- `diseno/*.png` — referencias del cliente.

## Pendientes conocidos
Fotografías reales · logo con fondo transparente · URLs de Facebook e Instagram · credenciales SMTP ·
textos definitivos de aviso de privacidad y términos · confirmación de las cifras de la sección
"¿Por qué elegir LUMEGIA?".
