<!doctype html>
<html <?php language_attributes(); ?>>

<head>
		<!-- Required meta tags -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

		<?php wp_head(); ?>
		<title><?php echo get_bloginfo( 'name' ); ?></title>
		<meta name="Title" content="<?php echo get_bloginfo( 'name' ); ?>">
		<?php if ( get_field( 'google_analytics', 'option') ) { ?>
			<?php the_field( 'google_analytics','option' ); ?>
		<?php } ?>
		<?php if ( get_field( 'fb_pix', 'option') ) { ?>
			<?php the_field( 'fb_pix','option' ); ?>
		<?php } ?>
		<?php if ( get_field( 'otro_code', 'option') ) { ?>
			<?php the_field( 'otro_code','option' ); ?>
		<?php } ?>
</head>

<body <?php body_class() ?>>
<?php wp_body_open(); ?>
<div class="site-container">
		<header>
				<div class="topbar d-none d-md-block">
						<div class="container-fluid">
								<div class="row d-flex align-items-center  justify-content-between"> 

										<div class="col-12 col-sm-5 col-md-5 d-flex align-items-center">
												<div class="navbar-brand">
														<?php
																// Logo Desktop - Get from ACF or use fallback
																$logo_desktop = get_field('logo_header_desktop', 'option');
																$logo_url = $logo_desktop ? $logo_desktop : get_template_directory_uri() . '/assets/img/logo_color.png';
														?>
														<a href="<?php echo get_home_url(); ?>" class="home-link-xs d-block" rel="home">
																<img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo get_bloginfo('name'); ?>" class="img-fluid">
														</a>
												</div>
												
										</div>

										<div class="col-5 col-sm-5 col-lg-6 justify-content-end datos_right">
												<ul class="nav hidden-xs hidden-sm" id="tabla-navdatos">
														
														<li class="redes border-r padding-datos">
																<!--<<h3 class="title-datos">Nuestras redes</h3>-->
																<ul class="nav data-datos header-redes">
																		<?php $instagram = get_field('instagram_link', 'option');
																		if ($instagram) { 
																			$instagram_url = is_array($instagram) ? $instagram['url'] : $instagram;
																		?>
																		<li>
																				<a href="<?php echo esc_url($instagram_url); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
																		</li>
																		<?php } ?>
																		<?php $facebook = get_field('facebook_link', 'option');
																		if ($facebook) { 
																			$facebook_url = is_array($facebook) ? $facebook['url'] : $facebook;
																		?>
																		<li>
																				<a href="<?php echo esc_url($facebook_url); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook" aria-hidden="true"></i></a>
																		</li>
																		<?php } ?>
																		<?php if ( get_field( 'telefonos', 'option') ) { ?>
																		<li>
																				<a href="tel:<?php echo esc_attr( get_field( 'telefonos', 'option' ) ); ?>" aria-label="Llamar por teléfono"><i class="fa fa-phone" aria-hidden="true"></i></a>
																		</li>
																		<?php } ?>
																		<?php $whatsapp = get_field('wsp_link', 'option');
																		if ($whatsapp) { 
																			$whatsapp_url = is_array($whatsapp) ? $whatsapp['url'] : $whatsapp;
																		?>
																		<li>
																				<a href="https://wa.me/<?php echo esc_attr($whatsapp_url); ?>" aria-label="Escribir por WhatsApp"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
																		</li>
																		<?php } ?>
																		<?php if ( get_field( 'mail', 'option') ) { ?>
																		<li>
																				<a href="mailto:<?php echo esc_attr( get_field( 'mail', 'option' ) ); ?>" aria-label="Enviar un correo"><i class="fa fa-envelope" aria-hidden="true"></i></a>
																		</li>
																		<?php } ?>
																</ul>
														</li>
														<li class="carrito-compras">
																<?php if ( in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {
																		$count = WC()->cart->cart_contents_count;
																		?>
																		<a class="chow-cart-contents btn chow-btn" href="<?php echo esc_url( wc_get_cart_url() ); ?>" title="<?php esc_attr_e( 'Ver mi compra', 'chow-theme' ); ?>">
																			<i class="fa fa-shopping-basket" aria-hidden="true"></i> Mi Compra
                                                                            <?php if ( $count > 0 ) { ?>
                                                                            <span class="chow-cart-count"><?php echo esc_html( $count ); ?></span>
                                                                            <?php } ?>
																		</a>
																
																<?php } ?>
														</li>
												</ul>   
										</div>
										
								</div>
						</div>
				</div>

				<nav id="menu-theme" class="navbar navbar-expand-lg navbar-dark">
								<div class="container-fluid">
										<div class="navbar-brand d-block d-lg-none">
											<?php
													// Logo Mobile - Get from ACF or use fallback
													$logo_mobile = get_field('logo_header_mobile', 'option');
													$logo_url = $logo_mobile ? $logo_mobile : get_template_directory_uri() . '/assets/img/logo_light.png';
											?>
											<a href="<?php echo get_home_url(); ?>" class="home-link-xs d-block" rel="home">
													<img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo get_bloginfo('name'); ?>" class="img-fluid">
											</a>
										</div>
								
										<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo02"
										aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Alternar navegación">
												<span class="navbar-toggler-icon"></span>
										</button>
										<div class="collapse navbar-collapse" id="navbarTogglerDemo02">

														<!--menu dinamico-->
														<?php wp_nav_menu(array(
														'theme_location' => 'superior',
														'depth'           => 2, // 1 = no dropdowns, 2 = with dropdowns.
														'container' => false,
														'menu_class' => 'navbar-nav mt-2 mt-lg-0',
														'fallback_cb'  => 'WP_Bootstrap_Navwalker::fallback',
														'walker' =>  new WP_Bootstrap_Navwalker(),
														) ); ?>
														<!--menu dinamico-->
														<?php if ( is_active_sidebar( 'zonabuscador' ) ) : ?>
														<div id="zonabuscador" class="d-block d-md-none wc-search">
																<?php dynamic_sidebar( 'zonabuscador' ); ?>
														</div>
														<?php endif; ?>

												
												
										</div>
										<?php if ( is_active_sidebar( 'zonabuscador' ) ) : ?>
										<div id="zonabuscador" class="d-none d-md-block wc-search">
												<?php dynamic_sidebar( 'zonabuscador' ); ?>
										</div>
										<?php endif; ?>
								</div>
				</nav>
				
		</header>
<!--FIN HEADER EMPIEZA CONTENIDO-->