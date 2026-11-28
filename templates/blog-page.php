<?php
/**
 * Any page using one of the "Blog – …" templates: the page content as an
 * intro, followed by the post listing in the chosen layout.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

get_header();
nexcode_layout_open();

while ( have_posts() ) {
	the_post();
	if ( '' !== trim( get_the_content() ) ) {
		echo '<div class="entry-content v-blogpage__intro">';
		the_content();
		echo '</div>';
	}
}

$nexcode_query = new WP_Query(
	apply_filters(
		'nexcode_blog_page_query',
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => (int) get_option( 'posts_per_page' ),
			'paged'          => max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) ),
		)
	)
);
nexcode_render_loop( $nexcode_query, array( 'pagination' => nexcode_opt( 'blog_pagination' ) ) );

nexcode_layout_close();
get_footer();
