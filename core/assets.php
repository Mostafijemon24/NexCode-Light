<?php
/**
 * Front end assets and performance tweaks.
 *
 * The rule here is: nothing loads unless the current page needs it.
 *   main.css      always (layout, typography, header, footer)
 *   blog.css      post listings and single posts
 *   widgets.css   only when a sidebar or footer widget area is displayed
 *   comments.css  only when the comments area is displayed
 *   nexcode.js      one small deferred vanilla script, no jQuery
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

/** URL of a theme asset; the minified file is used unless SCRIPT_DEBUG is on. */
function nexcode_asset( $path ) {
	if ( ! ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ) {
		$min = preg_replace( '/\.(css|js)$/', '.min.$1', $path );
		if ( file_exists( NEXCODE_DIR . $min ) ) {
			$path = $min;
		}
	}
	return NEXCODE_URI . $path;
}

/** Whether the post listing styles are needed on this view. */
function nexcode_needs_blog_css() {
	$tpl = nexcode_page_template();
	$yes = is_home() || is_archive() || is_search() || is_singular( 'post' ) || 0 === strpos( $tpl, 'blog-' );
	if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		$yes = false;
	}
	return apply_filters( 'nexcode_needs_blog_css', $yes );
}

function nexcode_enqueue_assets() {
	wp_enqueue_style( 'nexcode', nexcode_asset( 'assets/css/main.css' ), array(), NEXCODE_VERSION );

	$fonts_url = NexCode_Dynamic_CSS::google_fonts_url();
	if ( $fonts_url ) {
		wp_enqueue_style( 'nexcode-fonts', $fonts_url, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	}

	if ( nexcode_needs_blog_css() ) {
		wp_enqueue_style( 'nexcode-blog', nexcode_asset( 'assets/css/blog.css' ), array( 'nexcode' ), NEXCODE_VERSION );
	}

	if ( 'none' !== nexcode_sidebar_position() || nexcode_footer_has_widgets() ) {
		wp_enqueue_style( 'nexcode-widgets', nexcode_asset( 'assets/css/widgets.css' ), array( 'nexcode' ), NEXCODE_VERSION );
	}

	if ( is_singular() && ( comments_open() || get_comments_number() ) && ! nexcode_is_elementor_canvas() ) {
		wp_enqueue_style( 'nexcode-comments', nexcode_asset( 'assets/css/comments.css' ), array( 'nexcode' ), NEXCODE_VERSION );
		if ( comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}

	wp_add_inline_style( 'nexcode', NexCode_Dynamic_CSS::get() . nexcode_page_css() );

	wp_enqueue_script( 'nexcode', nexcode_asset( 'assets/js/nexcode.js' ), array(), NEXCODE_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_add_inline_script(
		'nexcode',
		'window.nexcodeCfg=' . wp_json_encode(
			array(
				'sticky'  => nexcode_opt( 'header_sticky' ),
				'widgets' => nexcode_on( 'sidebar_toggle' ) ? ( nexcode_on( 'sidebar_expanded' ) ? 'open' : 'closed' ) : '',
				'loading' => __( 'Loading…', 'nexcode-light' ),
			)
		) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'nexcode_enqueue_assets' );

/** Per page CSS coming from the meta box (accent color, background). */
function nexcode_page_css() {
	$css = '';

	$accent = nexcode_sanitize_color( nexcode_meta( 'accent_color' ) );
	if ( ! $accent && is_singular( 'post' ) ) {
		$accent = nexcode_sanitize_color( nexcode_opt( 'post_featured_color' ) );
	}
	if ( $accent ) {
		$css .= ':root{--v-primary:' . $accent . ';--v-primary-hover:' . $accent . ';--v-link:' . $accent . ';--v-link-hover:' . $accent . '}';
	}

	$bg = nexcode_sanitize_color( nexcode_meta( 'bg_color' ) );
	if ( $bg ) {
		$css .= 'body,.v-site{background-color:' . $bg . '}';
	}
	$bg_image = nexcode_meta( 'bg_image' );
	if ( $bg_image ) {
		$css .= '.v-main{background:url(' . esc_url( $bg_image ) . ') center/cover no-repeat}';
	}

	$max = nexcode_content_max_width();
	if ( $max ) {
		$css .= '.v-main{--v-container:' . $max . '}';
	}

	return $css;
}

/** Preconnect to the font hosts only when Google Fonts are in use. */
function nexcode_resource_hints( $urls, $relation ) {
	if ( 'preconnect' === $relation && wp_style_is( 'nexcode-fonts', 'enqueued' ) ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'nexcode_resource_hints', 10, 2 );

function nexcode_head_meta() {
	$color = nexcode_sanitize_color( nexcode_opt( 'toolbar_color' ) );
	if ( $color ) {
		echo '<meta name="theme-color" content="' . esc_attr( $color ) . '">' . "\n";
	}
	if ( 'none' !== nexcode_opt( 'page_transition' ) ) {
		echo '<meta name="view-transition" content="same-origin">' . "\n";
	}
}
add_action( 'wp_head', 'nexcode_head_meta', 2 );

/**
 * Performance switches. Each one maps to an option in Extras → Performance.
 */
function nexcode_performance() {
	if ( nexcode_on( 'perf_emoji' ) ) {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		add_filter( 'emoji_svg_url', '__return_false' );
	}

	if ( nexcode_on( 'perf_head_cleanup' ) ) {
		remove_action( 'wp_head', 'wp_generator' );
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	}
}
add_action( 'init', 'nexcode_performance' );

/** Per block styles instead of the whole block library. Must be decided early. */
function nexcode_separate_block_assets() {
	if ( get_theme_mod( 'perf_block_assets', 1 ) ) {
		add_filter( 'should_load_separate_core_block_assets', '__return_true' );
	}
}
add_action( 'after_setup_theme', 'nexcode_separate_block_assets' );

function nexcode_dequeue_unused() {
	if ( nexcode_on( 'perf_embed' ) ) {
		wp_deregister_script( 'wp-embed' );
	}

	if ( nexcode_on( 'perf_block_css' ) && nexcode_is_elementor_post() && ! is_singular( 'product' ) ) {
		$handles = apply_filters( 'nexcode_elementor_page_dequeue', array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles' ) );
		foreach ( $handles as $handle ) {
			wp_dequeue_style( $handle );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'nexcode_dequeue_unused', 100 );

/** True when the current page uses a header/footer-less canvas template. */
function nexcode_is_elementor_canvas() {
	if ( ! is_singular() ) {
		return false;
	}
	$slug = get_page_template_slug( get_queried_object_id() );
	return in_array( $slug, array( 'elementor_canvas', 'nexcode-canvas' ), true );
}

/** Block editor: make the editor resemble the front end. */
function nexcode_editor_assets() {
	$css = NexCode_Dynamic_CSS::build();
	if ( $css ) {
		wp_add_inline_style( 'wp-edit-blocks', $css );
	}
}
add_action( 'enqueue_block_editor_assets', 'nexcode_editor_assets' );
