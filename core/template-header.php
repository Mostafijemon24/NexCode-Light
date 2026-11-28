<?php
/**
 * The built in header: top bar, logo, menu, tools and the mobile menu.
 *
 * When an Elementor header template is selected none of this renders.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

function nexcode_header() {
	$active = nexcode_active_template( 'header' );
	if ( 'none' === $active ) {
		return;
	}

	// Elementor Pro Theme Builder takes precedence when it has a header.
	if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'header' ) ) {
		return;
	}

	if ( is_int( $active ) ) {
		echo '<header id="site-header" class="v-header v-header--elementor">';
		echo nexcode_render_elementor_template( $active ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '</header>';
		return;
	}

	nexcode_theme_header();
}
add_action( 'nexcode_header', 'nexcode_header' );

/** Layout traits: which layouts always use the burger, which stack in two rows. */
function nexcode_header_layout() {
	$layout  = nexcode_opt( 'header_layout' );
	$burger  = in_array( $layout, array( 'logo-left-burger', 'logo-right-burger', 'logo-left-message' ), true );
	$stacked = in_array( $layout, array( 'logo-center', 'logo-top-left' ), true );

	return array( $layout, $burger, $stacked );
}

function nexcode_theme_header() {
	list( $layout, $burger, $stacked ) = nexcode_header_layout();
	$vertical = ( 'vertical' === $layout );

	$classes = array(
		'v-header',
		'v-header--' . $layout,
		'v-header--w-' . nexcode_opt( 'header_width' ),
		'v-header--edge-' . nexcode_opt( 'header_border' ),
		'v-submenu--' . nexcode_opt( 'submenu_skin' ),
		'v-subfx--' . nexcode_opt( 'submenu_effect' ),
		'v-menu-hover--' . nexcode_opt( 'menu_hover' ),
	);
	if ( $burger ) {
		$classes[] = 'v-header--burger';
	}
	if ( $stacked ) {
		$classes[] = 'v-header--stacked';
	}
	if ( $vertical ) {
		$classes[] = 'v-header--valign-' . nexcode_opt( 'vertical_header_align' );
	}
	if ( nexcode_on( 'menu_splitter' ) ) {
		$classes[] = 'v-menu-split';
	}
	if ( ! nexcode_on( 'submenu_indicator' ) ) {
		$classes[] = 'v-no-indicator';
	}
	if ( nexcode_on( 'header_sticky_logo_scale' ) ) {
		$classes[] = 'v-logo-scale';
	}

	$type     = nexcode_opt( 'mobile_menu_type' );
	$dropdown = ( 'dropdown' === $type );

	echo '<header id="site-header" class="' . nexcode_classes( $classes ) . '">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	if ( ! $vertical ) {
		nexcode_topbar();
	}

	echo '<div class="v-header__bar">';
	echo '<div class="' . ( 'full' === nexcode_opt( 'header_width' ) || $vertical ? 'v-bleed' : 'v-container' ) . ' v-header__inner">';

	echo '<div class="v-header__logo">' . nexcode_logo() . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	if ( ! $burger && ! $stacked ) {
		nexcode_primary_nav();
	}
	if ( 'logo-left-message' === $layout && nexcode_opt( 'header_message' ) ) {
		echo '<div class="v-header__message">' . wp_kses_post( nexcode_replace_tokens( nexcode_opt( 'header_message' ) ) ) . '</div>';
	}

	if ( $vertical ) {
		echo '<div class="v-header__foot">';
		if ( nexcode_on( 'header_search' ) ) {
			get_search_form();
		}
		echo nexcode_get_socials( 'v-socials--header' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '</div>';
	}

	nexcode_header_tools();

	echo '</div>';

	if ( $stacked ) {
		echo '<div class="v-header__row2"><div class="' . ( 'full' === nexcode_opt( 'header_width' ) ? 'v-bleed' : 'v-container' ) . '">';
		nexcode_primary_nav();
		echo '</div></div>';
	}

	if ( $dropdown ) {
		nexcode_mobile_menu();
	}

	echo '</div>';
	echo '</header>';

	if ( ! $dropdown ) {
		nexcode_mobile_menu();
	}
}

function nexcode_primary_nav() {
	echo '<nav class="v-nav v-nav--main" aria-label="' . esc_attr__( 'Primary', 'nexcode-light' ) . '">';
	$menu = nexcode_meta( 'menu' );
	$args = array(
		'container'   => false,
		'menu_class'  => 'v-menu',
		'depth'       => 4,
		'walker'      => new NexCode_Nav_Walker(),
		'fallback_cb' => 'nexcode_menu_fallback',
	);
	if ( $menu ) {
		$args['menu'] = (int) $menu;
	} else {
		$args['theme_location'] = 'primary';
	}
	wp_nav_menu( $args );
	echo '</nav>';
}

function nexcode_burger_button() {
	$style = sanitize_html_class( nexcode_opt( 'burger_style' ) );
	$label = ( 'label' === $style ) ? '<span class="v-burger__label">' . esc_html__( 'Menu', 'nexcode-light' ) . '</span>' : '';

	return '<button type="button" class="v-burger v-burger--' . $style . '" data-v-toggle="mmenu" aria-controls="v-mmenu" aria-expanded="false" aria-label="' . esc_attr__( 'Open menu', 'nexcode-light' ) . '"><span class="v-burger__box"><i></i><i></i><i></i></span>' . $label . '</button>';
}

/** Right hand side of the header: socials, search, shop icons, button, burger. */
function nexcode_header_tools() {
	echo '<div class="v-header__tools">';

	if ( nexcode_on( 'header_socials' ) && 'vertical' !== nexcode_opt( 'header_layout' ) ) {
		$hide = array( 'v-socials--header' );
		if ( nexcode_on( 'socials_hide_tablet' ) ) {
			$hide[] = 'v-hide-tablet';
		}
		if ( nexcode_on( 'socials_hide_mobile' ) ) {
			$hide[] = 'v-hide-mobile';
		}
		echo nexcode_get_socials( implode( ' ', $hide ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	if ( nexcode_on( 'header_search' ) && 'vertical' !== nexcode_opt( 'header_layout' ) ) {
		echo nexcode_search_button(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	do_action( 'nexcode_header_tools' );

	$text = nexcode_opt( 'header_button_text' );
	if ( $text ) {
		printf( '<a class="v-btn v-btn--sm v-header__cta" href="%s">%s</a>', esc_url( nexcode_opt( 'header_button_url' ) ), esc_html( $text ) );
	}

	echo nexcode_burger_button(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '</div>';
}

function nexcode_search_button() {
	$style = nexcode_opt( 'header_search_style' );
	$html  = '<div class="v-hsearch v-hsearch--' . esc_attr( $style ) . '">';
	$html .= '<button type="button" class="v-icon-btn" data-v-toggle="search" aria-expanded="false" aria-controls="v-search" aria-label="' . esc_attr__( 'Search', 'nexcode-light' ) . '">' . nexcode_icon( 'search' ) . '</button>';
	if ( 'dropdown' === $style ) {
		$html .= '<div class="v-hsearch__drop" id="v-search" hidden>' . get_search_form( array( 'echo' => false ) ) . '</div>';
	} else {
		add_action( 'wp_footer', 'nexcode_search_overlay', 5 );
	}
	$html .= '</div>';
	return $html;
}

function nexcode_search_overlay() {
	static $done = false;
	if ( $done ) {
		return;
	}
	$done = true;
	echo '<div class="v-search-overlay" id="v-search" role="dialog" aria-modal="true" aria-label="' . esc_attr__( 'Search', 'nexcode-light' ) . '" hidden>';
	echo '<button type="button" class="v-icon-btn v-search-overlay__close" data-v-toggle="search" aria-label="' . esc_attr__( 'Close search', 'nexcode-light' ) . '">' . nexcode_icon( 'close', 26 ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<div class="v-search-overlay__inner">';
	get_search_form();
	echo '</div></div>';
}

function nexcode_mobile_menu() {
	$type = sanitize_html_class( nexcode_opt( 'mobile_menu_type' ) );
	$side = sanitize_html_class( nexcode_opt( 'offcanvas_side' ) );

	echo '<div class="v-mmenu v-mmenu--' . esc_attr( $type ) . ' v-mmenu--' . esc_attr( $side ) . '" id="v-mmenu" hidden>';
	if ( 'dropdown' !== $type ) {
		echo '<div class="v-mmenu__backdrop" data-v-toggle="mmenu"></div>';
	}
	echo '<div class="v-mmenu__panel">';
	if ( 'dropdown' !== $type ) {
		echo '<button type="button" class="v-icon-btn v-mmenu__close" data-v-toggle="mmenu" aria-label="' . esc_attr__( 'Close menu', 'nexcode-light' ) . '">' . nexcode_icon( 'close', 24 ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	echo '<nav class="v-nav v-nav--mobile" aria-label="' . esc_attr__( 'Mobile', 'nexcode-light' ) . '">';
	$menu = nexcode_meta( 'menu' );
	$args = array(
		'container'   => false,
		'menu_class'  => 'v-mmenu__list',
		'menu_id'     => 'v-mmenu-list',
		'depth'       => 4,
		'walker'      => new NexCode_Nav_Walker(),
		'fallback_cb' => 'nexcode_menu_fallback',
	);
	if ( $menu ) {
		$args['menu'] = (int) $menu;
	} else {
		$args['theme_location'] = has_nav_menu( 'mobile' ) ? 'mobile' : 'primary';
	}
	wp_nav_menu( $args );
	echo '</nav>';

	$text = nexcode_opt( 'header_button_text' );
	if ( $text ) {
		printf( '<a class="v-btn v-mmenu__cta" href="%s">%s</a>', esc_url( nexcode_opt( 'header_button_url' ) ), esc_html( $text ) );
	}
	if ( nexcode_on( 'mobile_menu_socials' ) ) {
		echo nexcode_get_socials( 'v-socials--mmenu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	do_action( 'nexcode_mobile_menu_bottom' );

	echo '</div></div>';
}

function nexcode_topbar() {
	if ( ! nexcode_on( 'topbar' ) ) {
		return;
	}

	$layout = nexcode_opt( 'topbar_layout' );
	$msg    = wp_kses_post( nexcode_replace_tokens( nexcode_opt( 'topbar_message' ) ) );
	$msg2   = wp_kses_post( nexcode_replace_tokens( nexcode_opt( 'topbar_message2' ) ) );

	$menu = '';
	if ( false !== strpos( $layout, 'menu' ) && has_nav_menu( 'topbar' ) ) {
		$menu = wp_nav_menu(
			array(
				'theme_location' => 'topbar',
				'container'      => false,
				'menu_class'     => 'v-topbar__menu',
				'depth'          => 1,
				'echo'           => false,
			)
		);
	}
	$socials = ( false !== strpos( $layout, 'socials' ) ) ? nexcode_get_socials( 'v-socials--topbar', 15 ) : '';

	$slots = array(
		'message-menu'    => array( $msg, $menu ),
		'message-socials' => array( $msg, $socials ),
		'menu-socials'    => array( $menu, $socials ),
		'messages'        => array( $msg, $msg2 ),
		'center'          => array( $msg, '' ),
	);
	$slot = isset( $slots[ $layout ] ) ? $slots[ $layout ] : $slots['message-menu'];
	if ( ! $slot[0] && ! $slot[1] ) {
		return;
	}

	$classes = array( 'v-topbar', 'v-topbar--' . $layout );
	if ( nexcode_on( 'topbar_hide_mobile' ) ) {
		$classes[] = 'v-hide-mobile';
	}

	echo '<div class="' . nexcode_classes( $classes ) . '"><div class="' . ( 'full' === nexcode_opt( 'header_width' ) ? 'v-bleed' : 'v-container' ) . ' v-topbar__inner">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<div class="v-topbar__start">' . $slot[0] . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	if ( $slot[1] ) {
		echo '<div class="v-topbar__end">' . $slot[1] . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</div></div>';
}
