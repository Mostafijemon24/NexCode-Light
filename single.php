<?php
/**
 * Single posts and custom post types.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

get_header();
nexcode_layout_open();

if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'single' ) ) {
	while ( have_posts() ) {
		the_post();
		get_template_part( 'templates/parts/content', 'single' );
	}
}

nexcode_layout_close();
get_footer();
