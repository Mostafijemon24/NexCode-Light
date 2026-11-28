<?php
/**
 * Layout logic shared by all templates: which header/footer to use, sidebars,
 * the content wrapper, the title bar and pagination.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------------------
 * Header / footer source
 * ------------------------------------------------------------------------ */

/**
 * What renders the header or footer on this view.
 *
 * @param string $type header|footer
 * @return string|int 'theme', 'none' or the ID of a NexCode Light Elementor template.
 */
function nexcode_active_template( $type ) {
	static $cache = array();
	if ( isset( $cache[ $type ] ) && did_action( 'wp' ) ) {
		return $cache[ $type ];
	}

	$choice = nexcode_meta( $type );
	if ( '' === $choice ) {
		$choice = nexcode_opt( $type . '_source' );
	}
	if ( nexcode_is_elementor_canvas() ) {
		$choice = 'none';
	}

	if ( is_numeric( $choice ) ) {
		$id     = (int) apply_filters( 'wpml_object_id', (int) $choice, 'nexcode_template', true );
		$choice = ( did_action( 'elementor/loaded' ) && 'publish' === get_post_status( $id ) ) ? $id : 'theme';
	} elseif ( 'none' !== $choice ) {
		$choice = 'theme';
	}

	$choice = apply_filters( 'nexcode_active_template', $choice, $type );
	if ( did_action( 'wp' ) ) {
		$cache[ $type ] = $choice;
	}
	return $choice;
}

function nexcode_header_is_overlay() {
	$meta = nexcode_meta( 'header_overlay' );
	$on   = ( '' === $meta ) ? nexcode_on( 'header_overlay' ) : nexcode_truthy( $meta );
	return (bool) apply_filters( 'nexcode_header_is_overlay', $on && 'none' !== nexcode_active_template( 'header' ) );
}

function nexcode_setting_header_scheme() {
	$meta = nexcode_meta( 'header_scheme' );
	return in_array( $meta, array( 'light', 'dark' ), true ) ? $meta : nexcode_opt( 'header_overlay_scheme' );
}

/* ---------------------------------------------------------------------------
 * Sidebars and content wrapper
 * ------------------------------------------------------------------------ */

/** Whether this page is an Elementor page that should run edge to edge. */
function nexcode_is_full_bleed() {
	$tpl = nexcode_page_template();
	if ( 'fullwidth' === $tpl || 'canvas' === $tpl ) {
		return true;
	}
	if ( is_singular() && 'elementor_header_footer' === get_page_template_slug( get_queried_object_id() ) ) {
		return true;
	}
	if ( is_page() && 'full' === nexcode_setting( 'content_layout' ) ) {
		return true;
	}
	return is_singular() && nexcode_is_elementor_post() && nexcode_on( 'page_elementor_full' ) && '' === nexcode_meta( 'sidebar_position' ) && 'boxed' !== nexcode_meta( 'content_layout' );
}

/** Widget area IDs for the current view: array( primary, secondary ). */
function nexcode_sidebar_ids() {
	$primary   = 'nexcode-primary';
	$secondary = 'nexcode-secondary';
	$ctx       = nexcode_context();

	if ( in_array( $ctx, array( 'blog', 'tax', 'post' ), true ) ) {
		if ( is_active_sidebar( 'nexcode-blog-primary' ) ) {
			$primary = 'nexcode-blog-primary';
		}
		if ( is_active_sidebar( 'nexcode-blog-secondary' ) ) {
			$secondary = 'nexcode-blog-secondary';
		}
	} elseif ( in_array( $ctx, array( 'shop', 'product' ), true ) && is_active_sidebar( 'nexcode-shop' ) ) {
		$primary = 'nexcode-shop';
	}

	$custom = nexcode_meta( 'sidebar_id' );
	if ( $custom && is_active_sidebar( $custom ) ) {
		$primary = $custom;
	}

	return apply_filters( 'nexcode_sidebar_ids', array( $primary, $secondary ) );
}

/** Resolved sidebar position: none|right|left|left-left|right-right|left-right. */
function nexcode_sidebar_position() {
	static $cache = null;
	if ( null !== $cache && did_action( 'wp' ) ) {
		return $cache;
	}

	$position = 'none';
	if ( ! nexcode_is_full_bleed() && ! is_404() ) {
		$position = nexcode_setting( 'sidebar_position', 'none' );
	}

	$valid = array( 'none', 'right', 'left', 'left-left', 'right-right', 'left-right' );
	if ( ! in_array( $position, $valid, true ) ) {
		$position = 'none';
	}

	if ( 'none' !== $position ) {
		$ids = nexcode_sidebar_ids();
		if ( ! is_active_sidebar( $ids[0] ) ) {
			$position = 'none';
		} elseif ( in_array( $position, array( 'left-left', 'right-right', 'left-right' ), true ) && ! is_active_sidebar( $ids[1] ) ) {
			$position = ( 'right-right' === $position ) ? 'right' : 'left';
		}
	}

	$position = apply_filters( 'nexcode_sidebar_position', $position );
	if ( did_action( 'wp' ) ) {
		$cache = $position;
	}
	return $position;
}

/** CSS value for a custom content width on this view, or ''. */
function nexcode_content_max_width() {
	$max = nexcode_setting( 'max_width', '' );
	if ( 'full' === $max ) {
		return '100%';
	}
	return is_numeric( $max ) ? (int) $max . 'px' : '';
}

/** Opens <main> and the content column. */
function nexcode_layout_open( $args = array() ) {
	$position = nexcode_sidebar_position();
	$bleed    = nexcode_is_full_bleed();

	$main = array( 'v-main' );
	if ( $bleed ) {
		$main[] = 'v-main--bleed';
	}
	$top_margin = nexcode_setting( 'top_margin', 1 );
	if ( $bleed || ! nexcode_truthy( $top_margin ) ) {
		$main[] = 'v-main--flush';
	}
	if ( ! empty( $args['class'] ) ) {
		$main[] = $args['class'];
	}

	$cols = array( $bleed ? 'v-bleed' : 'v-container', 'v-cols', 'v-cols--' . $position );
	if ( 'none' !== $position ) {
		$cols[] = 'v-cols--' . sanitize_html_class( nexcode_setting( 'sidebar_style', 'plain' ) );
		if ( nexcode_on( 'sidebar_sticky' ) ) {
			$cols[] = 'v-cols--sticky';
		}
	}

	do_action( 'nexcode_before_main' );
	printf( '<main id="main" class="%s"><div class="%s"><div id="primary" class="v-content">', nexcode_classes( $main ), nexcode_classes( $cols ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	do_action( 'nexcode_content_top' );
}

/** Closes the content column, prints the sidebars and closes <main>. */
function nexcode_layout_close() {
	do_action( 'nexcode_content_bottom' );
	echo '</div>';

	$position = nexcode_sidebar_position();
	if ( 'none' !== $position ) {
		$ids = nexcode_sidebar_ids();
		nexcode_sidebar( $ids[0], 'primary' );
		if ( in_array( $position, array( 'left-left', 'right-right', 'left-right' ), true ) ) {
			nexcode_sidebar( $ids[1], 'secondary' );
		}
	}

	echo '</div></main>';
	do_action( 'nexcode_after_main' );
}

function nexcode_sidebar( $id, $slot ) {
	if ( ! is_active_sidebar( $id ) ) {
		return;
	}
	$style = sanitize_html_class( nexcode_opt( 'sidebar_title_style' ) );
	printf( '<aside class="v-sidebar v-sidebar--%1$s v-widgets--%2$s" aria-label="%3$s"><div class="v-sidebar__inner">', esc_attr( $slot ), esc_attr( $style ), esc_attr__( 'Sidebar', 'nexcode-light' ) );
	dynamic_sidebar( $id );
	echo '</div></aside>';
}

/* ---------------------------------------------------------------------------
 * Title bar
 * ------------------------------------------------------------------------ */

/** Option prefix for the title bar of the current view. */
function nexcode_titlebar_group() {
	$ctx = nexcode_context();
	if ( 'post' === $ctx ) {
		return 'post';
	}
	return in_array( $ctx, array( 'blog', 'tax' ), true ) ? 'blog' : 'page';
}

function nexcode_titlebar_opt( $key ) {
	return nexcode_opt( nexcode_titlebar_group() . '_titlebar' . ( $key ? '_' . $key : '' ) );
}

function nexcode_titlebar_is_visible() {
	static $cache = null;
	if ( null !== $cache && did_action( 'wp' ) ) {
		return $cache;
	}

	$meta = nexcode_meta( 'titlebar' );
	if ( '' !== $meta ) {
		$visible = nexcode_truthy( $meta );
	} elseif ( is_front_page() && ! is_home() ) {
		$visible = false;
	} elseif ( nexcode_is_elementor_canvas() || 'canvas' === nexcode_page_template() ) {
		$visible = false;
	} elseif ( is_singular() && nexcode_is_elementor_post() && nexcode_on( 'page_elementor_full' ) ) {
		$visible = false;
	} elseif ( in_array( nexcode_context(), array( 'shop', 'product' ), true ) ) {
		$visible = nexcode_on( 'shop_titlebar' ) && ! is_singular( 'product' );
	} elseif ( is_404() ) {
		$visible = false;
	} else {
		$visible = nexcode_truthy( nexcode_titlebar_opt( '' ) );
	}

	$visible = (bool) apply_filters( 'nexcode_titlebar_is_visible', $visible );
	if ( did_action( 'wp' ) ) {
		$cache = $visible;
	}
	return $visible;
}

/** Whether the title bar prints the page title (so content should not repeat it). */
function nexcode_titlebar_shows_title() {
	return nexcode_titlebar_is_visible() && nexcode_truthy( nexcode_titlebar_opt( 'title' ) );
}

function nexcode_get_page_title() {
	$custom = nexcode_meta( 'title' );
	if ( $custom ) {
		$title = $custom;
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$title = woocommerce_page_title( false );
	} elseif ( is_singular() ) {
		$title = get_the_title( get_queried_object_id() );
	} elseif ( is_home() ) {
		$blog  = (int) get_option( 'page_for_posts' );
		$title = $blog ? get_the_title( $blog ) : __( 'Blog', 'nexcode-light' );
	} elseif ( is_search() ) {
		/* translators: %s: search query */
		$title = sprintf( __( 'Search results for “%s”', 'nexcode-light' ), get_search_query() );
	} elseif ( is_404() ) {
		$title = nexcode_opt( 'error_title' );
	} else {
		$title = get_the_archive_title();
	}
	return apply_filters( 'nexcode_page_title', $title );
}

/** Archive titles without the "Category:" style prefix. */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

function nexcode_get_page_subtitle() {
	$subtitle = nexcode_meta( 'subtitle' );
	if ( ! $subtitle && ( is_category() || is_tag() || is_tax() || is_author() ) && nexcode_on( 'tax_description' ) ) {
		$subtitle = get_the_archive_description();
	}
	return apply_filters( 'nexcode_page_subtitle', $subtitle );
}

function nexcode_titlebar() {
	if ( ! nexcode_titlebar_is_visible() ) {
		return;
	}

	$presets = array(
		// preset => array( height, align, scheme, default overlay )
		'simple'       => array( 'small', 'left', 'dark', '' ),
		'stacked'      => array( 'small', 'left', 'dark', '' ),
		'center'       => array( 'medium', 'center', 'dark', '' ),
		'banner-light' => array( 'large', 'center', 'dark', 'rgba(255,255,255,.78)' ),
		'banner-dark'  => array( 'large', 'center', 'light', 'rgba(17,24,39,.62)' ),
		'hero'         => array( 'full', 'center', 'light', 'rgba(17,24,39,.55)' ),
	);

	$preset = nexcode_meta( 'titlebar_preset' );
	$preset = $preset ? $preset : nexcode_titlebar_opt( 'preset' );
	if ( ! isset( $presets[ $preset ] ) ) {
		$preset = 'simple';
	}
	$base = $presets[ $preset ];

	$pick = function ( $key, $index ) use ( $base ) {
		$meta  = nexcode_meta( 'titlebar_' . $key );
		$value = $meta ? $meta : nexcode_titlebar_opt( $key );
		return ( ! $value || 'auto' === $value ) ? $base[ $index ] : $value;
	};

	$height = $pick( 'height', 0 );
	$align  = $pick( 'align', 1 );
	$scheme = $pick( 'scheme', 2 );

	$bg_color = nexcode_sanitize_color( nexcode_meta( 'titlebar_bg_color' ) );
	$bg_color = $bg_color ? $bg_color : nexcode_sanitize_color( nexcode_titlebar_opt( 'bg_color' ) );
	$overlay  = nexcode_sanitize_color( nexcode_meta( 'titlebar_overlay' ) );
	$overlay  = $overlay ? $overlay : nexcode_sanitize_color( nexcode_titlebar_opt( 'overlay' ) );

	$image = nexcode_meta( 'titlebar_bg_image' );
	if ( ! $image && nexcode_truthy( nexcode_titlebar_opt( 'featured_bg' ) ) && is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( null, 'full' );
	}
	if ( ! $image ) {
		$image = nexcode_titlebar_opt( 'bg_image' );
	}
	$video = nexcode_titlebar_opt( 'video' );

	if ( ( $image || $video ) && ! $overlay ) {
		$overlay = $base[3];
	}

	$classes = array(
		'v-titlebar',
		'v-titlebar--' . $preset,
		'v-titlebar--h-' . $height,
		'v-titlebar--' . $align,
		'v-titlebar--' . $scheme,
		'v-titlebar--v-' . nexcode_titlebar_opt( 'valign' ),
	);
	if ( $image || $video ) {
		$classes[] = 'has-media';
	}
	if ( nexcode_truthy( nexcode_titlebar_opt( 'parallax' ) ) ) {
		$classes[] = 'is-parallax';
	}
	if ( nexcode_truthy( nexcode_titlebar_opt( 'boxed_title' ) ) ) {
		$classes[] = 'has-boxed-title';
	}

	$style = '';
	if ( $bg_color ) {
		$style .= '--v-tb-bg:' . $bg_color . ';';
	}
	if ( $overlay ) {
		$style .= '--v-tb-overlay:' . $overlay . ';';
	}

	$show_title = nexcode_truthy( nexcode_titlebar_opt( 'title' ) );
	$show_crumb = nexcode_truthy( nexcode_titlebar_opt( 'breadcrumb' ) );
	$crumb      = $show_crumb ? NexCode_Breadcrumb::render() : '';
	$crumb_top  = in_array( $preset, array( 'stacked', 'center' ), true );
	$title_tag  = ( is_singular( 'post' ) && 'content' === nexcode_opt( 'post_title_position' ) ) ? 'p' : 'h1';
	$subtitle   = nexcode_get_page_subtitle();

	printf( '<section class="%s"%s>', nexcode_classes( $classes ), $style ? ' style="' . esc_attr( $style ) . '"' : '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	if ( $video ) {
		printf( '<video class="v-titlebar__media" src="%s"%s autoplay muted loop playsinline></video>', esc_url( $video ), $image ? ' poster="' . esc_url( $image ) . '"' : '' );
	} elseif ( $image ) {
		printf( '<div class="v-titlebar__media" style="background-image:url(%s);background-size:%s"></div>', esc_url( $image ), esc_attr( nexcode_titlebar_opt( 'bg_size' ) ) );
	}

	echo '<div class="' . ( 'full' === nexcode_titlebar_opt( 'width' ) ? 'v-bleed v-titlebar__inner v-titlebar__inner--full' : 'v-container v-titlebar__inner' ) . '">';
	echo '<div class="v-titlebar__text">';
	if ( $crumb && $crumb_top ) {
		echo $crumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	if ( $show_title ) {
		printf( '<%1$s class="v-titlebar__title">%2$s</%1$s>', $title_tag, wp_kses_post( nexcode_get_page_title() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	if ( $subtitle ) {
		echo '<div class="v-titlebar__subtitle">' . wp_kses_post( $subtitle ) . '</div>';
	}
	if ( is_singular( 'post' ) && nexcode_truthy( nexcode_titlebar_opt( 'meta' ) ) ) {
		nexcode_post_meta( array( 'date' => true, 'author' => true, 'categories' => true, 'comments' => false ) );
	}
	echo '</div>';
	if ( $crumb && ! $crumb_top ) {
		echo $crumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</div>';

	if ( nexcode_truthy( nexcode_titlebar_opt( 'arrow' ) ) || 'hero' === $preset ) {
		echo '<a class="v-titlebar__arrow" href="#main" aria-label="' . esc_attr__( 'Scroll to content', 'nexcode-light' ) . '">' . nexcode_icon( 'arrow-down', 22 ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	echo '</section>';
}
add_action( 'nexcode_after_header', 'nexcode_titlebar' );

/* ---------------------------------------------------------------------------
 * Pagination
 * ------------------------------------------------------------------------ */

/**
 * @param WP_Query|null $query Defaults to the main query.
 * @param string        $type  numbers|prev-next|button|infinite
 */
function nexcode_pagination( $query = null, $type = '' ) {
	global $wp_query;
	$query = $query ? $query : $wp_query;
	$total = (int) $query->max_num_pages;
	if ( $total < 2 ) {
		return;
	}

	if ( ! $type ) {
		$type = nexcode_setting( 'pagination', 'numbers' );
	}
	$current = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
	$skin    = sanitize_html_class( nexcode_opt( 'pagination_skin' ) );

	if ( 'button' === $type || 'infinite' === $type ) {
		if ( $current >= $total ) {
			return;
		}
		printf(
			'<div class="v-loadmore" data-mode="%1$s"><a class="v-btn v-btn--ghost" href="%2$s" data-v-loadmore>%3$s</a></div>',
			esc_attr( $type ),
			esc_url( get_pagenum_link( $current + 1 ) ),
			esc_html__( 'Load more', 'nexcode-light' )
		);
		return;
	}

	if ( 'prev-next' === $type ) {
		echo '<nav class="v-pagination v-pagination--prev-next v-pagination--' . esc_attr( $skin ) . '" aria-label="' . esc_attr__( 'Posts', 'nexcode-light' ) . '">';
		if ( $current > 1 ) {
			echo '<a class="prev" href="' . esc_url( get_pagenum_link( $current - 1 ) ) . '">' . nexcode_icon( 'arrow-left', 16 ) . esc_html__( 'Newer posts', 'nexcode-light' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		if ( $current < $total ) {
			echo '<a class="next" href="' . esc_url( get_pagenum_link( $current + 1 ) ) . '">' . esc_html__( 'Older posts', 'nexcode-light' ) . nexcode_icon( 'arrow-right', 16 ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</nav>';
		return;
	}

	$links = paginate_links(
		array(
			'total'     => $total,
			'current'   => $current,
			'mid_size'  => 1,
			'prev_text' => nexcode_icon( 'chevron-left', 16 ) . '<span class="screen-reader-text">' . __( 'Previous', 'nexcode-light' ) . '</span>',
			'next_text' => '<span class="screen-reader-text">' . __( 'Next', 'nexcode-light' ) . '</span>' . nexcode_icon( 'chevron-right', 16 ),
		)
	);
	if ( $links ) {
		echo '<nav class="v-pagination v-pagination--' . esc_attr( $skin ) . '" aria-label="' . esc_attr__( 'Posts', 'nexcode-light' ) . '">' . $links . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/* ---------------------------------------------------------------------------
 * Misc
 * ------------------------------------------------------------------------ */

/** Site logo: custom logo (with optional alternate for overlay headers) or text. */
function nexcode_logo( $context = 'header' ) {
	$home = esc_url( home_url( '/' ) );
	$name = get_bloginfo( 'name' );
	$html = '';

	$logo_id = (int) get_theme_mod( 'custom_logo' );
	$custom  = (int) nexcode_meta( 'logo' );
	if ( $custom ) {
		$logo_id = $custom;
	}

	if ( $logo_id ) {
		$img = wp_get_attachment_image( $logo_id, 'full', false, array( 'class' => 'v-logo__img', 'loading' => 'eager', 'decoding' => 'async', 'alt' => $name ) );
		$alt = '';
		$alt_url = nexcode_opt( 'logo_alt' );
		if ( $alt_url && 'header' === $context ) {
			$alt = '<img class="v-logo__img v-logo__img--alt" src="' . esc_url( $alt_url ) . '" alt="' . esc_attr( $name ) . '" loading="eager" decoding="async">';
		}
		$html = '<a class="v-logo' . ( $alt ? ' v-logo--has-alt' : '' ) . '" href="' . $home . '" rel="home">' . $img . $alt . '</a>';
	} elseif ( nexcode_on( 'logo_show_title' ) ) {
		$html = '<a class="v-logo v-logo--text" href="' . $home . '" rel="home"><span class="v-logo__title">' . esc_html( $name ) . '</span>';
		if ( nexcode_on( 'logo_show_tagline' ) && get_bloginfo( 'description' ) ) {
			$html .= '<span class="v-logo__tagline">' . esc_html( get_bloginfo( 'description' ) ) . '</span>';
		}
		$html .= '</a>';
	}

	return apply_filters( 'nexcode_logo', $html, $context );
}

/** Preloader markup; removed by CSS as soon as the window has loaded. */
function nexcode_preloader() {
	if ( ! nexcode_on( 'preloader' ) || is_customize_preview() ) {
		return;
	}
	$style = sanitize_html_class( nexcode_opt( 'preloader_style' ) );
	$inner = '<span class="v-preloader__mark"></span>';
	if ( 'logo' === $style ) {
		$inner = nexcode_logo( 'preloader' );
	} elseif ( 'dots' === $style ) {
		$inner = '<span class="v-preloader__dots"><i></i><i></i><i></i></span>';
	}
	echo '<div class="v-preloader v-preloader--' . esc_attr( $style ) . '" id="v-preloader" aria-hidden="true">' . $inner . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	// Fail safe: never leave the preloader on screen if the script is blocked.
	echo '<noscript><style>.v-preloader{display:none}</style></noscript>';
}
add_action( 'wp_body_open', 'nexcode_preloader', 1 );

function nexcode_skip_link() {
	echo '<a class="screen-reader-text v-skip" href="#main">' . esc_html__( 'Skip to content', 'nexcode-light' ) . '</a>';
}
add_action( 'wp_body_open', 'nexcode_skip_link', 2 );
