<?php
/**
 * Comments list and form.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="v-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="v-comments__title">
			<?php
			$nexcode_count = (int) get_comments_number();
			/* translators: %s: number of comments */
			echo esc_html( sprintf( _n( '%s comment', '%s comments', $nexcode_count, 'nexcode-light' ), number_format_i18n( $nexcode_count ) ) );
			?>
		</h2>
		<ol class="v-comments__list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => (int) nexcode_opt( 'comments_avatar' ),
				)
			);
			?>
		</ol>
		<?php
		the_comments_pagination(
			array(
				'prev_text' => nexcode_icon( 'chevron-left', 16 ) . '<span class="screen-reader-text">' . __( 'Previous', 'nexcode-light' ) . '</span>',
				'next_text' => '<span class="screen-reader-text">' . __( 'Next', 'nexcode-light' ) . '</span>' . nexcode_icon( 'chevron-right', 16 ),
			)
		);
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="v-comments__closed"><?php esc_html_e( 'Comments are closed.', 'nexcode-light' ); ?></p>
	<?php endif; ?>

	<?php comment_form( nexcode_comment_form_args() ); ?>
</section>
