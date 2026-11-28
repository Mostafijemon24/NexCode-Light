<?php
/**
 * Page content.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

$nexcode_bleed = nexcode_is_full_bleed();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'v-page' ); ?>>
	<?php if ( ! $nexcode_bleed && ! nexcode_titlebar_shows_title() && ! nexcode_truthy( nexcode_meta( 'hide_title' ) ) ) : ?>
		<header class="v-page__header">
			<?php the_title( '<h1 class="v-page__title entry-title">', '</h1>' ); ?>
		</header>
	<?php endif; ?>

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
</article>
<?php
if ( ! $nexcode_bleed && ( comments_open() || get_comments_number() ) ) {
	comments_template();
}
