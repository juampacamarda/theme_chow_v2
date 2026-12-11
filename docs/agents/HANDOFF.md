# Handoff — Chow Frontend ↔ Chow Backend

> Registro compartido de pedidos entre `chow-frontend` (frontend) y `chow-backend`
> (no front). Es la fuente de verdad del trabajo cruzado y el respaldo cuando la
> delegación síncrona no está disponible.

## Reglas

- Un pedido por ID. No reutilizar IDs.
- Formato: `FRONT-XXX` para pedidos al frontend, `BACK-XXX` para pedidos al backend.
- Agregar al final. No borrar historia.
- Actualizar el estado en la misma línea o debajo del pedido.
- Un pedido debe ser autosuficiente: quien lo toma no tiene el contexto del otro.
- Si un pedido bloquea, indicarlo en `¿Bloquea?`.
- Si se rechaza, escribir el motivo.
- Al cerrar, mover el estado a `hecho` y dejar el resumen de la solución.

## Estados

| Estado | Significado |
|---|---|
| `pendiente` | Registrado, sin tomar |
| `en curso` | Alguien lo está trabajando |
| `bloqueado` | Espera una decisión o dependencia |
| `hecho` | Resuelto y verificado |
| `rechazado` | No corresponde o duplica otro pedido |

## Prioridad

`alta` (bloquea venta o release), `media` (mejora necesaria), `baja` (nice to have).

## Plantilla de pedido

```text
### <ID> — <título corto>
- Estado: pendiente
- Origen: chow-frontend | chow-backend
- Destino: chow-frontend | chow-backend
- Área: FRONT | BACK
- Prioridad: alta | media | baja
- ¿Bloquea?: sí | no
- Objetivo: <qué se necesita y para qué>
- Contexto: <plantilla, archivo, comportamiento>
- Archivos: <rutas>
- Restricciones: <qué no tocar>
- Criterios de aceptación: <cómo se valida>
- Resolución: <se completa al cerrar>
```

## Delegación síncrona

La vía preferida es la herramienta `task`:

- `chow-frontend` → `task` con `subagent_type: "chow-backend"`.
- `chow-backend` → `task` con `subagent_type: "chow-frontend"`.

La vía asíncrona es este archivo: se registra el pedido y el otro agente lo toma
en su próxima sesión.

## Log

<!-- Agregar pedidos debajo de esta línea. Mantener orden cronológico. -->

### FRONT-001 — Corrección visual home Librería
- Estado: pendiente
- Origen: chow-lead
- Destino: chow-frontend / OpenDesign externo
- Área: FRONT
- Prioridad: alta
- ¿Bloquea?: sí
- Objetivo: Implementar los ajustes del brief `prototypes/reviews/libreria/brief.md`:
  hero responsive, título legible, cards con info visible sin hover, grilla móvil
  en 2 columnas, carrusel sin flechas superpuestas y newsletter consistente.
- Contexto: Home de Librería en `http://localhost:10068/`.
- Archivos: `prototypes/reviews/libreria/brief.md` + capturas.
- Restricciones: no tocar PHP del theme; prototipo en `prototypes/libreria-fix/`.
- Criterios de aceptación: los del brief.
- Resolución: —

### BACK-001 — CSS de demo, slider e importer idempotente (B-01, B-04, B-05)
- Estado: hecho
- Origen: chow-lead
- Destino: chow-backend
- Área: BACK
- Prioridad: alta
- ¿Bloquea?: sí (gate de integración de FRONT-001)
- Objetivo: Corregir la causa del hero colapsado y la duplicación de CSS de demo.
  Cubre B-01, B-04 y B-05 del brief `prototypes/reviews/libreria/brief.md`:
  - B-01: quitar el `custom_css` que fuerza
    `.carousel-item > div { height: 100% !important; }` sin reemplazarlo por otra
    altura (el div interno de `home/slide.php` ya trae 450px inline).
  - B-04: alinear el selector del hero al markup real
    (`<a class="carousel-item">`), opción A: cambiar `#home-carousel .carousel-item a`
    y `#slide-home .carousel-item a` por `.carousel-item` y `.carousel-item > div`,
    manteniendo el scope y las alturas que ya define el theme.
  - B-05: hacer `chow_apply_custom_css()` idempotente para que no se dupliquen
    bloques "libreria Demo CSS"; limpiar duplicados previos del mismo demo sin
    tocar CSS de otros demos ni CSS de usuario. Evaluar limpieza en
    `chow_clear_demo_content()`.
- Contexto: `demos/demo-libreria.php` L481 fuerza
  `.carousel-item > div { height: 100% !important; }`; `home/slide.php` usa
  `<a class="carousel-item">` pero `demos/libreria/chow-theme.css` busca
  `#slide-home .carousel-item a`. El importer agrega
  `/* {id} Demo CSS */` sin delimitador de cierre y duplica bloques en cada
  reimportación.
- Archivos: `demos/demo-libreria.php`, `demos/libreria/chow-theme.css`,
  `demos/importer.php`.
- Restricciones: no tocar `header.php`, CSS global del theme ni `home/slide.php`
  (opción A no lo requiere); no cambiar el diseño ni inventar alturas nuevas;
  no borrar CSS de otros demos ni CSS de usuario; no commitear.
- Criterios de aceptación: `php -l` OK; CSS parsea; sin
  `height: 100% !important` en `demo-libreria.php`; selectores del hero alineados
  al markup; reimportar deja un solo bloque del demo o ninguno si `custom_css`
  está vacío; verificación con harness PHP de la lógica de dedupe.
- Resolución: hecho (2026-11-02).
  - B-01: `demos/demo-libreria.php` ya no define reglas de altura;
    `custom_css` quedó como string vacío para que el importer limpie bloques
    previos al reimportar. La altura manda en `.carousel-item`.
  - B-04: opción A aplicada en `demos/libreria/chow-theme.css`. Los selectores
    `#home-carousel .carousel-item a` / `#slide-home .carousel-item a` y
    `... a > div` pasaron a `.carousel-item` / `.carousel-item > div` (desktop y
    media queries 767/575). Se quitó `display: block !important` del item para no
    apilar slides inactivos; Bootstrap ya hace block en el activo. No se tocó
    `home/slide.php` ni se agregaron alturas nuevas.
  - B-05: `demos/importer.php` ahora usa `chow_strip_demo_custom_css()` y
    `chow_apply_custom_css()` idempotente: elimina todos los bloques previos del
    mismo demo (incluidos duplicados legacy sin marcador de cierre) y agrega uno
    solo con marcadores `/* {id} Demo CSS */` … `/* /{id} Demo CSS */`. Si
    `custom_css` está vacío no agrega nada. `chow_clear_demo_content()` llama a
    `chow_remove_demo_custom_css()`; no borra CSS de otros demos ni CSS de
    usuario. Verificado con harness PHP puro (11/11 casos) y `php -l`.
  - Verificación pendiente: reimportación real de Librería en WordPress (no se
    ejecutó para no alterar contenido); el harness cubre la lógica de dedupe.
- Verificación: `php -l` OK en ambos PHP; Prettier parser CSS OK; grep sin
  `height: 100% !important` ni `hover_visual` en la demo; sin `.carousel-item a`;
  `#suscripcion-news` sin `display: flex !important`.

### BACK-002 — Demo Vainilla: datos, opciones e importer
- Estado: pendiente
- Origen: chow-lead
- Destino: chow-backend
- Área: BACK
- Prioridad: alta
- ¿Bloquea?: sí (bloquea FRONT-002)
- Objetivo: Crear la demo `vainilla` con valores por defecto neutros y
  verificar fallbacks en `functions.php`.
- Contexto: Se necesita una plantilla base limpia que sirva como demo por
  defecto de chow-theme. Ver especificación completa en
  `docs/11-template-vainilla.md`.
- Archivos: `demos/demo-vainilla.php`, `demos/demo-vainilla-functions.php`,
  `demos/vainilla/images/`, `functions.php`, `demos/DEMO.md`.
- Restricciones: no tocar CSS ni plantillas del front; no agregar imágenes
  con licencia dudosa; no modificar `acf-json/` a mano.
- Criterios de aceptación:
  - `demo-vainilla.php` y `demo-vainilla-functions.php` existen.
  - La demo aparece en el selector de importación.
  - Importar vainilla crea páginas, menú, 3 formularios CF7, 4 productos,
    1 categoría y todas las opciones SCF sin errores.
  - `functions.php` tiene fallback para `formulario_producto` y campos usados.
  - `demos/DEMO.md` menciona la demo vainilla.
- Resolución: —

### FRONT-002 — Template Vainilla: layout y estilos base
- Estado: pendiente
- Origen: chow-lead
- Destino: chow-frontend
- Área: FRONT
- Prioridad: alta
- ¿Bloquea?: no (depende de BACK-002)
- Objetivo: Ajustar layout y estilos base para que la plantilla vainilla se vea
  limpia y funcional en todos los viewports.
- Contexto: Una vez que BACK-002 tenga la demo importable, el front debe
  garantizar que la home base renderice correctamente. Ver especificación en
  `docs/11-template-vainilla.md`.
- Archivos: `assets/css/chow-base-style.css`, `assets/css/chow-wc.css`,
  `home/slide.php`, `home/productos-1.php`, `home/carrusel.php`,
  `home/news.php`, `home/redes.php`.
- Restricciones: no agregar CSS de demo (sin `demos/vainilla/chow-theme.css`);
  no tocar PHP de lógica ni SCF; no agregar dependencias nuevas.
- Criterios de aceptación:
  - Hero responsive, altura controlada, título legible, link sin subrayado.
  - Cards `classic` con info visible sin hover.
  - Grilla 4 cols desktop / 2 cols móvil, sin scroll horizontal a `390px`.
  - Newsletter respetando `d-none d-lg-flex` y sin desbordar.
  - Carrusel sin flechas superpuestas, 2 cards en móvil.
  - Estados vacíos controlados (sin productos, sin slides, sin redes).
  - Capturas en desktop, tablet y mobile.
- Resolución: —

### BACK-003 — Cards de Librería en estilo classic (B-02)
- Estado: hecho
- Origen: chow-lead
- Destino: chow-backend
- Área: BACK
- Prioridad: alta
- ¿Bloquea?: sí (gate de integración de FRONT-001)
- Objetivo: Cambiar `card_style` de `hover_visual` a `classic` en los dos bloques
  de `product_blocks` de la demo Librería ("Novedades" y "Recomendados"), para
  que título, precio y botón sean visibles sin hover en desktop, touch y teclado.
- Contexto: El default de la demo (`demos/demo-libreria.php:23`) y `DESIGN.md` §6
  asignan `classic` a Librería; los bloques de L393 y L402 lo pisan con
  `hover_visual`. Decisión cerrada por `chow-lead`/brief: no se resuelve con CSS.
- Archivos: `demos/demo-libreria.php`.
- Restricciones: no tocar el diseño de las cards ni CSS del theme; no modificar
  `woocommerce/loop/card-classic.php`; no cambiar contenido de negocio.
- Criterios de aceptación: sin `hover_visual` en los `product_blocks` de Librería;
  `card_style` `classic` en ambos bloques; `php -l` OK; reimportación muestra
  cards `classic`.
- Resolución: hecho (2026-11-02). `card_style` cambiado a `classic` en los bloques
  "Novedades" (L393) y "Recomendados" (L402) de `demos/demo-libreria.php`, en
  línea con el default L23 y DESIGN.md §6. No se tocó el diseño de cards ni CSS.
  Verificación: grep sin `hover_visual`; `php -l` OK. La comprobación visual
  final corresponde a la integración de FRONT-001.

### BACK-004 — Newsletter responsive en Librería (B-03)
- Estado: hecho
- Origen: chow-lead
- Destino: chow-backend
- Área: BACK
- Prioridad: alta
- ¿Bloquea?: sí (gate de integración de FRONT-001)
- Objetivo: Scopear el `display: flex !important` de `#suscripcion-news` para que
  `d-none d-lg-flex` de `home/news.php` gobierne: oculto en `<992px` y flex desde
  992px. Revisar los otros `display: flex !important` del archivo y corregir solo
  los que pisen utilidades de Bootstrap de forma equivalente.
- Contexto: `demos/libreria/chow-theme.css:628` fuerza flex sobre la sección;
  el markup usa `d-none d-lg-flex`. Decisión cerrada: en móvil no se muestra.
- Archivos: `demos/libreria/chow-theme.css`.
- Restricciones: no tocar `home/news.php`; no alterar layouts que ya funcionan;
  documentar líneas tocadas y por qué.
- Criterios de aceptación: `#suscripcion-news` no fuerza flex en `<992px`; CSS
  parsea; newsletter visible desde 992px con su overlay; sin regresiones en
  topbar, hero, footer ni contenido interno.
- Resolución: hecho (2026-11-02). En `demos/libreria/chow-theme.css` se eliminó
  `display: flex !important` de `#suscripcion-news` (antes L628). Ahora gobierna
  `d-none d-lg-flex` de `home/news.php`: oculto en `<992px` y flex desde 992px;
  `align-items: center` se mantiene y solo aplica desde `lg`.
  - Revisión de los otros `display: flex !important`: L177 y L202
    (`#tabla-navdatos`), L339 (`.carousel-item > div`), L462 (`.data-cliente p`),
    L476 (`#mennu-footer ul`), L490 (`.logos-footer`) y L657 (`.newcontenedor`)
    no pisan utilidades `d-*` de Bootstrap; se dejaron intactos para no alterar
    layouts que funcionan. Solo L628 entraba en conflicto y se corrigió.
  - Verificación: `#suscripcion-news` sin `display: flex !important`; CSS parsea
    con Prettier. Verificación visual en 390/992 px queda para la integración de
    FRONT-001.

### BACK-005 — Decisión: header global fuera de esta iteración (B-06)
- Estado: bloqueado
- Origen: chow-lead
- Destino: chow-backend
- Área: BACK
- Prioridad: media
- ¿Bloquea?: no
- Objetivo: Registrar la decisión sobre V-08 del brief (logo y topbar comprimidos
  en móvil). Por defecto **no se toca `header.php` ni el CSS global** en esta
  iteración; queda como ticket aparte del theme.
- Contexto: El header es un componente global; un prototipo de demo no puede
  validarlo y tocarlo abriría un cambio de alcance durante el fix de Librería.
- Archivos: `header.php`, CSS global del theme (no se modifican).
- Restricciones: no modificar el header ni CSS global en esta tarea.
- Criterios de aceptación: decisión documentada y B-06 no incluido en el gate de
  FRONT-001.
- Resolución: decisión por defecto aplicada: fuera de alcance. Se abre ticket de
  theme aparte cuando se planifique la revisión global del header (V-08).

### BACK-006 — La ficha individual recibe la clase de card del loop
- Estado: hecho
- Origen: chow-lead
- Destino: chow-backend
- Área: BACK
- Prioridad: alta
- ¿Bloquea?: sí (bloquea la verificación de FRONT-003)
- Objetivo: Evitar que el contenedor principal de la ficha individual
  (`woocommerce/content-single-product.php`, generado con `wc_product_class()`)
  reciba la clase de card del loop (`chow-product-card-01`). Esa clase le aplica
  `display:flex; flex-direction:column; text-align:center; background; border;
  box-shadow`, apilando galería y resumen. La clase debe seguir aplicándose en
  loops: shop, archivos, categoría/tag, related, cross-sells y shortcodes.
- Contexto: En `functions.php` el filtro `woocommerce_post_class` agrega siempre
  `chow_get_card_class( chow_get_card_style() )` a cualquier producto. Se
  verificó en runtime (WooCommerce 10.5.1) que al quitar la clase por JS la ficha
  vuelve al layout correcto (galería izquierda, `.summary` derecha). Los
  relacionados y el shop sí necesitan la clase.
- Archivos: `functions.php`.
- Restricciones: modificar solo el filtro `woocommerce_post_class`; no cambiar
  el diseño de las cards ni CSS; no tocar plantillas ni
  `woocommerce/content-single-product.php`; no commitear ni deployar.
- Criterios de aceptación: `div.product` del single sin `chow-product-card-01`;
  `li.product` del shop y de los relacionados con la clase; `php -l` OK.
- Resolución: hecho (2026-11-02). En `functions.php`, filtro
  `woocommerce_post_class`: se agregó un early return cuando
  `is_product() && empty( wc_get_loop_prop( 'name' ) )`, que identifica el
  contenedor principal de la ficha individual (no es loop). Los loops
  (`related`, `up-sells`, `cross-sells`, shortcodes) setean `name` y conservan
  la clase; shop/categoría/tag no están en `is_product()` y también la
  conservan. Se agregó guard `in_array()` para no duplicar la clase.
  - Verificado en runtime (http://localhost:10068, WooCommerce 10.5.1):
    `div#product-1079` sin `chow-product-card-01`, `display:block`,
    galería x=72 y `.summary` x=746 lado a lado (top 139 ambos).
    `/shop/`: 8/8 `li.product` con la clase, `display:flex`,
    `flex-direction:column`, `text-align:center`.
    Relacionados del single: 2/2 `li.product` con la clase.
    `/categoria-producto/novelas/`: 3/3 con la clase.
  - `php -l functions.php`: sin errores. No se tocaron CSS, plantillas ni
    `woocommerce/content-single-product.php`.

### FRONT-003 — Fix visual Librería: header full-bleed, grilla shop, cards, carrusel y ficha
- Estado: hecho
- Origen: chow-lead
- Destino: chow-frontend
- Área: FRONT
- Prioridad: alta
- ¿Bloquea?: sí
- Objetivo: Corregir los errores visuales reportados en la demo Librería:
  márgenes blancos laterales del topbar, hamburguesa sin icono en móvil, cards
  del shop a 68px por el width de WooCommerce, doble marco/gutter en las cards
  de la home, carrusel con cards cortadas y flechas superpuestas, y pulido de la
  ficha individual (badge de oferta con bajo contraste y tabs desordenados).
- Contexto: verificado en runtime (http://localhost:10068, WooCommerce 10.5.1).
  `header.php` envuelve `.topbar` en `.container-fluid` (12px de padding) y el
  fondo navy no llega a los bordes. `woocommerce-layout.css` fija
  `ul.products li.product { width:22.05% }` y el grid del theme deja cards de
  68.8px. El `.wrap` interno de las cards de la home suma `margin:10px`,
  `padding-bottom:10px`, `border-radius:5px` y `box-shadow`, duplicando el marco.
  El carrusel usa Owl con `loop` y nav absoluta sobre las cards; además cada
  `.product` tiene `margin:10px` dentro del `.owl-item`.
- Archivos: `header.php`, `assets/css/chow-components.css`,
  `assets/css/chow-wc.css`, `assets/css/chow-base-style.css`,
  `demos/libreria/chow-theme.css` (solo reglas visuales, SVG del toggler),
  `woocommerce/loop/card-classic.php` (estado agotado), `docs/agents/HANDOFF.md`,
  memoria del proyecto.
- Restricciones: no tocar `functions.php`, `demos/demo-libreria.php`,
  `demos/importer.php`, `acf-json/`, `home/*.php` ni lógica WooCommerce; no
  cambiar el esquema de color del header; no agregar dependencias; no commitear
  ni deployar; no revertir cambios ajenos sin commitear.
- Criterios de aceptación: topbar full-bleed en 1440/992/390; hamburguesa con
  icono visible y área táctil ≥44x44; `/shop/` con cards a ancho de columna y
  4/3/2 columnas; home con un solo marco por card e imagen full-bleed; carrusel
  sin cards cortadas, flechas fuera y 2 cards en móvil; single con galería y
  summary lado a lado, badge AA y relacionados con el ancho correcto; sin scroll
  horizontal a 390px; `php -l header.php` OK; CSS parsea; capturas en
  `prototypes/reviews/libreria-fix/`.
- Resolución: hecho (2026-11-02).
  - Header: `header.php` ahora deja `.topbar` como hijo directo del `<header>` y
    mueve `.container-fluid` dentro del topbar. El fondo navy es full-bleed; el
    contenido interno conserva la alineación de 12px del nav. Se corrigió el
    data URI del `navbar-toggler-icon` (`%3c/svg%3e`), se fijó `min-width/min-height`
    44px y el `display:inline-flex` quedó scopeado a `<992px` para no mostrar la
    hamburguesa en desktop. El logo del topbar de Librería se fuerza a blanco
    con `filter: brightness(0) invert(1)` porque el asset es navy.
  - Shop: en `chow-components.css` se resetea `ul.products li.product` y
    `.woocommerce-page ul.products li.product` a `width:100% !important;
    max-width:100%; float:none; margin:0; padding:0; min-height:0`. El grid del
    theme gobierna: 4 columnas ≥992, 3 entre 768–991, 2 <768. En `chow-wc.css`
    la li dejó de imponer el segundo marco (sombra/radio/padding propios).
  - Cards: se centralizó el marco en tokens `--chow-card-border`,
    `--chow-card-radius`, `--chow-card-shadow`, `--chow-card-shadow-hover` y
    `--chow-card-gutter`. `.chow-product-card-01` tiene un solo borde, sombra y
    radio; el `.wrap` histórico de la home quedó sin margen/padding/sombra/radio;
    la imagen es full-bleed con `aspect-ratio:3/4`; título 14/16/4, precio 0/16/12
    y botón `auto 16px 16px` con `min-height:44px`. Cards y carrusel comparten el
    mismo componente. Producto agotado: `card-classic.php` muestra un botón
    deshabilitado “Agotado” en lugar del enlace de compra.
  - Carrusel: cada `.product` llena su `.owl-item` (sin `margin:10px`); `.owl-nav`
    pasó a `position:static` debajo del stage, flechas de 44x44px, centradas y
    fuera de las cards. Quedan 2/3/4 cards completas en móvil/tablet/desktop.
  - Ficha: badge `onsale` con `var(--chow_ppal)` + `var(--chow-on-brand)`; stock
    con `var(--chow_txt)`; tabs con padding real, texto inactivo legible y activo
    blanco sobre navy; spacing del summary normalizado y padding-left 0 cuando
    WooCommerce apila la ficha (<992px). Relacionados heredan el ancho de celda.
  - Evaluación de “header propio”: se recomienda (a) mantener **un header global**
    con topbar full-bleed y contenedor interno alineado, que es lo implementado.
    Es la opción con menor deuda y cubre todas las demos. La opción (b) de
    variantes de header por demo vía un futuro campo SCF queda como evolución
    posterior, no se implementa en esta tarea.
- Verificación: `php -l header.php` y `php -l woocommerce/loop/card-classic.php`
  OK; CSS de componentes, Woo y demo parsea con Prettier. Playwright en
  375/390/768/992/1280/1440: sin scroll horizontal en home, shop y single;
  topbar navy a ancho completo desde 768px; hamburguesa 52x44 con SVG válido y
  oculta en ≥992px; shop 4/3/2 columnas (312px a 1440, 221px a 768, 179px a 390);
  carrusel 4/3/2 cards completas, última card alineada al borde del stage y nav
  debajo (sin solapamiento); single galería+summary lado a lado desde 992px,
  relacionados 312/221/179px según viewport; `onsale` blanco sobre navy.
- Capturas: `prototypes/reviews/libreria-fix/` (`home|shop|single-desktop.png`,
  `-tablet.png` 768, `-mobile.png` 390, `-992.png`; `header-desktop.png`,
  `header-992.png`, `header-768.png`, `header-mobile.png`;
  `home-desktop-carousel.png`). Las capturas full-page fuerzan AOS y esperan
  imágenes lazy para que la grilla de imágenes no salga vacía.
- Pendiente: ninguno de interfaz. La parte de datos/lógica de WooCommerce quedó
  fuera de alcance y no se tocó.

### FRONT-004 — Logo mobile visible con el navbar fijo en Librería
- Estado: hecho
- Origen: chow-lead
- Destino: chow-frontend
- Área: FRONT
- Prioridad: media
- ¿Bloquea?: no
- Objetivo: Hacer visible el logo mobile del navbar de la demo Librería cuando
  `#menu-theme` recibe `fixed-top` al scrollear, sobre el navbar de fondo blanco.
- Contexto: El logo mobile es `libreria-logo-blanco.webp` (blanco) y el navbar
  pasa a blanco al fijarse. `theme-chow.js` agrega `fixed-top` con scroll > 160.
  Verificado en runtime: el navbar de la demo solo es blanco desde 768px; en
  `<768px` mantiene `var(--chow_ppal)` (navy) por la regla `max-width:767.98px`
  del propio CSS de la demo, pensada para que el logo blanco se vea.
- Archivos: `demos/libreria/chow-theme.css`.
- Restricciones: no tocar `assets/css/chow-base-style.css`, `header.php`,
  `assets/js/theme-chow.js` ni `demos/demo-libreria.php`; no reimportar la demo;
  no usar `!important`; mantener indentación de 4 espacios.
- Criterios de aceptación: la regla existe con comentario; solo afecta a la demo
  Librería; logo visible en el navbar fijo a 390 y 992px; sin cambios fuera de
  alcance; entrada de handoff y memoria actualizadas.
- Resolución: hecho (2026-11-02). En `demos/libreria/chow-theme.css` (L292-300,
  junto al bloque "Logo mobile en navbar") se agregó:
  `nav.fixed-top .navbar-brand.d-block img { filter: invert(.75); }`
  envuelto en `@media (min-width: 768px)`.
  - Desvío justificado: la regla textual aplicada a todo el ancho invertía el
    logo blanco a gris oscuro sobre el navbar navy de `<768px` (regresión de
    contraste, verificado con captura). El selector pedido no se cambió; solo se
    scopeó al rango donde el fondo es blanco, que es la premisa del pedido.
  - Verificado en runtime (http://localhost:10068, demo Librería activa):
    390px y 767px → navbar `rgb(44,62,80)`, `filter:none`, logo blanco visible;
    768px y 991px → navbar blanco, `invert(0.75)`, brand oculto por base CSS;
    992px y 1280px → navbar `rgb(255,255,255)`, `invert(0.75)`, logo visible.
  - Capturas: `prototypes/reviews/libreria-fix/navbar-final-390.png`,
    `navbar-final-992.png`, `navbar-fixed-992.png`, `navbar-fixed-1280.png`.
  - CSS parsea con Prettier. `!important` no se usó. No se tocaron otros
    archivos ni otros demos.
- Observación: en 768–991px el brand mobile está oculto (`d-lg-none` +
  `display:none !important` en base para tablet), por lo que la regla no tiene
  efecto visual ahí; el caso útil es ≥992px.

### BACK-007 — Modelo híbrido de "Detalles del libro" (atributos WC + brand + SCF)
- Estado: pendiente
- Origen: chow-lead
- Destino: chow-backend
- Área: BACK
- Prioridad: alta
- ¿Bloquea?: sí (bloquea BACK-008/008A y FRONT-005)
- Objetivo: Definir, crear y exponer los datos editoriales del libro (autor,
  editorial, ISBN, páginas, idioma, formato) con un modelo **global y filtrable**
  para la ficha y para futuros filtros de archivo, manteniendo un contrato estable
  para el front. El bloque "Detalles del libro" del prototipo
  `libreria-producto` es NUEVO (datos).
- Contexto: el análisis anterior recomendaba SCF producto para los seis campos.
  El usuario corrigió el enfoque: los filtros y atributos deben pensarse
  **globalmente** para poder filtrar a futuro (autor, editorial, idioma, formato,
  género, precio). Los campos SCF **no son filtrables de forma nativa**: no
  alimentan el layered nav, los widgets de WooCommerce ni los bloques de filtros.
  Por eso el modelo cambia antes de implementar. Hoy `acf-json/` no tiene grupo de
  producto; solo existen `group_avanzado`, `group_contenido_home`,
  `group_empresa`, `group_flexible_page`, `group_formularios` y
  `group_slider_home`. La ficha usa `woocommerce/content-single-product.php`
  stock (v3.6.4) y los tabs salen de hooks. WooCommerce instalado: 10.5.1, que
  trae la taxonomía nativa `product_brand` habilitada. Prerrequisito: confirmar
  que SCF 6.8 esté activo y que ACF Pro 5.12.2 no esté activo; si conviven, el
  sync de `acf-json/` puede duplicar grupos. No editar `acf-json/` a mano: crear
  el grupo en el admin y sincronizar.
- Modelo de datos (cerrado por el usuario):
  | Dato | Fuente | ¿Filtrable nativo? | Notas |
  |---|---|---|---|
  | Autor | atributo global `pa_autor` | Sí (widget/atributo) | Términos globales; sin archivo de autor por ahora. |
  | Editorial | taxonomía `product_brand` | Sí (brand nav/bloques) | Nativa de WC 10.5.1; tiene archivo, admin y filtro. |
  | Género/categoría | `product_cat` | Sí | Ya existe; sin cambios. |
  | Idioma | atributo global `pa_idioma` | Sí | Términos globales (ej. Español, Inglés). |
  | Formato | atributo global `pa_formato` | Sí | Términos globales (Tapa blanda, Tapa dura, etc.). |
  | ISBN | SCF producto (`isbn`) | No | Solo display. |
  | Páginas | SCF producto (`paginas`) | No | Solo display; entero. |
  | Precio, stock, valoraciones | WooCommerce | Sí | Filtros nativos. |
- Por qué este modelo: los atributos globales `pa_*` y `product_brand` usan
  taxonomías indexadas por WordPress/WooCommerce, así que alimentan los widgets
  nativos, el layered nav y los bloques de filtros sin meta queries ni UI propia.
  SCF queda solo para datos de display que no se filtran (ISBN y páginas). El
  costo es que hay que crear y mantener atributos, términos y brands en
  WooCommerce; se asume porque el requisito de filtros es estructural, no
  cosmético.
- Atributos globales a crear (WooCommerce > Productos > Atributos):
  - `pa_autor` — nombre "Autor", slug `autor`, tipo `select`, orden por nombre;
    `has_archives` **false** (sin página de autor por ahora).
  - `pa_idioma` — nombre "Idioma", slug `idioma`, tipo `select`, orden por nombre.
  - `pa_formato` — nombre "Formato", slug `formato`, tipo `select`, orden por nombre.
  - Los términos se crean como términos globales de cada `pa_*`; no se usan
    atributos locales por producto (los locales no son filtrables de forma global).
  - Se asignan a los productos con `WC_Product_Attribute`: `set_id( $attribute_id )`,
    `set_name( 'pa_autor' )`, `set_options( array( $term_ids ) )`,
    `set_visible( true )`, `set_variation( false )`; luego
    `$product->set_attributes( $attributes )` y `save()`. Para lecturas,
    `wc_get_product_terms( $product_id, 'pa_autor', array( 'fields' => 'names' ) )`
    o `$product->get_attribute( 'pa_autor' )`.
- Editorial con `product_brand`:
  - Verificar `taxonomy_exists( 'product_brand' )`; en WC 10.5.1 existe. Si un
    sitio no la tuviera, el helper debe degradar (omitir editorial) y el importer
    registrar un warning; no crear una taxonomía paralela.
  - Términos globales por editorial (`wp_insert_term` si no existe,
    `term_exists` para reutilizar). Asignación con
    `$product->set_brand_ids( array( $term_id ) )` + `save()`, o
    `wp_set_object_terms( $product_id, array( $term_id ), 'product_brand' )`.
  - Lectura: `$product->get_brand_ids()` + `get_term()` o
    `get_the_terms( $product_id, 'product_brand' )`; devolver nombres, no IDs.
  - Tiene archivo nativo (`taxonomy-product_brand`) y widgets
    `WC_Widget_Brand_Nav` / bloques de filtros por taxonomía.
- SCF producto (solo display):
  - Grupo `group_libro_detalles` / name `detalles_libro`, location
    `post_type == product`, position normal, con solo dos subcampos:
    `isbn` (text, `field_libro_isbn`) y `paginas` (number, min 1,
    `field_libro_paginas`).
  - Ya no se crean `autor`, `editorial`, `idioma` ni `formato` en SCF.
  - Field keys propuestos: `field_libro_isbn`, `field_libro_paginas`.
  - El grupo se crea en el admin y se sincroniza a
    `acf-json/group_libro_detalles.json`; no se escribe el JSON a mano.
- Hooks/filtros afectados: `woocommerce_after_single_product_summary` prioridad
  12 para el panel (tabs 10, upsell 15, formulario de consulta 16) y
  `woocommerce_product_tabs` para ocultar `additional_information`. Relacionados
  ya se mueven a `woocommerce_after_single_product` (functions.php L250-253).
  No se toca el loop.
- Impacto en WooCommerce: solo ficha individual; no toca cards, shop,
  categorías, carrito, checkout ni emails. Al usar atributos globales, el tab
  "Información adicional" tendría datos, pero se oculta en esta tarea y el panel
  unificado lo reemplaza.
- Contrato para el front (sin cambios de claves):
  - `chow_get_book_details( int $product_id = 0 ): array` devuelve `autor`,
    `editorial`, `isbn`, `paginas` (int), `idioma`, `formato`. Omite las claves
    vacías. `autor` puede unir varios términos con `, `; `editorial` toma el/los
    términos de `product_brand` (unir con `, ` si hay más de uno); `idioma` y
    `formato` unen términos si hay más de uno.
  - `chow_get_book_detail( string $key, int $product_id = 0 ): string`.
  - `chow_render_book_details( int $product_id = 0 ): void` imprime el panel solo
    si hay al menos un valor.
  - Escape: el helper devuelve valores ya escapados para display (`esc_html` para
    textos, `absint` para `paginas`). El template part no debe volver a escapar
    esos valores (evitar doble escape); las etiquetas se escapan aparte con
    `esc_html__()`. Alternativa aceptada: helper devuelve valores crudos
    normalizados y el template escapa en un solo punto; elegir una y documentarla.
  - Reglas: omitir filas vacías; no imprimir placeholders en producción; si los
    seis están vacíos, no renderizar el panel; orden fijo Autor, Editorial,
    ISBN, Páginas, Idioma, Formato; etiquetas traducibles con
    `__('...', 'chow-theme')`. El front no necesita saber si el origen es
    atributo, brand o SCF.
- Render: template part nuevo `template-parts/producto/detalles-libro.php`
  (mínimo semántico `<section>` + `<dl class="chow-details">`), invocado por el
  hook de prioridad 12. El tab nativo `additional_information` se oculta con
  `woocommerce_product_tabs` (unset de `$tabs['additional_information']`); el
  panel unificado reemplaza ese tab y unifica atributos + SCF. Impacto del tab
  oculto: desaparece "Información adicional" en todas las fichas; si otro
  plugin/plantilla lo usa, deja de mostrarse. Rollback: quitar el filtro de
  `woocommerce_product_tabs`. Descripción y Valoraciones se mantienen. El front
  ajusta clases/markup y estilos en FRONT-005; el backend entrega helper, hook,
  template part mínimo y ocultamiento del tab.
- Seguridad: lectura admin vía SCF con capacidad nativa `edit_product`; `isbn`
  con `sanitize_text_field`; `paginas` con `absint`; salida escapada una sola vez;
  sin HTML crudo; sin nonce propio porque es solo lectura. El importer
  (BACK-008A) debe sanitizar antes de crear términos y asignar.
- Performance: `pa_*` y `product_brand` son taxonomías indexadas; las consultas
  de términos usan el object cache y son más baratas que meta queries para
  filtrar. La ficha hace una lectura de términos + un `get_field` del grupo SCF
  (dos meta reads); el meta de SCF no es autoload. Sin queries extra relevantes.
  No usar el helper en loops de cards salvo que se necesite; si se usa, primar el
  term cache (`update_post_term_cache`/`update_post_meta_cache`) o limitarlo a la
  ficha.
- Esfuerzo: **M/L**. Sube respecto de la propuesta SCF-only porque incluye:
  creación de tres atributos globales y sus términos, términos de
  `product_brand`, asignación por producto con la API de WC, helper de lectura
  híbrido, panel, ocultamiento del tab, importer y documentación. Se puede partir
  en 007A (modelo: atributos + brand + SCF) y 007B (helper + render + tab), pero
  comparte archivos y QA.
- Dependencias: WooCommerce 10.5.1 con `product_brand`; SCF activo (para
  ISBN/páginas); BACK-008A para datos demo; FRONT-005 para presentación. No
  depende de plugins de atributos externos.
- Riesgo de registro de atributos: `register_taxonomy` de los `pa_*` corre en
  `init`; si el importer crea un atributo nuevo en el mismo request AJAX, la
  taxonomía todavía no existe y `wp_insert_term` falla. Mitigación: crear/verificar
  los atributos en `admin_init`/`after_switch_theme` o al cargar la UI de
  importación (request previo al AJAX), y en el importer solo crear términos si
  `taxonomy_exists( 'pa_*' )`; si no existe, warning y reintento en el siguiente
  request. Idempotente: `wc_get_attribute_taxonomies()` + `wc_create_attribute()`
  solo si falta.
- Orden recomendado dentro de la tarea:
  1) Confirmar SCF activo / ACF Pro inactivo; 2) crear atributos globales y
  términos; 3) crear términos de `product_brand`; 4) crear grupo SCF
  ISBN/páginas y sincronizar; 5) implementar helper + hook + template part
  mínimo + ocultamiento del tab; 6) smoke test con un producto con datos y otro
  vacío; 7) BACK-008A; 8) FRONT-005.
- Archivos: `functions.php` o `inc/` (helper + hook + tab),
  `template-parts/producto/detalles-libro.php`,
  `acf-json/group_libro_detalles.json` (generado por sync, solo ISBN/páginas),
  `docs/04-acf-config.md` (mapa de grupos y corrección de la instrucción de
  editar JSON a mano). No se toca `woocommerce/content-single-product.php`.
- Restricciones: no editar `acf-json/` a mano; no tocar cards, CSS visual ni
  `woocommerce/content-single-product.php`; no cambiar el contrato de datos de
  otros templates; no crear atributos locales por producto; no crear una
  taxonomía de autor todavía; no borrar términos globales existentes.
- Criterios de aceptación:
  - `pa_autor`, `pa_idioma` y `pa_formato` existen como atributos globales con
    términos reutilizables; los productos los muestran en el admin.
  - Los términos de `product_brand` existen y se asignan; el archivo de marca
    responde.
  - El grupo SCF solo tiene `isbn` y `paginas`; JSON sincronizado desde el admin.
  - El helper devuelve las seis claves con el mismo contrato, omite vacíos y
    escapa según la convención elegida; panel oculto si no hay datos.
  - El tab "Información adicional" no se muestra; el panel unificado sí.
  - `php -l` OK; prueba con un producto con datos y otro vacío; sin cambios en
    loop, carrito, checkout ni emails.
  - Contrato documentado para el front.
- Resolución: — (análisis actualizado al modelo global el 2026-11-07; sin
  implementación todavía).

### BACK-008 — Importer + demo Librería: modelo global de libro, términos y hero (008A/008B/008C)
- Estado: en curso (008C implementado 2026-11-07; 008A y 008B pendientes)
- Origen: chow-lead
- Destino: chow-backend
- Área: BACK
- Prioridad: alta
- ¿Bloquea?: no (bloquea la QA visual/contenido de la demo Librería)
- Objetivo: Extender el importer y `demo-libreria.php` para crear/reutilizar
  atributos globales, términos de `product_cat`, `product_brand` y `product_tag`
  con su metadata de presentación, asignarlos a los 8 productos, escribir
  ISBN/páginas en SCF y los campos del hero, de forma idempotente, con limpieza
  segura y contrato actualizado en `demos/DEMO.md`.
- Contexto: `chow_create_products()` crea productos con `name`, `description`,
  `short_description`, `price`, `sale_price`, `stock`, `image`, `category`,
  `featured`, `bestseller` (L957-1079). Si el producto ya existe, hace `continue`
  y no actualiza meta. `chow_create_categories()` (L862-895) solo crea/reutiliza
  categorías por slug y marca `_demo_id` únicamente cuando las crea; no actualiza
  nombre, descripción ni metadata de presentación. Los slides se guardan en
  L1318-1387 solo con `imagen`, `texto`, `link`. `chow_clear_demo_content()`
  limpia productos/páginas/forms/attachments por `_demo_id` y categorías
  (L543-638), pero no comprueba `count` ni hijos antes de borrar un término y no
  toca atributos, brands, tags ni SCF. `chow_delete_existing_products()` borra
  todos los productos antes de importar (comportamiento destructivo ya
  documentado en DEMO.md).
- Alcance 008A — modelo global de libro:
  - Contrato de demo en `demo-libreria.php`:
    - `attributes`: definición de `pa_autor`, `pa_idioma` y `pa_formato` con
      label, type, order_by y términos. No crear atributos locales por producto.
     - `product_brands`: lista de editoriales. En 008C el contrato canónico es
       `brands` (misma lista, clave corta); la definición de atributos y
       `detalles_libro` sigue siendo 008A.
    - En cada producto: `attributes` (map `pa_*` => array de nombres de término),
      `brand` (nombre de editorial) y `detalles_libro` (`isbn`, `paginas`).
      Los ISBN son ficticios de demo, no reales.
  - Orden de importación obligatorio:
    1) asegurar atributos globales; 2) crear/reutilizar términos de atributos;
    3) crear/reutilizar términos de `product_brand`; 4) crear productos;
    5) asignar atributos y brand a cada producto; 6) escribir `detalles_libro`.
  - Helper `chow_ensure_global_attribute( $slug, $label, $type, $order_by )`:
    busca en `wc_get_attribute_taxonomies()`; si falta, `wc_create_attribute()`;
    devuelve el `attribute_id`. No duplicar. Si la taxonomía `pa_*` no está
    registrada en el request actual, no intentar crear términos: warning y
    reintento en el siguiente request (ver riesgo en BACK-007).
  - Helper `chow_ensure_attribute_terms( $taxonomy, array $names, $demo_id )`:
    `term_exists` para reutilizar; `wp_insert_term` solo si falta; marcar los
    términos creados por la demo con `_demo_id` (term meta) para limpieza segura;
    no pisar términos existentes.
  - Helper `chow_ensure_brand_terms( array $names, $demo_id )`: igual con
    `product_brand`; guard `taxonomy_exists`.
  - Asignación: construir `WC_Product_Attribute` por cada `pa_*` con `set_id`,
    `set_name`, `set_options( term_ids )`, `set_visible( true )`,
    `set_variation( false )`; `$product->set_attributes( $attrs )`; brand con
    `$product->set_brand_ids( array( $brand_term_id ) )`; `$product->save()`.
    No usar `update_post_meta` directo para atributos.
  - SCF: `update_field( 'detalles_libro', array( 'isbn' => ..., 'paginas' =>
    ... ), $product_id )`; sanitizar `isbn` con `sanitize_text_field` y
    `paginas` con `absint`. Si un campo deja de venir, `delete_field`/
    `delete_post_meta` para no dejar huérfanos.
  - Reimport: ejecutar la asignación para productos nuevos y existentes de la
    demo; si el producto existe sin `_demo_id`, no pisar y registrar warning. Si
    el producto ya no existe (porque `chow_delete_existing_products()` borra
    todo), el flujo normal es recrearlo.
  - Idempotencia: reutilizar términos y brands existentes por nombre/slug; no
    duplicar; no cambiar el nombre de términos existentes; no borrar términos
    globales de usuario.
  - Limpieza en `chow_clear_demo_content()`:
    - `wp_delete_post` de productos ya desasigna las relaciones de términos.
    - Borrar solo términos de `pa_*` y `product_brand` con term meta `_demo_id`
      y `count === 0` (no usados por otros productos).
    - No borrar definiciones de atributos globales (`wc_delete_attribute` no se
      usa).
    - No borrar términos sin `_demo_id` ni términos de otras demos.
    - Ejecutar la limpieza después de borrar los productos; si el sitio tiene
      productos fuera de la demo, el conteo protege sus términos.
- Alcance 008B — hero:
  - Agregar a `home.slider_1..3` (y vacíos en 4/5) `eyebrow` (text), `lead`
    (textarea), `cta_primario_texto`/`cta_primario_url`,
    `cta_secundario_texto`/`cta_secundario_url`.
  - Extender el bloque que arma `$slider_N_data` en el importer para incluir
    esas claves; sanitizar textos con `sanitize_text_field`/`sanitize_textarea_field`
    y URLs con `esc_url_raw`. Mantener `texto` y `link` como fallback.
  - No cambiar la estructura de `slider_1..5` ni el comportamiento de
    `chow_clear_demo_content()`: el grupo completo se borra al limpiar la demo.
- Alcance 008C — términos WC + metadata de presentación (pairing BACK-015):
  - Objetivo: que la demo declare `categories`, `brands` y `tags`; que el
    importer cree/actualice el término WC (identidad) y su metadata de
    presentación (SCF), resuelva las imágenes desde `chow_import_images()` y
    asigne los términos a cada producto. WooCommerce sigue siendo la fuente de
    verdad del nombre/slug/jerarquía/archivo; SCF solo agrega presentación.
  - Contrato de demo (canónico; las claves de `meta` son nombres de campo SCF):
    ```php
    'categories' => array(
        array(
            'name'        => 'Novelas',
            'slug'        => 'novelas',
            'description' => 'Novelas de ficción, misterio y aventura',
            'parent'      => '', // slug opcional, para jerarquía
            'meta'        => array(
                'descripcion_corta' => 'Ficción para perderse',
                'color'             => '#2c3e50',
                'destacado'         => true,
                'orden'             => 10,
                // 'icono'          => 'book', // solo si BACK-015 lo aprueba
            ),
        ),
    ),
    'brands' => array(
        array(
            'name'        => 'Ediciones Bruma',
            'slug'        => 'ediciones-bruma',
            'description' => 'Editorial independiente',
            'meta'        => array(
                'descripcion_corta' => 'Literatura contemporánea',
                'color'             => '#8a6d3b',
                'destacado'         => true,
                'orden'             => 20,
            ),
        ),
    ),
    'tags' => array(
        array( 'name' => 'Novedad', 'slug' => 'novedad', 'description' => 'Ingresos recientes' ),
    ),
    ```
    - Imágenes/logos: **no** se declaran como campo SCF nuevo. Se usa el
      `thumbnail_id` nativo de WooCommerce (`product_cat` y `product_brand`),
      que ya tiene UI en el admin. La demo puede declarar un nombre de archivo
      en `meta.thumbnail` o en una clave `imagen`/`logo` solo como alias de
      importación; el importer lo resuelve a attachment ID y escribe
      `update_term_meta( $term_id, 'thumbnail_id', $attachment_id )`. Si se
      necesita una imagen distinta a la nativa para una tarjeta, BACK-015 debe
      crear un campo SCF con nombre propio y propósito documentado; no duplicar
      `thumbnail_id` con `imagen_categoria`/`logo_editorial`.
    - `description` del demo se guarda en la descripción del término WC (dato de
      identidad/archivo). `meta.descripcion_corta` es solo para tarjetas/home; si
      no se usa, no se declara.
  - Producto (ampliar el contrato de 008A):
    ```php
    'attributes' => array(
        'pa_autor'  => array( 'Marta Salinas' ),
        'pa_idioma' => array( 'Español' ),
        'pa_formato'=> array( 'Tapa blanda' ),
    ),
    'brand' => 'Ediciones Bruma',
    'tags'  => array( 'Novedad' ),
    'detalles_libro' => array( 'isbn' => '978-987-1234-01-7', 'paginas' => 248 ),
    ```
    - `attributes` de nivel superior sigue siendo la definición de atributos
      globales; `attributes` dentro del producto es la asignación de términos.
      Mantener ambos nombres documentados para evitar confusión.
  - Orden de importación obligatorio (amplía el de 008A):
    1. importar imágenes y obtener `attachment_ids`;
    2. asegurar atributos globales (`chow_ensure_global_attribute()`);
    3. crear/actualizar términos de `product_cat` + metadata;
    4. crear/actualizar términos de `product_brand` + metadata;
    5. crear/actualizar términos de `product_tag` (sin SCF en v1);
    6. crear/actualizar productos;
    7. asignar categoría, brand, tags y atributos;
    8. escribir `detalles_libro` (ISBN/páginas).
  - Helpers de importer propuestos:
    - `chow_ensure_demo_term( $taxonomy, array $data, $attachment_ids, $demo_id )`:
      `get_term_by('slug', ...)`; si existe y `_demo_id === $demo_id`, actualiza
      nombre/descripción y metadata; si existe sin `_demo_id` o con otro demo,
      reutiliza sin pisar identidad y registra warning; si no existe,
      `wp_insert_term` + `update_term_meta('_demo_id')`.
    - `chow_apply_term_presentation( $term_id, array $meta, $attachment_ids )`:
      sanitiza y escribe `descripcion_corta`, `color`, `destacado`, `orden`,
      `icono` con `update_field( $field, $value, 'term_' . $term_id )`; si SCF no
      está activo, fallback a `update_term_meta()` con el mismo nombre; resuelve
      `thumbnail_id` con `update_term_meta()` (nativo, no SCF).
    - `chow_ensure_brand_terms()` y `chow_ensure_tag_terms()` con guard
      `taxonomy_exists( 'product_brand' )` / `taxonomy_exists( 'product_tag' )`.
      Si `product_brand` no existe, warning y se omite; no fatal.
    - Asignación: `wp_set_object_terms( $product_id, $category_id, 'product_cat' )`,
      `$product->set_brand_ids( array( $brand_term_id ) )` + `save()`,
      `wp_set_object_terms( $product_id, $tag_ids, 'product_tag' )`.
  - Actualización de productos existentes: si el producto tiene
    `_demo_id === $demo_id`, actualizar términos/meta/SCF en vez de hacer
    `continue`; si tiene otro `_demo_id` o no tiene `_demo_id`, no tocar y
    registrar warning. La reimportación debe ser idempotente.
  - Limpieza segura en `chow_clear_demo_content()`:
    - Borrar primero productos de la demo; después, para `product_cat`,
      `product_brand`, `product_tag` y términos de `pa_*` con `_demo_id`, borrar
      solo si `count === 0` tras recalcular el conteo, no tienen hijos y no son
      el término por defecto (`default_product_cat`).
    - No borrar términos sin `_demo_id`, términos usados por productos de
      usuario/otras demos ni definiciones de atributos globales.
  - `demos/DEMO.md`: documentar el contrato de `categories`/`brands`/`tags`,
    `meta`, `thumbnail_id`, el orden de creación, la idempotencia y la limpieza.
- Datos demo sugeridos (ficticios, a validar con el usuario):
  - Atributos globales:
    - `pa_autor`: Marta Salinas, Kenji Mori, Varios autores, Lucía Ferrer,
      Andrés Vega, Carla Ríos.
    - `pa_idioma`: Español (y opcionalmente Inglés para futuro).
    - `pa_formato`: Tapa blanda, Tapa dura, Edición limitada, Pack 3 libros.
  - Brands (`product_brand`): Ediciones Bruma, Editorial Malecón,
    Archivo Privado, Taller Literario, Editorial Marea, Tecnología Práctica,
    Poesía Viva.
  - Categorías y brands con metadata de presentación (propuesta; ajustar al
    diseño de FRONT-010): `destacado`/`orden` para las 3 categorías y las 7
    editoriales; `color` y `descripcion_corta` solo donde el front los use.
    Imágenes: usar `thumbnail_id` nativo. Faltan assets de categoría/editorial
    en `demos/libreria/images/` (hoy solo hay productos, slides, logos y
    fondos); BACK-008 debe agregarlos con licencia/propiedad confirmada y el
    prompt correspondiente en `DEMO.md`, o dejar el fallback de los repeaters.
  - Tags (`product_tag`): "Novedad", "Recomendado", "Edición limitada" como
    ejemplos de asignación; **sin** metadata SCF en v1. No se usan para filtros.
  - Productos (mismos datos de la propuesta anterior, ahora repartidos entre
    atributos, brand y SCF):
    1. El Arte de la Lectura Crítica — Marta Salinas — Ediciones Bruma —
       978-987-1234-01-7 — 248 páginas — Español — Tapa blanda — Autoayuda.
    2. Viajes por la Filosofía Oriental — Kenji Mori — Editorial Malecón —
       978-987-1234-02-4 — 312 — Español — Tapa blanda — Autoayuda.
    3. Edición Limitada: Cartas — Varios autores — Archivo Privado —
       978-987-1234-03-1 — 180 — Español — Edición limitada — Novelas.
    4. Pack Escritura Creativa — Varios autores — Taller Literario —
       978-987-1234-04-8 — 420 — Español — Pack 3 libros — Autoayuda.
    5. El Enigma de las Mareas Negras — Lucía Ferrer — Editorial Marea —
       978-987-1234-05-5 — 368 — Español — Tapa blanda — Novelas.
    6. Domina Python — Andrés Vega — Tecnología Práctica —
       978-987-1234-06-2 — 520 — Español — Tapa blanda — Autoayuda.
    7. Versos Nocturnos — Carla Ríos — Poesía Viva — 978-987-1234-07-9 — 96 —
       Español — Tapa dura — Poesía.
    8. Manuscritos Recuperados — Varios autores — Ediciones Bruma —
       978-987-1234-08-6 — 640 — Español — Tapa dura — Novelas.
  - Hero 1: eyebrow "Librería independiente"; lead "Novelas, poesía y
    autoayuda seleccionadas por nuestro equipo."; CTA1 "Ver novedades" a
    `/shop/`; CTA2 "Explorar categorías" a `/shop/`.
  - Hero 2: eyebrow "Selección curada"; lead "Literatura premium elegida por
    nuestros libreros."; CTA1 "Ver recomendados" a `/shop/`; CTA2 "Conocer la
    librería" a `/sobre-nosotros/`.
  - Hero 3: eyebrow "Edición limitada"; lead "Tiradas cortas y piezas
    especiales para coleccionistas."; CTA1 "Ver ediciones" a `/shop/`; CTA2
    "Contactanos" a `/contacto/`.
- Hooks/filtros afectados: ninguno de WooCommerce; solo el importer y el
  contrato de datos. La ocultación del tab se implementa en BACK-007, no acá.
  El sanitizado ocurre en la capa de importación. La metadata de términos se
  escribe con `update_field( ..., 'term_' . $term_id )` (SCF 6.8 lo decodifica
  como term; `product_cat_{id}` también funciona por el fallback de taxonomía,
  pero se usa la forma canónica) y `thumbnail_id` con `update_term_meta`.
- Impacto WooCommerce: los productos pasan a tener atributos globales, brand y
  tags; esto hace que el tab "Información adicional" tenga datos, pero BACK-007
  lo oculta. El shop/archivo podrá filtrar por `pa_*`, `product_brand` y
  `product_cat` cuando BACK-014 se implemente; `product_tag` no se promete como
  filtro. La metadata de presentación de términos no altera queries de producto
  ni precios/stock.
- Seguridad: el importer es admin-only (`chow_handle_import_ajax` ya verifica
  nonce `chow_import_demo` y `manage_options`); todos los datos de demo se
  sanitizan antes de guardar (`sanitize_text_field`, `sanitize_title`,
  `wp_kses_post` para descripción de término, `sanitize_textarea_field` para
  descripción corta, HEX validado, `absint` para orden/attachment, booleano para
  destacado); no se confía en entrada de usuario; no se tocan productos sin
  `_demo_id`; no se borran términos globales de usuario.
- Performance: 8 productos × (3 atributos + brand + tags + SCF + términos) es
  insignificante; usar `save()` una vez por producto después de setear todo;
  resolver todos los términos antes del loop de productos (mapa slug → term_id);
  no hacer `get_term_by`/`wp_insert_term` dentro de loops anidados; evitar
  `update_field` por subcampo. Term meta no es autoload; la lectura en home usa
  los helpers de BACK-015 con cache de términos.
- Esfuerzo: M/L (008A sube a M/L por atributos/términos/brand; 008B sigue S;
  008C agrega M por términos + metadata + limpieza). Se puede partir en pedidos
  si se paraleliza, pero comparte archivos y QA.
- Dependencias: BACK-007 para 008A; BACK-010 para 008B; BACK-011 para los datos
  demo de "Cómo elegimos"; BACK-015 para los grupos SCF de término y helpers;
  FRONT-005/FRONT-006/FRONT-010 para la verificación visual.
- Archivos: `demos/importer.php`, `demos/demo-libreria.php`, `demos/DEMO.md`,
  assets nuevos en `demos/libreria/images/` (categorías/editoriales, si se
  aprueban). `acf-json/` lo genera BACK-015 desde el admin, no se escribe a mano.
- Restricciones: no tocar `demos/demo-pasteleria.php` salvo que se decida
  replicar el contrato; no cambiar precios/stock/categorías existentes; no
  pisar términos de usuario ni de otras demos; no duplicar nombre/slug en SCF;
  no duplicar `thumbnail_id` con campos SCF de imagen; no reimportar en
  producción sin backup; no borrar atributos globales; no commitear.
- Criterios de aceptación:
  - Reimportar Librería deja los 8 productos con `pa_autor`, `pa_idioma`,
    `pa_formato`, `product_brand` y tags asignados, y con `isbn`/`paginas` en
    SCF.
  - Los 3 atributos globales, sus términos, las brands y las tags existen y son
    reutilizables; una segunda importación no duplica términos ni metadata.
  - Los términos de categoría/brand tienen `thumbnail_id` (si hay asset) y la
    metadata SCF de presentación; los términos sin metadata no rompen nada.
  - Los archivos de categoría y marca responden; los términos se asignan a los
    productos y las cards/listados los muestran.
  - Al borrar la demo se eliminan solo los términos de demo no usados (count 0,
    sin hijos, no default); los términos/atributos globales de usuario y los de
    otras demos quedan intactos.
  - Productos con `_demo_id` de otra demo o sin `_demo_id` no se modifican.
  - `php -l` OK; logs del importer sin errores ni warnings inesperados;
    `DEMO.md` actualizado con el contrato de términos, orden y limpieza.
  - La demo se ve con datos en la ficha, el hero y la home (cuando
    FRONT-005/006/010 estén).
- Resolución: — (análisis ampliado con términos WC + SCF el 2026-11-07; sin
  implementación todavía).
- Resolución 008C (2026-11-07) — términos WC + metadata de presentación:
  - Estado: **008C implementado**. 008A (`attributes` `pa_*` + `detalles_libro`)
    y 008B (hero) siguen pendientes y no se tocaron.
  - `demos/demo-libreria.php`:
    - 3 categorías existentes con `meta` (`descripcion_corta`, `color`,
      `destacado`, `orden`). `description` sigue siendo la descripción del
      término WC.
    - `brands`: 7 editoriales ficticias consistentes con BACK-008A (Ediciones
      Bruma, Editorial Malecón, Editorial Marea, Archivo Privado, Taller
      Literario, Tecnología Práctica, Poesía Viva), con `name`, `slug`,
      `description` y `meta`.
    - `tags`: Novedad, Recomendado, Edición limitada y Premio (sin SCF).
    - Cada producto declara `brand` y `tags` además de su `category`.
    - Sin assets de categoría/editorial: no se declara `meta.thumbnail` y no se
      inventan imágenes.
  - `demos/importer.php`:
    - Helpers nuevos: `chow_apply_term_presentation()`,
      `chow_update_existing_term()`, `chow_ensure_demo_term()`,
      `chow_create_brands()`, `chow_create_tags()`,
      `chow_assign_product_taxonomies()` y `chow_delete_demo_terms()`.
    - Términos por `slug`; no se renombran términos existentes. `description`
      se actualiza solo si el término es de la demo o está vacía; la metadata
      se reescribe solo en términos de la demo y en términos de usuario solo se
      completan valores vacíos.
    - Metadata escrita con `update_term_meta()` usando el nombre del campo SCF
      (`descripcion_corta`, `color`, `destacado`, `orden`). BACK-015 lee con
      `get_term_meta()`; no depende de SCF activo. `thumbnail_id` nativo solo se
      escribe si el demo declara un asset existente.
    - Solo los términos creados por la demo llevan `_demo_id`; los reutilizados
      de usuario no se marcan.
    - Asignación: categoría con `wp_set_post_terms()` (comportamiento previo),
      editorial con `WC_Product::set_brand_ids()` + `save()` (guard
      `method_exists`, fallback `wp_set_object_terms()`), tags con
      `wp_set_object_terms()`.
    - Productos existentes con `_demo_id` de la demo: se reasignan términos.
      Productos sin `_demo_id` o de otra demo no se modifican.
    - Limpieza: `chow_clear_demo_content()` llama a `chow_delete_demo_terms()`
      después de borrar productos. Solo borra términos con `_demo_id` de la
      demo, `count === 0` tras recalcular, sin objetos asociados (protege
      borradores), sin hijos y que no sean el término por defecto
      (`default_product_cat`). No borra definiciones de atributos, términos de
      usuario ni de otras demos.
    - `chow_delete_existing_products()` no se modificó.
  - `demos/DEMO.md`: contrato `categories`/`brands`/`tags` + `meta`, orden de
    importación, idempotencia y limpieza.
  - Verificación: `php -l` OK en `demos/importer.php` y
    `demos/demo-libreria.php`; validación estática del contrato. No se
    reimportó, no se ejecutó el importer ni `chow_delete_existing_products()`,
    no se borraron productos/términos, no se tocó front ni `acf-json/`, sin
    commits.
  - Pendiente: 008A (atributos globales `pa_*`, términos y `detalles_libro`),
    008B (hero), FRONT-010 y una reimportación controlada con backup para QA
    visual.

### BACK-009 — Bug badge bestseller
- Estado: pendiente
- Origen: chow-lead
- Destino: chow-backend
- Área: BACK
- Prioridad: media
- ¿Bloquea?: no
- Objetivo: Alinear la clave de meta del badge bestseller entre el importer y
  la card, definir la clave canónica, migrar el meta existente y documentar.
- Contexto: `woocommerce/loop/card-classic.php` L28 lee
  `get_post_meta(..., 'bestseller', true)`; `demos/importer.php` L1066-1068
  escribe `_bestseller` = `yes`; `demo-libreria.php` producto 5 declara
  `'bestseller' => true`. El badge no se ve en la demo. `card-flip.php` y
  `card-hover_visual.php` no renderizan badges; solo `card-classic.php`.
- Datos y decisión:
  - Clave canónica recomendada: **`_bestseller`** (meta protegida, oculta del
    editor de campos personalizados; ya la escribe el importer).
  - Helper `chow_is_bestseller( int $product_id ): bool` que lea `_bestseller` y,
    como fallback de compatibilidad, `bestseller`; aceptar `yes`, `1`, `true`.
    Usarlo en `card-classic.php` y en cualquier card futura.
  - Migración: función one-shot `chow_migrate_bestseller_meta()` en
    `after_switch_theme` (o admin init con option de versión) que copie
    `bestseller` a `_bestseller` si falta y elimine la clave legacy después de
    copiar. Rollback seguro: el helper sigue leyendo ambas claves.
  - Importer: para productos de demo, escribir `_bestseller` y borrar
    `bestseller`; si `bestseller` es false, borrar ambas. Idempotente en
    reimport.
- Hooks/filtros afectados: solo lectura de meta en la card; sin hooks WC nuevos.
- Impacto WooCommerce: solo presentación de badges en loop; no toca precios,
  stock, carrito ni single.
- Seguridad: lectura de meta sin entrada de usuario; comparar con
  `wc_string_to_bool` o `in_array`; no hay nonce/capability adicional.
- Performance: una lectura de meta por card (ya existe); sin query extra.
- Esfuerzo: S.
- Dependencias: ninguna; puede ejecutarse primero como quick win. Si se quiere
  badge en la ficha, coordinar con FRONT (el prototipo no lo incluye).
- Archivos: `woocommerce/loop/card-classic.php`, `demos/importer.php`,
  `demos/demo-libreria.php` (si se cambia la clave demo), `functions.php`
  (helper/migración).
- Restricciones: no tocar CSS de badges; no agregar el badge a la ficha sin
  pedido; no romper sitios con la clave legacy.
- Criterios de aceptación:
  - Producto 5 muestra "Bestseller" en shop y relacionados después de reimportar.
  - Un producto con `bestseller` legacy también lo muestra (compatibilidad).
  - Sin notices; `php -l` OK; sin badges duplicados.
  - Migración documentada con rollback.
- Resolución: — (análisis previo; implementación pendiente de aprobación).

### BACK-010 — Hero slider: campos SCF para eyebrow, lead y CTAs
- Estado: pendiente
- Origen: chow-lead
- Destino: chow-backend
- Área: BACK
- Prioridad: alta
- ¿Bloquea?: sí (bloquea FRONT-006 y BACK-008/008B)
- Objetivo: Agregar al `group_slider_home` los campos por slide `eyebrow`
  (text), `lead` (textarea) y dos CTAs (texto + URL), manteniendo compatibilidad
  con `texto` y `link`.
- Contexto: `acf-json/group_slider_home.json` define cinco grupos
  `slider_1..slider_5`, cada uno con `imagen`, `texto`, `link`, más
  `mostrar_slider_tienda`. `home/slide.php` imprime un `<h1>` con `texto` y
  envuelve todo el slide en un `<a>` con `link`. El prototipo `libreria-home`
  pide eyebrow, título, lead y dos CTAs. El render es FRONT; acá solo se
  entregan los datos y el contrato.
- Datos:
  - Campos por slide: `eyebrow` (text, maxlength 60), `lead` (textarea, rows 3,
    maxlength 220), `cta_primario_texto` (text), `cta_primario_url` (url),
    `cta_secundario_texto` (text), `cta_secundario_url` (url).
  - Field keys propuestos: `field_slider_N_eyebrow`, `field_slider_N_lead`,
    `field_slider_N_cta_primario_texto`, etc. Mantener `field_texto_slide_N` y
    `field_link_slide_N` existentes.
  - Compatibilidad: `texto` sigue siendo el título; `link` sigue siendo la URL
    del slide y fallback del CTA primario. No repurposar `texto` como lead.
- Hooks/filtros afectados: ninguno; solo opciones SCF. `home/slide.php` lee el
  grupo con `get_field('slider_N', 'option')`.
- Impacto WooCommerce: ninguno.
- Seguridad: textos con `sanitize_text_field`/`sanitize_textarea_field` al
  guardar; URLs con `esc_url_raw` al guardar y `esc_url` al imprimir (front);
  sin HTML en lead/eyebrow.
- Performance: opciones existentes; no agrega queries por slide más allá del
  `get_field` actual. Sin autoload nuevo relevante.
- Esfuerzo: S/M (grupo + sync + contrato + importer 008B).
- Dependencias: BACK-008B para datos demo; FRONT-006 para markup. Prerrequisito
  SCF activo (ver BACK-007).
- Contrato para el front:
  - `$slide['texto']` = título; `$slide['eyebrow']`; `$slide['lead']`;
    `$slide['link']` = URL legacy/fallback.
  - `$slide['cta_primario_texto']`, `$slide['cta_primario_url']`,
    `$slide['cta_secundario_texto']`, `$slide['cta_secundario_url']`.
  - Fallbacks: si `cta_primario_url` está vacío, usar `link`; si
    `cta_primario_texto` está vacío, no imprimir botón; si faltan los secundarios,
    no imprimir botón; si `eyebrow`/`lead` están vacíos, no imprimir wrapper.
  - No anidar `<a>`: el slide actual envuelve todo en un `<a>`; el front debe
    reestructurar para que los CTAs sean enlaces válidos.
- Archivos: `acf-json/group_slider_home.json` (sync desde admin),
  `demos/importer.php` (008B), `home/slide.php` (solo lectura; lo modifica
  FRONT-006).
- Restricciones: no tocar `home/slide.php` en backend; no cambiar la cantidad de
  slides (5); no romper `mostrar_slider_tienda`; no editar el JSON a mano.
- Criterios de aceptación:
  - Los campos aparecen en Slider Home para los 5 slides.
  - Sitios existentes con solo `texto`/`link` siguen renderizando sin errores.
  - Los slides 1-3 de la demo tienen eyebrow/lead/CTAs; 4-5 vacíos.
  - `php -l`; sync SCF; contrato documentado.
- Resolución: — (análisis previo; implementación pendiente de aprobación).

### BACK-011 — Home "Cómo elegimos" (`.chow-value-card`)
- Estado: pendiente
- Origen: chow-lead
- Destino: chow-backend
- Área: BACK
- Prioridad: media
- ¿Bloquea?: no (bloquea FRONT-007 si se aprueba)
- Objetivo: Decidir la fuente de datos de la sección "Cómo elegimos" y exponer
  las 3 tarjetas (título + texto) sin hardcodear copy de negocio.
- Contexto: `.chow-value-card` existe solo en CSS y no tiene uso en PHP. El
  prototipo `libreria-home` la usa para 3 tarjetas institucionales. Hoy
  `group_contenido_home` no tiene un campo para esto.
- Opciones:
  - **Recomendada: SCF repeater** en `group_contenido_home` (option page
    Contenido Home): `valores` repeater con `titulo` (text) y `texto`
    (textarea); opcional `icono` (image/select) en una segunda iteración.
    Ventaja: el theme se vende a distintas librerías y el copy institucional
    debe ser editable sin código. Fallback: si el repeater está vacío, no
    renderizar la sección (sin copy hardcodeado en producción). La demo llena 3
    ítems.
  - Alternativa: texto estático en la plantilla (decisión front). Válida solo si
    la sección es exclusiva de la demo y no se quiere configurar por cliente; no
    recomendada para un theme vendible.
- Hooks/filtros afectados: ninguno; `indexplantilla-page.php` incluye el
  template part. La ubicación exacta (después de productos/categorías, antes de
  editoriales/newsletter) la decide FRONT-007.
- Impacto WooCommerce: ninguno.
- Seguridad: `titulo` con `esc_html`; `texto` con `wp_kses_post` solo si se
  permite HTML básico, si no `esc_html`; sin HTML crudo; SCF admin.
- Performance: un option field; insignificante.
- Esfuerzo: S/M (SCF + demo + template part). Si se decide estático: S (solo
  front).
- Dependencias: ninguna para el modelo de datos; BACK-008 consume el campo para
  los datos demo; FRONT-007 para markup/CSS/ubicación.
- Archivos: `acf-json/group_contenido_home.json` (sync desde admin),
  `home/valores.php` (nuevo template part), `indexplantilla-page.php` (front),
  `demos/demo-libreria.php` (datos demo, junto con BACK-008).
- Restricciones: no hardcodear el copy; no tocar el CSS de `.chow-value-card`
  (front); no agregar iconos si no están en el prototipo.
- Criterios de aceptación:
  - Repeater editable con 3 ítems; sección oculta si está vacía.
  - Sin copy de negocio hardcodeado en PHP.
  - `php -l`; sync SCF; demo con 3 tarjetas.
- Resolución: — (análisis previo; implementación pendiente de aprobación).

### BACK-012 — Consulta por producto con contexto
- Estado: pendiente
- Origen: chow-lead
- Destino: chow-backend
- Área: BACK
- Prioridad: media
- ¿Bloquea?: no
- Objetivo: Incluir el producto (ID, nombre, slug/URL) en el envío del
  formulario global de consulta sin duplicar formularios CF7.
- Contexto: `formulario_producto` es un shortcode CF7 global en SCF opciones;
  `contactoproductos.php` lo renderiza en todas las fichas desde
  `woocommerce_after_single_product_summary` prioridad 16. El formulario de la
  demo no tiene campos ocultos ni tokens de producto en el mail.
- Opciones:
  - **Recomendada: campo oculto + filtro de CF7.** Agregar al formulario
    `[hidden producto_id]`, `[hidden producto_nombre]`, `[hidden producto_slug]`,
    `[hidden producto_url]`; poblarlos con `wpcf7_form_hidden_fields` (o
    `wpcf7_form_tag`) solo cuando `is_product()` y el formulario sea el
    configurado en `formulario_producto`. Para no afectar otros formularios,
    agregar el filtro dentro de `chow_formulario_productos()` antes del
    `do_shortcode` y quitarlo después. Valores: `get_the_ID()` (absint),
    `get_the_title()` (sanitize_text_field), `get_post_field('post_name')`,
    `get_permalink()` (esc_url_raw). En el mail, agregar
    `Producto: [producto_nombre] (#[producto_id])` y `URL: [producto_url]`.
  - Alternativa simple: usar los special mail tags de CF7 `[_post_title]` y
    `[_post_url]` en el cuerpo del mail; no requiere tocar el formulario, pero
    no incluye ID/slug. Documentar como fallback.
  - No recomendado: un formulario CF7 por producto (duplicación y
    mantenimiento).
- Hooks/filtros afectados: `wpcf7_form_hidden_fields` / `wpcf7_form_tag` (CF7),
  `woocommerce_after_single_product_summary` (ya existe). No tocar el loop.
- Impacto WooCommerce: solo ficha; no carrito/checkout.
- Seguridad: los campos ocultos son editables por el usuario; **no** usarlos
  para precios, permisos ni lógica de negocio. Validar `producto_id` con
  `wc_get_product()`/`absint`; sanitizar nombre/slug/URL; CF7 ya maneja nonce y
  validación; no exponer datos privados. Si el ID no es válido, dejar el campo
  vacío o descartarlo, no bloquear el envío.
- Performance: una consulta de producto por envío; insignificante.
- Esfuerzo: S/M (filtro + actualización del formulario demo y del mail del
  importer).
- Dependencias: ninguna funcional; coordinar con BACK-008 porque el formulario
  demo está en `demo-libreria.php` y el mail se define en el importer.
- Archivos: `contactoproductos.php` o `functions.php` (filtro),
  `demos/demo-libreria.php` (form_tag del formulario "Contacto Productos
  Librería"), `demos/importer.php` (mail body), `demos/DEMO.md`.
- Restricciones: no duplicar formularios; no cambiar el shortcode global; no
  tocar el CSS del formulario (front); no confiar en los campos ocultos.
- Criterios de aceptación:
  - En una ficha, el mail incluye nombre/ID/URL del producto; en otras páginas
    los campos quedan vacíos o no se imprimen.
  - El formulario sigue siendo uno solo y reutilizable.
  - Sanitización/validación documentadas; `php -l`; envío de prueba en local.
- Resolución: — (análisis previo; implementación pendiente de aprobación).

### BACK-013 — Relacionados: cantidad/columnas
- Estado: pendiente
- Origen: chow-lead
- Destino: chow-backend
- Área: BACK
- Prioridad: baja
- ¿Bloquea?: no
- Objetivo: Verificar si hace falta un filtro para mostrar 3 relacionados en 3
  columnas como el prototipo, o si el default de WooCommerce alcanza.
- Contexto: `functions.php` mueve `woocommerce_output_related_products` de
  `woocommerce_after_single_product_summary` (20) a
  `woocommerce_after_single_product` (L250-253). El default de WC es
  `posts_per_page` 3 y `columns` 3; la demo muestra 2 porque solo hay 2
  productos relacionados por categoría. El prototipo asume 3; un filtro no
  inventa un tercer producto.
- Análisis:
  - Si la QA confirma que el default ya es 3/3, no hacer nada (preferible).
  - Si hace falta forzarlo:
    `add_filter('woocommerce_output_related_products_args', ...)` con
    `posts_per_page = 3`, `columns = 3`; el `columns` es un loop prop y el grid
    visual puede requerir CSS (FRONT).
  - No tocar `woocommerce_output_related_products` ni el orden; el hook ya está
    movido.
- Hooks/filtros afectados: `woocommerce_output_related_products_args` (solo si
  se agrega).
- Impacto WooCommerce: solo relacionados; no carrito/checkout.
- Seguridad: sin entrada de usuario.
- Performance: sin cambios; el query de relacionados ya existe.
- Esfuerzo: XS/S (verificación; filtro mínimo).
- Dependencias: ninguna; si se necesita grid de 3 columnas, FRONT.
- Archivos: `functions.php` (solo si se agrega el filtro).
- Restricciones: no cambiar el orden de relacionados ni el hook; no tocar cards.
- Criterios de aceptación:
  - Verificado en runtime el número/columnas actuales.
  - Si se agrega el filtro: hasta 3 relacionados en 3 columnas cuando existan;
    sin cambios si el default ya cumple.
  - `php -l`.
- Resolución: — (análisis previo; implementación pendiente de aprobación).

### BACK-014 — Backlog: filtros de archivo con modelo global
- Estado: pendiente
- Origen: chow-lead
- Destino: chow-backend
- Área: BACK
- Prioridad: baja
- ¿Bloquea?: no
- Objetivo: Registrar el análisis de filtros y de presentación de archivo una
  vez definido el modelo global de datos; no implementar hasta que el front
  diseñe la superficie de archivo.
- Contexto: el modelo de BACK-007 ya separa lo filtrable (atributos globales,
  `product_brand`, `product_cat`, precio/stock/rating) de lo que solo se muestra
  (ISBN/páginas en SCF). BACK-015 agrega metadata de presentación a los términos
  (color, descripción corta, destacado, orden) sin convertirla en filtro. Esto
  habilita filtros nativos sin meta queries, pero la UI de archivo no está
  diseñada. El brief 7.2 lista filtros como candidatos.
- Filtros previstos:
  | Filtro | Fuente | Implementación nativa | Notas |
  |---|---|---|---|
  | Género | `product_cat` | Widget/bloques de categorías | Ya existe; el archivo de categoría puede usar la metadata de BACK-015 (imagen nativa, color, descripción corta) en el encabezado. |
  | Editorial | `product_brand` | `WC_Widget_Brand_Nav` o bloque `ProductFilterTaxonomy` con `product_brand` | Archivo nativo de marca; `thumbnail_id` nativo para el logo, metadata de BACK-015 para el encabezado. |
  | Autor | `pa_autor` | Widget "Filter Products by Attribute" (`woocommerce_layered_nav`) / bloque `ProductFilterAttribute` | Sin archivo de autor por ahora (`has_archives` false). |
  | Idioma | `pa_idioma` | Mismo widget/bloque de atributo | Términos globales. |
  | Formato | `pa_formato` | Mismo widget/bloque de atributo | Términos globales. |
  | Tags | `product_tag` | **No prometido** | Taxonomía global con archivo, pero el layered nav nativo no la trata igual que los atributos; si se necesita, evaluar widget propio o mover el dato a un atributo. No incluir en el MVP. |
  | Precio | WooCommerce | `WC_Widget_Price_Filter` / `ProductFilterPrice` | Nativo. |
  | Stock | WooCommerce | `ProductFilterStock` (bloque) o estado nativo | Verificar widget clásico. |
  | Valoraciones | WooCommerce | `WC_Widget_Rating_Filter` / `ProductFilterRating` | Nativo. |
- Presentación de archivo (no es filtro):
  - `product_cat`: imagen nativa (`thumbnail_id`), `descripcion_corta`, `color`,
    `destacado`, `orden` desde BACK-015; el front decide si los usa en el hero
    del archivo.
  - `product_brand`: logo nativo (`thumbnail_id`), `descripcion_corta`, `color`,
    `destacado`, `orden`; el archivo de marca ya existe.
  - `product_tag`: sin metadata SCF en v1; si el archivo de tag necesita
    encabezado, evaluar un grupo mínimo después de que el front lo pida.
  - Los helpers de lectura son de BACK-015; BACK-014 no duplica queries ni
    guarda datos de presentación.
- Widgets vs bloques:
  - El theme es clásico y usa el `archive-product` por defecto (el override del
    theme está desactivado con sufijo `--`). La superficie de archivo debe
    definirse primero: sidebar/widget area existente (`id-nueva-zona`) o una
    barra de filtros propia en la plantilla.
  - Widgets clásicos: Layered Nav (atributos/taxonomías), Price, Rating, Brand
    Nav/Thumbnails/Description. Son la opción de menor esfuerzo si el archivo
    mantiene el layout clásico. Para stock no hay widget clásico en el listado
    actual: usar `ProductFilterStock` o un control propio si se necesita.
  - Bloques: `ProductFilters`, `ProductFilterTaxonomy`,
    `ProductFilterAttribute`, `ProductFilterPrice`, `ProductFilterRating`,
    `ProductFilterStock`, `ActiveFilters`. Requieren una plantilla/área que los
    renderice y pueden necesitar estilos del front.
  - No implementar ambos; elegir uno según la superficie que diseñe el front y
    documentar la decisión.
- Autor: migración futura:
  - Si se quieren páginas de archivo de autor con SEO, evaluar una taxonomía
    propia `autor` (pública, con rewrite y archivo) y migrar los términos de
    `pa_autor`; no se hace ahora.
  - Alternativa: activar `has_archives` en `pa_autor`; tiene limitaciones de
    URL/SEO y no se recomienda como primer paso.
- Hooks/filtros afectados (si se implementa): `woocommerce_product_query`/
  `pre_get_posts` para ajustes finos, o solo la configuración de widgets/bloques.
  No crear meta queries para ISBN/páginas.
- Impacto WooCommerce: archivo/shop; no carrito/checkout. Los filtros nativos
  usan `WC_Query` y taxonomías indexadas.
- Seguridad: los filtros son de lectura; escapar labels/URLs; no confiar en
  `$_GET` sin sanitizar si se agrega lógica propia; los widgets/bloques ya
  manejan nonce/validación cuando corresponde.
- Performance: taxonomías indexadas; evitar queries por producto; cachear
  conteos de términos si se muestra la cantidad. El precio y rating usan lookups
  de WC.
- Esfuerzo: L (UI + backend + QA), menor si el front resuelve la superficie con
  widgets nativos.
- Dependencias: BACK-007 (modelo global), BACK-008A (datos demo para probar) y
  BACK-015 (metadata de presentación de términos); FRONT debe diseñar la
  superficie de archivo antes de implementar.
- Otros candidatos del brief 7.2 (sin cambios de alcance):
  | Candidato | Clasificación | Esfuerzo | Recomendación |
  |---|---|---|---|
  | % de ahorro en ficha/cards | BACK-lógica + FRONT | S | Helper `chow_get_discount_percentage()`; usar solo si el diseño lo pide. |
  | Badge "Novedad" por fecha | BACK-lógica + FRONT | S/M | Helper con umbral filtrable (`chow_new_product_days`); no hay campo nuevo. |
  | Imágenes de categoría | BACK-datos + FRONT | M | Usar `thumbnail_id` nativo de `product_cat` (BACK-015); fallback a placeholder; no cambia queries. No duplicar con un campo SCF. |
  | Sección de autores | BACK-datos + FRONT | L | Requiere CPT/taxonomía y archivos; no aprobado. |
  | Tab "Información adicional" | BACK-datos + FRONT | — | Resuelto en BACK-007: se oculta con `woocommerce_product_tabs` y el panel unificado reemplaza el tab. |
- Archivos: ninguno por ahora. Cuando se apruebe: plantilla de archivo/área de
  filtros (front), `functions.php`/`inc/` si hace falta un ajuste de query, y
  documentación.
- Restricciones: no implementar filtros "por si acaso"; no usar SCF para
  filtrables; no prometer filtros en la demo/FAQ sin backend; no crear una
  taxonomía de autor en esta iteración.
- Criterios de aceptación:
  - Modelo global documentado y coherente con BACK-007/BACK-015.
  - Decisión widgets vs bloques documentada antes de implementar.
  - `product_tag` marcado explícitamente como no filtrable en el MVP; no se
    promete filtro de tags en la demo/FAQ.
  - Presentación de archivo (imagen/logo/color/descripción) separada del filtrado
    y alimentada por BACK-015.
  - Migración de autor registrada como decisión futura.
  - Sin cambios de código en esta pasada.
- Resolución: — (backlog reformulado con términos y límites de tags el
  2026-11-07; no comprometido).

### FRONT-005 — Ficha: presentación de "Detalles del libro"
- Estado: pendiente
- Origen: chow-backend
- Destino: chow-frontend
- Área: FRONT
- Prioridad: alta
- ¿Bloquea?: no (depende de BACK-007)
- Objetivo: Crear/ajustar el template part y los estilos del panel "Detalles del
  libro" usando el helper/contrato de BACK-007.
- Contexto: prototipo `prototypes/libreria-producto/index.html` (bloque
  "Detalles del libro", `.chow-details`). El prototipo usa placeholders
  "Pendiente de dato" solo porque no hay datos; en producción se omiten los
  campos vacíos y el panel se oculta si no hay ninguno. El modelo de datos cambió:
  el backend lee autor/idioma/formato de atributos globales `pa_*`, editorial de
  `product_brand` e ISBN/páginas de SCF. El contrato de datos **no cambia**
  (`autor`, `editorial`, `isbn`, `paginas`, `idioma`, `formato`); el front no debe
  asumir el origen. El backend oculta el tab nativo "Información adicional" vía
  `woocommerce_product_tabs` y renderiza el panel unificado en
  `woocommerce_after_single_product_summary` prioridad 12. El front no debe crear
  un tab propio ni leer meta/atributos por su cuenta.
- Archivos: `template-parts/producto/detalles-libro.php` (o el que defina
  BACK-007), `assets/css/chow-wc.css` / `chow-components.css`.
- Restricciones: no tocar SCF, importer, hooks ni `woocommerce_product_tabs`; usar
  el helper; sin placeholders en producción; sin `!important`; tokens
  `var(--chow_*)`.
- Criterios de aceptación: panel fiel al prototipo en desktop/tablet/mobile;
  filas vacías omitidas; panel no renderizado si todo está vacío; labels
  accesibles; contraste AA; sin scroll horizontal; el tab nativo "Información
  adicional" no debe quedar visible.
- Resolución: —

### FRONT-006 — Home: markup del hero con eyebrow, lead y dos CTAs
- Estado: pendiente
- Origen: chow-backend
- Destino: chow-frontend
- Área: FRONT
- Prioridad: alta
- ¿Bloquea?: no (depende de BACK-010)
- Objetivo: Actualizar `home/slide.php` para renderizar eyebrow, título, lead y
  CTAs primario/secundario con los fallbacks del contrato, sin romper el
  carrusel.
- Contexto: prototipo `libreria-home` (hero). El slide actual envuelve todo en
  un `<a class="carousel-item">`; si se agregan CTAs como enlaces dentro, se
  producen anchors anidados inválidos. Hay que reestructurar el slide (por
  ejemplo, `<div class="carousel-item">` + fondo + contenido) y dejar los CTAs
  como enlaces independientes. Mantener `.carousel-item`, el fondo, los
  controles y la altura existente.
- Archivos: `home/slide.php`, CSS del hero.
- Restricciones: no tocar SCF/importer; no anidar `<a>`; no romper Bootstrap
  carousel; no cambiar la cantidad de slides; sin `!important`.
- Criterios de aceptación: eyebrow/lead/2 CTAs cuando hay datos; un CTA si no
  hay secundario; fallback de URL a `link`; sin botones vacíos; responsive;
  foco visible; `php -l`.
- Resolución: —

### FRONT-007 — Home: sección "Cómo elegimos" con `.chow-value-card`
- Estado: pendiente
- Origen: chow-backend
- Destino: chow-frontend
- Área: FRONT
- Prioridad: media
- ¿Bloquea?: no (depende de BACK-011)
- Objetivo: Crear el template part `home/valores.php` y los estilos de las 3
  tarjetas; incluirlo en `indexplantilla-page.php` en la posición del prototipo.
- Contexto: prototipo `libreria-home` (bloque "Cómo elegimos"). `.chow-value-card`
  ya existe en CSS. El copy viene del repeater SCF de BACK-011; si está vacío,
  no se renderiza la sección.
- Archivos: `home/valores.php`, `indexplantilla-page.php`, CSS.
- Restricciones: no tocar SCF; no hardcodear copy; sin `!important`; usar
  `.chow-value-card` y tokens; no agregar iconos si no están en el prototipo.
- Criterios de aceptación: 3 tarjetas en desktop, apiladas en mobile; sección
  oculta si no hay datos; contraste/foco; sin scroll horizontal; `php -l`.
- Resolución: —

### FRONT-008 — Home: newsletter en mobile y editoriales
- Estado: pendiente
- Origen: chow-backend
- Destino: chow-frontend
- Área: FRONT
- Prioridad: media
- ¿Bloquea?: no
- Objetivo: Resolver los dos AJUSTE de home que dependen de decisión visual:
  mostrar el newsletter en mobile como el prototipo (hoy `home/news.php` usa
  `d-none d-lg-flex`) y definir el estado vacío/placeholders de editoriales
  (`home/clientes.php`).
- Contexto: BACK-004 ya eliminó el `display:flex !important` que pisaba
  `d-none d-lg-flex`; el newsletter sigue oculto <992px. El prototipo lo muestra
  siempre. Editoriales usa `carrusel_logos`; si no hay logos, hoy no imprime
  nada (correcto) y el prototipo usa placeholders.
- Archivos: `home/news.php`, `home/clientes.php`, CSS.
- Restricciones: no tocar PHP de lógica ni SCF; no romper el layout de la demo;
  no inventar logos de terceros; sin `!important`.
- Criterios de aceptación: newsletter usable en 390/768/992 sin overflow (o
  decisión documentada de mantenerlo oculto); editoriales sin imágenes rotas;
  capturas de los 3 viewports.
- Resolución: —

### FRONT-009 — Ficha: breadcrumb, summary, tabs, badges y relacionados
- Estado: pendiente
- Origen: chow-backend
- Destino: chow-frontend
- Área: FRONT
- Prioridad: media
- ¿Bloquea?: no
- Objetivo: Integrar los AJUSTE visuales restantes de la ficha del prototipo:
  `.chow-breadcrumb`, panel de compra (eyebrow de categoría, precio, stock,
  cantidad, CTA, meta, compartir), tabs Descripción/Valoraciones, badges y
  grilla de relacionados.
- Contexto: los datos ya existen (categoría, precio, stock, tabs, relacionados).
  La ficha no debe recibir `chow-product-card-01` (BACK-006 hecho). El
  breadcrumb de WooCommerce no usa `.chow-breadcrumb`; si hace falta un filtro
  PHP (`woocommerce_breadcrumb_defaults`) o un override, coordinar con
  BACK antes de tocar templates de WooCommerce.
- Archivos: CSS de la ficha, `woocommerce/content-single-product.php` solo si se
  acuerda con BACK; `woocommerce/loop/card-classic.php` no se toca.
- Restricciones: no tocar lógica de WooCommerce, SCF, importer ni `functions.php`;
  no cambiar el contrato de datos; sin `!important`; no romper carrito/checkout.
- Criterios de aceptación: ficha fiel al prototipo en 390/768/992/1440;
  breadcrumb con la clase/token; tabs operables por teclado; badges AA;
  relacionados con el ancho correcto; sin scroll horizontal; capturas.
- Resolución: —

### BACK-015 — SCF term meta ↔ taxonomías WC (product_cat, product_brand, product_tag)
- Estado: hecho (implementado 2026-11-07; pendiente verificación en pantallas de admin con sesión)
- Origen: chow-lead
- Destino: chow-backend
- Área: BACK
- Prioridad: media/alta
- ¿Bloquea?: sí (BACK-008A/008C y FRONT-010)
- Objetivo: Definir la metadata de presentación de los términos WC y los helpers
  de lectura, para que la home, los archivos y las cards usen los términos como
  fuente única y no listas manuales duplicadas.
- Principio acordado:
  - **WooCommerce = identidad, jerarquía y filtrado.** `product_cat`,
    `product_brand` y `product_tag` son la fuente de verdad del nombre, slug,
    descripción, archivo y filtros.
  - **SCF = presentación del término.** Solo datos que WC no tiene: color,
    descripción corta, destacado y orden. Imágenes/logos usan el
    `thumbnail_id` nativo de WooCommerce, que ya tiene UI en el admin de
    categorías y marcas.
  - **No duplicar.** No guardar nombre/slug en SCF; no duplicar un dato de
    producto entre SCF y atributo WC; no duplicar `thumbnail_id` con
    `imagen_categoria`/`logo_editorial` salvo que sea una imagen distinta con
    propósito documentado.
  - **Fallback.** Los repeaters `carrusel_productos_destacados` y
    `carrusel_logos` se mantienen como fallback; no se eliminan en esta etapa.
- Contexto verificado:
  - `acf-json/` no tiene ningún grupo con location de término; solo grupos de
    opciones, página flexible y producto (BACK-007).
  - SCF 6.8 soporta location `taxonomy == product_cat` y `taxonomy ==
    product_brand` (`ACF_Location_Taxonomy`). `update_field()` acepta
    `'term_' . $term_id`; `acf_decode_post_id()` también resuelve
    `product_cat_{id}` por el fallback de taxonomía, pero se usa `term_{id}`.
  - WooCommerce 10.5.1 registra `product_brand` y ya usa `thumbnail_id` para la
    imagen de marca (`wc_get_brand_thumbnail_url()`) y para la imagen de
    categoría (`class-wc-admin-taxonomies.php`). No hace falta un campo SCF de
    imagen.
  - `chow_create_categories()` solo crea/reutiliza categorías por slug y no
    actualiza metadata; los términos creados por la demo se marcan con
    `_demo_id`, los existentes no.
  - `home/carrusel-grid.php` lee `carrusel_productos_destacados`;
    `home/clientes.php` lee `carrusel_logos`; `.chow-image-grid` y
    `.chow-image-card` existen; `.chow-logo-strip` no existe todavía.
- Modelo de datos:
  | Dato | Fuente | ¿SCF? | Notas |
  |---|---|---|---|
  | Nombre, slug, descripción, jerarquía, archivo | WC (`product_cat`, `product_brand`, `product_tag`) | No | Identidad; no duplicar. |
  | Imagen de categoría | `thumbnail_id` (term meta nativo WC) | No | Ya existe UI en WC; helper lo lee. |
  | Logo de editorial | `thumbnail_id` (term meta nativo WC) | No | `wc_get_brand_thumbnail_url()` ya lo usa. |
  | Descripción corta para cards/home | SCF term `descripcion_corta` | Sí | Opcional; si no se usa, no se crea. |
  | Color de acento | SCF term `color` | Sí | `color_picker`, sin opacidad; validar HEX. |
  | Destacado | SCF term `destacado` | Sí | `true_false`; alimenta `chow_get_featured_terms()`. |
  | Orden | SCF term `orden` | Sí | `number`; ordena home/archivo; no confundir con `menu_order` de producto. |
  | Icono | SCF term `icono` | Opcional | Solo si FRONT-010 lo pide; `select` con allowlist o `text`; no crear si no se usa. |
  | Tags | `product_tag` | No en v1 | Asignación y archivo; sin metadata SCF ni filtro prometido. |
- Grupos SCF propuestos (crear en admin y sincronizar; no editar JSON a mano):
  - `group_cat_presentacion` / name `cat_presentacion`, location
    `taxonomy == product_cat`:
    - `descripcion_corta` (textarea, rows 3, maxlength 220,
      `field_cat_descripcion_corta`).
    - `color` (color_picker, `enable_opacity` 0, return string,
      `field_cat_color`).
    - `destacado` (true_false, default 0, `field_cat_destacado`).
    - `orden` (number, min 0, step 1, default 0, `field_cat_orden`).
    - `icono` (select/text) solo si FRONT-010 confirma uso; si no, omitir.
  - `group_brand_presentacion` / name `brand_presentacion`, location
    `taxonomy == product_brand`: mismos campos con prefijo `field_brand_*`.
  - `product_tag`: **sin grupo en v1.** Si el archivo de tag necesita
    encabezado, crear después un grupo mínimo con `descripcion_corta`,
    `destacado`, `orden` y `color`; no imágenes.
  - Un grupo por taxonomía (no un grupo con location OR) para no mostrar campos
    vacíos ni mezclar labels de categoría/editorial. Los JSON resultantes son
    `acf-json/group_cat_presentacion.json` y
    `acf-json/group_brand_presentacion.json`, generados por el sync.
  - No crear `imagen_categoria` ni `logo_editorial` en v1: duplicarían
    `thumbnail_id`. Si el diseño pide una imagen de tarjeta distinta de la
    nativa, crear `imagen_tarjeta`/`logo_tarjeta` con propósito explícito y
    helper con prioridad documentada.
- Helpers de lectura (en `functions.php` o `inc/term-fields.php`; prefijo `chow_`):
  - `chow_get_term_field( $term, string $field, $default = '' )` (devuelve
    `mixed`; no declarar `: string` porque `destacado`/`orden` son tipados)
    - Acepta `WP_Term|int`; resuelve con `get_term()`; si no existe o la
      taxonomía no está registrada, devuelve `$default`.
    - Lee `get_field( $field, 'term_' . $term_id )` si SCF está activo; si no,
      `get_term_meta( $term_id, $field, true )`.
    - Sanitiza y devuelve un valor listo para imprimir: `esc_html()` para
      textos, HEX validado para `color`; para `destacado`/`orden` devuelve
      `bool`/`int` y no aplica escape. El template no debe volver a escapar los
      strings que devuelve este helper.
  - `chow_get_term_image( $term, string $field = '', string $size = 'medium' ): array`
    - Lee `thumbnail_id` nativo; si se pasa `$field` (override SCF futuro),
      tiene prioridad solo si está documentado.
    - Devuelve `array( 'id' => int, 'url' => esc_url(...), 'alt' =>
      esc_attr(...), 'width' => int, 'height' => int )` o `array()` si no hay
      imagen; verifica `wp_attachment_is_image()`.
  - `chow_get_featured_terms( string $taxonomy, array $args = array() ): array`
    - Guard `taxonomy_exists()`; `WP_Term_Query` con `hide_empty` true y
      `meta_query` `destacado = 1`; `update_term_meta_cache` true.
    - Ordena por `orden` (default 0) y luego `name`; acepta `number`/`limit`.
    - Devuelve `WP_Term[]`; si no hay términos o falta la taxonomía, `array()`.
  - `chow_get_ordered_terms( string $taxonomy, array $args = array() ): array`
    - Guard; `WP_Term_Query` con `hide_empty` true; ordena por `orden`
      (default 0) y luego `name`; acepta `number`/`limit` y `parent`.
    - Devuelve `WP_Term[]`; no usa meta_query obligatorio para no excluir
      términos sin `orden`.
  - Convención de escape: los helpers de campo/imagen devuelven strings
    escapados; los objetos de término no están escapados, el template escapa
    `name`/`description` con `esc_html` y los links con `esc_url`. Documentar
    esta convención para evitar doble escape.
- Performance:
  - Term meta no es autoload; `get_terms`/`WP_Term_Query` con
    `update_term_meta_cache` true evita una lectura por campo.
  - `meta_query` de `destacado` es aceptable para pocas categorías/brands; para
    `orden`, usar `meta_key=orden` + `orderby=meta_value_num` solo si todos los
    términos tienen el meta; si puede faltar, ordenar en PHP con default 0 para
    no excluirlos. No usar meta queries de términos para filtrar productos (para
    eso están las taxonomías y BACK-014).
  - Evitar `get_field()` por término dentro de loops de cards; los helpers
    consultan una vez y el front reutiliza el array.
  - Cache: usar object cache (`wp_cache_*`, grupo `chow_terms`) si el profiling
    muestra repetición; invalidar en `created_term`, `edited_term`,
    `delete_term` y `updated_term_meta`/`added_term_meta`. Transient solo si se
    mide y se documenta la invalidación; no cachear datos de usuario.
- Seguridad:
  - La edición de términos usa las pantallas y capacidades nativas de WP/WC
    (`manage_product_terms` para categorías/tags; las de brands de WC). No crear
    nonce propio para SCF; no elevar capacidades.
  - Sanitización: `descripcion_corta` con `sanitize_textarea_field`; `color` con
    regex `^#([0-9a-f]{3}|[0-9a-f]{6})$`; `orden` con `absint`; `destacado` con
    booleano; `thumbnail_id` con `absint` + `wp_attachment_is_image`.
  - Salida: `esc_html`, `esc_url`, `esc_attr`; si el color se usa en un
    `style`, validar HEX antes de imprimir; no permitir CSS arbitrario.
  - REST: opcional. Si el editor/API necesita los campos, `register_term_meta`
    con `show_in_rest`, `single`, `type`, `sanitize_callback` y `auth_callback`
    `current_user_can('manage_product_terms')`; no exponer `destacado`/`orden`
    públicamente sin necesidad. Verificar si SCF ya los registra.
  - El importer es admin-only (BACK-008); no confiar en `$_POST` sin sanitizar.
- Compatibilidad:
  - `product_brand` ausente: los helpers devuelven `array()`/default y el
    importer registra warning; no fatal.
  - SCF inactivo: fallback a `get_term_meta()`; el theme no rompe, pero el admin
    no muestra los campos.
  - `product_tag`: global y con archivo, pero **no** se promete filtro en
    layered nav; ver BACK-014.
  - `acf-json/` se sincroniza desde el admin; no se escribe a mano.
- Archivos: `functions.php` o `inc/term-fields.php` (nuevo include),
  `acf-json/group_cat_presentacion.json` y
  `acf-json/group_brand_presentacion.json` (generados por sync),
  `docs/04-acf-config.md` (mapa de grupos), `demos/importer.php` y
  `demos/demo-libreria.php` (BACK-008), `demos/DEMO.md`.
- Restricciones: no duplicar identidad en SCF; no duplicar imágenes nativas; no
  crear campos que el front no use; no usar term meta para filtros de producto;
  no prometer filtro de tags; no borrar términos; no tocar CSS/plantillas del
  front; no editar `acf-json/` a mano; no commitear.
- Criterios de aceptación:
  - Los grupos de término existen y son editables en las pantallas de categoría
    y marca; el JSON está sincronizado desde el admin.
  - `chow_get_term_field()`, `chow_get_term_image()`,
    `chow_get_featured_terms()` y `chow_get_ordered_terms()` devuelven lo
    esperado; términos sin metadata, sin imagen o con `product_brand` ausente no
    rompen.
  - No hay doble escape ni notices; `php -l` OK.
  - Las consultas usan cache de términos/meta; no hay N+1 en home; el term meta
    no es autoload.
  - El importer de BACK-008 escribe términos + metadata de forma idempotente y
    respeta términos de usuario.
  - `docs/04-acf-config.md` y `DEMO.md` documentan el contrato.
- Esfuerzo: M. Dependencias: SCF 6.8 activo, WooCommerce 10.5.1 con
  `product_brand`, BACK-007 (modelo global), BACK-008A/008C y FRONT-010.
- Resolución (2026-11-07):
  - **Método de registro:** grupos locales con
    `acf_add_local_field_group()` en `inc/term-fields.php`, dentro de
    `init` prioridad 20 (WooCommerce registra `product_brand` en `init` 5).
    Son código versionado, no se escribe `acf-json/` a mano. Para pasarlos a
    grupos de base de datos: crearlos en el admin de SCF, exportarlos con el
    save point existente y borrar el registro local para no duplicar.
  - **Grupos:** `group_chow_product_cat_presentacion` (`product_cat`) y
    `group_chow_product_brand_presentacion` (`product_brand`, solo si
    `taxonomy_exists()`). Campos y keys:
    `descripcion_corta` → `field_product_cat_descripcion_corta` /
    `field_product_brand_descripcion_corta`; `color` →
    `field_..._color`; `destacado` → `field_..._destacado`; `orden` →
    `field_..._orden`. Se usan keys distintas por taxonomía para evitar
    colisiones globales de ACF.
  - **`product_tag`: sin grupo SCF en v1.** Verificado en runtime:
    `acf_get_field_groups(['taxonomy' => 'product_tag'])` devuelve 0.
  - **Helpers** en `inc/term-fields.php`, incluido desde `functions.php`:
    - `chow_get_term_field( $term, $key, $taxonomy = '', $default = '' )`:
      acepta `WP_Term|int`, allowlist de los cuatro campos, lee
      `get_term_meta()` (misma meta key que el nombre SCF) y sanitiza:
      `sanitize_textarea_field` + `esc_html` para texto,
      `sanitize_hex_color` para color, `(bool)` para destacado y `absint`
      para orden. Devuelve `$default` si el término/taxonomía no existe, la
      taxonomía no coincide o la key no está permitida.
    - `chow_get_term_image( $term, $size = 'woocommerce_thumbnail',
      $taxonomy = '' )`: lee `thumbnail_id` nativo, valida
      `wp_attachment_is_image()` y devuelve
      `array( id, url, alt, width, height )` escapado o `array()`.
    - `chow_get_featured_terms( $taxonomy, $args = array() )`: guard
      `taxonomy_exists()`, `meta_query` `destacado = 1`, orden por `orden`
      (default 0) y luego nombre; `number`/`offset` se aplican después del
      ordenamiento en PHP.
    - `chow_get_ordered_terms( $taxonomy, $args = array() )`: igual, sin
      `meta_query`; no excluye términos sin `orden`.
    - Performance: `update_term_meta_cache => true` y lectura por meta key
      cacheada; sin transients ni N+1. `fields` se fuerza a `all` porque el
      contrato devuelve `WP_Term[]`.
  - **Contrato de escape:** `descripcion_corta` y la imagen ya vienen
    escapados; `destacado`/`orden` son `bool`/`int`; los `WP_Term` no vienen
    escapados (el template escapa `name`/`description`/links).
  - **REST:** no se registra term meta en REST; SCF queda con
    `show_in_rest => 0` para estos grupos.
  - **Verificación:** `php -l` OK en `inc/term-fields.php` y `functions.php`.
    Smoke test por bootstrap de WP con PHP 8.2: grupos resueltos para
    `product_cat` y `product_brand`, 0 para `product_tag`; campos, orden,
    destacado, color inválido, taxonomía incorrecta, key no permitida,
    `thumbnail_id`, límite y taxonomía inexistente verificados; términos y
    metadata de prueba eliminados al final. Home `HTTP 200` sin warnings.
- Pendiente de BACK-015: verificar visualmente las pantallas de edición de
  categoría/marca con sesión de admin (ACF/SCF) y, si el cliente lo pide,
  exportar los grupos locales a `acf-json/`.

### FRONT-010 — Home: categorías y editoriales desde términos WC + SCF
- Estado: hecho
- Origen: chow-backend
- Destino: chow-frontend
- Área: FRONT
- Prioridad: media/alta
- ¿Bloquea?: no (depende de BACK-015 y BACK-008)
- Objetivo: Reemplazar el uso de los repeaters `carrusel_productos_destacados`
  y `carrusel_logos` por términos `product_cat` y `product_brand` con su
  metadata de presentación, manteniendo los repeaters como fallback.
- Contexto:
  - `home/carrusel-grid.php` y `home/carrusel.php` leen
    `carrusel_productos_destacados`; `home/clientes.php` lee `carrusel_logos`.
  - BACK-015 entrega `chow_get_featured_terms()`, `chow_get_ordered_terms()`,
    `chow_get_term_field()` y `chow_get_term_image()`. Las imágenes/logos salen
    del `thumbnail_id` nativo de WC; no hay campos SCF de imagen.
  - `.chow-image-grid` y `.chow-image-card` existen en
    `chow-components.css`; `.chow-logo-strip` no existe y la crea el front.
  - La demo Librería tiene `sections.clientes => false`; si se usa la sección de
    editoriales, el front decide si la habilita o la mueve.
  - Faltan assets de categoría/editorial en `demos/libreria/images/`; BACK-008
    los agrega o el fallback usa los repeaters. El front no inventa logos.
  - El repeater actual de `carrusel_productos_destacados` muestra portadas
    curadas; reemplazarlo por categorías cambia el contenido de la home (tiles
    de género en vez de portadas). Confirmar con chow-lead que ese cambio es
    deseado; si no, limitar FRONT-010 a editoriales y dejar el grid de portadas
    como está.
- Contrato de datos:
  - Categorías: `chow_get_featured_terms( 'product_cat' )` o
    `chow_get_ordered_terms( 'product_cat' )`. Por término:
    `$term->name`, `get_term_link( $term )` (verificar `is_wp_error`),
    `chow_get_term_image( $term )` (nativo),
    `chow_get_term_field( $term, 'descripcion_corta' )`,
    `chow_get_term_field( $term, 'color' )`.
  - Editoriales: igual con `product_brand` y
    `chow_get_term_image( $term )` para el logo; link al archivo de marca.
  - Tags: no se usan en la home v1.
  - Fallback: si no hay términos, no hay imágenes o `product_brand` no existe,
    usar los repeaters actuales (`carrusel_productos_destacados`,
    `carrusel_logos`) sin duplicar listas manuales. Si tampoco hay fallback, no
    renderizar la sección.
  - No leer `get_field()` directo en las plantillas; consumir los helpers.
- Archivos: `home/carrusel-grid.php`, `home/carrusel.php` (si comparte markup),
  `home/clientes.php`, `indexplantilla-page.php` (visibilidad de sección si
  aplica), CSS en `assets/css/chow-components.css` / `chow-wc.css`.
- Restricciones: no tocar SCF, importer, `functions.php` ni `acf-json/`; no
  duplicar nombre/slug en SCF; no crear listas manuales de términos; no tocar
  cards de WooCommerce ni carrito/checkout; sin `!important`; no inventar
  imágenes de marcas; mantener el fallback.
- Criterios de aceptación:
  - Home muestra categorías con imagen, label y link al archivo; editoriales con
    logo y link al archivo de marca.
  - Si no hay términos/imágenes, se ve el fallback de repeaters; si no hay
    ninguno, la sección se oculta sin errores.
  - Estados vacíos y responsive en 390/768/992/1440; sin scroll horizontal; sin
    imágenes rotas; foco visible.
  - No hay consultas N+1: se usan los helpers y se reutiliza el array de
    términos; no se lee SCF por card.
  - `php -l` OK; no se tocó lógica de datos.
- Resolución: hecho (2026-11-07).
  - Archivos: `home/carrusel-grid.php`, `home/clientes.php`,
    `assets/css/chow-components.css`.
  - Categorías (`carrusel-grid.php`): si
    `chow_get_featured_terms( 'product_cat' )` devuelve al menos un término con
    imagen nativa (`chow_get_term_image()`), el grid se renderiza con
    `.chow-image-grid` / `.chow-image-card--term`: imagen, nombre, link al
    archivo (`get_term_link`, con guard `is_wp_error`), `descripcion_corta` y
    color de acento como variable CSS (`--chow-term-accent`) con HEX revalidado
    en el template. Los términos sin imagen se omiten para no renderizar cards
    vacías. Si no hay ninguno con imagen, fallback exacto al repeater
    `carrusel_productos_destacados` (markup sin cambios).
  - Editoriales (`clientes.php`): mismo criterio con
    `chow_get_featured_terms( 'product_brand' )` y
    `chow_get_term_image()`; logo + nombre + link al archivo de marca +
    `descripcion_corta`. Si `product_brand` no existe, no hay términos con
    imagen o no hay helper, fallback exacto a `carrusel_logos`; si tampoco hay
    logos, no se renderiza el carrusel (el heading se mantiene como hoy).
  - Conflicto detectado y resuelto: el CSS base `.productos a` convierte
    cualquier enlace del carrusel en overlay absoluto con `opacity: 0`. En modo
    términos `#slide-clientes` no recibe la clase `productos`; usa
    `owl-carousel owl-theme chow-logo-strip` con estilos propios. El fallback
    conserva `productos owl-carousel owl-theme` y su comportamiento original.
    `theme-chow.js` no cambia: inicializa por `#slide-clientes` / `#slide-prod`.
  - CSS: nuevos bloques en `chow-components.css` para
    `.chow-image-card--term`, `.chow-image-label__name`,
    `.chow-image-label__desc`, foco visible de la card y `ul.chow-logo-strip`
    (logo con `max-height: 70px`, nombre, descripción, foco). Sin `!important`
    nuevos. La imagen usa `width`/`height` del helper para evitar CLS.
  - Verificación: `php -l` OK; harness PHP con stubs del contrato BACK-015 en
    los seis escenarios (términos con/sin imagen, fallback, sección vacía,
    `product_brand` ausente) → todos PASS; home real en fallback idéntica
    (6 cards del repeater, mismo markup); simulación en navegador del modo
    términos (sin tocar BD) a 1440/992/390 sin overflow, acento y descripción
    visibles; consola sin errores y sin warnings PHP.
  - Capturas: `prototypes/reviews/libreria-fix/home-fallback-{1440,992,390}.png`
    y `home-terms-sim-1440.png`, `home-terms-sim-390.png`,
    `home-brands-sim-1440.png`, `home-brands-sim-390.png` (las de términos son
    simulación de navegador; no hay marca ni metadata de término en la BD).
  - Pendiente/riesgo (datos, no front): la BD actual no tiene
    `product_brand` ni metadata de término ni `thumbnail_id`, así que la home
    sigue en fallback. Además, el `custom_css` guardado conserva un bloque de la
    demo Pastelería que oculta `#clientes-botonera`; hasta reimportar/limpiar la
    demo, el strip de editoriales no se verá aunque el modo términos exista.
    Para validar con datos reales hace falta reimportación controlada de
    BACK-008C y assets de categoría/editorial (BACK-008).
  - Sin commit, push ni deploy.

## Orden recomendado — rediseño Librería (modelo global)

> Registrado por chow-backend el 2026-11-07. Actualizado el 2026-11-07 con el
> pairing término WC ↔ SCF: WooCommerce es dueño de identidad/filtrado y SCF
> aporta metadata de presentación del término; los repeaters quedan como
> fallback. Es una propuesta de secuencia; no implica aprobación de
> implementación.

| Orden | ID | Título | Prioridad | ¿Bloquea? | Esfuerzo | Depende de |
|---|---|---|---|---|---|---|
| 1 | BACK-009 | Bug badge bestseller | media | no | S | — |
| 2 | BACK-007 | Modelo híbrido "Detalles del libro" (atributos + brand + SCF) | alta | sí (BACK-008/008A, FRONT-005) | M/L | WC 10.5.1 + SCF |
| 3 | BACK-010 | Hero: eyebrow/lead/CTAs | alta | sí (BACK-008/008B, FRONT-006) | S/M | SCF |
| 4 | BACK-011 | Home "Cómo elegimos" | media | no | S/M | — |
| 5 | BACK-015 | SCF term meta ↔ taxonomías WC + helpers | media/alta | sí (BACK-008A/008C, FRONT-010) | M | SCF + WC 10.5.1 |
| 6 | BACK-008 | Importer + demo (008A libro / 008B hero / 008C términos) | alta | no | M/L | BACK-007, BACK-010, BACK-011, BACK-015 |
| 7 | BACK-012 | Consulta con contexto de producto | media | no | S/M | — |
| 8 | BACK-013 | Relacionados 3/3 | baja | no | XS/S | — |
| 9 | BACK-014 | Backlog filtros/presentación de archivo | baja | no | L | BACK-007, BACK-008A, BACK-015 + superficie FRONT |
| F1 | FRONT-005 | Ficha: "Detalles del libro" | alta | no | M | BACK-007 |
| F2 | FRONT-006 | Home: markup del hero | alta | no | M | BACK-010 |
| F3 | FRONT-007 | Home: "Cómo elegimos" | media | no | S/M | BACK-011 |
| F4 | FRONT-008 | Home: newsletter mobile/editoriales | media | no | S | — |
| F5 | FRONT-009 | Ficha: visual restante | media | no | M | BACK-006 (hecho) |
| F6 | FRONT-010 | Home: categorías/editoriales desde términos | media/alta | no | M | BACK-015, BACK-008 |

Criterio de secuencia: primero el modelo global (BACK-007), después el hero
(BACK-010), "Cómo elegimos" (BACK-011) y la metadata de términos (BACK-015);
luego el importer (BACK-008) y por último la integración visual
(FRONT-005..010). BACK-009 y BACK-012 pueden ejecutarse en paralelo. BACK-013 y
BACK-014 no bloquean la demo. BACK-014 no se implementa hasta que el front
diseñe la superficie de archivo; `product_tag` no se promete como filtro.

Próximo paso sugerido para chow-lead:
1. Aprobar BACK-007 con el modelo global: crear `pa_autor`, `pa_idioma`,
   `pa_formato` y sus términos; usar `product_brand` para editorial; dejar SCF
   solo para ISBN/páginas; ocultar el tab "Información adicional".
2. Aprobar BACK-015 antes de BACK-008: grupos SCF de término (sin duplicar
   `thumbnail_id`), helpers de lectura y convención de escape.
3. Pedir a chow-frontend que prepare FRONT-005 con el mismo contrato, sin asumir
   el origen de los datos.
4. Recién después ejecutar BACK-008A (libro), BACK-008B (hero) y BACK-008C
   (términos + metadata + tags).
5. Para BACK-014, pedir a chow-frontend un prototipo/brief de la superficie de
   archivo antes de elegir widgets vs bloques; no prometer filtro de tags.
6. FRONT-010 se integra después de BACK-015/BACK-008, consumiendo los helpers y
   manteniendo el fallback de repeaters.

Notas de alcance:
- La card de "Novedades" con categoría visible **no requiere BACK**: la
  categoría ya existe en WooCommerce (`wc_get_product_category_list()`); es un
  ajuste de markup/CSS del front.
- Los precios del prototipo quedan pendientes; no se inventaron datos de precio
  ni stock en estas tareas.
- Las imágenes del prototipo son placeholders; no se agregan assets nuevos en
  BACK-007..015 salvo las imágenes de categoría/editorial de BACK-008, con
  licencia/propiedad confirmada y prompt documentado.
- El newsletter visible en mobile sigue siendo una decisión visual (FRONT-008).
  Los editoriales ahora tienen datos en BACK-015/BACK-008 y se integran en
  FRONT-010; si faltan logos/assets, se mantiene el fallback de `carrusel_logos`.
- `product_brand` es nativa de WC 10.5.1; si un sitio no la tuviera, el helper
  degrada y el importer avisa. No se crea una taxonomía paralela.
- Los atributos `pa_*` son globales; no se usan atributos locales por producto
  porque no son filtrables de forma global.
- ISBN y páginas quedan en SCF y **no** se filtran; si en el futuro se necesita
  filtro por páginas/rango, se evalúa meta query o un campo indexado aparte.
- La migración de `pa_autor` a una taxonomía propia `autor` con archivo/SEO queda
  como decisión futura; no se hace en esta iteración.
- Pairing término WC ↔ SCF: `product_cat`, `product_brand` y `product_tag` son
  la fuente de verdad de identidad/jerarquía/archivo/filtrado; SCF solo agrega
  `descripcion_corta`, `color`, `destacado` y `orden`. No se duplican nombre,
  slug ni imágenes: la imagen/logo usa el `thumbnail_id` nativo de WooCommerce.
- Los repeaters `carrusel_productos_destacados` y `carrusel_logos` se mantienen
  como fallback de la home; no se eliminan ni se migran datos en esta etapa.
- `product_tag` no se promete como filtro: es global, tiene archivo, pero el
  layered nav nativo no lo trata igual que los atributos. Si se necesita, se
  evalúa widget propio o atributo.
- La metadata de término no se usa para filtrar productos; los filtros usan
  taxonomías indexadas (`product_cat`, `product_brand`, `pa_*`) y las queries
  nativas de WooCommerce.
- `update_field( ..., 'term_' . $term_id )` está verificado en SCF 6.8; los JSON
  de los grupos de término se generan desde el admin, no se escriben a mano.
- Esta pasada es solo análisis y registro: no se modificó código del theme ni
  `acf-json/`.

### BACK-016 — Tooling de consulta: Impeccable instalado a nivel proyecto (detect + crítica, solo lectura)
- Estado: hecho
- Origen: chow-lead
- Destino: chow-backend
- Área: BACK
- Prioridad: baja
- ¿Bloquea?: no
- Objetivo: instalar `pbakaus/impeccable` como herramienta de consulta y crítica. No genera ni edita diseño, no modifica la configuración de agentes ni el theme.
- Instalación: `npx impeccable install --providers=opencode --scope=project --no-hooks` (sin `-y`, sin `--force`). Engine v0.1.18 (darwin-arm64).
- Archivos nuevos (solo bajo `.opencode/`):
  - `.opencode/commands/impeccable.md` (comando `/impeccable`, agente `build`, subtask).
  - `.opencode/skills/impeccable/SKILL.md`, `reference/*.md` (~50 archivos, incluye `init.md`, `document.md`, `live*.md`, `critique.md`, `audit.md`, `hooks.md`).
  - `.opencode/skills/impeccable/scripts/` (`impeccable` + `bin/darwin-arm64/impeccable`, `engine-checksums.txt`, `command-metadata.json`, `data/font-index*.json`, `live-browser*.js`, `modern-screenshot.umd.js`).
- Checksums (sha256 antes/después): idénticos para DESIGN.md, AGENTS.md, opencode.json, `.opencode/AGENTS.md`, `.opencode/agent/chow-{lead,frontend,backend}.md` (raíz y theme), `.opencode/.gitignore`, `.gitignore` del theme. No existen en la raíz `.gitignore`, `DESIGN.md`/`AGENTS.md`/`opencode.json` del theme (ausentes antes y después).
- Hook: NO instalado (`--no-hooks`). Sin `.opencode/plugins`, sin `.opencode/hooks`, sin referencias a impeccable en `opencode.json` ni en agentes.
- PRODUCT.md / DESIGN.md: NO creados. `impeccable init` y `impeccable document` NO ejecutados.
- Telemetría: estaba `on`; se ejecutó `impeccable telemetry off` y quedó `off` (`~/.impeccable/config.json` con `"telemetry": false`, fuera del proyecto). Sesión con `IMPECCABLE_NO_TELEMETRY=1`. Nota: el apagado se hizo antes de instalar (más restrictivo que el orden pedido).
- Live: no usado; `IMPECCABLE_LIVE_COPY_AGENT=off` en cada comando. `live-server`/overlay no ejecutados.
- Verificado (solo lectura):
  - `detect` sobre `home/`, `woocommerce/` y `demos/libreria/chow-theme.css`: el detector escaneó 1 archivo (solo el CSS). `home/*.php` y `woocommerce/` no tienen reglas por regex, así que el resultado subestima. Hallazgos: 1 (`overused-font`, Lato, `chow-theme.css:9`). Sin correcciones.
  - `detect http://localhost:10068/` (home demo Librería): 5 hallazgos: 3× `low-contrast` `#aebcbe` sobre `#5f5f5f` (3.3:1, se requiere 4.5:1); 1× `low-contrast` `#ffffff` sobre `#d9d9d9` (1.4:1); 1× `overused-font` (Lato, 95% del texto).
  - Crítica de la home (`critique`): entregada en el chat, no persistida. Método declarado como **DEGRADED: single-context** (no hay sub-agentes disponibles dentro de esta sesión, profundidad 1). Sin overlay en el navegador.
- Desactivado y por qué:
  - Hook de diseño: fuera de alcance; modifica el flujo de los agentes.
  - `init` / `document`: crean contexto de diseño y PRODUCT.md.
  - `live` / `live-server` / inyección de overlay: modo live, prohibido.
  - `critique-storage write` / `.impeccable/critique/`: escribe dentro del proyecto fuera de `.opencode/`; no autorizado.
  - Comandos de edición (`polish`, `bolder`, etc.): no ejecutados.
- Efecto colateral corregido: el navegador (Playwright MCP) creó dos archivos en `.playwright-mcp/` (snapshot y log de consola de la sesión). Se borraron esos dos archivos; no quedó ningún otro archivo nuevo fuera de `.opencode/`.
- Riesgo/pendiente:
  - `/impeccable init` queda disponible como comando del agente, y el propio instalador lo sugiere en pantalla. Recomendación para chow-lead o el dueño del repo: denegar `impeccable init`, `document`, `live`, y los comandos de edición en `opencode.json`. No se editó `opencode.json` (protegido).
  - Verificar en runtime que `/impeccable critique` no se use con persistencia ni con live.
- Hallazgos de la crítica (pendientes, NO implementados; rutear por chow-lead):
  - [P1, front] Botones de navegación del carrusel "Recomendados" sin nombre accesible (snapshot: 2 `button ""`). Confirmar origen (Owl) y etiquetar.
  - [P1, front] Contraste AA: `#aebcbe` sobre `#5f5f5f` (3.3:1) y `#ffffff` sobre `#d9d9d9` (1.4:1). Ubicar selector antes de corregir.
  - [P1, backend] Newsletter con input sin label visible ni accesible: `demos/demo-libreria.php:303` (el `<label>` envuelve el shortcode CF7 sin texto). Mismo patrón en `demos/demo-pasteleria.php:278`.
  - [P1, backend] Slider "Nuestros Libros Destacados" enlaza a `/?p=1` … `/?p=6` (`demos/demo-libreria.php:433-458`), no a fichas de producto.
  - [P2, backend] Enlaces `href="#"`: sociales de header/footer y "powered by Chow" con `target="_blank"` en `footer.php:87`.
  - [P2, front/copy] "Descubrinos" en `home/news.php:11` (probable typo; "Descubrí"). Ítem de menú "home" en minúscula. El h1 de la hero es un link a /shop sin CTA visible.
  - [P2, backend/contenido] La misma selección de productos aparece en "Novedades" y "Recomendados" (decisión de contenido de demo).
  - [P3] Lato al 95% del texto (`overused-font`): decisión tipográfica; revisar `DESIGN.md` antes de cambiar.
- Resolución: instalación y verificación completadas sin cambios en archivos protegidos. Crítica entregada en el chat (DEGRADED). Hallazgos derivados quedan pendientes de priorizar.

### BACK-017 — Denegaciones de permisos de Impeccable en opencode.json (verificación y cierre)
- Estado: hecho (sin cambios de contenido: las reglas ya estaban aplicadas; se verificó y documentó)
- Origen: chow-lead (aprobado por el usuario)
- Destino: chow-backend
- Área: BACK (configuración)
- Prioridad: alta
- ¿Bloquea?: no
- Alcance: solo `opencode.json` (permisos). Sin detect/critique/audit, sin datos de demo, CSS, plantillas ni agentes; sin reimportar; sin commit/push/deploy.
- Estado previo: la tarea anterior estaba cancelada, pero `opencode.json` ya tenía las denegaciones (mtime 13:58). Se verificó el contenido, no se asumió.
- Backup: `/tmp/opencode.json.bak-20261107-140110` (sha256 `99289064cc6961a63b064d681970b83e8e8edf37178ced7c2f2775540484ac1f`, idéntico al archivo actual). Diff: vacío (no se editó).
- Schema: OpenCode instalado `1.19.5`. Formato V1 vigente (`permission` objeto con `bash`/`edit`/`skill`). La doc pública actual describe V2 (`permissions` array, `shell`/`edit`); el binario local acepta V1 y resuelve la config sin error. No migrar a V2 sin decisión aparte.
- Reglas bash denegadas (patrón glob `*impeccable X*`, cubre `npx impeccable X` y `.opencode/skills/impeccable/scripts/impeccable X`, que es la forma que usa la skill):
  - `init`, `document`, `live`, `install`, `update`, `hooks` (pedidas), más extras existentes: `*impeccable@*`, `pin`, `doctor`, `generate`.
- Reglas edit denegadas: `DESIGN.md`, `PRODUCT.md`, `AGENTS.md` (incluye `.opencode/AGENTS.md` vía `**/AGENTS.md`), `opencode.json` y `opencode.jsonc` (raíz y `**/`), `.impeccable/**`.
- Consulta permitida a propósito: `detect`, `critique`, `audit`, `context` (no están denegados en bash). Verificado en el resolver efectivo de `chow-lead`, `chow-frontend` y `chow-backend`: las 24 reglas impeccable aparecen con `deny`.
- Limitaciones (reportadas, no resueltas):
  1. **Conflicto con la consulta**: `skill.impeccable: deny` bloquea la carga de la skill, y el comando `/impeccable` depende de ella. Hoy la consulta por el flujo de skill no está disponible; solo queda posible la invocación directa del CLI vía bash. Denegar la skill es la única forma de bloquear los subcomandos de edición (`polish`, `bolder`, `quieter`, `typeset`, `layout`, `adapt`, `harden`, `colorize`, `distill`, `clarify`, `optimize`, `animate`, `delight`, `overdrive`, `onboard`, `extract`, `shape`, `craft`, `redo`), porque se ejecutan como texto dentro de la skill, no como comandos bash. Permitir la skill habilita esos subcomandos. Decisión del dueño: mantener deny (recomendado) o permitir la skill aceptando el riesgo.
  2. Los subcomandos de edición no se pueden denegar por nombre con `permission`; la protección sobre archivos del theme no existe (las reglas `edit` solo cubren archivos de gobierno, no CSS/PHP del theme).
  3. Runtime: el resolver confirma las reglas, pero no se ejecutó un comando real de bash/edit contra ellas para no consumir modelo ni tocar archivos.
  4. `.opencode/agent/*.md` no se tocó. Si hace falta que el frontmatter de un agente también deniegue, es pendiente de chow-lead.
- Validación: `python3 -m json.tool opencode.json` → OK.
- Pendiente de decisión: (a) decidir sobre `skill.impeccable` (ver limitación 1); (b) revisar si `doctor` y `pin` deben seguir denegados (no están en la lista pedida, no se tocaron).
- Rollback: restaurar `/tmp/opencode.json.bak-20261107-140110` (o quitar el bloque `permission` de `opencode.json`).
- **Corrección (BACK-019)**: la verificación de este BACK-017 era incompleta. El resolver lista las denegaciones globales, pero la evaluación es "gana la última regla que coincide" (confirmado en el binario 1.19.5: `findLast(...) ?? ask`). En `chow-frontend` y `chow-backend`, sus reglas propias `edit: *` allow y `bash: *` allow van después de las globales. Efecto: esas denegaciones no aplican a esos dos agentes. Ver BACK-019.

### BACK-018 — Agente `opendesign` para sesiones de OpenDesign (skill Impeccable, escritura solo en prototypes/)
- Estado: hecho (configuración y verificación en resolver; sin prueba de runtime con modelo)
- Origen: chow-lead (aprobado por el usuario)
- Destino: chow-backend
- Área: BACK (configuración de agentes y permisos)
- Prioridad: media
- ¿Bloquea?: no
- Objetivo: agente dedicado para sesiones de OpenDesign, con skill `impeccable` habilitada y escritura solo en `prototypes/**`. Sin commit, push ni deploy. Theme no tocado. Demo no reimportada.
- Archivo nuevo: `.opencode/agent/opendesign.md` (solo ese archivo). `opencode.json` no se tocó (sha256 igual a `/tmp/opencode-agents-baseline/` y al backup de BACK-017). `chow-lead`, `chow-frontend` y `chow-backend` no cambiaron (mismo conjunto y orden de reglas en `opencode debug agent`, sha256 igual).
- Config: `mode: primary`, `temperature: 0.1`, formato V1 `permission`.
- Hallazgo de paso 1 (cómo escriben los subcomandos de edición): **no tienen ruta propia ni escriben por CLI**. Son instrucciones en `SKILL.md`/`reference/*.md` que llevan al agente a editar con su herramienta `edit` el archivo objetivo que indique el usuario. Por eso la restricción de `edit` sí los alcanza. Los que sí escriben por bash: `critique-storage write/close/trend` (`.impeccable/critique/`), `live*` (edita fuente), `hooks`, `doctor --fix`, `pin` (crea `/<cmd>`), `init`/`document` (PRODUCT.md, DESIGN.md), `install`/`update`. Todos denegados.
- Hallazgo: `redo` no existe en la skill v4.8.0. No se incluyó como comando.
- Hallazgo: `PRODUCT.md` no existe. `impeccable context` lo reporta (`NO_PRODUCT_MD`) y pide `init` antes de rediseños. `opendesign` no puede escribirlo (governance). Requiere que el dueño lo cree o autorice una excepción.
- Permisos resultantes:
  - `skill.impeccable: allow` (sobreescribe el deny global; única excepción).
  - `edit`: `*` deny, `prototypes/**` allow, y los denies de gobierno repetidos al final (DESIGN.md, PRODUCT.md, AGENTS.md, opencode.json/jsonc, .impeccable/**, con `**/`).
  - `bash`: `*` deny. Allowlist: `…/scripts/impeccable context*`, `…/scripts/impeccable detect*`, `ls prototypes*`, `cat|head|tail prototypes/*`. Denies repetidos al final: init, document, live, install, update, hooks, pin, doctor, generate, `*impeccable@*`, `*critique-storage*`.
  - `task: *` deny. Sin subagentes.
  - `external_directory: *` deny, con allow para memoria (`~/.config/opencode/projects/chow-theme/**`) y tool-output de OpenCode. Sin `/var/folders`.
  - `read`, `glob`, `grep`, `list`, `webfetch`, `websearch`, `question`, `todowrite`: allow. `read` deniega `**/wp-config*.php` y `**/.env*`.
  - Playwright MCP: lectura y capturas. Denegados: `run_code_unsafe`, `evaluate`, `file_upload`, `drop`, `click`, `type`, `fill_form`, `select_option`, `press_key`, `drag`, `hover`, `handle_dialog`.
- Desviaciones respecto del pedido (con motivo):
  1. **No se permitió `npx impeccable detect*` ni `npx impeccable critique/audit`.** `npx` sin versión trae la última de npm (no fijada). Se usa el launcher local `.opencode/skills/impeccable/scripts/impeccable`, fijado a v0.1.18 (`VERSION`).
  2. **No se permitió `*impeccable critique*` ni `*impeccable audit*`.** Son comandos de skill (prompt), no verbos del CLI. El patrón incluiría `critique-storage write` (escribe en `.impeccable/`). Se deniega `*critique-storage*`.
  3. **No se permitió `find`** en bash. Con `-delete` o `-exec` escribe. Se usa `glob` y `grep` nativos.
  4. **Playwright: se denegaron acciones de escritura o ejecución** que el pedido no incluía (`run_code_unsafe` ejecuta JS en el servidor, equivalente a RCE). Sin esta medida el agente tendría un canal de escritura fuera de `prototypes/`.
  5. **`external_directory` `*` deny**: el pedido lo permitía "solo si es imprescindible y acotado". Se usó deny y allow acotado a memoria y tool-output, que son necesarios para leer la memoria obligatoria y los outputs truncados.
- Verificación:
  - `opencode debug agent opendesign`: 136 reglas. `skill impeccable` allow; `task *` deny; `edit prototypes/**` allow y `edit *` deny; bash `init/document/live/install/update/hooks/pin/doctor/generate/@/critique-storage` en deny.
  - YAML del frontmatter: 0 errores, sin claves duplicadas (parser `yaml` de `.opencode/node_modules`).
  - `opencode debug skill`: `impeccable` aparece (1 entrada).
  - `opencode mcp list`: `playwright` connected.
  - `impeccable context` ejecutado una vez (solo lectura): sin archivos nuevos en la raíz (`find -newer`), sin `.impeccable/`.
  - No se ejecutó ningún subcomando de edición ni `detect`/`critique` sobre el sitio.
- Riesgos residuales (no resueltos):
  1. **Playwright escribe fuera de `prototypes/`**: las capturas, `snapshot`, `console_messages` y `network_requests` escriben a `.playwright-mcp/` (raíz) si no reciben `filename`. Las reglas no pueden filtrar el argumento `filename`. Mitigación en el cuerpo del agente: pasar siempre `filename` bajo `prototypes/reviews/{slug}/`. Mitigación estructural (pendiente, cambia config global): `--output-dir` del MCP apuntando a `prototypes/reviews/`.
  2. **Bash no tiene protección contra encadenamiento**: `ls prototypes/ ; rm -rf …` coincide con `ls prototypes*`. Solo se verificó con el resolver, no con el scanner de shell en runtime. Mitigación: confirmar en runtime con un comando de prueba; si el scanner separa subcomandos, bien.
  3. **Path traversal**: el simulador no normaliza rutas. La doc de OpenCode dice que la comparación usa la ruta normalizada (`prototypes/../app/x.php` debería ser deny). Verificar en runtime.
  4. **Impeccable `context` y `signals`** leen DESIGN.md/PRODUCT.md. No escriben (verificado una vez).
  5. **Crítica/QA en pausa**: `detect` está permitido, pero la pausa es de comportamiento (cuerpo del agente), no de permiso.
  6. **Memoria**: `opendesign` no escribe `progress.md` (bash y edit denegados fuera de prototypes). El bloque de sesión lo registra `chow-lead` a partir del reporte. Desvío del protocolo de cierre global.
  7. **Naming**: el 2026-11-02 se renombró el agente interno `opendesign` → `chow-frontend` para separar OpenDesign externo del agente. Ahora vuelve a existir un agente `opendesign`. `chow-lead` y `docs/08` siguen diciendo que "OpenDesign no es un agente de opencode"; hay que actualizarlos (pendiente).
- Pendientes:
  - **Qué agente lanza OpenDesign**: pendiente. Hoy no hay evidencia de que la app externa seleccione agentes de OpenCode. Si lanza `opencode run --agent opendesign`, funciona (es `primary`). Si la integración usa `chow-frontend`, este agente no se usa. Decisión del dueño.
  - `chow-lead` no puede delegar en `opendesign` (su `task` no lo permite) ni debe hacerlo: el agente es `primary`.
  - Mirror en `chow-theme/.opencode/agent/` (symlink como los demás): NO creado porque el pedido prohíbe tocar el theme. Pendiente.
  - Runtime real: pendiente de prueba desde la TUI o la app OpenDesign (sin consumo de modelo en esta sesión).
- Rollback: borrar `.opencode/agent/opendesign.md`. Nada más cambió.

### BACK-019 — P0: permisos efectivos de chow-frontend y chow-backend anulan denegaciones globales de Impeccable
- Estado: **hecho** (2026-11-07). Cambio aplicado solo en `.opencode/agent/chow-frontend.md` y `.opencode/agent/chow-backend.md`. Verificado en resolver (`opencode debug agent` + simulación "último match gana"). Sin prueba de runtime con modelo.
- Origen: chow-backend (hallazgo durante BACK-018)
- Destino: chow-lead (decisión) → chow-backend (ejecución)
- Área: BACK (configuración y permisos)
- Prioridad: alta (seguridad)
- ¿Bloquea?: sí, para cualquier afirmación de que "Impeccable está bloqueado" en sesiones de chow-frontend o chow-backend.
- Evidencia:
  - Resolver de `opendesign` y de los demás: las reglas globales (`skill impeccable deny`, `bash *impeccable init* deny`, `edit DESIGN.md deny`…) aparecen en el índice 44-75; la regla `edit * allow` (chow-frontend, chow-backend) y `bash * allow` (chow-backend y chow-frontend) aparecen en 76-77.
  - Evaluación (findLast, confirmada en el binario): para `chow-backend` y `chow-frontend` → `edit DESIGN.md|AGENTS.md|opencode.json|.impeccable/x` = **allow**; `bash npx impeccable init` = **allow**; `bash …impeccable doctor --fix` = **allow**; `bash npx impeccable@0.1.19 detect x` = **allow**. Para `chow-lead` = deny/ask (correcto).
  - Ruta: `/tmp/opencode-agents-baseline/chow-frontend.before.txt` y `chow-backend.before.txt`.
- Efecto: BACK-017 afirmó que los denies globales estaban vigentes para los tres agentes. Para frontend y backend no es cierto.
- Propuesta de corrección (no aplicada):
  - En `chow-frontend.md` y `chow-backend.md`, agregar en el bloque `permission` los mismos denies de gobierno e impeccable **después** de `edit: allow` y `bash: allow`. Por ejemplo, cambiar `edit: allow` por `edit: { "*": allow, "DESIGN.md": deny, … }` y `bash: { "*": allow, "*impeccable init*": deny, … }`.
  - Alternativa: `edit`/`bash` con `"*": allow` como primera clave y denies específicos después (orden importa).
  - Verificar después con `opencode debug agent` y la simulación de findLast.
- Nota de alcance: el pedido de BACK-018 prohibía tocar otros agentes. Por eso no se cambió nada aquí.
- Backup previo al cambio (hecho en BACK-018): `/tmp/opencode-agents-baseline/agents-before/{chow-lead,chow-frontend,chow-backend}.md`. sha256 en `/tmp/opencode-agents-baseline/sha256.before.txt`. Rollback: copiar esos archivos a `.opencode/agent/`.
- Evaluación efectiva antes/después: `/tmp/opencode-agents-baseline/effective-eval.txt`.
- **Resolución (aplicada)**:
  - `edit` y `bash` pasaron de escalar `allow` a mapa: `"*": allow` primero y después los deny explícitos (12 deny de `edit` + `*` allow; 11 deny de `bash`, incluido `*critique-storage*`, + `*` allow). Orden: el `*` allow va antes que los deny, para que el último match gane.
  - Sin cambios en `read`, `glob`, `grep`, `list`, `todowrite`, `question`, `webfetch`, `websearch`, `task`, `external_directory` ni en el cuerpo del prompt.
  - No se agregó `skill: impeccable` (queda en deny global; decisión del dueño).
  - Documentación OpenCode (`/docs/permissions`, `/docs/agents`, `/docs/migrate-v1`): "el último match gana" y V1 se traduce a la lista ordenada V2. La página V1 no repite la frase de precedencia de forma literal; se confirmó con el resolver real (la lista de frontend/backend ya muestra `*` allow después de las globales, y el bug de BACK-019 solo se explica con last-match).
  - Simulación "after" (último match gana), `chow-frontend` y `chow-backend` iguales:
    - DENY: `edit` DESIGN.md, PRODUCT.md, AGENTS.md, opencode.json, `.impeccable/x.json`.
    - DENY: `bash` `npx impeccable init`, `document`, `live`, `doctor --fix`, `npx impeccable@0.1.19 detect`, `critique-storage write`.
    - ALLOW: `edit` `app/public/wp-content/themes/chow-theme/assets/css/x.css`; `bash` `git status`.
    - DENY: `skill impeccable` (deny global, sin cambio).
    - "before" daba ALLOW en todos los casos DENY (bug confirmado).
  - `chow-lead` y `opendesign`: sin cambio de archivo (sha256 igual) y sin cambio de reglas `edit`/`bash`/`skill`. Su `external_directory` cambia de orden entre ejecuciones del mismo agente (rerun ≠ rerun), no es un cambio de config.
  - Backup: `/tmp/chow-frontend.md.bak-20261107-145801` y `/tmp/chow-backend.md.bak-20261107-145801`. Debug before/after: `/tmp/debug-agent-{chow-lead,chow-frontend,chow-backend,opendesign}-{before,after}.json`. sha256 before: `/tmp/agents-sha-before-20261107-145801.txt`.
  - Rollback: copiar los backups a `.opencode/agent/` con el nombre original.
- **Limitaciones**:
  1. Verificación por resolver y simulación, no con un tool call real (para no consumir modelo ni tocar archivos).
  2. Los deny de `edit` por nombre cubren archivos de gobierno; no protegen CSS/PHP del theme (eso es esperado).
  3. `*critique-storage*` se agregó porque lo pidió el pedido; no existía en la lista global.
  4. `doctor` y `pin` siguen denegados como extras; no se tocaron.

### BACK-020 — Habilitar skill `impeccable` solo en chow-frontend
- Estado: **hecho** (2026-11-07). Cambio aplicado solo en `.opencode/agent/chow-frontend.md` (las copias de `chow-theme/.opencode/agent/` son symlinks al mismo archivo).
- Origen: chow-lead (aprobado por el usuario)
- Destino: chow-backend
- Área: BACK (permisos de agente)
- Prioridad: media
- ¿Bloquea?: no
- Objetivo: que `chow-frontend` pueda cargar la skill `impeccable` (consulta, detect, crítica). chow-frontend es el único agente que trabaja en el proyecto desde OpenDesign. chow-backend, chow-lead y opendesign no cambian.
- Contexto: el global `opencode.json` tiene `skill.impeccable: deny` (BACK-017/019). chow-frontend no tenía clave `skill` propia, así que heredaba el deny. El allow de agente se agrega después y gana (last match wins); verificado con el resolver.
- Archivos: `.opencode/agent/chow-frontend.md` (solo bloque `permission`).
- Cambio exacto: se agregó, como primera clave de `permission`:
  ```yaml
  skill:
    impeccable: allow
  ```
  Sin otros cambios. Los denies de `edit` (DESIGN.md, PRODUCT.md, AGENTS.md, opencode.json/jsonc, .impeccable/**) y de `bash` (init, document, live, install, update, hooks, pin, doctor, generate, @versión, critique-storage) siguen igual y después de los `*` allow. Cuerpo del prompt intacto.
- Restricciones: no tocar chow-backend.md, chow-lead.md, opendesign.md, opencode.json ni el theme; no ejecutar subcomandos de Impeccable sobre el sitio.
- Criterios de aceptación: YAML válido sin claves duplicadas; `skill impeccable` ALLOW en chow-frontend y DENY en chow-backend y chow-lead; denies de edit/bash intactos; detect permitido.
- Verificación:
  - `opencode debug agent` before/after de chow-frontend, chow-backend, chow-lead y opendesign. Solo cambia chow-frontend (+1 regla `skill impeccable allow` en la posición 76, después del deny global en la 53). chow-backend, chow-lead y opendesign: lista idéntica (sin contar `external_directory`, que reordena entre ejecuciones).
  - Simulación "último match gana" sobre la lista real: ver tabla en el cierre de sesión de progress.md.
  - YAML validado con Psych/safe_load: sin claves duplicadas.
  - No se ejecutó ningún subcomando de Impeccable sobre el sitio (ni detect ni critique).
- Backup: `/tmp/chow-frontend.md.bak-20261107-152115`. Debug before/after: `/tmp/debug-agent-{chow-frontend,chow-backend,chow-lead,opendesign}-{before,after}-20261107-152115.json`. sha256 before/after: `/tmp/agents-sha-{before,after}-20261107-152115.txt`.
- Rollback: copiar `/tmp/chow-frontend.md.bak-20261107-152115` a `.opencode/agent/chow-frontend.md` (o borrar el bloque `skill:` de `permission`).
- Resolución: hecho. Ver limitaciones.
- **Limitaciones**:
  1. Verificación por resolver y simulación, no con un tool call real (no se consumió modelo).
  2. Con `bash: *` allow, los subcomandos de Impeccable que no están en la lista de deny siguen permitidos: `config`, `detect-csp`, `audit` y `critique` (este último sin persistir; `critique-storage` sí está denegado). `live*`, `hooks`, `generate*`, `init`, `document`, `install`, `update`, `pin`, `doctor` y `critique-storage` están denegados. Decisión del dueño si `config` debe denegarse también.
  3. Al cargar la skill, el agente puede leer las instrucciones de `.opencode/skills/impeccable/`; cualquier escritura queda protegida por los denies de `edit` (no por la skill).
  4. Pendiente de decisión del dueño: si `chow-frontend` debe usar `impeccable` en cualquier caso o solo en tareas de QA/crítica.

### BACK-021 — Definición de alcance de chow-frontend en el cuerpo del agente
- Estado: **hecho** (2026-11-07). Solo texto en el cuerpo de `.opencode/agent/chow-frontend.md`.
- Origen: chow-lead (aprobado por el usuario)
- Destino: chow-backend
- Área: BACK (definición de agente, solo texto)
- Prioridad: media
- ¿Bloquea?: no
- Objetivo: agregar la definición de alcance de Chow Frontend tal como la escribió el usuario.
- Ubicación: sección `## Identidad`, párrafo nuevo después de "No sos un agente generalista..." (línea 65 del archivo, antes de `## Rutas del proyecto`).
- Texto agregado: "Chow Frontend solo puede encargarse de tareas de front, en lo que un senior frontend developer puede hacer en WordPress; esa es su limitación. Si un archivo no influye en el front, no lo toca. Si un archivo tiene lógica e interfaz, se centra solo en la parte visible, no en la lógica: la lógica es de Chow Backend."
- Restricciones cumplidas: solo se editó `chow-frontend.md`. No cambiaron `permission` del frontmatter, chow-backend.md, chow-lead.md, opendesign.md, opencode.json ni el theme (el espejo en `chow-theme/.opencode/agent/` es symlink al mismo archivo). Sin reglas adicionales.
- Verificación:
  - sha256 del frontmatter (líneas 1-50) antes y después: `7c9d48e36cbd580ce324d47e42f64450bead6ba6768c72b6f565e69dfcabb6d3`, idéntico.
  - sha256 del archivo completo: antes `66ff79392b60dc8a2791a87a83c1a0189cb57c0287a5698b87c164abac33b40b`; después cambia solo por el cuerpo.
  - `diff` contra backup: solo se agregan 2 líneas (el párrafo y la línea vacía) tras la línea 63.
  - YAML parseado con Ruby YAML.safe_load: OK, claves name/description/mode/temperature/permission.
- Backup: `/tmp/chow-frontend.md.bak-20261107-154012`. Sha frontmatter: `/tmp/chow-frontend-frontmatter-before-20261107-154012.txt`.
- Rollback: copiar `/tmp/chow-frontend.md.bak-20261107-154012` a `.opencode/agent/chow-frontend.md`.
- Limitación: el texto no define mecanismo de enforcement; es instrucción de prompt. No se probó con tool call real.

### BACK-022 — Comunicación de chow-frontend a chow-backend en harden/adapt/optimize
- Estado: **hecho** (2026-11-07). Solo texto en el cuerpo de `.opencode/agent/chow-frontend.md`.
- Origen: chow-lead (aprobado por el usuario)
- Destino: chow-backend
- Área: BACK (definición de agente, solo texto)
- Prioridad: media
- ¿Bloquea?: no
- Objetivo: agregar la regla de comunicación de chow-frontend a chow-backend para situaciones de harden (errores, i18n, overflow), adapt y optimize, tal como la escribió el usuario.
- Ubicación: sección `## Identidad`, párrafo nuevo después del de BACK-021 (línea 67 del archivo, antes de `## Rutas del proyecto`).
- Texto agregado: "Si en situaciones que influyan con harden (errores, i18n, overflow), adapt y optimize, Chow Frontend comunica esas actualizaciones a Chow Backend y espera definición."
- Restricciones cumplidas: solo se editó `chow-frontend.md`, cuerpo únicamente. No cambiaron el frontmatter ni permisos, ni chow-backend.md, chow-lead.md, opendesign.md, opencode.json ni el theme. Sin reglas ni ejemplos adicionales.
- Verificación:
  - sha256 del frontmatter (líneas 1-50) antes y después: `7c9d48e36cbd580ce324d47e42f64450bead6ba6768c72b6f565e69dfcabb6d3`, idéntico.
  - `diff` contra backup: solo se agregan 2 líneas (el párrafo y la línea vacía) tras la línea 65.
  - YAML parseado con Ruby YAML.safe_load: OK, claves name/description/mode/temperature/permission.
- Backup: `/tmp/chow-frontend.md.bak-20261107-154138`.
- Rollback: copiar `/tmp/chow-frontend.md.bak-20261107-154138` a `.opencode/agent/chow-frontend.md`.
- Limitación: instrucción de prompt, sin mecanismo de enforcement. No se probó con tool call real. El texto no define qué es "definición" ni el canal; queda a criterio de chow-backend en la siguiente sesión.

### BACK-023 — Canal de comunicación de chow-frontend con chow-backend según complejidad
- Estado: **hecho** (2026-11-07). Solo texto en el cuerpo de `.opencode/agent/chow-frontend.md`.
- Origen: chow-lead (aprobado por el usuario)
- Destino: chow-backend
- Área: BACK (definición de agente, solo texto)
- Prioridad: media
- ¿Bloquea?: no
- Objetivo: agregar el criterio de canal de comunicación con chow-backend según complejidad, tal como lo escribió el usuario.
- Ubicación: sección `## Identidad`, párrafo nuevo debajo del de BACK-022 (línea 69 del archivo, antes de `## Rutas del proyecto`).
- Texto agregado: "El canal de comunicación con Chow Backend depende de la complejidad: si son tareas chicas, es sincrónico (task); si es algo que compromete el sitio, es asincrónico: escribe una petición en HANDOFF y avisa que chow-lead debe consultar al usuario."
- Restricciones cumplidas: solo se editó `chow-frontend.md`, cuerpo únicamente. Frontmatter y permisos sin cambios; chow-backend.md, chow-lead.md, opendesign.md, opencode.json y el theme no tocados. Sin reglas, ejemplos ni definiciones adicionales.
- Verificación:
  - sha256 del frontmatter (líneas 1-50) antes y después: `7c9d48e36cbd580ce324d47e42f64450bead6ba6768c72b6f565e69dfcabb6d3`, idéntico.
  - `diff` contra backup: solo se agregan 2 líneas (el párrafo y la línea vacía) tras la línea 68.
  - YAML parseado con Ruby YAML.safe_load: OK, claves name/description/mode/temperature/permission; `skill.impeccable: allow` intacto.
- Backup: `/tmp/chow-frontend.md.bak-20261107-154433`. Sha frontmatter: `/tmp/chow-frontend-frontmatter-before-20261107-154433.txt` y `/tmp/chow-frontend-frontmatter-after-20261107-154433.txt`.
- Rollback: copiar `/tmp/chow-frontend.md.bak-20261107-154433` a `.opencode/agent/chow-frontend.md`.
- Limitación: instrucción de prompt, sin mecanismo de enforcement. El texto no define "tarea chica" ni "compromete el sitio"; queda a criterio del agente y de chow-lead. No se probó con tool call real.
- **Reemplazado por BACK-026** (2026-11-07): la línea 69 de `chow-frontend.md` fue sustituida por el texto aprobado. Esta entrada se conserva como historia.

### BACK-024 — Definición de tareas chicas y complejas en chow-frontend
- Estado: **hecho** (2026-11-07). Solo texto en el cuerpo de `.opencode/agent/chow-frontend.md`.
- Origen: chow-lead (aprobado por el usuario)
- Destino: chow-backend
- Área: BACK (definición de agente, solo texto)
- Prioridad: media
- ¿Bloquea?: no
- Objetivo: agregar la definición de tarea chica y compleja para chow-frontend, tal como la escribió el usuario.
- Ubicación: sección `## Identidad`, párrafo nuevo debajo del de BACK-023 (línea 71 del archivo, antes de `## Rutas del proyecto`).
- Texto agregado: "Tareas chicas: agregar lógica simple del front, como mostrar posteos, variables, datos dinámicos o llamar hooks (y similares). Complejo: una tarea que pueda influir en el estado base de la plantilla o afectar el funcionamiento global del theme."
- Restricciones cumplidas: solo se editó `chow-frontend.md`, cuerpo únicamente. Frontmatter y permisos sin cambios; resto de agentes, opencode.json y el theme no tocados. Sin reglas, ejemplos ni aclaraciones adicionales.
- Verificación:
  - sha256 del frontmatter (líneas 1-50) antes y después: `7c9d48e36cbd580ce324d47e42f64450bead6ba6768c72b6f565e69dfcabb6d3`, idéntico.
  - `diff` contra backup: solo se agregan 2 líneas (el párrafo y la línea vacía) tras la línea 70.
  - YAML parseado con Ruby YAML.load_file: OK.
- Backup: `/tmp/chow-frontend.md.bak-20261107-154705`.
- Rollback: copiar `/tmp/chow-frontend.md.bak-20261107-154705` a `.opencode/agent/chow-frontend.md`.
- Contradicciones detectadas (no resueltas, para decisión de chow-lead/usuario):
  - L3 (description) y L62-63/L65: chow-frontend "No toca lógica PHP, SCF, importer ni hooks" y "si la tarea requiere lógica... la ejecuta chow-backend". El nuevo texto (L71) incluye "llamar hooks" y "datos dinámicos" como tarea chica del front.
  - L117 (Fuera de alcance): "Hooks, filtros, queries, shortcodes, lógica de WooCommerce" fuera de alcance. Contradice L71.
  - L134 y L171: campos SCF y datos que el template no expone se delegan a chow-backend. "Datos dinámicos" (L71) queda ambiguo frente a eso.
  - L69 (canal): tarea chica = sincrónico vía `task` a chow-backend. L71 define "tarea chica" como lógica que el front hace; no queda claro si la ejecuta el front o la delega.
- Limitación: instrucción de prompt, sin mecanismo de enforcement. No se probó con tool call real.
- Estado actualizado (2026-11-07, BACK-025): **resuelto parcialmente**. La línea 71 fue reemplazada por la versión aprobada. Se cerraron las contradicciones de ejecutor y de "datos dinámicos"; quedan abiertas el mecanismo de elevación a chow-lead y el término "compromete el sitio". Detalle en BACK-025. Historia de BACK-024 conservada.
- **Reemplazado por BACK-026** (2026-11-07): la definición de tareas chicas y complejas (línea 71) fue sustituida por el texto aprobado. Esta entrada se conserva como historia.

### BACK-025 — Reemplazo de la definición de tareas chicas y complejas en chow-frontend
- Estado: **hecho** (2026-11-07), con contradicciones abiertas (ver verificación).
- Origen: chow-lead (aprobado por el usuario)
- Destino: chow-backend
- Área: BACK (definición de agente, solo texto)
- Prioridad: media
- ¿Bloquea?: no
- Objetivo: reemplazar la línea 71 de `.opencode/agent/chow-frontend.md` (texto de BACK-024) por la versión aprobada por el usuario. Sin reformular ni agregar aclaraciones.
- Línea anterior: "Tareas chicas: agregar lógica simple del front, como mostrar posteos, variables, datos dinámicos o llamar hooks (y similares). Complejo: una tarea que pueda influir en el estado base de la plantilla o afectar el funcionamiento global del theme."
- Línea nueva: "Tareas chicas (lógica simple, como mostrar posteos, variables o llamar hooks): se piden a Chow Backend por task sin aprobación. Tareas complejas (que pueden influir en el estado base de la plantilla o en el funcionamiento global del theme): se elevan a chow-lead para que consulte al usuario antes de ejecutarlas."
- Restricciones cumplidas: solo se editó la línea 71 de `chow-frontend.md`. Frontmatter, permisos, cuerpo restante, `chow-backend.md`, `chow-lead.md`, `opendesign.md`, `opencode.json` y el theme sin cambios. Sin commit, push ni deploy.
- Verificación:
  - sha256 del frontmatter (líneas 1-50) antes y después: `7c9d48e36cbd580ce324d47e42f64450bead6ba6768c72b6f565e69dfcabb6d3`, idéntico.
  - `diff` contra backup: solo cambia la línea 71. Total de líneas 218 antes y después.
  - YAML parseado con Ruby YAML.load_file: OK; claves name/description/mode/temperature/permission; `skill.impeccable: allow` intacto.
  - Búsqueda de la definición anterior en `.opencode/`, el theme y la memoria: solo quedan menciones en HANDOFF y progress (historia de BACK-024). La definición vigente es única (línea 71).
- Backup: `/tmp/chow-frontend.md.bak-20261107-154923`.
- Rollback: copiar `/tmp/chow-frontend.md.bak-20261107-154923` a `.opencode/agent/chow-frontend.md`.
- Verificación de contradicciones de BACK-024. Las referencias de BACK-024 (L117, L134, L171) no coincidían con el archivo; se revisó el contenido real:
  - Resuelta: "datos dinámicos" ya no figura en la definición. Los casos de datos que el template no expone (L173-174) siguen delegados a chow-backend; coherente.
  - Resuelta: ejecutor. Tarea chica = se pide a chow-backend, no la ejecuta el front. Ya no contradice L3 ni L62-65 (front no hace lógica ni hooks).
  - Resuelta: L119 ("Fuera de alcance: hooks, filtros, queries...") no contradice, porque el texto solo pide esas tareas a backend.
  - **No resuelta**: mecanismo de elevación. El texto dice "se elevan a chow-lead", pero el bloque `task` de chow-frontend solo permite `explore` y `chow-backend`. No puede invocar a chow-lead por task. Hoy la elevación sólo es posible por HANDOFF (L69). Decisión pendiente de chow-lead/usuario: agregar chow-lead a task (cambio de permisos, no pedido en este cambio) o formalizar HANDOFF como canal.
  - **No resuelta**: término. L69 usa "compromete el sitio" y L71 usa "estado base de la plantilla o funcionamiento global del theme". Son dos criterios para la misma bifurcación. Pendiente de BACK-023 (definición de término).
- Limitación: instrucción de prompt, sin mecanismo de enforcement. No se probó con tool call real.
- **Reemplazado por BACK-026** (2026-11-07): la línea 71 fue sustituida por el texto aprobado. Esta entrada se conserva como historia.

### BACK-026 — Reemplazo de los textos de canal y de tareas chicas/complejas en chow-frontend
- Estado: **hecho** (2026-11-07). Solo texto en el cuerpo de `.opencode/agent/chow-frontend.md`.
- Origen: chow-lead (aprobado por el usuario)
- Destino: chow-backend
- Área: BACK (definición de agente, solo texto)
- Prioridad: media
- ¿Bloquea?: no
- Objetivo: reemplazar las líneas 69 y 71 de `.opencode/agent/chow-frontend.md` por los textos aprobados. Reemplaza BACK-023, BACK-024 y BACK-025 (historia conservada en esas entradas).
- Decisiones del usuario:
  1. Tarea compleja: no se eleva a chow-lead por task. Se registra en HANDOFF y se comunica que hay una solicitud pendiente para consulta al usuario.
  2. Criterio único de complejidad: "funcionamiento global".
- Línea 69, antes: "El canal de comunicación con Chow Backend depende de la complejidad: si son tareas chicas, es sincrónico (task); si es algo que compromete el sitio, es asincrónico: escribe una petición en HANDOFF y avisa que chow-lead debe consultar al usuario."
- Línea 69, después: "El canal de comunicación con Chow Backend depende de la complejidad: si son tareas chicas, es sincrónico (task); si son tareas complejas, es asincrónico (ver la regla de tareas chicas y complejas más abajo)."
- Línea 71, antes: "Tareas chicas (lógica simple, como mostrar posteos, variables o llamar hooks): se piden a Chow Backend por task sin aprobación. Tareas complejas (que pueden influir en el estado base de la plantilla o en el funcionamiento global del theme): se elevan a chow-lead para que consulte al usuario antes de ejecutarlas."
- Línea 71, después: "Tareas chicas (lógica simple, como mostrar posteos, variables o llamar hooks): se piden a Chow Backend por task sin aprobación. Tareas complejas (que afectan el funcionamiento global del theme): se registran en HANDOFF como solicitud pendiente y se comunica que hay una solicitud pendiente para consulta al usuario."
- Restricciones cumplidas: solo se editaron las líneas 69 y 71 de `chow-frontend.md`. Frontmatter, permisos, resto del cuerpo, `chow-backend.md`, `chow-lead.md`, `opendesign.md`, `opencode.json` y el theme sin cambios. Sin reformulaciones ni aclaraciones. Sin commit, push ni deploy.
- Verificación:
  - sha256 del frontmatter (líneas 1-50) antes y después: `7c9d48e36cbd580ce324d47e42f64450bead6ba6768c72b6f565e69dfcabb6d3`, idéntico.
  - `diff` contra backup: solo cambian las líneas 69 y 71. Total de líneas 218 antes y después.
  - YAML validado con Ruby YAML.load_file y safe_load del frontmatter: OK; claves name/description/mode/temperature/permission; `skill.impeccable: allow` intacto.
  - `grep` de "compromete el sitio", "estado base de la plantilla", "chow-lead para que consulte" y "se elevan a chow-lead" en `chow-frontend.md`: sin resultados (exit 1).
- Backup: `/tmp/chow-frontend.md.bak-20261107-155252`.
- Rollback: copiar `/tmp/chow-frontend.md.bak-20261107-155252` a `.opencode/agent/chow-frontend.md`.
- Efecto sobre pendientes previos: la decisión 1 cierra el "mecanismo de elevación a chow-lead" de BACK-025 (no se eleva por task; la solicitud queda en HANDOFF). El término queda unificado en "funcionamiento global" (cierra la contradicción de término de BACK-023/025).
- Limitación: instrucción de prompt, sin mecanismo de enforcement. No se probó con tool call real. La comunicación al usuario depende del agente que registra la solicitud; no hay canal automático.
