<?php
/**
 * Theme supports, menus, widget areas and page templates.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

function nexcode_setup() {
	load_theme_textdomain( 'nexcode-light', NEXCODE_DIR . 'languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'custom-logo', array( 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	add_theme_support( 'post-formats', array( 'aside', 'gallery', 'image', 'link', 'quote', 'video', 'audio' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Header menu', 'nexcode-light' ),
			'mobile'  => __( 'Mobile menu (optional)', 'nexcode-light' ),
			'topbar'  => __( 'Top bar menu', 'nexcode-light' ),
			'footer'  => __( 'Footer menu', 'nexcode-light' ),
		)
	);
}
add_action( 'after_setup_theme', 'nexcode_setup' );

function nexcode_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'nexcode_content_width', (int) get_theme_mod( 'site_width', 1200 ) );
}
add_action( 'after_setup_theme', 'nexcode_content_width', 0 );

function nexcode_widgets_init() {
	$base = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	);

	$areas = array(
		'nexcode-primary'        => array( __( 'Primary Sidebar', 'nexcode-light' ), __( 'The main sidebar, shown everywhere a sidebar is enabled.', 'nexcode-light' ) ),
		'nexcode-secondary'      => array( __( 'Secondary Sidebar', 'nexcode-light' ), __( 'The second sidebar in two-sidebar layouts.', 'nexcode-light' ) ),
		'nexcode-blog-primary'   => array( __( 'Blog Primary Sidebar', 'nexcode-light' ), __( 'Replaces the primary sidebar on blog pages and posts when it has widgets.', 'nexcode-light' ) ),
		'nexcode-blog-secondary' => array( __( 'Blog Secondary Sidebar', 'nexcode-light' ), __( 'Replaces the secondary sidebar on blog pages and posts when it has widgets.', 'nexcode-light' ) ),
		'nexcode-footer-bar'     => array( __( 'Footer Call-out Bar', 'nexcode-light' ), __( 'Full width area above the footer columns.', 'nexcode-light' ) ),
	);
	if ( class_exists( 'WooCommerce' ) ) {
		$areas['nexcode-shop'] = array( __( 'Shop Sidebar', 'nexcode-light' ), __( 'Replaces the primary sidebar on shop pages when it has widgets.', 'nexcode-light' ) );
	}
	for ( $i = 1; $i <= 5; $i++ ) {
		/* translators: %d: footer column number */
		$areas[ 'nexcode-footer-' . $i ] = array( sprintf( __( 'Footer Column %d', 'nexcode-light' ), $i ), __( 'Footer widget column.', 'nexcode-light' ) );
	}

	foreach ( $areas as $id => $area ) {
		register_sidebar( array( 'id' => $id, 'name' => $area[0], 'description' => $area[1] ) + $base );
	}
}
add_action( 'widgets_init', 'nexcode_widgets_init' );

/**
 * Page templates are registered in code, so one file serves all ten blog
 * layouts instead of ten near-identical template files.
 */
function nexcode_page_templates( $templates ) {
	$templates['nexcode-canvas']    = __( 'NexCode Light – Blank canvas (no header or footer)', 'nexcode-light' );
	$templates['nexcode-fullwidth'] = __( 'NexCode Light – Full width', 'nexcode-light' );

	foreach ( nexcode_blog_layouts() as $key => $label ) {
		/* translators: %s: blog layout name */
		$templates[ 'nexcode-blog-' . $key ] = sprintf( __( 'Blog – %s', 'nexcode-light' ), $label );
	}
	return $templates;
}
add_filter( 'theme_page_templates', 'nexcode_page_templates' );

function nexcode_blog_layouts() {
	return array(
		'classic'    => __( 'Classic', 'nexcode-light' ),
		'list'       => __( 'List, image left', 'nexcode-light' ),
		'list-right' => __( 'List, image right', 'nexcode-light' ),
		'zigzag'     => __( 'List, alternating', 'nexcode-light' ),
		'minimal'    => __( 'Minimal', 'nexcode-light' ),
		'grid'       => __( 'Grid', 'nexcode-light' ),
		'masonry'    => __( 'Masonry', 'nexcode-light' ),
		'timeline'   => __( 'Timeline', 'nexcode-light' ),
		'land'       => __( 'Land', 'nexcode-light' ),
		'tiles'      => __( 'Tiles', 'nexcode-light' ),
	);
}

/** The NexCode Light page template assigned to the current page, without prefix. */
function nexcode_page_template() {
	if ( ! is_page() ) {
		return '';
	}
	$slug = get_page_template_slug( get_queried_object_id() );
	return ( $slug && 0 === strpos( $slug, 'nexcode-' ) ) ? substr( $slug, 8 ) : '';
}

function nexcode_template_include( $template ) {
	$tpl = nexcode_page_template();
	if ( 'canvas' === $tpl ) {
		return NEXCODE_DIR . 'templates/canvas.php';
	}
	if ( 0 === strpos( $tpl, 'blog-' ) ) {
		return NEXCODE_DIR . 'templates/blog-page.php';
	}
	if ( 'fullwidth' === $tpl ) {
		return NEXCODE_DIR . 'page.php';
	}
	return $template;
}
add_filter( 'template_include', 'nexcode_template_include', 20 );

/** Classes describing the layout; CSS keys off these instead of extra markup. */
function nexcode_body_class( $classes ) {
	$classes[] = 'v-layout-' . sanitize_html_class( nexcode_opt( 'site_layout' ) );
	$classes[] = 'v-form-' . sanitize_html_class( nexcode_opt( 'form_skin' ) );
	$classes[] = 'v-btn-' . sanitize_html_class( nexcode_opt( 'button_style' ) );

	if ( nexcode_on( 'frame' ) ) {
		$classes[] = 'v-has-frame';
	}
	if ( nexcode_header_is_overlay() ) {
		$classes[] = 'v-header-overlay';
		$classes[] = 'v-header-overlay--' . sanitize_html_class( nexcode_setting_header_scheme() );
	}
	if ( 'theme' === nexcode_active_template( 'header' ) && 'vertical' === nexcode_opt( 'header_layout' ) ) {
		$classes[] = 'v-has-vheader';
	}
	if ( 'none' !== nexcode_opt( 'header_sticky' ) ) {
		$classes[] = 'v-sticky-' . sanitize_html_class( nexcode_opt( 'header_sticky' ) );
	}
	if ( nexcode_on( 'footer_sticky' ) ) {
		$classes[] = 'v-footer-reveal';
	}
	if ( 'none' !== nexcode_opt( 'page_transition' ) ) {
		$classes[] = 'v-transition-' . sanitize_html_class( nexcode_opt( 'page_transition' ) );
	}
	if ( nexcode_on( 'perf_image_fade' ) ) {
		$classes[] = 'v-img-fade';
	}
	if ( nexcode_is_elementor_post() ) {
		$classes[] = 'v-elementor-page';
	}
	$classes[] = 'v-sidebar-' . sanitize_html_class( nexcode_sidebar_position() );

	return $classes;
}
add_filter( 'body_class', 'nexcode_body_class' );

/** Wrap oEmbed videos so they keep their ratio without a script. */
function nexcode_embed_wrap( $html, $url ) {
	if ( preg_match( '#(youtube\.com|youtu\.be|vimeo\.com|dailymotion\.com|wordpress\.tv)#', $url ) && false === strpos( $html, 'wp-block-embed' ) ) {
		return '<div class="v-embed">' . $html . '</div>';
	}
	return $html;
}
add_filter( 'embed_oembed_html', 'nexcode_embed_wrap', 10, 2 );
