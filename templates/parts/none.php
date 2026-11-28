<?php
/**
 * Nothing found.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="v-none">
	<h2 class="v-none__title"><?php esc_html_e( 'Nothing found', 'nexcode-light' ); ?></h2>
	<?php if ( is_search() ) : ?>
		<p><?php esc_html_e( 'No results matched your search. Try different keywords.', 'nexcode-light' ); ?></p>
		<?php get_search_form(); ?>
	<?php elseif ( is_home() && current_user_can( 'publish_posts' ) ) : ?>
		<p><a class="v-btn" href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>"><?php esc_html_e( 'Write your first post', 'nexcode-light' ); ?></a></p>
	<?php else : ?>
		<p><?php esc_html_e( 'There is nothing to show here yet.', 'nexcode-light' ); ?></p>
	<?php endif; ?>
</section>
