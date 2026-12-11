<section id="clientes-botonera">
    <div class="container-fluid">
        <div class="tittle-botonera">
            <h3 class="text-center cursiva" style="font-weight:900">Nuestras Marcas</h3>
        </div>

        <?php
        /*
         * Origen de datos (FRONT-010):
         *   1. Términos `product_brand` destacados con imagen nativa (logo).
         *   2. Fallback exacto al repeater `carrusel_logos`.
         *
         * Si `product_brand` no existe o no hay términos con imagen, se usa el
         * repeater tal como estaba antes de FRONT-010. Nunca se inventan logos.
         */
        $carrusel_logos = get_field( 'carrusel_logos', 'option' ) ?: array();

        $brand_cards = array();

        if (
            function_exists( 'chow_get_featured_terms' )
            && function_exists( 'chow_get_term_image' )
            && function_exists( 'chow_get_term_field' )
            && taxonomy_exists( 'product_brand' )
        ) {
            $brand_terms = chow_get_featured_terms( 'product_brand' );

            foreach ( $brand_terms as $term ) {
                if ( ! $term instanceof WP_Term ) {
                    continue;
                }

                $imagen = chow_get_term_image( $term, 'woocommerce_thumbnail', 'product_brand' );

                // Sin logo nativo no hay tarjeta: evita slides vacíos.
                if ( empty( $imagen['url'] ) ) {
                    continue;
                }

                $link = get_term_link( $term );

                $brand_cards[] = array(
                    'term'        => $term,
                    'imagen'      => $imagen,
                    'link'        => is_wp_error( $link ) ? '' : $link,
                    'descripcion' => chow_get_term_field( $term, 'descripcion_corta', 'product_brand' ),
                );
            }
        }

        $usar_terminos = ! empty( $brand_cards );

        /*
         * `.productos` trae estilos legacy pensados para el repeater (el link
         * es un overlay absoluto). En modo términos se omite para no ocultar
         * el enlace real al archivo de marca; `.chow-logo-strip` define su
         * propio layout.
         */
        $clases_carrusel = $usar_terminos
            ? 'owl-carousel owl-theme chow-logo-strip'
            : 'productos owl-carousel owl-theme';

        if ( $usar_terminos || ! empty( $carrusel_logos ) ) {
        ?>
        <ul id="slide-clientes" class="<?php echo esc_attr( $clases_carrusel ); ?>">
            <?php if ( $usar_terminos ) : ?>
                <?php foreach ( $brand_cards as $card ) :
                    $term        = $card['term'];
                    $imagen      = $card['imagen'];
                    $link_url    = $card['link'];
                    $descripcion = $card['descripcion'];
                ?>
                    <li data-aos="fade-up">
                        <?php if ( $link_url ) : ?>
                            <a class="chow-logo-item"
                               href="<?php echo esc_url( $link_url ); ?>"
                               title="<?php echo esc_attr( $term->name ); ?>">
                                <img src="<?php echo $imagen['url']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- URL escapada por el helper. ?>"
                                     alt="<?php echo $imagen['alt']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- alt escapado por el helper. ?>"
                                     width="<?php echo (int) $imagen['width']; ?>"
                                     height="<?php echo (int) $imagen['height']; ?>"
                                     loading="lazy">
                                <span class="chow-logo-name"><?php echo esc_html( $term->name ); ?></span>
                                <?php if ( $descripcion ) : ?>
                                    <span class="chow-logo-desc"><?php echo $descripcion; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- texto escapado por el helper. ?></span>
                                <?php endif; ?>
                            </a>
                        <?php else : ?>
                            <div class="chow-logo-item">
                                <img src="<?php echo $imagen['url']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- URL escapada por el helper. ?>"
                                     alt="<?php echo $imagen['alt']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- alt escapado por el helper. ?>"
                                     width="<?php echo (int) $imagen['width']; ?>"
                                     height="<?php echo (int) $imagen['height']; ?>"
                                     loading="lazy">
                                <span class="chow-logo-name"><?php echo esc_html( $term->name ); ?></span>
                                <?php if ( $descripcion ) : ?>
                                    <span class="chow-logo-desc"><?php echo $descripcion; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- texto escapado por el helper. ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            <?php else : ?>
                <?php foreach ( $carrusel_logos as $logo ) {
                    $imagen = isset( $logo['imagen'] ) ? $logo['imagen'] : '';
                    $link = isset( $logo['link'] ) ? $logo['link'] : '';
                    $nombre = isset( $logo['nombre_del_link'] ) ? $logo['nombre_del_link'] : ''
                ?>
                    <li data-aos="fade-up">
                        <?php if ( $imagen ) { ?>
                            <img src="<?php echo esc_url( $imagen );?>" alt="<?php echo esc_attr( $nombre ); ?>" class="d-block img-fluid">

                            <?php if ( $link ) :
                                $link_url = is_array( $link ) ? ( isset( $link['url'] ) ? $link['url'] : '' ) : $link;
                                $link_target = is_array( $link ) && isset( $link['target'] ) ? $link['target'] : '';
                            ?>
                                <a href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
                                    <?php echo esc_html( $nombre ); ?>
                                </a>
                            <?php endif; ?>
                        <?php } ?>
                    </li>
                <?php } ?>
            <?php endif; ?>
        </ul>
        <?php } ?>
    </div>
</section>
