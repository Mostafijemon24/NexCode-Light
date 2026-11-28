<?php
/**
 * Not found.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

get_header();
nexcode_layout_open( array( 'class' => 'v-main--404' ) );

if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'single' ) ) {
	get_template_part( 'templates/parts/404' );
}

nexcode_layout_close();
get_footer();
