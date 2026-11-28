<?php
/**
 * Search form.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

$nexcode_uid = wp_unique_id( 'v-s-' );
?>
<form role="search" method="get" class="v-searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $nexcode_uid ); ?>"><?php esc_html_e( 'Search for:', 'nexcode-light' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $nexcode_uid ); ?>" class="v-searchform__field" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search…', 'nexcode-light' ); ?>">
	<button type="submit" class="v-searchform__btn" aria-label="<?php esc_attr_e( 'Search', 'nexcode-light' ); ?>"><?php echo nexcode_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
</form>
