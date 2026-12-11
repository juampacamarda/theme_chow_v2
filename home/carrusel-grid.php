<?php
/**
 * Grid de Imágenes Destacadas (CHOW-NEW)
 *
 * Origen de datos (FRONT-010):
 *   1. Términos `product_cat` destacados con imagen nativa (`thumbnail_id`).
 *   2. Fallback exacto al repeater `carrusel_productos_destacados`.
 *
 * El modo por términos se activa solo si `chow_get_featured_terms()` devuelve
 * al menos un término con imagen. Los términos sin imagen se omiten para no
 * renderizar tarjetas vacías. Si no hay términos válidos, se usa el repeater
 * tal como estaba antes de FRONT-010.
 *
 * Alternativa al carrusel Owl para demos que prefieren layout estático.
 * Se activa cuando layout_carrusel_destacados === 'grid'.
 *
 * @version 1.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Título y descripción personalizables
$titulo_seccion      = get_field( 'titulo_carrusel_destacados', 'option' );
$descripcion_seccion = get_field( 'descripcion_carrusel_destacados', 'option' );

if ( ! $titulo_seccion ) {
    $titulo_seccion = 'Nuestros Productos';
}

// Acceder al repeater (fallback)
$carrusel_productos = get_field( 'carrusel_productos_destacados', 'option' ) ?: array();

/*
 * Modo términos: categorías de producto destacadas con imagen.
 * Se construye un array plano para no consultar meta por tarjeta en el loop.
 */
$term_cards = array();

if (
    function_exists( 'chow_get_featured_terms' )
    && function_exists( 'chow_get_term_image' )
    && function_exists( 'chow_get_term_field' )
    && taxonomy_exists( 'product_cat' )
) {
    $terms = chow_get_featured_terms( 'product_cat' );

    foreach ( $terms as $term ) {
        if ( ! $term instanceof WP_Term ) {
            continue;
        }

        $imagen = chow_get_term_image( $term, 'woocommerce_thumbnail', 'product_cat' );

        // Sin imagen nativa no hay tarjeta: evita cards vacías y roturas.
        if ( empty( $imagen['url'] ) ) {
            continue;
        }

        $link  = get_term_link( $term );
        $color = chow_get_term_field( $term, 'color', 'product_cat' );

        // Defensa extra: el helper ya valida HEX, pero no se emite nada que no
        // sea un HEX seguro en el atributo style.
        if ( $color && ! preg_match( '/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/', $color ) ) {
            $color = '';
        }

        $term_cards[] = array(
            'term'        => $term,
            'imagen'      => $imagen,
            'link'        => is_wp_error( $link ) ? '' : $link,
            'descripcion' => chow_get_term_field( $term, 'descripcion_corta', 'product_cat' ),
            'color'       => $color,
        );
    }
}

$usar_terminos = ! empty( $term_cards );

if ( $usar_terminos || ! empty( $carrusel_productos ) ) :
?>
<section id="prod-botonera" class="chow-image-grid-section">
    <div class="container-fluid">
        <div class="tittle-botonera">
            <h2 class="chow-section-title text-center"><?php echo esc_html( $titulo_seccion ); ?></h2>
            <?php if ( $descripcion_seccion ) : ?>
                <p class="text-center mb-0 descripcion-seccion">
                    <?php echo wp_kses_post( $descripcion_seccion ); ?>
                </p>
            <?php endif; ?>
        </div>

        <div class="row chow-image-grid g-3 mt-4">
            <?php if ( $usar_terminos ) : ?>
                <?php foreach ( $term_cards as $card ) :
                    $term        = $card['term'];
                    $imagen      = $card['imagen'];
                    $link_url    = $card['link'];
                    $descripcion = $card['descripcion'];
                    $color       = $card['color'];

                    // Solo HEX validado por el helper; se expone como variable CSS.
                    $style_atributo = $color ? ' style="--chow-term-accent: ' . esc_attr( $color ) . ';"' : '';
                ?>
                    <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up">
                        <?php if ( $link_url ) : ?>
                            <a href="<?php echo esc_url( $link_url ); ?>"
                               class="chow-image-card chow-image-card--term"
                               title="<?php echo esc_attr( $term->name ); ?>"<?php echo $style_atributo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- atributo compuesto con esc_attr. ?>>
                                <img src="<?php echo $imagen['url']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- URL escapada por el helper. ?>"
                                     alt="<?php echo $imagen['alt']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- alt escapado por el helper. ?>"
                                     width="<?php echo (int) $imagen['width']; ?>"
                                     height="<?php echo (int) $imagen['height']; ?>"
                                     loading="lazy">
                                <span class="chow-image-label">
                                    <span class="chow-image-label__name"><?php echo esc_html( $term->name ); ?></span>
                                    <?php if ( $descripcion ) : ?>
                                        <span class="chow-image-label__desc"><?php echo $descripcion; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- texto escapado por el helper. ?></span>
                                    <?php endif; ?>
                                </span>
                            </a>
                        <?php else : ?>
                            <div class="chow-image-card chow-image-card--term"<?php echo $style_atributo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- atributo compuesto con esc_attr. ?>>
                                <img src="<?php echo $imagen['url']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- URL escapada por el helper. ?>"
                                     alt="<?php echo $imagen['alt']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- alt escapado por el helper. ?>"
                                     width="<?php echo (int) $imagen['width']; ?>"
                                     height="<?php echo (int) $imagen['height']; ?>"
                                     loading="lazy">
                                <span class="chow-image-label">
                                    <span class="chow-image-label__name"><?php echo esc_html( $term->name ); ?></span>
                                    <?php if ( $descripcion ) : ?>
                                        <span class="chow-image-label__desc"><?php echo $descripcion; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- texto escapado por el helper. ?></span>
                                    <?php endif; ?>
                                </span>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <?php foreach ( $carrusel_productos as $producto ) :
                    $imagen = isset( $producto['imagen'] ) ? $producto['imagen'] : '';
                    $link   = isset( $producto['link'] ) ? $producto['link'] : array();
                    $nombre = isset( $producto['nombre_del_link'] ) ? $producto['nombre_del_link'] : '';

                    if ( ! $imagen ) {
                        continue;
                    }

                    $link_url    = '';
                    $link_target = '';
                    $link_title  = $nombre;

                    if ( $link && ! empty( $link ) ) {
                        $link_url    = isset( $link['url'] ) ? $link['url'] : ( is_string( $link ) ? $link : '' );
                        $link_target = isset( $link['target'] ) ? $link['target'] : '';
                        $link_title  = isset( $link['title'] ) ? $link['title'] : $nombre;
                    }
                ?>
                    <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up">
                        <?php if ( $link_url ) : ?>
                            <a href="<?php echo esc_url( $link_url ); ?>"
                               class="chow-image-card"
                               <?php echo $link_target ? 'target="' . esc_attr( $link_target ) . '"' : ''; ?>
                               title="<?php echo esc_attr( $link_title ); ?>">
                                <img src="<?php echo esc_url( $imagen ); ?>"
                                     alt="<?php echo esc_attr( $nombre ); ?>"
                                     loading="lazy">
                                <span class="chow-image-label"><?php echo esc_html( $nombre ); ?></span>
                            </a>
                        <?php else : ?>
                            <div class="chow-image-card">
                                <img src="<?php echo esc_url( $imagen ); ?>"
                                     alt="<?php echo esc_attr( $nombre ); ?>"
                                     loading="lazy">
                                <span class="chow-image-label"><?php echo esc_html( $nombre ); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>
