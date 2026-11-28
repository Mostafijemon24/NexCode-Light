<?php
/**
 * Small filters that shape WordPress output for the theme.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

function nexcode_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'nexcode_excerpt_more' );

/** Pingback header for posts that accept pings. */
function nexcode_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">' . "\n", esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'nexcode_pingback_header' );

/** Mark menu items that are mega menus so CSS can lay them out. */
function nexcode_nav_item_classes( $classes, $item, $args, $depth ) {
	if ( 0 === $depth ) {
		foreach ( $classes as $class ) {
			if ( 'mega' === $class || 0 === strpos( (string) $class, 'mega-' ) ) {
				$classes[] = 'v-mega';
				break;
			}
		}
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'nexcode_nav_item_classes', 10, 4 );

/** Tag cloud with even, readable sizes. */
function nexcode_tag_cloud_args( $args ) {
	$args['smallest'] = 0.82;
	$args['largest']  = 0.82;
	$args['unit']     = 'rem';
	return $args;
}
add_filter( 'widget_tag_cloud_args', 'nexcode_tag_cloud_args' );

/** Async decoding and lazy loading for avatars. */
function nexcode_avatar_attributes( $args ) {
	if ( empty( $args['loading'] ) ) {
		$args['loading'] = 'lazy';
	}
	return $args;
}
add_filter( 'pre_get_avatar_data', 'nexcode_avatar_attributes' );

/** Search results: posts and pages only unless a plugin says otherwise. */
function nexcode_search_post_types( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_search() && ! $query->get( 'post_type' ) ) {
		$types = apply_filters( 'nexcode_search_post_types', array() );
		if ( $types ) {
			$query->set( 'post_type', $types );
		}
	}
}
add_action( 'pre_get_posts', 'nexcode_search_post_types' );
