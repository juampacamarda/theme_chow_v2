# Especificación — Template Vainilla para chow-theme

> Documento de planificación para la demo/template `vainilla`. Define los datos,
> opciones, assets y ajustes de interfaz necesarios para tener una plantilla
> base limpia, neutra y funcional sin depender de estilos de demo.

## 1. Objetivo

Crear una demo `vainilla` que sirva como **template base por defecto** de
chow-theme: colores neutros, logos placeholder, productos genéricos, páginas
institucionales estándar y una home con todas las secciones activas pero sin
personalización visual agresiva. El front debe garantizar que esa home se vea
limpia en desktop, tablet y mobile usando solo el CSS base del theme.

## 2. Alcance

- **Back (BACK-002)**: datos, opciones SCF, importer, formularios, menú y
  documentación.
- **Front (FRONT-002)**: layout base, estilos base, estados vacíos y capturas
  en 3 viewports.
- **No incluye**: generación de imágenes finales, rediseño de componentes
  complejos ni cambios en la lógica de WooCommerce más allá de los ajustes de
  datos.

## 3. Campos SCF relevantes

Ver `acf-json/`:

| Grupo | Campos usados en vainilla |
|---|---|
| `group_empresa` | `color_principal`, `color_secundario`, `color_texto`, `color_fondo`, `logo_header_desktop`, `logo_header_mobile`, `logo_footer`, `direccion`, `telefonos`, `mail`, `facebook_link`, `instagram_link`, `twitter_link`, `wsp_link`, `logos_legales`, `card_style_default` |
| `group_slider_home` | `slider_1` … `slider_5` (`imagen`, `texto`, `link`), `mostrar_slider_tienda` |
| `group_contenido_home` | `bloques_productos` (repeater), `newsletter` (`news_bg`, `formulario_news`), `redes_seccion` (`fondo_redes`), `titulo_carrusel_destacados`, `descripcion_carrusel_destacados`, `layout_carrusel_destacados`, `carrusel_productos_destacados` (repeater) |
| `group_formularios` | `formulario_producto` |
| `group_avanzado` | sin valores en vainilla (dejar vacíos) |

## 4. Valores por defecto de la demo

### 4.1 Empresa / Company

| Campo | Valor default | Notas |
|---|---|---|
| `color_principal` | `#D60B52` | Rosado marca chow (fallback existente) |
| `color_secundario` | `#1d71b8` | Azul (fallback existente) |
| `color_texto` | `#5f5f5f` | Gris medio (fallback existente) |
| `color_fondo` | `#ffffff` | Blanco (fallback existente) |
| `logo_header_desktop` | `vainilla-logo-color.png` | Placeholder, puede renombrarse de `assets/img/Logo_color.png` |
| `logo_header_mobile` | `vainilla-logo-light.png` | Placeholder, puede renombrarse de `assets/img/Logo_light.png` |
| `logo_footer` | `vainilla-logo-light.png` | Igual que mobile |
| `direccion` | `Av. Siempre Viva 742, Buenos Aires, Argentina` | Genérico |
| `telefonos` | `+54 (11) 1234-5678` | Genérico |
| `mail` | `hola@tutienda.com` | Genérico |
| `facebook_link` | `#` | Sin URL real |
| `instagram_link` | `#` | Sin URL real |
| `twitter_link` | `#` | Sin URL real |
| `wsp_link` | `5491112345678` | Número genérico sin + ni espacios |
| `logos_legales` | `` | Vacío |
| `card_style_default` | `classic` | Info visible sin hover |

### 4.2 Categorías

```php
'categories' => array(
    array(
        'name'        => 'General',
        'slug'        => 'general',
        'description' => 'Productos generales de la tienda',
    ),
),
```

### 4.3 Productos (4 ítems)

Todos `featured => true`, categoría `General`.

| # | Nombre | Slug | Precio | Imagen |
|---|---|---|---|---|
| 1 | Producto de Ejemplo 1 | `producto-ejemplo-1` | `29.99` | `vainilla-producto-01.png` |
| 2 | Producto de Ejemplo 2 | `producto-ejemplo-2` | `49.99` | `vainilla-producto-02.png` |
| 3 | Producto de Ejemplo 3 | `producto-ejemplo-3` | `19.99` | `vainilla-producto-03.png` |
| 4 | Producto de Ejemplo 4 | `producto-ejemplo-4` | `99.99` | `vainilla-producto-04.png` |

Stock: `50` cada uno. Sin precio de oferta salvo que se decida lo contrario.

### 4.4 Páginas

| Título | Slug | Template | Campos extra |
|---|---|---|---|
| Inicio | `home` | `index-plantilla` | — |
| Sobre Nosotros | `sobre-nosotros` | `flexible-page` | `imagen_portada`, `activo_encabezado`, `pre_txt`, `titulo`, `header_bajada`, `content` |
| Preguntas Frecuentes | `preguntas-frecuentes` | `flexible-page` | Igual + `collapses` (3 ítems) |
| Contacto | `contacto` | `flexible-page` | Igual + `codigo_form` => `Contacto Vainilla` |

### 4.5 Formularios CF7

1. **Contacto Vainilla** — formulario estándar de contacto.
2. **Newsletter Vainilla** — email + submit, idéntico al de librería/pastelería.
3. **Consulta Productos Vainilla** — formulario de consulta de producto.

### 4.6 Home

```php
'home' => array(
    'slider_1' => array(
        'imagen' => 'vainilla-slide-01.png',
        'texto'  => 'Bienvenido a tu tienda online',
        'link'   => '/shop',
    ),
    'slider_2' => array( 'imagen' => '', 'texto' => '', 'link' => '' ),
    'slider_3' => array( 'imagen' => '', 'texto' => '', 'link' => '' ),
    'slider_4' => array( 'imagen' => '', 'texto' => '', 'link' => '' ),
    'slider_5' => array( 'imagen' => '', 'texto' => '', 'link' => '' ),

    'product_blocks' => array(
        array(
            'titulo'      => 'Novedades',
            'descripcion' => 'Descubrí nuestros productos de ejemplo',
            'tipo'        => 'ultimos',
            'cantidad'    => 4,
            'layout'      => 'columnas',
            'columnas'    => 'col-lg-3',
            'card_style'  => 'classic',
        ),
    ),

    'newsletter' => array(
        'titulo'          => 'Suscribite a nuestro newsletter',
        'descripcion'     => 'Recibí novedades y promociones en tu correo.',
        'news_bg'         => 'vainilla-news-bg.png',
        'formulario_news' => 'Newsletter Vainilla',
    ),

    'formulario_producto' => 'Consulta Productos Vainilla',

    'redes_seccion' => array(
        'titulo'      => 'Seguinos en redes',
        'descripcion' => 'Conectate con nosotros en nuestras redes sociales.',
        'fondo_redes' => 'vainilla-redes-bg.png',
    ),

    'titulo_carrusel_destacados'      => 'Destacados',
    'descripcion_carrusel_destacados' => 'Productos que no podés perderte',
    'layout_carrusel_destacados'      => 'grid',

    'carrusel_productos_destacados' => array(
        array(
            'imagen'          => 'vainilla-producto-01.png',
            'nombre_del_link' => 'Producto de Ejemplo 1',
            'link'            => array( 'url' => '/shop', 'title' => 'Ver productos', 'target' => '' ),
        ),
        array(
            'imagen'          => 'vainilla-producto-02.png',
            'nombre_del_link' => 'Producto de Ejemplo 2',
            'link'            => array( 'url' => '/shop', 'title' => 'Ver productos', 'target' => '' ),
        ),
        array(
            'imagen'          => 'vainilla-producto-03.png',
            'nombre_del_link' => 'Producto de Ejemplo 3',
            'link'            => array( 'url' => '/shop', 'title' => 'Ver productos', 'target' => '' ),
        ),
        array(
            'imagen'          => 'vainilla-producto-04.png',
            'nombre_del_link' => 'Producto de Ejemplo 4',
            'link'            => array( 'url' => '/shop', 'title' => 'Ver productos', 'target' => '' ),
        ),
    ),

    'sections' => array(
        'slide'              => true,
        'productos-1'        => true,
        'productos-carrusel' => true,
        'news'               => true,
        'redes'              => true,
        'clientes'           => false,
    ),
),
```

### 4.7 Menú

`Menú Principal` con: Inicio, Tienda, Sobre Nosotros, Preguntas Frecuentes, Contacto.

### 4.8 Custom CSS

Mínimo o vacío. **No forzar alturas con `!important`**. Si es necesario, solo
ajustes suaves que no compitan con el CSS base.

```php
'custom_css' => '',
```

## 5. Archivos a crear/modificar

### Back

| Archivo | Acción | Notas |
|---|---|---|
| `demos/demo-vainilla.php` | Crear | Datos completos de la demo |
| `demos/demo-vainilla-functions.php` | Crear | Vacío pero presente (`<?php // No hooks required for vanilla demo`) |
| `demos/vainilla/images/` | Crear carpeta | Placeholders PNG/WebP |
| `functions.php` | Editar | Verificar/agregar fallback para `formulario_producto` y campos usados sin valor |
| `demos/DEMO.md` | Editar | Agregar demo `vainilla` en ejemplos y checklist |
| `docs/11-template-vainilla.md` | Crear | Esta especificación |

### Front

| Archivo | Acción | Notas |
|---|---|---|
| `assets/css/chow-base-style.css` | Editar si es necesario | No agregar CSS de demo; corregir solo reglas base |
| `assets/css/chow-wc.css` | Editar si es necesario | Cards classic, grillas, carrusel |
| `home/slide.php` | Revisar | Hero responsive, altura controlada |
| `home/productos-1.php` | Revisar | Grilla 4 cols desktop / 2 cols móvil |
| `home/carrusel.php` | Revisar | Carrusel sin flechas superpuestas, 2 cards mobile |
| `home/news.php` | Revisar | Respetar `d-none d-lg-flex` |
| `home/redes.php` | Revisar | Estado vacío controlado |

## 6. Tareas detalladas

### 6.1 Back (BACK-002)

1. Crear `demos/demo-vainilla.php` siguiendo la estructura de
   `demo-libreria.php` y los valores de la sección 4.
2. Crear `demos/demo-vainilla-functions.php` vacío.
3. Crear `demos/vainilla/images/` y colocar placeholders:
   - `vainilla-logo-color.png`
   - `vainilla-logo-light.png`
   - `vainilla-slide-01.png`
   - `vainilla-producto-01.png` … `vainilla-producto-04.png`
   - `vainilla-news-bg.png`
   - `vainilla-redes-bg.png`
   - `vainilla-cover.png` (para la card del selector de demos)
   - Pueden copiarse/renombrarse desde `assets/img/Logo_color.png`,
     `Logo_light.png` o `default-img.png` mientras no haya generador final.
4. En `functions.php`:
   - Confirmar que `chow_get_card_style()` retorne `'classic'` cuando no haya
     `card_style_default`.
   - Agregar/verificar helper `chow_get_formulario_producto()` con fallback
     vacío si `formulario_producto` no está definido.
   - Asegurar que `the_field()` de campos potencialmente vacíos (redes,
     newsletter) esté escapado o tenga guardas.
5. Actualizar `demos/DEMO.md`:
   - Mencionar demo `vainilla` en la introducción.
   - Agregar ejemplo mínimo o tabla de demos existentes.
6. Probar importación con "Restaurar Plantilla" y revisar logs.

### 6.2 Front (FRONT-002)

Ajustes de layout y estilos base para que la plantilla vainilla se vea limpia.
**No agregar CSS de demo** (sin `demos/vainilla/chow-theme.css`).

1. **Hero / Slider**
   - Altura responsive (ej. `min-height: 360px` mobile, `520px` desktop).
   - Título legible, contrastado.
   - Link del slide sin subrayado y con área de click cómoda.
   - Un solo slide no debe mostrar controles rotos.

2. **Cards de producto**
   - Card style `classic`: título, precio y botón siempre visibles.
   - Sin depender de hover para ver información.
   - Imagen con ratio consistente (`object-fit: cover`).

3. **Grilla de productos**
   - Desktop: 4 columnas (`col-lg-3`).
   - Tablet: 3 columnas (`col-md-4`).
   - Mobile: 2 columnas (`col-6`).
   - Sin scroll horizontal en `390px`.

4. **Newsletter**
   - Respetar `d-none d-lg-flex` para el layout horizontal si eso es lo que
     aplica actualmente.
   - Input y botón alineados, sin desbordar en mobile.

5. **Carrusel de destacados**
   - Flechas de navegación no superpuestas al contenido.
   - En mobile mostrar 2 cards.
   - Puntos/dots visibles y clickeables.

6. **Estados vacíos**
   - Si no hay productos: mensaje amigable.
   - Si no hay slides: no renderizar sección slide.
   - Si no hay redes configuradas: no mostrar íconos rotos.

7. **Capturas**
   - Desktop (`1280px+`), tablet (`768px`), mobile (`390px`).
   - Guardar en `prototypes/reviews/vainilla/` si se hace revisión formal.

## 7. Dependencias y orden

1. **BACK-002 primero**: sin datos y opciones correctas, el front no tiene
   contenido para estilar.
2. **FRONT-002 después**: ajustes de layout una vez que la demo importa
   limpiamente.
3. **Integración final**: importar vainilla, verificar home, shop, single,
   carrito y checkout en los 3 viewports.

## 8. Criterios de aceptación

- [ ] `demos/demo-vainilla.php` y `demos/demo-vainilla-functions.php` existen y
      aparecen en el selector de demos (`Chow Theme → Importar Demo`).
- [ ] Importar `vainilla` crea: 4 páginas, menú, 3 formularios CF7, 4 productos,
      1 categoría y todas las opciones SCF.
- [ ] La home renderiza sin errores de PHP ni warnings visibles.
- [ ] Hero proporcionado, título legible, link sin subrayado.
- [ ] Cards `classic` muestran info visible sin hover.
- [ ] Grilla 4 cols desktop / 2 cols móvil, sin scroll horizontal a `390px`.
- [ ] Newsletter no se rompe en mobile ni fuerza scroll horizontal.
- [ ] Carrusel muestra 2 cards en mobile y flechas no superpuestas.
- [ ] Estados vacíos (sin productos, sin slides, sin redes) se manejan graceful.
- [ ] `demos/DEMO.md` y `docs/agents/HANDOFF.md` actualizados.
- [ ] Capturas en 3 viewports disponibles.

## 9. Notas de implementación

- Usar `card_style` => `'classic'` para que no dependa del hover.
- No incluir `theme_options` en la demo (ver problema documentado en
  `demos/DEMO.md`).
- Los fondos de newsletter y redes deben incluir prefijo `vainilla-` para que
  el importer los encuentre correctamente.
- El campo `formulario_news` debe ser el **nombre del formulario**, no el
  shortcode; el importer lo convierte.
- `formulario_producto` también se convierte a shortcode en el importer, por lo
  que en el demo va el nombre del formulario.
- La función de fallback en `functions.php` debe considerar tanto el caso en
  que SCF devuelva vacío como el caso en que el campo no exista.

## 10. Riesgos y mitigaciones

| Riesgo | Mitigación |
|---|---|
| Placeholders feos | Aceptado para la primera versión; luego se reemplazan por imágenes propias o de licencia clara. |
| CSS base no soporta bien `classic` en mobile | FRONT-002 debe probar y ajustar solo CSS base. |
| Campos nuevos no tienen fallback | BACK-002 verifica `functions.php` y agrega helpers. |
| Demo conflictiva con librería/pastelería | El importer dinámico solo activa una demo a la vez. |

## 11. Historial

- 2026-11-02 — Especificación inicial creada por `chow-lead`.
