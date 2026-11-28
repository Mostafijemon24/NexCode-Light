<?php
/**
 * Menu walker: adds an accessible submenu toggle button to parent items.
 *
 * Mega menus need no extra data: give a top level item the CSS class `mega`
 * (or `mega-2` … `mega-5` for a column count) in Appearance → Menus and its
 * second level becomes columns, with the second level items as headings.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

class NexCode_Nav_Walker extends Walker_Nav_Menu {

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$has_children = in_array( 'menu-item-has-children', (array) $data_object->classes, true );
		$is_object    = is_object( $args );

		if ( $has_children && $is_object ) {
			$after       = $args->after;
			/* translators: %s: menu item title */
			$label       = sprintf( __( 'Toggle submenu of %s', 'nexcode-light' ), wp_strip_all_tags( $data_object->title ) );
			$args->after = '<button type="button" class="v-sub-toggle" aria-expanded="false" aria-label="' . esc_attr( $label ) . '">' . nexcode_icon( 'chevron-down', 14 ) . '</button>' . $after;
		}

		parent::start_el( $output, $data_object, $depth, $args, $current_object_id );

		if ( $has_children && $is_object ) {
			$args->after = $after;
		}
	}
}

/** Message shown to site owners when no menu is assigned yet. */
function nexcode_menu_fallback( $args ) {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return '';
	}
	$html = '<ul class="' . esc_attr( isset( $args['menu_class'] ) ? $args['menu_class'] : 'v-menu' ) . '"><li class="menu-item"><a href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '">' . esc_html__( 'Add a menu', 'nexcode-light' ) . '</a></li></ul>';
	if ( ! empty( $args['echo'] ) ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return '';
	}
	return $html;
}
