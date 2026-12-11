# 🎨 Configuración SCF - Chow Theme v2.0

## 🧩 Sistema SCF (Secure Custom Fields)
El tema utiliza SCF (Secure Custom Fields) para gestionar todas las opciones del sitio. Los campos se organizan en grupos y se sincronizan automáticamente desde la carpeta `acf-json/`.

## 📁 Estructura de Grupos de Campos
```
acf-json/
├── group_empresa.json      # Configuración de empresa (colores, logos, contacto)
├── group_contenido_home.json # Homepage: sliders, newsletter, carruseles
├── group_formularios.json   # Formularios personalizados
├── group_slider_home.json   # Configuración de sliders
├── group_flexible_page.json # Páginas flexibles
└── group_avanzado.json      # Opciones avanzadas
```

## 🏷️ Grupos SCF de término (BACK-015)

Los términos de WooCommerce son la fuente de verdad de identidad, jerarquía,
archivo y filtrado. SCF solo agrega metadata de presentación:

| Grupo (local) | Taxonomía | Campos | Field keys |
|---|---|---|---|
| `group_chow_product_cat_presentacion` | `product_cat` | `descripcion_corta`, `color`, `destacado`, `orden` | `field_product_cat_*` |
| `group_chow_product_brand_presentacion` | `product_brand` | mismos campos | `field_product_brand_*` |

- `product_tag` **no** tiene grupo SCF en v1 (solo asignación y archivo).
- La imagen de categoría y el logo de editorial usan el `thumbnail_id` nativo de
  WooCommerce. No hay campos SCF de imagen/logo.
- Los campos se registran como **grupos locales** con
  `acf_add_local_field_group()` en `inc/term-fields.php`. Son código versionado
  con el theme y **no** se guardan en `acf-json/`.
- Si se prefiere administrarlos como grupos de base de datos, crearlos en el
  admin de SCF, exportarlos a `acf-json/` y eliminar el registro local para no
  duplicar grupos.
- Lectura: helpers `chow_get_term_field()`, `chow_get_term_image()`,
  `chow_get_featured_terms()` y `chow_get_ordered_terms()` en
  `inc/term-fields.php`.

## 🔄 Auto-Sync de JSON
- Los archivos JSON en `acf-json/` se sincronizan automáticamente con el panel de SCF
- Cualquier cambio en los JSON se refleja en tiempo real en el admin
- Para forzar sincronización: ir a **SCF > Grupos de campos > Sync available**

## 🎨 Variables CSS desde SCF
Los colores del tema se gestionan desde campos SCF:
```php
// En functions.php
$color_ppal = get_field('color_principal', 'option') ?: '#D60B52';
```
Estas variables se inyectan en el CSS mediante:
```css
:root {
    --chow_ppal: <?php echo esc_attr($color_ppal); ?>;
    --chow_secundario: <?php echo esc_attr($color_secundario); ?>;
    --chow_txt: <?php echo esc_attr($color_texto); ?>;
    --chow_blanco: <?php echo esc_attr($color_fondo); ?>;
}
```

## 📄 Páginas de Opciones en Admin
- **Página principal:** Apariencia > Chow theme
- **Sub-páginas:**
  - Empresa
  - Slider Home
  - Contenido Home
  - Formularios
  - Avanzado

## 🛠️ Protocolos para Gestionar SCF
1. **Agregar nuevo grupo de campos:**
   - Crear archivo JSON en `acf-json/`
   - Definir campos con claves únicas
   - Activar sincronización en SCF
2. **Actualizar campo existente:**
   - Modificar el JSON
   - Forzar sincronización en SCF
3. **Eliminar campo:**
   - Eliminar del JSON
   - Desactivar en SCF
4. **Validar campos:**
   - Usar validaciones en SCF (ej: formato email, números)

## ✅ Checklist Pre-Actualización
- [ ] Campos únicos en cada grupo
- [ ] Validaciones adecuadas
- [ ] Sincronización forzada después de cambios
- [ ] Documentar cambios en `docs/04-acf-config.md`
