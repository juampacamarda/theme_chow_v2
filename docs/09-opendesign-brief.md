# Brief portable para OpenDesign

> OpenDesign (`open-design.ai`) es una aplicación externa de diseño y prototipado.
> Este brief se pega en OpenDesign antes de generar. Define el sistema de diseño,
> las reglas de código y el formato de entrega para que el prototipo sea integrable
> en el Chow Theme sin retrabajo.

## Cómo usarlo

1. Abrí OpenDesign y apuntá al proyecto `proyecto-ecommerce`.
2. Vinculá `DESIGN.md` (raíz del proyecto) como sistema de diseño.
3. Copiá el brief de la sección 2 y reemplazá los placeholders.
4. Generá, iterá y exportá a `prototypes/{slug}/`.
5. La integración final la hace `chow-frontend`; no se pega directo en el theme.

## 1. Contexto del theme

- WordPress + WooCommerce 9.x/10.x + SCF.
- Bootstrap 5.3 solo para grid y utilidades.
- CSS y JS vanilla. Sin Tailwind, sin frameworks JS, sin preprocesadores.
- Tokens de color: `--chow_ppal`, `--chow_secundario`, `--chow_txt`,
  `--chow_blanco`.
- Tipografía: Lato (body) + Raleway (headings/cursiva).
- Componentes existentes: cards de producto (`.chow-product-card-01/02/03`),
  botones (`.chow-btn`), badges (`.chow-badge`), slider home
  (`.chow-home-carousel`), newsletter (`#suscripcion-news`), redes
  (`#seccion-redes`), flexible page (`.hero-section`, `.collapses-section`).
- Imágenes: producto 3:4, hero 16:9, banner 21:9.

## 2. Brief para pegar

```text
Quiero diseñar un prototipo para el Chow Theme, un theme de WordPress + WooCommerce.

### Sistema de diseño
Usá el DESIGN.md vinculado al proyecto. No inventes colores, tipografías ni
componentes si ya existen. Tokens obligatorios:
--chow_ppal, --chow_secundario, --chow_txt, --chow_blanco.
Tipografía: Lato para body, Raleway para headings.

### Objetivo
[DESCRIBIR QUÉ PANTALLA O SECCIÓN HAY QUE DISEÑAR]
Ejemplo: landing de servicios con hero, 6 servicios, proceso en 3 pasos y CTA.

### Contexto
- Rubro: [RUBRO]
- Público: [PÚBLICO]
- Personalidad de marca: [PERSONALIDAD]
- Página/sección: [NOMBRE]
- Contenido real o placeholders: [CONTENIDO]

### Reglas de código obligatorias
- Bootstrap 5 solo grid/utilidades (container, row, col-*, d-flex, gap-*).
- CSS vanilla, plano, sin preprocesadores.
- JS vanilla, sin jQuery para funcionalidad crítica.
- Clases custom con prefijo chow-.
- Scope de plantilla: .chow-template-{slug}.
- Sin Tailwind, shadcn, Material UI ni frameworks JS.
- Sin estilos inline.
- Sin !important.
- Colores solo con var(--chow_*) o tokens del DESIGN.md.
- No recrear header, footer, slider, newsletter ni redes: ya existen.

### Reutilización
Antes de crear un componente, revisá si existe:
- Cards: .chow-product-card-01 (classic), .chow-product-card-02 (hover), .chow-product-card-03 (flip).
- Botones: .chow-btn--primary, .chow-btn--secondary.
- Badges: .chow-badge--sale, --bestseller, --soldout.
- Secciones: .chow-section, .chow-section--alt, .chow-section-title.
- Imágenes: .chow-image-grid, .chow-image-card.
- Institucional: .chow-value-card, .chow-breadcrumb.

### Responsive
- Probar 375, 768, 992, 1280 y 1440 px.
- Sin scroll horizontal en móvil.
- Área táctil mínima 44x44 px.
- Imágenes sin deformar y sin CLS.

### Accesibilidad
- Contraste AA.
- Foco visible.
- HTML semántico y alt en imágenes.
- Carruseles/accordions operables con teclado.

### Entrega
- Archivos en prototypes/{slug}/: index.html, styles.css y script.js si hace falta.
- HTML autocontenido, semántico y responsive.
- CSS con tokens y clases chow-*.
- No incluir PHP, SCF, WooCommerce ni lógica de WordPress.
- No tocar app/public/wp-content/themes/chow-theme/.

### Criterios de aceptación
- [ ] Usa los tokens del DESIGN.md.
- [ ] Usa Bootstrap solo para grid/utilidades.
- [ ] Clases chow-* y scope .chow-template-{slug}.
- [ ] Responsive en los 5 anchos.
- [ ] Sin scroll horizontal.
- [ ] Contraste AA y foco visible.
- [ ] Reutiliza componentes existentes.
- [ ] No modifica el theme.
```

## 3. Después del export

1. Verificar que el prototipo esté en `prototypes/{slug}/`.
2. Pasarlo a `chow-frontend` para integración:
   - Normalizar clases y tokens.
   - Convertir a template part o CSS del theme.
   - Revisar responsive y accesibilidad.
3. Si el prototipo necesita datos, campos SCF o lógica de WooCommerce:
   - Registrar el pedido en `docs/agents/HANDOFF.md` con ID `BACK-XXX`.
   - `chow-backend` resuelve la parte técnica.
4. No pegar el prototipo directo en `wp-content/themes/chow-theme/`.

## 4. Checklist de integración

- [ ] El prototipo está en `prototypes/{slug}/`.
- [ ] Usa tokens y clases `chow-*`.
- [ ] No hay Tailwind, frameworks ni estilos inline.
- [ ] No se tocó el theme durante la generación.
- [ ] `chow-frontend` revisó e integró.
- [ ] Si hubo datos/lógica, `chow-backend` lo resolvió y quedó en el handoff.
