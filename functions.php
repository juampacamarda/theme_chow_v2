<?php
// Include modular files
require_once get_template_directory() . '/inc/acf-config.php';
require_once get_template_directory() . '/inc/term-fields.php';
require_once get_template_directory() . '/demos/importer.php';
require_once get_template_directory() . '/demos/loader.php';

/*Este código muestra los estilos que aplicamos en el archivo custom-login-styles.css dentro de la carpeta login*/
function custom_login() {
  wp_enqueue_style( 'custom-login-css', get_stylesheet_directory_uri() . '/assets/css/chow-base-style.css', array(), '1.0' );
}
add_action( 'login_head', 'custom_login' );
function custom_url_login() {
	return '#'; // Ponemos la web que queramos.
}
add_filter( 'login_headerurl', 'custom_url_login' );

//colores desde ACF

if ( ! function_exists( 'chow_relative_luminance' ) ) {
    function chow_relative_luminance( $hex ) {
        $hex = ltrim( (string) $hex, '#' );
        if ( 3 === strlen( $hex ) ) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        if ( ! preg_match( '/^[0-9a-f]{6}$/i', $hex ) ) {
            return null;
        }
        $channels = array(
            hexdec( substr( $hex, 0, 2 ) ) / 255,
            hexdec( substr( $hex, 2, 2 ) ) / 255,
            hexdec( substr( $hex, 4, 2 ) ) / 255,
        );
        foreach ( $channels as $index => $channel ) {
            $channels[ $index ] = $channel <= 0.03928 ? $channel / 12.92 : pow( ( $channel + 0.055 ) / 1.055, 2.4 );
        }
        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }
}

if ( ! function_exists( 'chow_get_contrast_color' ) ) {
    function chow_get_contrast_color( $hex, $dark = '#1c1c1c' ) {
        $luminance = chow_relative_luminance( $hex );
        if ( null === $luminance ) {
            return '#ffffff';
        }
        $dark_luminance = chow_relative_luminance( $dark );
        if ( null === $dark_luminance ) {
            $dark_luminance = 0.011;
        }
        $white_contrast = 1.05 / ( $luminance + 0.05 );
        $dark_contrast  = ( $luminance + 0.05 ) / ( $dark_luminance + 0.05 );
        return $white_contrast >= $dark_contrast ? '#ffffff' : $dark;
    }
}

function chow_theme_customize_css() {
    // Obtener colores desde ACF con fallbacks a los valores por defecto
    $color_ppal = get_field('color_principal', 'option') ?: '#D60B52';
    $color_secundario = get_field('color_secundario', 'option') ?: '#1d71b8';
    $color_txt = get_field('color_texto', 'option') ?: '#5f5f5f';
    $color_blanco = get_field('color_fondo', 'option') ?: '#ffffff';
    $on_ppal = chow_get_contrast_color( $color_ppal );
    $on_secundario = chow_get_contrast_color( $color_secundario );
    ?>
    <style type="text/css">
        :root {
            --chow_ppal: <?php echo esc_attr($color_ppal); ?>;
            --chow_secundario: <?php echo esc_attr($color_secundario); ?>;
            --chow_txt: <?php echo esc_attr($color_txt); ?>;
            --chow_blanco: <?php echo esc_attr($color_blanco); ?>;
            --chow-on-brand: <?php echo esc_attr($on_ppal); ?>;
            --chow-on-secondary: <?php echo esc_attr($on_secundario); ?>;
        }
    </style>
    <?php
}
add_action('wp_head', 'chow_theme_customize_css');



//abajo carga estilos

if (!function_exists('theme_scripts')) {
    function theme_scripts() {
        // Estilos
        wp_enqueue_style('theme-style', get_template_directory_uri() . '/assets/css/chow-base-style.css');
        wp_enqueue_style('theme-wc', get_template_directory_uri() . '/assets/css/chow-wc.css');
        wp_enqueue_style('chow-components', get_template_directory_uri() . '/assets/css/chow-components.css', array(), '1.0');
        wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css');
        wp_enqueue_style('owl', get_template_directory_uri() . '/assets/owlcarousel/owl.carousel.min.css');
        wp_enqueue_style('owltheme', get_template_directory_uri() . '/assets/owlcarousel/owl.carousel.min.css');
        wp_enqueue_style('animatecss', 'https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.2/animate.min.css');
        wp_enqueue_style('aoscss', 'https://unpkg.com/aos@next/dist/aos.css');
        
        // Scripts
        wp_enqueue_script('jquery', 'https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js');
        wp_enqueue_script('popper', 'https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js');
        wp_enqueue_script('bootstrapjs', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js');
        wp_enqueue_script('prefix-font-awesome', 'https://kit.fontawesome.com/ef7428ba99.js');
        wp_enqueue_script('theme-js', get_template_directory_uri() . '/assets/js/theme-chow.js');
        wp_enqueue_script('owljs', get_template_directory_uri() . '/assets/owlcarousel/owl.carousel.min.js');
        wp_enqueue_script('aosjs', 'https://unpkg.com/aos@next/dist/aos.js');
    }
    add_action('wp_enqueue_scripts', 'theme_scripts');
}


//agregar custom logo
function mytheme_setup() {
    add_theme_support('custom-logo', array(
	'flex-height' => true,
	'flex-width'  => true,
	'header-text' => array( 'site-title', 'site-description' ),
) );}
add_action('after_setup_theme', 'mytheme_setup');

//cambiar la clase del logo
add_filter( 'get_custom_logo', 'change_logo_class' );

function change_logo_class( $html ) {

    $html = str_replace( 'custom-logo-link', 'home-link-lg d-none d-lg-block', $html );
	$html = str_replace( 'custom-logo', 'img-fluid',  $html );

    return $html;
}
add_filter( 'get_custom_logo', function( $html, $blog_id ) {
    $html = str_replace( 'itemprop="logo"', 'itemprop="logo" title=""', $html );
    return $html;
 }, 10, 2 );

//nav menu and thumbnails

if (function_exists('register_nav_menus')){
	register_nav_menus (array('superior'=>'Menu Principal Superior'));
	register_nav_menus (array('wootienda'=>'menu tienda'));
	register_nav_menus (array('footer'=>'Menu footer b'));

}
function add_link_atts($atts) {
$atts['class'] = "nav-link";
return $atts;
}
add_filter( 'nav_menu_link_attributes', 'add_link_atts');
//navlink


if ( function_exists( 'add_theme_support' ) ) { 
		add_theme_support( 'post-thumbnails' );
}

//mostrar barra admin
if (is_user_logged_in()) {
    show_admin_bar(true);
}#end if

//abajo carga shortcodes
add_filter('the_excerpt', 'do_shortcode');

// Procesar shortcodes en campos ACF (textarea y text)
add_filter('acf/format_value/type=textarea', function( $value ) {
    if ( is_string( $value ) ) {
        return do_shortcode( $value );
    }
    return $value;
});

add_filter('acf/format_value/type=text', function( $value ) {
    if ( is_string( $value ) ) {
        return do_shortcode( $value );
    }
    return $value;
});

// Procesar shortcodes en todos los campos ACF (fallback seguro)
add_filter('acf/format_value', function( $value ) {
    if ( is_string( $value ) ) {
        return do_shortcode( $value );
    }
    return $value;
});

// Enable shortcodes in widgets
add_filter('widget_text', 'do_shortcode');


//subir svg
function custom_mimes( $mimes = array() ) {
	// New allowed mime types.
    $mimes['svg'] = 'image/svg+xml';
    $mimes['svgz'] = 'image/svg+xml';
    return $mimes;
}
add_filter( 'upload_mimes', 'custom_mimes' );
//fin subir svg

//woocomerce
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);
add_action('woocommerce_before_main_content', 'my_theme_wrapper_start', 10);
add_action('woocommerce_after_main_content', 'my_theme_wrapper_end', 10);

function my_theme_wrapper_start() {
    echo '<main class="site-content"><div class="container py-3">';
}

function my_theme_wrapper_end() {
    echo '</div></main>';
}

function plantilla_add_woocommerce_support() {
    add_theme_support( 'woocommerce', array(
        'thumbnail_image_width' => '',
        'single_image_width'    => '',

        'product_grid'          => array(
            'default_rows'    => 4,
            'min_rows'        => 2,
            'max_rows'        => 8,
            'default_columns' => 4,
            'min_columns'     => 2,
            'max_columns'     => 5,
        ),
    ) );

    // Single Product Gallery Addons
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );  
    
}
add_action( 'after_setup_theme', 'plantilla_add_woocommerce_support');

function zona_widgets_woo() {

    register_sidebar( array(
        'name'          => 'widget-woocommerce',
        'id'            => 'id-nueva-zona',
        'description'   => 'Descripción de la nueva Zona de Widgets',
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
    
    }
add_action( 'widgets_init', 'zona_widgets_woo' );

function relacionados(){
    remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
    add_action( 'woocommerce_after_single_product', 'woocommerce_output_related_products' );
 }
 add_action( 'woocommerce_before_main_content', 'relacionados' );


/* widget buscador header */
function widget_buscador() {
    register_sidebar( array(
    'name' => 'Nueva Zona Widget',
    'id' => 'zonabuscador',
    'description' => 'Descripción de la nueva Zona de Widgets',
    'before_widget' => '<div class="widget-class">',
    'after_widget' => '</div>',
    'before_title' => '<h2 class="widget-title">',
    'after_title' => '</h2>',
    ) );
    }
	add_action( 'widgets_init', 'widget_buscador' );
	
/*
 * Register Custom Navigation Walker
 */
function register_navwalker(){
	require_once get_template_directory() . '/class-wp-bootstrap-navwalker.php';
}
add_action( 'after_setup_theme', 'register_navwalker' );


//agregar iconito carro



add_action( 'woocommerce_before_shop_loop_item_title', function() {
   global $product;
   if ( !$product->is_in_stock() ) {
       echo '<span class="now_sold">AGOTADO</span>';
   }
});

/*solo productos en la busqueda*/

function chow_search_filter_pages($query) {
    if ($query->is_search) {
        $query->set('post_type', 'product');
        $query->set( 'wc_query', 'product_query' );
    }
    return $query;
}
add_filter('pre_get_posts','chow_search_filter_pages');

/* funcion formulario de productos */
function chow_formulario_productos(){
    echo get_template_part( './contactoproductos' );
}

/* funcion slide shop */
function chow_slide_shop(){
    // Verificar si se debe mostrar el slider en la tienda
    $mostrar_slider = get_field( 'mostrar_slider_tienda', 'option' );
    
    // Si la opción está habilitada, mostrar el slider
    if ( $mostrar_slider ) {
        echo get_template_part( './home/slide' );
    }
}

add_action( 'woocommerce_before_main_content', 'chow_slide_shop', 5 );

/*function aviso_tienda(){
    echo get_template_part( './woocommerce/aviso-tienda' );
}*/

/* formulario de productos */

/* agregar formulario de productos */
add_action( 'woocommerce_after_single_product_summary', 'chow_formulario_productos', 16 );

//remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );

//remove_action ( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );

//add_action( 'woocommerce_before_cart_totals', 'aviso_tienda' );

/* Modifica Listado de provincias

add_filter('woocommerce_states', 'lista_provincias');

function lista_provincias( $provincias ) {

$provincias ['AR'] = array(

'C' => 'Ciudad Autónoma de Buenos Aires',

); //CODIGO Y NOMBRES DE PROVINCIAS DISPONIBLES

return $provincias;

}
*/

/*ocultar add to cart del loop*/ 
//remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart');

/**

 * Cambiar el número de columnas

 */

add_filter('loop_shop_columns', 'loop_columns', 999);

if (!function_exists('loop_columns')) {

 function loop_columns() {

 return 4; // 4 productos por fila por defecto

 }

}

/* Filtro para Bootstrap 5 data attributes en navwalker */
add_filter( 'nav_menu_link_attributes', 'chow_bs5_dropdown_data_attribute', 20, 3 );
function chow_bs5_dropdown_data_attribute( $atts, $item, $args ) {
    if ( is_a( $args->walker, 'WP_Bootstrap_Navwalker' ) ) {
        if ( array_key_exists( 'data-toggle', $atts ) ) {
            unset( $atts['data-toggle'] );
            $atts['data-bs-toggle'] = 'dropdown';
        }
    }
    return $atts;
}

/**
 * Obtener el estilo de tarjeta de producto
 * Utiliza el valor del bloque si existe, y si no, usa el predeterminado global
 * 
 * @param mixed $card_style_override Valor del campo card_style del bloque o null
 * @return string El estilo de tarjeta a usar (classic, hover_visual, etc)
 */
function chow_get_card_style( $card_style_override = null ) {
    // Si hay un valor explícito (no vacío), usarlo
    if ( ! empty( $card_style_override ) ) {
        return $card_style_override;
    }
    
    // Si no, obtener el predeterminado global de la tienda
    $default_style = get_field( 'card_style_default', 'option' );
    
    // Si no hay nada configurado, retornar 'classic' como fallback
    return ! empty( $default_style ) ? $default_style : 'classic';
}

/**
 * Obtener la clase CSS de la tarjeta de producto
 * Retorna una clase numérica para identificar el tipo de tarjeta
 * 
 * @param string $card_style El estilo de tarjeta (classic, hover_visual, etc)
 * @return string La clase CSS (chow-product-card-01, chow-product-card-02, etc)
 */
function chow_get_card_class( $card_style = 'classic' ) {
    $card_classes = array(
        'classic' => 'chow-product-card-01',
        'hover_visual' => 'chow-product-card-02',
        'flip' => 'chow-product-card-03',
    );
    
    return isset( $card_classes[$card_style] ) ? $card_classes[$card_style] : 'chow-product-card-01';
}

/**
 * Cargar el template de tarjeta de producto correcto
 * Usa get_template_part para permitir sobrescritura en child themes
 * 
 * @param WC_Product $product El objeto producto de WooCommerce
 * @param string $card_style El estilo de tarjeta a cargar
 */
function chow_load_product_card( $product, $card_style = 'classic' ) {
    // Validar que $product sea un objeto WC_Product
    if ( ! is_a( $product, 'WC_Product' ) ) {
        return;
    }
    
    // Establecer el producto global para que esté disponible en el template
    global $product;
    
    // Cargar el template del estilo de tarjeta especificado
    // Fallback a 'classic' si el template no existe
    get_template_part( 'woocommerce/loop/card', $card_style );
}

/**
 * Remover hooks por defecto de WooCommerce que no necesitamos en nuestro diseño personalizado
 */
remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open' );
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close' );
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail' );
remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title' );
remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart' );

/**
 * Agregar clase de estilo de tarjeta a las clases del producto.
 *
 * Solo aplica a productos dentro de un loop (shop, archivos, categoría/tag,
 * related, up-sells, cross-sells y shortcodes). El contenedor principal de la
 * ficha individual también usa `wc_product_class()`, pero no es un loop: si se
 * le agrega la clase de card, el CSS de las tarjetas
 * (`display:flex; flex-direction:column; text-align:center; ...`) apila la
 * galería y el resumen. Los loops setean `wc_get_loop_prop( 'name' )`; el
 * contenedor principal del single lo deja vacío.
 */
add_filter( 'woocommerce_post_class', function( $classes, $product ) {
    if ( ! is_a( $product, 'WC_Product' ) ) {
        return $classes;
    }

    // Excluir únicamente el contenedor principal de la ficha individual.
    // En related/up-sells/cross-sells el loop prop `name` no está vacío.
    if ( is_product() && empty( wc_get_loop_prop( 'name' ) ) ) {
        return $classes;
    }

    $card_class = chow_get_card_class( chow_get_card_style() );

    if ( ! in_array( $card_class, $classes, true ) ) {
        $classes[] = $card_class;
    }

    return $classes;
}, 10, 2 );

/**
 * Abrir el <li> con todas las clases de WooCommerce + la nuestra
 */
add_action( 'woocommerce_before_shop_loop_item', function() {
    global $product;
    
    // Obtener todas las clases que WooCommerce añadiría
    $classes = get_post_class( '', get_the_ID() );
    
    // Agregar nuestra clase de estilo de tarjeta
    $card_style = chow_get_card_style();
    $card_class = chow_get_card_class( $card_style );
    $classes[] = $card_class;
    
    echo '<li class="' . esc_attr( implode( ' ', $classes ) ) . '">';
}, 10 );

/**
 * Cerrar el </li>
 */
add_action( 'woocommerce_after_shop_loop_item', function() {
    echo '</li>';
}, 100 );

// Solución para error EXIF en imágenes de productos
// Deshabilitar la lectura de EXIF para evitar warnings con imágenes corruptas
add_filter( 'wp_read_image_metadata', '__return_false' );

// Función para manejar errores de EXIF silenciosamente
function chow_handle_exif_error($errno, $errstr, $errfile, $errline) {
    // Solo suprimir warnings relacionados con EXIF
    if (strpos($errstr, 'exif_read_data') !== false || strpos($errstr, 'EXIF') !== false) {
        return true; // Suprimir el error
    }
    return false; // Dejar que otros errores se muestren
}
set_error_handler('chow_handle_exif_error', E_WARNING);

// Filtro adicional para manejar errores en wp_generate_attachment_metadata
add_filter( 'wp_generate_attachment_metadata', function( $metadata, $attachment_id ) {
    // Si hay un error de EXIF, continuar sin los datos EXIF
    if ( is_wp_error( $metadata ) ) {
        return array();
    }
    return $metadata;
}, 10, 2 );
