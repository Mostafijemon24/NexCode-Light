<?php
/**
 * Front end view of a NexCode Light header/footer template. This is what loads inside
 * the Elementor editor while designing one.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

$nexcode_type = nexcode_template_type( get_the_ID() );
$nexcode_tag  = ( 'footer' === $nexcode_type ) ? 'footer' : ( 'header' === $nexcode_type ? 'header' : 'div' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'v-template-preview v-template-preview--' . $nexcode_type ); ?>>
<?php wp_body_open(); ?>
<div id="page" class="v-site">
	<?php if ( 'footer' === $nexcode_type ) : ?>
		<div class="v-template-preview__filler"><?php esc_html_e( 'Page content', 'nexcode-light' ); ?></div>
	<?php endif; ?>

	<<?php echo $nexcode_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="v-<?php echo esc_attr( $nexcode_type ); ?> v-<?php echo esc_attr( $nexcode_type ); ?>--elementor">
		<?php
		while ( have_posts() ) {
			the_post();
			the_content();
		}
		?>
	</<?php echo $nexcode_tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

	<?php if ( 'header' === $nexcode_type ) : ?>
		<div class="v-template-preview__filler"><?php esc_html_e( 'Page content', 'nexcode-light' ); ?></div>
	<?php endif; ?>
</div>
<?php wp_footer(); ?>
</body>
</html>
