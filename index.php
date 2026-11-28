<?php
/**
 * Blog index, archives and search results.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

get_header();
nexcode_layout_open();

if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'archive' ) ) {
	nexcode_render_loop();
}

nexcode_layout_close();
get_footer();
