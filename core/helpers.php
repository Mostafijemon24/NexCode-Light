<?php
/**
 * Small global helpers used everywhere in the theme.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read a theme option (stored as a theme mod) with the default taken from the
 * option definitions.
 */
function nexcode_opt( $id, $fallback = null ) {
	$defaults = NexCode_Options::defaults();
	$default  = array_key_exists( $id, $defaults ) ? $defaults[ $id ] : $fallback;

	return apply_filters( 'nexcode_opt', get_theme_mod( $id, $default ), $id );
}

/** Whether a switch option is on. */
function nexcode_on( $id ) {
	return nexcode_truthy( nexcode_opt( $id ) );
}

function nexcode_truthy( $value ) {
	return ! in_array( $value, array( false, 0, '0', '', 'no', 'off', 'false', null ), true );
}

/**
 * The kind of view being rendered. Options are grouped by these contexts,
 * e.g. `page_sidebar_position`, `blog_sidebar_position`.
 */
function nexcode_context() {
	static $context = null;

	if ( null !== $context && did_action( 'wp' ) ) {
		return $context;
	}

	if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		$ctx = is_singular( 'product' ) ? 'product' : 'shop';
	} elseif ( is_404() ) {
		$ctx = '404';
	} elseif ( is_search() ) {
		$ctx = 'blog';
	} elseif ( is_page() ) {
		$ctx = 'page';
	} elseif ( is_singular() ) {
		$ctx = 'post';
	} elseif ( is_category() || is_tag() || is_author() || is_date() || is_tax() ) {
		$ctx = 'tax';
	} else {
		$ctx = 'blog';
	}

	$ctx = apply_filters( 'nexcode_context', $ctx );
	if ( did_action( 'wp' ) ) {
		$context = $ctx;
	}
	return $ctx;
}

/** ID of the post whose meta box settings apply to the current view, or 0. */
function nexcode_settings_post_id() {
	if ( is_singular() ) {
		return (int) get_queried_object_id();
	}
	if ( is_home() && ! is_front_page() ) {
		return (int) get_option( 'page_for_posts' );
	}
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		return (int) wc_get_page_id( 'shop' );
	}
	return 0;
}

/** Per page setting from the NexCode Light meta box. Empty string means "inherit". */
function nexcode_meta( $key, $post_id = 0 ) {
	$post_id = $post_id ? $post_id : nexcode_settings_post_id();
	if ( ! $post_id ) {
		return '';
	}
	$value = get_post_meta( $post_id, '_nexcode_' . $key, true );
	return ( 'default' === $value ) ? '' : $value;
}

/**
 * Resolve a setting: per page meta first, then the option for the current
 * context, then the option for the fallback context.
 *
 * `nexcode_setting( 'sidebar_position' )` on a category archive reads
 * `tax_sidebar_position`, and falls back to `blog_sidebar_position` when the
 * taxonomy option is set to "inherit".
 */
function nexcode_setting( $key, $fallback = '' ) {
	$meta = nexcode_meta( $key );
	if ( '' !== $meta && null !== $meta ) {
		return apply_filters( 'nexcode_setting', $meta, $key );
	}

	$chain = array(
		'tax'     => array( 'tax', 'blog' ),
		'product' => array( 'product', 'shop', 'page' ),
		'shop'    => array( 'shop', 'page' ),
		'404'     => array( 'page' ),
	);
	$ctx      = nexcode_context();
	$contexts = isset( $chain[ $ctx ] ) ? $chain[ $ctx ] : array( $ctx );
	$defaults = NexCode_Options::defaults();
	$value    = $fallback;

	foreach ( $contexts as $c ) {
		$id = $c . '_' . $key;
		if ( ! array_key_exists( $id, $defaults ) ) {
			continue;
		}
		$v = nexcode_opt( $id );
		if ( 'inherit' === $v ) {
			continue;
		}
		$value = $v;
		break;
	}

	return apply_filters( 'nexcode_setting', $value, $key );
}

/** Whether the given (or current) post is built with Elementor. */
function nexcode_is_elementor_post( $post_id = 0 ) {
	if ( ! did_action( 'elementor/loaded' ) ) {
		return false;
	}
	$post_id = $post_id ? $post_id : ( is_singular() ? get_queried_object_id() : 0 );
	if ( ! $post_id ) {
		return false;
	}
	return 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true );
}

/**
 * Inline SVG icon. No icon font is shipped; an icon costs a few hundred bytes
 * only on the pages that use it.
 */
function nexcode_icon( $name, $size = 20, $class = '' ) {
	static $icons = null;

	if ( null === $icons ) {
		$icons = apply_filters(
			'nexcode_icons',
			array(
				'search'        => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>',
				'close'         => '<path d="M18 6 6 18M6 6l12 12"/>',
				'menu'          => '<path d="M3 6h18M3 12h18M3 18h18"/>',
				'chevron-down'  => '<path d="m6 9 6 6 6-6"/>',
				'chevron-up'    => '<path d="m18 15-6-6-6 6"/>',
				'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
				'chevron-left'  => '<path d="m15 18-6-6 6-6"/>',
				'arrow-up'      => '<path d="M12 19V5M5 12l7-7 7 7"/>',
				'arrow-down'    => '<path d="M12 5v14M19 12l-7 7-7-7"/>',
				'arrow-right'   => '<path d="M5 12h14M12 5l7 7-7 7"/>',
				'arrow-left'    => '<path d="M19 12H5M12 19l-7-7 7-7"/>',
				'cart'          => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4zM3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
				'user'          => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
				'calendar'      => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
				'comment'       => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
				'folder'        => '<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>',
				'tag'           => '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82zM7 7h.01"/>',
				'link'          => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
				'mail'          => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/>',
				'phone'         => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
				'pin'           => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
				'clock'         => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
				'facebook'      => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
				'x'             => '<path d="M4 4l16 16M20 4 4 20"/>',
				'instagram'     => '<rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37zM17.5 6.5h.01"/>',
				'linkedin'      => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/>',
				'youtube'       => '<path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><path d="m9.75 15.02 5.75-3.27-5.75-3.27z"/>',
				'tiktok'        => '<path d="M9 12a4 4 0 1 0 4 4V3a5 5 0 0 0 5 5"/>',
				'pinterest'     => '<path d="m8 20 4-9"/><path d="M10.7 14c.44 1.26 1.43 2 2.55 2 2.07 0 3.75-1.55 3.75-4a5 5 0 1 0-9.7 1.7"/><circle cx="12" cy="12" r="9"/>',
				'whatsapp'      => '<path d="m3 21 1.65-3.8a9 9 0 1 1 3.4 2.9z"/><path d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1"/>',
				'telegram'      => '<path d="m15 10-4 4 6 6 4-16-18 7 4 2 2 6 3-4"/>',
				'github'        => '<path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/>',
				'dribbble'      => '<circle cx="12" cy="12" r="10"/><path d="M8.56 2.75c4.37 6.03 6.02 9.42 8.03 17.72m2.54-15.38c-3.72 4.35-8.94 5.66-16.88 5.85m19.5 1.9c-3.5-.93-6.63-.82-8.94 0-2.58.92-5.01 2.86-7.44 6.32"/>',
				'behance'       => '<path d="M3 18V6h4.5a3 3 0 0 1 0 6 3 3 0 0 1 0 6zM3 12h4.5M14 13h7a3.5 3.5 0 0 0-7 0v2a3.5 3.5 0 0 0 6.64 1M16 6h3"/>',
				'vimeo'         => '<path d="m3 8.5 1 1s1.5-1.1 2-.5c.51.61 1.86 7.65 2.5 9 .56 1.18 1.98 2.89 4 1.5 2-1.5 7.5-5.5 8.5-11.5.44-2.66-1-4-2.5-4-2 0-4.05 1.2-4.5 4 2.05-1.25 2.55 1 1.5 3s-2 3-2.5 3c-.49 0-.92-1.17-1.5-3.5C10.91 8.08 11 4 8.5 4S3 8.5 3 8.5z"/>',
				'rss'           => '<path d="M4 11a9 9 0 0 1 9 9M4 4a16 16 0 0 1 16 16"/><circle cx="5" cy="19" r="1"/>',
			)
		);
	}

	if ( empty( $icons[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="v-icon v-icon--%1$s%4$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg>',
		esc_attr( $name ),
		(int) $size,
		$icons[ $name ],
		$class ? ' ' . esc_attr( $class ) : ''
	);
}

/** Social networks supported by the socials list. */
function nexcode_social_networks() {
	return apply_filters(
		'nexcode_social_networks',
		array(
			'facebook'  => 'Facebook',
			'x'         => 'X (Twitter)',
			'instagram' => 'Instagram',
			'linkedin'  => 'LinkedIn',
			'youtube'   => 'YouTube',
			'tiktok'    => 'TikTok',
			'pinterest' => 'Pinterest',
			'whatsapp'  => 'WhatsApp',
			'telegram'  => 'Telegram',
			'github'    => 'GitHub',
			'dribbble'  => 'Dribbble',
			'behance'   => 'Behance',
			'vimeo'     => 'Vimeo',
			'rss'       => 'RSS',
		)
	);
}

/** Markup for the site wide social links. */
function nexcode_get_socials( $class = '', $size = 18 ) {
	$items = '';
	foreach ( nexcode_social_networks() as $key => $label ) {
		$url = nexcode_opt( 'social_' . $key );
		if ( ! $url ) {
			continue;
		}
		$items .= sprintf(
			'<li><a href="%1$s" aria-label="%2$s"%4$s>%3$s</a></li>',
			esc_url( $url ),
			esc_attr( $label ),
			nexcode_icon( $key, $size ),
			nexcode_on( 'socials_new_tab' ) ? ' target="_blank" rel="noopener noreferrer"' : ''
		);
	}
	if ( ! $items ) {
		return '';
	}
	return '<ul class="v-socials ' . esc_attr( $class ) . '">' . $items . '</ul>';
}

/**
 * Font catalogue. System stacks cost nothing; Google families are only
 * requested when one is actually selected.
 */
function nexcode_fonts() {
	static $fonts = null;
	if ( null !== $fonts ) {
		return $fonts;
	}

	$system = array(
		''             => array( 'label' => __( 'Default', 'nexcode-light' ), 'stack' => '' ),
		'system-sans'  => array( 'label' => __( 'System Sans', 'nexcode-light' ), 'stack' => 'system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif' ),
		'system-serif' => array( 'label' => __( 'System Serif', 'nexcode-light' ), 'stack' => 'Georgia,Cambria,"Times New Roman",Times,serif' ),
		'system-mono'  => array( 'label' => __( 'System Mono', 'nexcode-light' ), 'stack' => 'ui-monospace,SFMono-Regular,Menlo,Consolas,monospace' ),
	);

	$google = array(
		'Inter', 'Roboto', 'Open Sans', 'Lato', 'Montserrat', 'Poppins', 'Nunito', 'Nunito Sans', 'Raleway', 'Work Sans',
		'DM Sans', 'Manrope', 'Plus Jakarta Sans', 'Outfit', 'Sora', 'Urbanist', 'Figtree', 'Rubik', 'Mulish', 'Karla',
		'Space Grotesk', 'Lexend', 'Barlow', 'Oswald', 'Bebas Neue', 'Archivo', 'Jost', 'Quicksand', 'Josefin Sans', 'Kanit',
		'Hind Siliguri', 'Noto Sans Bengali', 'Noto Sans', 'Noto Serif', 'Merriweather', 'Playfair Display', 'Lora', 'PT Serif',
		'Libre Baskerville', 'Cormorant Garamond', 'DM Serif Display', 'Fraunces', 'Crimson Pro', 'EB Garamond', 'Bitter',
		'Source Serif 4', 'Roboto Slab', 'Roboto Mono', 'JetBrains Mono', 'Caveat',
	);
	$serif  = array( 'Noto Serif', 'Merriweather', 'Playfair Display', 'Lora', 'PT Serif', 'Libre Baskerville', 'Cormorant Garamond', 'DM Serif Display', 'Fraunces', 'Crimson Pro', 'EB Garamond', 'Bitter', 'Source Serif 4', 'Roboto Slab' );

	$fonts = $system;
	foreach ( apply_filters( 'nexcode_google_fonts', $google ) as $family ) {
		$generic          = in_array( $family, $serif, true ) ? 'serif' : ( false !== strpos( $family, 'Mono' ) ? 'monospace' : 'sans-serif' );
		$fonts[ $family ] = array(
			'label'  => $family,
			'stack'  => '"' . $family . '",' . $generic,
			'google' => true,
		);
	}

	return $fonts;
}

/** Sanitizers shared by the customizer and the meta box. */
function nexcode_sanitize_switch( $value ) {
	return nexcode_truthy( $value ) ? 1 : 0;
}

function nexcode_sanitize_color( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( preg_match( '/^#([a-f0-9]{3,4}|[a-f0-9]{6}|[a-f0-9]{8})$/i', $value ) ) {
		return $value;
	}
	if ( preg_match( '/^rgba?\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}\s*(,\s*(0|1|0?\.\d+)\s*)?\)$/', $value ) ) {
		return $value;
	}
	return '';
}

function nexcode_sanitize_html( $value ) {
	return wp_kses_post( $value );
}

function nexcode_sanitize_number( $value ) {
	return ( '' === $value || null === $value ) ? '' : (float) $value + 0;
}

/** Replace tokens allowed in the copyright and top bar messages. */
function nexcode_replace_tokens( $text ) {
	$map = array(
		'{year}'    => gmdate( 'Y' ),
		'{site}'    => get_bloginfo( 'name' ),
		'{tagline}' => get_bloginfo( 'description' ),
		'{url}'     => esc_url( home_url( '/' ) ),
	);
	return strtr( (string) $text, $map );
}

/** Build a class attribute string from a list, dropping empties. */
function nexcode_classes( $classes ) {
	return esc_attr( implode( ' ', array_unique( array_filter( array_map( 'trim', (array) $classes ) ) ) ) );
}

/** Available NexCode Light header/footer templates built with Elementor. */
function nexcode_get_templates( $type ) {
	static $cache = array();
	if ( isset( $cache[ $type ] ) ) {
		return $cache[ $type ];
	}

	$posts = get_posts(
		array(
			'post_type'              => 'nexcode_template',
			'post_status'            => 'publish',
			'posts_per_page'         => 100,
			'orderby'                => 'title',
			'order'                  => 'ASC',
			'meta_key'               => '_nexcode_template_type', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'             => $type, // phpcs:ignore WordPress.DB.SlowDBQuery
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
			'suppress_filters'       => false,
		)
	);

	$list = array();
	foreach ( $posts as $p ) {
		$list[ $p->ID ] = $p->post_title ? $p->post_title : '#' . $p->ID;
	}
	$cache[ $type ] = $list;

	return $list;
}
