<?php
/**
 * The built in footer: call-out bar, widget columns and bottom bar.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

function nexcode_footer() {
	$active = nexcode_active_template( 'footer' );
	if ( 'none' === $active ) {
		return;
	}

	if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'footer' ) ) {
		return;
	}

	if ( is_int( $active ) ) {
		echo '<footer id="site-footer" class="v-footer v-footer--elementor">';
		echo nexcode_render_elementor_template( $active ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '</footer>';
		return;
	}

	echo '<footer id="site-footer" class="v-footer">';
	nexcode_footer_bar();
	nexcode_footer_widgets();
	nexcode_footer_bottom();
	echo '</footer>';
}
add_action( 'nexcode_footer', 'nexcode_footer' );

/** Footer column widths for a layout key such as "2-1-1". */
function nexcode_footer_columns() {
	$layout = nexcode_opt( 'footer_widgets_layout' );
	if ( ! preg_match( '/^[12](-[12]){0,4}$/', $layout ) ) {
		$layout = '1-1-1-1';
	}
	return array_map( 'intval', explode( '-', $layout ) );
}

/** Whether the theme footer will print any widget area on this view. */
function nexcode_footer_has_widgets() {
	if ( 'theme' !== nexcode_active_template( 'footer' ) ) {
		return false;
	}
	if ( nexcode_on( 'footer_bar' ) && is_active_sidebar( 'nexcode-footer-bar' ) ) {
		return true;
	}
	if ( ! nexcode_on( 'footer_widgets' ) ) {
		return false;
	}
	$count = count( nexcode_footer_columns() );
	for ( $i = 1; $i <= $count; $i++ ) {
		if ( is_active_sidebar( 'nexcode-footer-' . $i ) ) {
			return true;
		}
	}
	return false;
}

function nexcode_footer_bar() {
	if ( ! nexcode_on( 'footer_bar' ) || ! is_active_sidebar( 'nexcode-footer-bar' ) ) {
		return;
	}
	echo '<div class="v-footer-bar"><div class="v-container">';
	dynamic_sidebar( 'nexcode-footer-bar' );
	echo '</div></div>';
}

function nexcode_footer_widgets() {
	if ( ! nexcode_on( 'footer_widgets' ) ) {
		return;
	}

	$columns = nexcode_footer_columns();
	$active  = false;
	foreach ( $columns as $i => $span ) {
		if ( is_active_sidebar( 'nexcode-footer-' . ( $i + 1 ) ) ) {
			$active = true;
			break;
		}
	}
	if ( ! $active ) {
		return;
	}

	$classes = array( 'v-footer-widgets', 'v-widgets--' . nexcode_opt( 'sidebar_title_style' ) );
	if ( nexcode_on( 'footer_widgets_hide_tablet' ) ) {
		$classes[] = 'v-hide-tablet';
	}
	if ( nexcode_on( 'footer_widgets_hide_mobile' ) ) {
		$classes[] = 'v-hide-mobile';
	}

	$template = implode( ' ', array_map( function ( $span ) { return $span . 'fr'; }, $columns ) );

	echo '<div class="' . nexcode_classes( $classes ) . '"><div class="v-container"><div class="v-footer-widgets__grid v-footer-widgets__grid--' . count( $columns ) . '" style="--v-fcols:' . esc_attr( $template ) . '">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	foreach ( $columns as $i => $span ) {
		echo '<div class="v-footer-widgets__col">';
		dynamic_sidebar( 'nexcode-footer-' . ( $i + 1 ) );
		echo '</div>';
	}
	echo '</div></div></div>';
}

function nexcode_get_copyright() {
	$text = wp_kses_post( nexcode_replace_tokens( nexcode_opt( 'copyright' ) ) );

	if ( nexcode_on( 'footer_privacy_link' ) && function_exists( 'get_the_privacy_policy_link' ) ) {
		$text .= get_the_privacy_policy_link( ' <span class="v-bottom__sep">·</span> ' );
	}
	if ( nexcode_on( 'footer_attribution' ) ) {
		$text .= ' <span class="v-bottom__sep">·</span> ' . sprintf(
			/* translators: %s: theme name */
			esc_html__( 'Built with %s', 'nexcode-light' ),
			esc_html( wp_get_theme( get_template() )->get( 'Name' ) )
		);
	}
	return apply_filters( 'nexcode_copyright', $text );
}

function nexcode_footer_menu() {
	if ( ! has_nav_menu( 'footer' ) ) {
		return '';
	}
	return wp_nav_menu(
		array(
			'theme_location' => 'footer',
			'container'      => 'nav',
			'container_class' => 'v-bottom__nav',
			'container_aria_label' => __( 'Footer', 'nexcode-light' ),
			'menu_class'     => 'v-bottom__menu',
			'depth'          => 1,
			'echo'           => false,
		)
	);
}

function nexcode_footer_bottom() {
	if ( ! nexcode_on( 'footer_bottom' ) ) {
		return;
	}

	$layout    = nexcode_opt( 'footer_bottom_layout' );
	$copyright = '<div class="v-bottom__copy">' . nexcode_get_copyright() . '</div>';
	$menu      = nexcode_footer_menu();
	$socials   = nexcode_get_socials( 'v-socials--footer' );
	$logo      = '<div class="v-bottom__logo">' . nexcode_logo( 'footer' ) . '</div>';

	$slots = array(
		'copy-menu'    => array( $copyright, $menu ),
		'copy-socials' => array( $copyright, $socials ),
		'logo-menu'    => array( $logo . $copyright, $menu ),
		'menu-copy'    => array( $menu, $copyright ),
		'center'       => array( $menu . $socials . $copyright, '' ),
	);
	$slot = isset( $slots[ $layout ] ) ? $slots[ $layout ] : $slots['copy-menu'];

	echo '<div class="v-bottom v-bottom--' . esc_attr( $layout ) . '"><div class="v-container v-bottom__inner">';
	echo '<div class="v-bottom__start">' . $slot[0] . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	if ( $slot[1] ) {
		echo '<div class="v-bottom__end">' . $slot[1] . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</div></div>';
}

function nexcode_gototop() {
	if ( ! nexcode_on( 'gototop' ) || nexcode_is_elementor_canvas() ) {
		return;
	}
	printf(
		'<button type="button" class="v-totop v-totop--%1$s v-totop--%2$s" data-v-totop aria-label="%3$s" hidden>%4$s</button>',
		esc_attr( nexcode_opt( 'gototop_position' ) ),
		esc_attr( nexcode_opt( 'gototop_shape' ) ),
		esc_attr__( 'Back to top', 'nexcode-light' ),
		nexcode_icon( 'arrow-up', 18 ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	);
}
add_action( 'wp_footer', 'nexcode_gototop', 6 );
