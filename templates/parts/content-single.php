<?php
/**
 * Single post content.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

// Posts designed entirely in Elementor get no theme chrome around them.
if ( nexcode_is_full_bleed() ) {
	the_content();
	return;
}

if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}

$nexcode_is_post    = ( 'post' === get_post_type() );
$nexcode_show_title = ! ( nexcode_titlebar_shows_title() && 'titlebar' === nexcode_opt( 'post_title_position' ) );
$nexcode_media_pos  = nexcode_opt( 'post_media_position' );
$nexcode_classes    = array( 'v-single', 'v-single--' . nexcode_opt( 'post_content_style' ) );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( $nexcode_classes ); ?>>
	<?php
	if ( 'above' === $nexcode_media_pos ) {
		nexcode_single_media();
	}
	?>

	<header class="v-single__header v-single__header--<?php echo esc_attr( nexcode_opt( 'post_title_align' ) ); ?>">
		<?php
		if ( $nexcode_show_title ) {
			the_title( '<h1 class="v-single__title entry-title">', '</h1>' );
		}
		if ( $nexcode_is_post && nexcode_on( 'post_meta' ) ) {
			nexcode_post_meta(
				array(
					'date'         => nexcode_on( 'post_meta_date' ),
					'author'       => nexcode_on( 'post_meta_author' ),
					'categories'   => nexcode_on( 'post_meta_categories' ),
					'comments'     => nexcode_on( 'post_meta_comments' ),
					'reading_time' => nexcode_on( 'post_meta_reading_time' ),
				)
			);
		}
		?>
	</header>

	<?php
	if ( 'below' === $nexcode_media_pos ) {
		nexcode_single_media();
	}
	?>

	<div class="entry-content">
		<?php
		the_content();
		wp_link_pages(
			array(
				'before' => '<nav class="v-pagination v-pagination--pages" aria-label="' . esc_attr__( 'Page', 'nexcode-light' ) . '">',
				'after'  => '</nav>',
			)
		);
		?>
	</div>

	<?php
	$nexcode_tags  = ( $nexcode_is_post && nexcode_on( 'post_tags' ) ) ? get_the_tag_list( '<div class="v-tags">' . nexcode_icon( 'tag', 15 ), '', '</div>' ) : '';
	$nexcode_share = nexcode_on( 'post_share' ) ? nexcode_share_links() : '';
	if ( $nexcode_tags || $nexcode_share ) {
		echo '<footer class="v-single__footer">' . $nexcode_tags . $nexcode_share . '</footer>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	?>
</article>
<?php
if ( $nexcode_is_post ) {
	if ( nexcode_on( 'post_author_box' ) ) {
		nexcode_author_box();
	}
	if ( nexcode_on( 'post_nav' ) ) {
		nexcode_post_nav();
	}
	if ( nexcode_on( 'post_related' ) ) {
		nexcode_related_posts();
	}
}

if ( comments_open() || get_comments_number() ) {
	comments_template();
}
