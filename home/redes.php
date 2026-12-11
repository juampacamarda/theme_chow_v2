<section id="seccion-redes" class="d-flex align-items-center" <?php
    $redes_seccion = get_field('redes_seccion', 'option');
    if ($redes_seccion && isset($redes_seccion['fondo_redes']) && $redes_seccion['fondo_redes']) { 
        echo 'style="background-image:url(\'' . esc_url($redes_seccion['fondo_redes']) . '\'); background-size:cover;background-repeat:no-repeat"'; 
    } 
?> >

    <div class="container">
        <h2>Seguinos también en nuestras Redes Sociales !</h2>
        <p class="text-center">  Ofertas y productos exclusivos.</p>
        <ul class="redes nav d-flex justify-content-center">
            <?php if ( get_field( 'facebook_link', 'option') ) { ?>
                <li>
                    <?php
                        $facebook_link = get_field( 'facebook_link', 'option' );
                        if ( is_array( $facebook_link ) ) {
                            $facebook_link = isset( $facebook_link['url'] ) ? $facebook_link['url'] : '';
                        }
                    ?>
                    <?php if ( $facebook_link ) { ?>
                        <a href="<?php echo esc_url( $facebook_link ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                            <i class="fab fa-facebook-f" aria-hidden="true"></i>
                        </a>
                    <?php } ?>
                </li>
            <?php } ?>
            <?php if ( get_field( 'twitter_link', 'option') ) { ?>
                <li>
                    <?php
                        $twitter_link = get_field( 'twitter_link', 'option' );
                        if ( is_array( $twitter_link ) ) {
                            $twitter_link = isset( $twitter_link['url'] ) ? $twitter_link['url'] : '';
                        }
                    ?>
                    <?php if ( $twitter_link ) { ?>
                        <a href="<?php echo esc_url( $twitter_link ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Twitter">
                            <i class="fab fa-twitter" aria-hidden="true"></i>
                        </a>
                    <?php } ?>
                </li>
            <?php } ?>
            <?php if ( get_field( 'instagram_link', 'option') ) { ?>
                <li>
                    <?php
                        $instagram_link = get_field( 'instagram_link', 'option' );
                        if ( is_array( $instagram_link ) ) {
                            $instagram_link = isset( $instagram_link['url'] ) ? $instagram_link['url'] : '';
                        }
                    ?>
                    <?php if ( $instagram_link ) { ?>
                        <a href="<?php echo esc_url( $instagram_link ); ?>" aria-label="Instagram">
                            <i class="fab fa-instagram" aria-hidden="true"></i>
                        </a>
                    <?php } ?>
                </li>
            <?php } ?>
            <?php if ( get_field( 'wsp_link', 'option') ) { ?>
                <li>
                    <?php
                        $wsp_link = get_field( 'wsp_link', 'option' );
                        if ( is_array( $wsp_link ) ) {
                            $wsp_link = isset( $wsp_link['url'] ) ? $wsp_link['url'] : '';
                        }
                        $wsp_url = $wsp_link;
                        if ( $wsp_link && ! preg_match( '#^https?://#i', $wsp_link ) ) {
                            $wsp_url = 'https://wa.me/' . preg_replace( '/\D/', '', $wsp_link );
                        }
                    ?>
                    <?php if ( $wsp_url ) { ?>
                        <a href="<?php echo esc_url( $wsp_url ); ?>" aria-label="WhatsApp">
                            <i class="fab fa-whatsapp" aria-hidden="true"></i>
                        </a>
                    <?php } ?>
                </li>
            <?php } ?>

        </ul>
    </div>
</section>