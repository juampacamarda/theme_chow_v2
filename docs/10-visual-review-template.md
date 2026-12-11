# Template — Revisión visual y brief para OpenDesign

> `chow-lead` usa este formato para documentar una revisión visual y entregarle
> a OpenDesign un brief ejecutable. Las capturas y el brief viven en
> `prototypes/reviews/{slug}/`. La integración final la hace `chow-frontend`.

## Instrucciones para `chow-lead`

1. Navegá la plantilla en `http://localhost:10068`.
2. Capturá desktop, tablet y mobile.
3. Guardá las imágenes en `prototypes/reviews/{slug}/`.
4. Completá este template en `prototypes/reviews/{slug}/brief.md`.
5. No edites el theme.
6. Devolvé la ruta del brief y un resumen de 5 líneas.

---

# Revisión visual — {Nombre de la plantilla}

## Metadata

| Dato | Valor |
|---|---|
| Plantilla / página | {nombre} |
| URL | {url} |
| Fecha | {YYYY-MM-DD HH:MM} |
| Agente | `chow-lead` |
| Modelo | {modelo con visión} |
| Viewports | 1440x900, 992x900, 390x844 |
| Capturas | `prototypes/reviews/{slug}/` |

## Contexto

{Qué se revisó, qué se esperaba ver y qué se encontró. Máximo 5 líneas.}

## Capturas

- `desktop.png` — 1440x900, full page.
- `tablet.png` — 992x900, full page.
- `mobile.png` — 390x844, full page.
- {captura adicional si aplica: hover, focus, estado vacío, error de consola.}

## Hallazgos

| ID | Severidad | Zona / selector | Problema observado | Esperado | Evidencia |
|---|---|---|---|---|---|
| V-01 | alta / media / baja | {zona} | {qué se ve mal} | {qué debería verse} | {captura o selector} |
| V-02 | | | | | |

Reglas:

- Un hallazgo por fila.
- No mezclar problemas distintos.
- Si no hay evidencia visual, no lo registres como hallazgo.
- Severidad: `alta` (rompe uso/venta), `media` (se ve mal pero funciona),
  `baja` (detalle).

## Instrucciones para OpenDesign

Usá tus skills de diseño para resolver los hallazgos respetando `DESIGN.md`.
Trabajá sobre un prototipo nuevo, no sobre el theme.

- Sistema de diseño: `DESIGN.md` (raíz del proyecto).
- Tokens: `--chow_ppal`, `--chow_secundario`, `--chow_txt`, `--chow_blanco`.
- Tipografía: Lato (body) + Raleway (headings).
- Reutilizá componentes existentes: `.chow-product-card-01/02/03`, `.chow-btn`,
  `.chow-badge`, `.chow-section`, `.chow-image-card`, `.chow-value-card`.
- Bootstrap 5 solo grid/utilidades.
- CSS y JS vanilla. Sin Tailwind, sin frameworks JS, sin estilos inline.
- Clases `chow-*` y scope `.chow-template-{slug}`.
- Responsive en 375, 768, 992, 1280 y 1440 px.
- Sin scroll horizontal ni CLS por imágenes.
- Contraste AA y foco visible.

### Cambios pedidos

1. {Cambio concreto 1, con selector o zona y resultado esperado.}
2. {Cambio concreto 2.}
3. {Cambio concreto 3.}

### Lo que NO se debe hacer

- No tocar `app/public/wp-content/themes/chow-theme/`.
- No cambiar el contenido de negocio ni los datos.
- No crear dependencias nuevas.
- No reemplazar componentes existentes por otros genéricos.
- No entregar el prototipo como implementación final.

## Criterios de aceptación

- [ ] Se resolvieron todos los hallazgos de severidad alta y media.
- [ ] El resultado usa `DESIGN.md` y los tokens del theme.
- [ ] Usa Bootstrap solo para grid/utilidades.
- [ ] Clases `chow-*` y scope de plantilla.
- [ ] Responsive en los 5 anchos.
- [ ] Sin scroll horizontal.
- [ ] Contraste AA y foco visible.
- [ ] Capturas finales comparables con las iniciales.

## Entrega

- Prototipo en `prototypes/{slug}/`: `index.html`, `styles.css`, `script.js` si
  hace falta.
- Capturas finales en `prototypes/reviews/{slug}/final-*.png`.
- Resumen de cambios y riesgos.

## Post-integración

1. `chow-frontend` integra el prototipo en el theme.
2. `chow-backend` resuelve datos, SCF o WooCommerce si hace falta.
3. Se actualiza `docs/agents/HANDOFF.md` con el ID correspondiente.
