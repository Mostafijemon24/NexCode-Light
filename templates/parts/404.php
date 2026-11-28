<?php
/**
 * 404 content: a page chosen in the customizer, or the default message.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

$nexcode_page_id = (int) nexcode_opt( 'error_page' );
if ( $nexcode_page_id && 'publish' === get_post_status( $nexcode_page_id ) ) {
	$nexcode_html = nexcode_render_elementor_template( $nexcode_page_id );
	if ( ! $nexcode_html ) {
		$nexcode_html = apply_filters( 'the_content', get_post_field( 'post_content', $nexcode_page_id ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
	}
	echo $nexcode_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}
?>
<section class="v-404">
	<p class="v-404__code" aria-hidden="true">404</p>
	<h1 class="v-404__title"><?php echo esc_html( nexcode_opt( 'error_title' ) ); ?></h1>
	<p class="v-404__text"><?php echo wp_kses_post( nexcode_opt( 'error_text' ) ); ?></p>
	<?php
	if ( nexcode_on( 'error_search' ) ) {
		get_search_form();
	}
	?>
	<p><a class="v-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'nexcode-light' ); ?></a></p>
</section>
