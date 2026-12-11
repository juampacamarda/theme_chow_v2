<?php
/**
 * Chow Theme — SCF term presentation fields and read helpers.
 *
 * WooCommerce owns term identity, hierarchy, archives and filtering.
 * SCF only adds presentation metadata to `product_cat` and `product_brand`:
 * short description, accent color, featured flag and order.
 *
 * Registration method
 * -------------------
 * The field groups are registered as *local* field groups with
 * `acf_add_local_field_group()`. They are code-defined and versioned with the
 * theme, so they do NOT live in `acf-json/`. This avoids editing JSON by hand
 * and keeps a clean install self-contained. If the client later wants to edit
 * the groups from the SCF admin as regular (database) groups, they can be
 * recreated in the admin and exported to `acf-json/`; the local registration
 * must then be removed to avoid duplicate groups. See docs/04-acf-config.md.
 *
 * `product_tag` intentionally has no SCF group in v1: it is only a designation
 * and archive taxonomy.
 *
 * @package Chow_Theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Presentation field names shared by every supported term taxonomy.
 *
 * @return string[]
 */
function chow_term_presentation_field_names() {
	return array( 'descripcion_corta', 'color', 'destacado', 'orden' );
}

/**
 * Build the SCF field definitions for a term taxonomy.
 *
 * Field keys are unique per taxonomy (`field_product_cat_*` /
 * `field_product_brand_*`), while field names are shared so the read helpers
 * can work with the same keys for both taxonomies.
 *
 * @param string $prefix        Key prefix, e.g. `product_cat`.
 * @param string $context_label Human-readable context for instructions.
 * @return array
 */
function chow_term_presentation_fields( $prefix, $context_label ) {
	return array(
		array(
			'key'          => 'field_' . $prefix . '_descripcion_corta',
			'label'        => 'Descripción corta',
			'name'         => 'descripcion_corta',
			'type'         => 'textarea',
			'instructions' => 'Texto breve para tarjetas y encabezados. Máximo 220 caracteres.',
			'required'     => 0,
			'maxlength'    => 220,
			'rows'         => 3,
			'new_lines'    => '',
		),
		array(
			'key'             => 'field_' . $prefix . '_color',
			'label'           => 'Color de acento',
			'name'            => 'color',
			'type'            => 'color_picker',
			'instructions'    => 'Color HEX para acentos de la ' . $context_label . '. Ej: #D60B52.',
			'required'        => 0,
			'enable_opacity'  => 0,
			'return_format'   => 'string',
			'default_value'   => '',
		),
		array(
			'key'           => 'field_' . $prefix . '_destacado',
			'label'         => 'Destacado',
			'name'          => 'destacado',
			'type'          => 'true_false',
			'instructions'  => 'Incluir en los listados de destacados de la home.',
			'required'      => 0,
			'default_value' => 0,
			'ui'            => 1,
			'ui_on_text'    => 'Sí',
			'ui_off_text'   => 'No',
		),
		array(
			'key'           => 'field_' . $prefix . '_orden',
			'label'         => 'Orden',
			'name'          => 'orden',
			'type'          => 'number',
			'instructions'  => 'Menor número aparece primero. 0 = sin preferencia.',
			'required'      => 0,
			'default_value' => 0,
			'min'           => 0,
			'step'          => 1,
		),
	);
}

/**
 * Register the term presentation field groups.
 *
 * Runs on `init` priority 20 so WooCommerce has already registered
 * `product_brand` (it runs on `init` priority 5).
 */
function chow_register_term_presentation_groups() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'                   => 'group_chow_product_cat_presentacion',
			'title'                 => 'Presentación de categoría',
			'fields'                => chow_term_presentation_fields( 'product_cat', 'categoría' ),
			'location'              => array(
				array(
					array(
						'param'    => 'taxonomy',
						'operator' => '==',
						'value'    => 'product_cat',
					),
				),
			),
			'menu_order'            => 0,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => true,
			'show_in_rest'          => 0,
		)
	);

	if ( taxonomy_exists( 'product_brand' ) ) {
		acf_add_local_field_group(
			array(
				'key'                   => 'group_chow_product_brand_presentacion',
				'title'                 => 'Presentación de editorial',
				'fields'                => chow_term_presentation_fields( 'product_brand', 'editorial' ),
				'location'              => array(
					array(
						array(
							'param'    => 'taxonomy',
							'operator' => '==',
							'value'    => 'product_brand',
						),
					),
				),
				'menu_order'            => 0,
				'position'              => 'normal',
				'style'                 => 'default',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
				'active'                => true,
				'show_in_rest'          => 0,
			)
		);
	}
}
add_action( 'init', 'chow_register_term_presentation_groups', 20 );

/**
 * Resolve a term and validate its taxonomy.
 *
 * @param WP_Term|int $term     Term object or term ID.
 * @param string      $taxonomy Optional expected taxonomy.
 * @return WP_Term|null
 */
function chow_resolve_term( $term, $taxonomy = '' ) {
	if ( $term instanceof WP_Term ) {
		$resolved = $term;
	} else {
		$term_id = absint( $term );
		if ( ! $term_id ) {
			return null;
		}
		$resolved = get_term( $term_id );
	}

	if ( ! $resolved instanceof WP_Term || is_wp_error( $resolved ) ) {
		return null;
	}

	if ( '' !== $taxonomy && $resolved->taxonomy !== $taxonomy ) {
		return null;
	}

	if ( ! taxonomy_exists( $resolved->taxonomy ) ) {
		return null;
	}

	return $resolved;
}

/**
 * Read a sanitized presentation field from a term.
 *
 * Accepted keys: `descripcion_corta`, `color`, `destacado`, `orden`.
 * Unknown keys return `$default` to avoid exposing arbitrary term meta.
 *
 * Escaping convention:
 * - `descripcion_corta` is returned already escaped with `esc_html()`.
 * - `color` is returned as a validated HEX string (safe for `esc_attr`/style).
 * - `destacado` is returned as `bool` and `orden` as `int` (no escaping).
 * Templates must not escape `descripcion_corta` again.
 *
 * Values are read with `get_term_meta()`, which uses the same meta key as the
 * SCF field name. This keeps reads cached and works even if SCF is inactive
 * (for data imported or edited directly).
 *
 * @param WP_Term|int $term     Term object or term ID.
 * @param string      $key      Field name.
 * @param string      $taxonomy Optional expected taxonomy.
 * @param mixed       $default  Value returned when missing/invalid.
 * @return mixed
 */
function chow_get_term_field( $term, $key, $taxonomy = '', $default = '' ) {
	$resolved = chow_resolve_term( $term, $taxonomy );
	if ( ! $resolved ) {
		return $default;
	}

	$key = (string) $key;
	$allowed = apply_filters(
		'chow_term_presentation_fields_allowed',
		chow_term_presentation_field_names(),
		$resolved->taxonomy
	);

	if ( ! in_array( $key, $allowed, true ) ) {
		return $default;
	}

	$value = get_term_meta( $resolved->term_id, $key, true );

	if ( null === $value || '' === $value ) {
		return $default;
	}

	switch ( $key ) {
		case 'descripcion_corta':
			return esc_html( sanitize_textarea_field( (string) $value ) );

		case 'color':
			$color = sanitize_hex_color( (string) $value );
			return $color ? $color : $default;

		case 'destacado':
			return (bool) $value;

		case 'orden':
			return absint( $value );
	}

	return $default;
}

/**
 * Read the native WooCommerce term image (`thumbnail_id`) as an array.
 *
 * WooCommerce already exposes this meta on category and brand screens, so the
 * theme does not duplicate it with an SCF image field.
 *
 * Return contract:
 * - `array( 'id' => int, 'url' => string, 'alt' => string, 'width' => int, 'height' => int )`
 * - `array()` when the term has no valid image attachment.
 *
 * `url` is escaped with `esc_url()` and `alt` with `esc_attr()`.
 *
 * @param WP_Term|int $term     Term object or term ID.
 * @param string      $size     Image size registered in WordPress.
 * @param string      $taxonomy Optional expected taxonomy.
 * @return array
 */
function chow_get_term_image( $term, $size = 'woocommerce_thumbnail', $taxonomy = '' ) {
	$resolved = chow_resolve_term( $term, $taxonomy );
	if ( ! $resolved ) {
		return array();
	}

	$attachment_id = absint( get_term_meta( $resolved->term_id, 'thumbnail_id', true ) );
	if ( ! $attachment_id || ! wp_attachment_is_image( $attachment_id ) ) {
		return array();
	}

	$src = wp_get_attachment_image_src( $attachment_id, $size );
	if ( ! $src ) {
		return array();
	}

	$alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
	if ( '' === $alt ) {
		$alt = $resolved->name;
	}

	return array(
		'id'     => $attachment_id,
		'url'    => esc_url( $src[0] ),
		'alt'    => esc_attr( $alt ),
		'width'  => (int) $src[1],
		'height' => (int) $src[2],
	);
}

/**
 * Compare two terms by presentation order and then by name.
 *
 * @param WP_Term $a First term.
 * @param WP_Term $b Second term.
 * @return int
 */
function chow_compare_terms_by_orden( $a, $b ) {
	$a_orden = (int) get_term_meta( $a->term_id, 'orden', true );
	$b_orden = (int) get_term_meta( $b->term_id, 'orden', true );

	if ( $a_orden !== $b_orden ) {
		return $a_orden <=> $b_orden;
	}

	return strcasecmp( $a->name, $b->name );
}

/**
 * Shared term query used by the ordered/featured helpers.
 *
 * Filters are passed to `WP_Term_Query`, but `fields` is forced to `all`
 * (the helpers return `WP_Term[]`). `number` and `offset` are applied after
 * sorting in PHP so terms without `orden` meta are not excluded.
 *
 * @param string $taxonomy Taxonomy name.
 * @param array  $args     Query arguments.
 * @param bool   $featured Whether to restrict to `destacado = 1`.
 * @return WP_Term[]
 */
function chow_query_ordered_terms( $taxonomy, $args, $featured = false ) {
	if ( ! is_string( $taxonomy ) || '' === $taxonomy || ! taxonomy_exists( $taxonomy ) ) {
		return array();
	}

	$args = is_array( $args ) ? $args : array();

	$query_args = array(
		'taxonomy'               => $taxonomy,
		'hide_empty'             => array_key_exists( 'hide_empty', $args ) ? (bool) $args['hide_empty'] : true,
		'update_term_meta_cache' => true,
		'fields'                 => 'all',
	);

	$limit  = isset( $args['number'] ) ? (int) $args['number'] : 0;
	$offset = isset( $args['offset'] ) ? (int) $args['offset'] : 0;
	$limit  = max( 0, $limit );
	$offset = max( 0, $offset );

	unset( $args['number'], $args['offset'] );

	$query_args = array_merge( $query_args, $args );
	$query_args['taxonomy']               = $taxonomy;
	$query_args['update_term_meta_cache'] = true;
	$query_args['fields']                 = 'all';

	if ( $featured ) {
		$query_args['meta_query'] = array(
			array(
				'key'     => 'destacado',
				'value'   => '1',
				'compare' => '=',
			),
		);
	}

	$terms = get_terms( $query_args );

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return array();
	}

	usort( $terms, 'chow_compare_terms_by_orden' );

	if ( $offset > 0 ) {
		$terms = array_slice( $terms, $offset );
	}

	if ( $limit > 0 ) {
		$terms = array_slice( $terms, 0, $limit );
	}

	return $terms;
}

/**
 * Get featured terms of a taxonomy ordered by `orden` and then name.
 *
 * Terms without the `destacado` meta are excluded. Terms without `orden` are
 * kept and treated as `0`.
 *
 * @param string $taxonomy Taxonomy name.
 * @param array  $args     Optional `WP_Term_Query` args plus `number`/`offset`.
 * @return WP_Term[]
 */
function chow_get_featured_terms( $taxonomy, $args = array() ) {
	return chow_query_ordered_terms( $taxonomy, $args, true );
}

/**
 * Get terms of a taxonomy ordered by `orden` and then name.
 *
 * Does not require the `orden` meta: terms without it are kept and treated
 * as `0`.
 *
 * @param string $taxonomy Taxonomy name.
 * @param array  $args     Optional `WP_Term_Query` args plus `number`/`offset`.
 * @return WP_Term[]
 */
function chow_get_ordered_terms( $taxonomy, $args = array() ) {
	return chow_query_ordered_terms( $taxonomy, $args, false );
}
