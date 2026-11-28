<?php
/**
 * Light touch compatibility with popular plugins.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

function nexcode_compat_setup() {
	// Jetpack: responsive videos.
	add_theme_support( 'jetpack-responsive-videos' );
}
add_action( 'after_setup_theme', 'nexcode_compat_setup' );

/** Contact Form 7: let the theme style the submit button. */
function nexcode_cf7_button_class( $tag ) {
	if ( is_array( $tag ) && isset( $tag['basetype'] ) && 'submit' === $tag['basetype'] ) {
		$tag['options'][] = 'class:v-btn';
	}
	return $tag;
}
add_filter( 'wpcf7_form_tag', 'nexcode_cf7_button_class' );

/** WPML / Polylang: translate the header and footer template selection. */
function nexcode_translate_template_id( $value, $id ) {
	if ( in_array( $id, array( 'header_source', 'footer_source', 'error_page' ), true ) && is_numeric( $value ) ) {
		$type  = ( 'error_page' === $id ) ? 'page' : 'nexcode_template';
		$value = (int) apply_filters( 'wpml_object_id', (int) $value, $type, true );
		if ( function_exists( 'pll_get_post' ) ) {
			$translated = pll_get_post( $value );
			$value      = $translated ? (int) $translated : $value;
		}
	}
	return $value;
}
add_filter( 'nexcode_opt', 'nexcode_translate_template_id', 10, 2 );
