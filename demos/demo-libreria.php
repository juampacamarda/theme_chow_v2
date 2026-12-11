<?php
/**
 * Demo Librería - "Páginas de Tinta"
 * Bookstore demo with complete configuration for Chow Theme
 * 
 * This file contains all data needed to import the Librería demo:
 * - 8 products with metadata
 * - 3 product categories, 7 editorial brands and 4 tags
 * - 4 pages (Institucional, FAQ, Contacto, Home)
 * - 3 Contact Form 7 forms
 * - Theme options and styling
 * - Navigation menu structure
 */

if ( ! function_exists( 'chow_get_demo_libreria' ) ) {
    function chow_get_demo_libreria() {
        return array(
            'id'          => 'libreria',
            'name'        => 'Librería "Páginas de Tinta"',
            'description' => 'Un sitio elegante para una tienda de libros con catálogo de novelas, poesía y autoayuda. Incluye 8 productos destacados, página de preguntas frecuentes y formularios de contacto.',
            'image'       => 'libreria-cover.webp', // Demo card image
            'version'     => '1.0',
            'card_style'  => 'classic', // Estilo de tarjeta por defecto: classic (info siempre visible, ideal para librería)
            
            // Company Configuration
            'company' => array(
                'color_principal'       => '#2c3e50',
                'color_secundario'      => '#aebcbe', // Changed for better contrast
                'color_texto'           => '#5f5f5f',
                'color_fondo'           => '#ffffff',
                'logo_header_desktop'   => 'libreria-logo-color.webp',
                'logo_header_mobile'    => 'libreria-logo-blanco.webp',
                'logo_footer'           => 'libreria-logo-blanco.webp',
                'direccion'             => 'Av. Corrientes 1234, Buenos Aires, Argentina',
                'telefonos'             => '+54 (11) 4567-8900',
                'mail'                  => 'info@paginasdetinta.com',
                'facebook_link'         => '#',
                'instagram_link'        => '#',
                'twitter_link'          => '#',
                'wsp_link'              => '5491145678900',
                'logos_legales'         => '',
            ),
            
            // Product Categories
            // `description` is the WooCommerce term description (archive).
            // `meta.descripcion_corta` is only for cards/home and must not
            // duplicate the long term description.
            'categories' => array(
                array(
                    'name'        => 'Novelas',
                    'slug'        => 'novelas',
                    'description' => 'Novelas de ficción, misterio y aventura',
                    'meta'        => array(
                        'descripcion_corta' => 'Ficción para perderse',
                        'color'             => '#2c3e50',
                        'destacado'         => true,
                        'orden'             => 10,
                    ),
                ),
                array(
                    'name'        => 'Poesía',
                    'slug'        => 'poesia',
                    'description' => 'Colecciones de poesía clásica y contemporánea',
                    'meta'        => array(
                        'descripcion_corta' => 'Verso clásico y contemporáneo',
                        'color'             => '#8a6d3b',
                        'destacado'         => true,
                        'orden'             => 20,
                    ),
                ),
                array(
                    'name'        => 'Autoayuda',
                    'slug'        => 'autoayuda',
                    'description' => 'Libros de desarrollo personal y autoconocimiento',
                    'meta'        => array(
                        'descripcion_corta' => 'Crecimiento personal y aprendizaje',
                        'color'             => '#2f6f5e',
                        'destacado'         => false,
                        'orden'             => 30,
                    ),
                ),
            ),

            // Editorial Brands (native WooCommerce `product_brand` taxonomy).
            // Only the brands used by the demo products are declared.
            // No category/brand assets exist yet in demos/libreria/images, so
            // `meta.thumbnail` is intentionally omitted; the importer only
            // writes the native `thumbnail_id` when an asset exists.
            'brands' => array(
                array(
                    'name'        => 'Ediciones Bruma',
                    'slug'        => 'ediciones-bruma',
                    'description' => 'Editorial independiente de narrativa contemporánea.',
                    'meta'        => array(
                        'descripcion_corta' => 'Narrativa contemporánea',
                        'color'             => '#3d5a80',
                        'destacado'         => true,
                        'orden'             => 10,
                    ),
                ),
                array(
                    'name'        => 'Editorial Malecón',
                    'slug'        => 'editorial-malecon',
                    'description' => 'Ensayo, filosofía y pensamiento contemporáneo.',
                    'meta'        => array(
                        'descripcion_corta' => 'Ensayo y filosofía',
                        'color'             => '#8a6d3b',
                        'destacado'         => true,
                        'orden'             => 20,
                    ),
                ),
                array(
                    'name'        => 'Editorial Marea',
                    'slug'        => 'editorial-marea',
                    'description' => 'Thriller, misterio y narrativa de suspenso.',
                    'meta'        => array(
                        'descripcion_corta' => 'Misterio y suspenso',
                        'color'             => '#2f4858',
                        'destacado'         => true,
                        'orden'             => 30,
                    ),
                ),
                array(
                    'name'        => 'Archivo Privado',
                    'slug'        => 'archivo-privado',
                    'description' => 'Ediciones especiales y documentos históricos.',
                    'meta'        => array(
                        'descripcion_corta' => 'Ediciones especiales',
                        'color'             => '#6b4c3b',
                        'destacado'         => false,
                        'orden'             => 40,
                    ),
                ),
                array(
                    'name'        => 'Taller Literario',
                    'slug'        => 'taller-literario',
                    'description' => 'Manuales de escritura y oficios del libro.',
                    'meta'        => array(
                        'descripcion_corta' => 'Escritura y oficio',
                        'color'             => '#7a5c9e',
                        'destacado'         => false,
                        'orden'             => 50,
                    ),
                ),
                array(
                    'name'        => 'Tecnología Práctica',
                    'slug'        => 'tecnologia-practica',
                    'description' => 'Libros técnicos y aprendizaje aplicado.',
                    'meta'        => array(
                        'descripcion_corta' => 'Tecnología aplicada',
                        'color'             => '#3c6e71',
                        'destacado'         => false,
                        'orden'             => 60,
                    ),
                ),
                array(
                    'name'        => 'Poesía Viva',
                    'slug'        => 'poesia-viva',
                    'description' => 'Poesía contemporánea y voces nuevas.',
                    'meta'        => array(
                        'descripcion_corta' => 'Voces nuevas',
                        'color'             => '#9c6644',
                        'destacado'         => true,
                        'orden'             => 70,
                    ),
                ),
            ),

            // Tags (native WooCommerce `product_tag` taxonomy).
            // No SCF group in v1: identity/assignment only.
            'tags' => array(
                array(
                    'name'        => 'Novedad',
                    'slug'        => 'novedad',
                    'description' => 'Ingresos recientes del catálogo.',
                ),
                array(
                    'name'        => 'Recomendado',
                    'slug'        => 'recomendado',
                    'description' => 'Selección del equipo de librería.',
                ),
                array(
                    'name'        => 'Edición limitada',
                    'slug'        => 'edicion-limitada',
                    'description' => 'Tiradas cortas y piezas especiales.',
                ),
                array(
                    'name'        => 'Premio',
                    'slug'        => 'premio',
                    'description' => 'Obras reconocidas por premios literarios.',
                ),
            ),
            
            // Products (8 items)
            'products' => array(
                // Product 1: El Arte de la Lectura Crítica
                array(
                    'name'              => 'El Arte de la Lectura Crítica',
                    'slug'              => 'el-arte-de-la-lectura-critica',
                    'description'       => 'Una guía completa para desarrollar habilidades de análisis literario profundo. Ideal para estudiantes y amantes de la literatura que desean comprender mejor las obras clásicas y contemporáneas.',
                    'short_description' => 'Guía para análisis literario profundo',
                    'price'             => '34.99',
                    'sale_price'        => '',
                    'stock'             => 50,
                    'image'             => 'libreria-producto01.webp',
                    'category'          => 'Autoayuda',
                    'brand'             => 'Ediciones Bruma',
                    'tags'              => array( 'Recomendado' ),
                    'featured'          => true,
                    'on_sale'           => false,
                ),
                
                // Product 2: Viajes por la Filosofía Oriental
                array(
                    'name'              => 'Viajes por la Filosofía Oriental',
                    'slug'              => 'viajes-por-la-filosofia-oriental',
                    'description'       => 'Un viaje fascinante a través de las principales corrientes filosóficas de Oriente. Descubre las enseñanzas del budismo, taoísmo y otras tradiciones que han moldeado civilizaciones.',
                    'short_description' => 'Exploración de filosofías orientales',
                    'price'             => '49.99',
                    'sale_price'        => '34.99',
                    'stock'             => 35,
                    'image'             => 'libreria-producto02.webp',
                    'category'          => 'Autoayuda',
                    'brand'             => 'Editorial Malecón',
                    'tags'              => array( 'Novedad' ),
                    'featured'          => true,
                    'on_sale'           => true,
                ),
                
                // Product 3: Edición Limitada: Cartas
                array(
                    'name'              => 'Edición Limitada: Cartas',
                    'slug'              => 'edicion-limitada-cartas',
                    'description'       => 'Una colección única de cartas históricas nunca antes publicadas en español. Edición limitada de solo 500 copias. Incluye estuche de lujo y certificado de autenticidad.',
                    'short_description' => 'Edición limitada de cartas históricas',
                    'price'             => '89.99',
                    'sale_price'        => '',
                    'stock'             => 0,
                    'image'             => 'libreria-producto03.webp',
                    'category'          => 'Novelas',
                    'brand'             => 'Archivo Privado',
                    'tags'              => array( 'Edición limitada' ),
                    'featured'          => false,
                    'on_sale'           => false,
                ),
                
                // Product 4: Pack Escritura Creativa
                array(
                    'name'              => 'Pack Escritura Creativa',
                    'slug'              => 'pack-escritura-creativa',
                    'description'       => 'Set de 3 libros especialmente seleccionados para escritores en desarrollo. Incluye técnicas narrativas, análisis de estructura y ejercicios prácticos para potenciar tu creatividad.',
                    'short_description' => 'Set de 3 libros para escritores',
                    'price'             => '129.99',
                    'sale_price'        => '79.99',
                    'stock'             => 28,
                    'image'             => 'libreria-producto04.webp',
                    'category'          => 'Autoayuda',
                    'brand'             => 'Taller Literario',
                    'tags'              => array( 'Recomendado' ),
                    'featured'          => true,
                    'on_sale'           => true,
                ),
                
                // Product 5: El Enigma de las Mareas Negras
                array(
                    'name'              => 'El Enigma de las Mareas Negras',
                    'slug'              => 'el-enigma-de-las-mareas-negras',
                    'description'       => 'Un thriller psicológico cautivador que te mantendrá en vilo hasta la última página. Un detective investiga desapariciones misteriosas en un pueblo costero con secretos oscuros.',
                    'short_description' => 'Thriller psicológico adictivo',
                    'price'             => '24.99',
                    'sale_price'        => '',
                    'stock'             => 120,
                    'image'             => 'libreria-producto07.webp',
                    'category'          => 'Novelas',
                    'brand'             => 'Editorial Marea',
                    'tags'              => array( 'Novedad', 'Recomendado' ),
                    'featured'          => true,
                    'on_sale'           => false,
                    'bestseller'        => true,
                ),
                
                // Product 6: Domina Python
                array(
                    'name'              => 'Domina Python',
                    'slug'              => 'domina-python',
                    'description'       => 'Del principiante al experto en Python. Incluye ejercicios prácticos, proyectos reales y una comunidad online para resolver dudas. Más de 500 páginas de contenido actualizado.',
                    'short_description' => 'Aprende Python desde cero',
                    'price'             => '59.99',
                    'sale_price'        => '',
                    'stock'             => 75,
                    'image'             => 'libreria-producto06.webp',
                    'category'          => 'Autoayuda',
                    'brand'             => 'Tecnología Práctica',
                    'tags'              => array( 'Novedad' ),
                    'featured'          => true,
                    'on_sale'           => false,
                ),
                
                // Product 7: Versos Nocturnos
                array(
                    'name'              => 'Versos Nocturnos',
                    'slug'              => 'versos-nocturnos',
                    'description'       => 'Colección de poesía contemporánea que explora los temas del amor, la soledad y la esperanza. Con ilustraciones originales de artistas nacionales. Premio Nacional de Poesía 2024.',
                    'short_description' => 'Poesía contemporánea premiada',
                    'price'             => '39.99',
                    'sale_price'        => '27.99',
                    'stock'             => 42,
                    'image'             => 'libreria-producto05.webp',
                    'category'          => 'Poesía',
                    'brand'             => 'Poesía Viva',
                    'tags'              => array( 'Premio' ),
                    'featured'          => false,
                    'on_sale'           => true,
                ),
                
                // Product 8: Manuscritos Recuperados
                array(
                    'name'              => 'Manuscritos Recuperados',
                    'slug'              => 'manuscritos-recuperados',
                    'description'       => 'Una colección exclusiva de obras inéditas de autores clásicos, restauradas y publicadas por primera vez en la era moderna. Encuadernación de lujo con páginas de papel de algodón.',
                    'short_description' => 'Obras inéditas de autores clásicos',
                    'price'             => '199.99',
                    'sale_price'        => '149.99',
                    'stock'             => 15,
                    'image'             => 'libreria-producto08.webp',
                    'category'          => 'Novelas',
                    'brand'             => 'Ediciones Bruma',
                    'tags'              => array( 'Edición limitada' ),
                    'featured'          => true,
                    'on_sale'           => true,
                ),
            ),
            
            // Pages
            'pages' => array(
                // Page 0: Inicio (Home page)
                array(
                    'title'   => 'Inicio',
                    'slug'    => 'inicio',
                    'content' => '',
                    'template' => 'index-plantilla',
                ),
                
                // Page 1: Sobre Nosotros
                array(
                    'title'   => 'Sobre Nosotros',
                    'slug'    => 'sobre-nosotros',
                    'content' => '<p>Bienvenido a <strong>Páginas de Tinta</strong>, tu espacio dedicado a la magia de los libros.</p>
<p>Desde 1995, nos comprometemos a llevar las mejores obras literarias a tus manos. Nuestra selección cuidadosa de títulos abarca desde clásicos atemporales hasta los bestsellers más contemporáneos.</p>
<p><strong>Nuestra Misión:</strong> Promover la lectura como herramienta fundamental para el conocimiento, entretenimiento y transformación personal.</p>
<p><strong>¿Por qué elegirnos?</strong></p>
<ul>
<li>Selección curada por expertos literarios</li>
<li>Envíos rápidos y seguros a todo el país</li>
<li>Atención personalizada a cada cliente</li>
<li>Garantía de satisfacción en todas nuestras compras</li>
<li>Comunidad activa de lectores y clubes de lectura</li>
</ul>
<p>Creemos que cada libro es una puerta a nuevos mundos, y estamos aquí para ayudarte a encontrar tu próxima lectura favorita.</p>',
                    'template' => 'flexible-page',
                    'imagen_portada' => 'libreria-bannerflexible.webp',
                    'activo_encabezado' => true,
                    'pre_txt' => 'NUESTRA HISTORIA',
                    'titulo' => 'Sobre Nosotros',
                    'header_bajada' => 'Más de 25 años dedicados a la magia de los libros',
                ),
                
                // Page 2: Preguntas Frecuentes
                array(
                    'title'   => 'Preguntas Frecuentes',
                    'slug'    => 'preguntas-frecuentes',
                    'content' => '<p>Encuentra respuestas a las preguntas más comunes de nuestros clientes.</p>',
                    'template' => 'flexible-page',
                    'imagen_portada' => 'libreria-bannerflexible.webp',
                    'activo_encabezado' => true,
                    'pre_txt' => 'DUDAS',
                    'titulo' => 'Preguntas Frecuentes',
                    'header_bajada' => 'Encuentre respuestas rápidas a sus preguntas más comunes',
                    'collapses' => array(
                        array(
                            'titulo_collapse'   => '¿Cuáles son los costos de envío?',
                            'contenido_collapse' => 'El envío es GRATIS para compras superiores a $500. Para órdenes menores, el costo es de $50-150 según tu localidad. Los envíos se realizan en 3-5 días hábiles.',
                        ),
                        array(
                            'titulo_collapse'   => '¿Puedo devolver un libro?',
                            'contenido_collapse' => 'Sí, tenemos una política de devolución de 30 días sin preguntas. El libro debe estar en perfectas condiciones y con su empaque original. Los costos de envío de devolución corren por cuenta del cliente.',
                        ),
                        array(
                            'titulo_collapse'   => '¿Ofrecen envío internacional?',
                            'contenido_collapse' => 'Actualmente solo enviamos dentro del país. Estamos trabajando en ampliar nuestras opciones de envío internacional. Contáctanos si tienes una solicitud especial.',
                        ),
                        array(
                            'titulo_collapse'   => '¿Tienen libros en otros idiomas?',
                            'contenido_collapse' => 'Sí, contamos con una sección de libros en inglés, portugués y francés. Puedes filtrar por idioma en nuestro catálogo. También aceptamos pedidos especiales.',
                        ),
                        array(
                            'titulo_collapse'   => '¿Cómo puedo contactarlos?',
                            'contenido_collapse' => 'Puedes escribirnos a través de nuestro formulario de contacto, por email a info@paginasdetinta.com, o llamarnos al +54 (11) 4567-8900. Respondemos en máximo 24 horas.',
                        ),
                        array(
                            'titulo_collapse'   => '¿Tienen programas de fidelización?',
                            'contenido_collapse' => 'Sí, al suscribirse a nuestro newsletter reciben descuentos exclusivos, promociones anticipadas y acceso a eventos especiales. Además, por cada compra acumulan puntos canjeables.',
                        ),
                    ),
                ),
                
                // Page 3: Contacto
                array(
                    'title'   => 'Contacto',
                    'slug'    => 'contacto',
                    'content' => '<p>¿Tienes preguntas o comentarios? Nos encantaría escucharte. Completa el formulario a continuación y nos pondremos en contacto lo antes posible.</p>
<p><strong>Información de contacto directo:</strong></p>
<ul>
<li><strong>Email:</strong> info@paginasdetinta.com</li>
<li><strong>Teléfono:</strong> +54 (11) 4567-8900</li>
<li><strong>Horario de atención:</strong> Lunes a Viernes, 9:00 - 18:00 hs</li>
<li><strong>Dirección:</strong> Av. Corrientes 1234, Buenos Aires, Argentina</li>
</ul>',
                    'template' => 'flexible-page',
                    'imagen_portada' => 'libreria-bannerflexible.webp',
                    'activo_encabezado' => true,
                    'pre_txt' => 'CONTACTO',
                    'titulo' => 'Ponte en Contacto',
                    'header_bajada' => 'Estamos aquí para ayudarte. Contáctanos ahora',
                    'codigo_form' => 'Contacto Librería',
                ),
            ),
            
            // Contact Form 7 Forms
             'forms' => array(
                 array(
                     'name'     => 'Contacto Librería',
                     'form_tag' => '<label> Tu nombre
    [text* nombre autocomplete:name] </label>

<label> Tu correo electrónico
    [email* email autocomplete:email] </label>

<label> Asunto
    [text* asunto] </label>

<label> Tu mensaje (opcional)
    [textarea mensaje] </label>

[submit "Enviar"]',
                 ),
                 array(
                     'name'     => 'Newsletter Librería',
                     'form_tag' => '<div id="news-form"><div class="row">
<div class="col-xs-12 col-lg-9"><label> [email* email placeholder"Ingresá tu e-mail"] </label></div>
<div class="col-xs-12 col-lg-3">[submit "ENVIAR"]</div>
</div></div>',
                 ),
                 array(
                     'name'     => 'Contacto Productos Librería',
                     'form_tag' => '<div class="prod-form row d-flex justify-content-center">

<div class="col-12 col-md-6">
<label> Nombre (obligatorio)
    [text* nombre] </label>
</div>

<div class="col-12 col-md-6">
<label> Correo electrónico (obligatorio)
    [email* email] </label>
</div>

</div>

<div class="prod-form row d-flex justify-content-center">
<div class="col-12 col-md-6">
<label> Localidad
    [text localidad] </label>
</div>

<div class="col-12 col-md-6">
<label> Teléfono
    [text telefono] </label>
</div>

</div>

<div class="prod-form row d-flex justify-content-center">

<div class="col-12 col-md-12">
<label> Mensaje
    [textarea mensaje] </label>
</div>

<div class="col-12 col-md-12">
[submit "Enviar"]
</div>

</div>',
                 ),
             ),
            
            // Home Configuration
            'home' => array(
                // Slider 1 - Individual slider fields (SCF expects slider_1, slider_2, etc.)
                'slider_1' => array(
                    'imagen' => 'libreria-slide01.webp',
                    'texto' => 'Descubre Nuevos Mundos',
                    'link' => '/shop',
                ),
                
                'slider_2' => array(
                    'imagen' => 'libreria-slide02.webp',
                    'texto' => 'Literatura Premium',
                    'link' => '/shop',
                ),
                
                'slider_3' => array(
                    'imagen' => 'libreria-slide03.webp',
                    'texto' => 'Ediciones Limitadas',
                    'link' => '/shop',
                ),
                
                'slider_4' => array(
                    'imagen' => '',
                    'texto' => '',
                    'link' => '',
                ),
                
                'slider_5' => array(
                    'imagen' => '',
                    'texto' => '',
                    'link' => '',
                ),
                
                // Product blocks
                'product_blocks' => array(
                    array(
                        'titulo'      => 'Novedades',
                        'descripcion' => 'Las últimas incorporaciones a nuestro catálogo',
                        'tipo'        => 'ultimos',
                        'cantidad'    => 4,
                        'layout'      => 'columnas',
                        'columnas'    => 'col-lg-3',
                        'card_style'  => 'classic',
                    ),
                    array(
                        'titulo'      => 'Recomendados',
                        'descripcion' => 'Nuestras mejores selecciones',
                        'tipo'        => 'destacados',
                        'cantidad'    => 6,
                        'layout'      => 'carousel',
                        'columnas'    => 'col-lg-3',
                        'card_style'  => 'classic',
                    ),
                ),
                
                  // Newsletter section (GROUP field)
                  'newsletter' => array(
                      'titulo'           => 'Suscribite a Nuestro Newsletter',
                      'descripcion'      => 'Recibe ofertas exclusivas y novedades literarias directamente en tu inbox',
                      'news_bg'          => 'libreria-fondo-news.webp',
                      'formulario_news'  => 'Newsletter Librería', // Will be replaced with actual form ID
                   ),
                 
                 // Product inquiry form (stored in ACF options)
                 'formulario_producto' => 'Contacto Productos Librería',
                 
                  // Redes (social) section (GROUP field)
                 'redes_seccion' => array(
                     'titulo'      => 'Síguenos en Redes',
                     'descripcion' => 'Conecta con nosotros en nuestras redes sociales',
                     'fondo_redes' => 'libreria-fondo-redes.webp',
                 ),
                
                // Título y descripción del carrusel de productos
                'titulo_carrusel_destacados' => 'Nuestros Libros Destacados',
                'descripcion_carrusel_destacados' => 'Descubre nuestras selecciones especiales, bestsellers y novedades literarias que te enamorarán',
                
                 // Productos destacados (REPEATER field - 6 productos)
                 'carrusel_productos_destacados' => array(
                     array(
                         'imagen'            => 'libreria-producto01.webp',
                         'nombre_del_link'   => 'El Quijote de la Mancha',
                         'link'              => array( 'url' => '/?p=1', 'title' => 'El Quijote de la Mancha', 'target' => '' ),
                     ),
                     array(
                         'imagen'            => 'libreria-producto02.webp',
                         'nombre_del_link'   => 'Orgullo y Prejuicio',
                         'link'              => array( 'url' => '/?p=2', 'title' => 'Orgullo y Prejuicio', 'target' => '' ),
                     ),
                     array(
                         'imagen'            => 'libreria-producto03.webp',
                         'nombre_del_link'   => 'Cien Años de Soledad',
                         'link'              => array( 'url' => '/?p=3', 'title' => 'Cien Años de Soledad', 'target' => '' ),
                     ),
                     array(
                         'imagen'            => 'libreria-producto04.webp',
                         'nombre_del_link'   => 'La Metamorfosis',
                         'link'              => array( 'url' => '/?p=4', 'title' => 'La Metamorfosis', 'target' => '' ),
                     ),
                     array(
                         'imagen'            => 'libreria-producto05.webp',
                         'nombre_del_link'   => 'El Gran Gatsby',
                         'link'              => array( 'url' => '/?p=5', 'title' => 'El Gran Gatsby', 'target' => '' ),
                     ),
                     array(
                         'imagen'            => 'libreria-producto06.webp',
                         'nombre_del_link'   => '1984',
                         'link'              => array( 'url' => '/?p=6', 'title' => '1984', 'target' => '' ),
                     ),
                 ),
                
                // Sections visibility
                'layout_carrusel_destacados' => 'grid', // grid = imágenes 1:1 con label, carrusel = Owl Carousel
                'sections' => array(
                    'slide'              => true,
                    'productos-1'        => true,
                    'productos-carrusel' => true,
                    'news'               => true,
                    'redes'              => true,
                    'clientes'           => false, // Hidden for librería
                ),
            ),
            
            // Custom CSS — sin overrides inline.
            // El CSS visual completo está en demos/libreria/chow-theme.css y la
            // altura del hero la gobierna .carousel-item (no el div interno, que
            // ya trae height: 450px inline en home/slide.php).
            // Se deja la clave vacía para que el importer elimine bloques previos
            // del demo al reimportar (ver chow_apply_custom_css()).
            'custom_css' => '',
            
            // Menu
            'menu' => array(
                'name'  => 'Menú Principal',
                'items' => array(
                    array( 'title' => 'Inicio', 'slug' => 'home', 'parent' => null ),
                    array( 'title' => 'Tienda', 'parent' => null ),
                    array( 'title' => 'Sobre Nosotros', 'slug' => 'sobre-nosotros', 'parent' => null ),
                    array( 'title' => 'Preguntas Frecuentes', 'slug' => 'preguntas-frecuentes', 'parent' => null ),
                    array( 'title' => 'Contacto', 'slug' => 'contacto', 'parent' => null ),
                ),
            ),
        );
    }
}
