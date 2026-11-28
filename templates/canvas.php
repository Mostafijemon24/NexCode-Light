<?php
/**
 * Blank canvas: the page content only, without the site header and footer.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'v-canvas' ); ?>>
<?php wp_body_open(); ?>
<main id="main" class="v-main v-main--bleed v-main--flush">
<?php
while ( have_posts() ) {
	the_post();
	the_content();
}
?>
</main>
<?php wp_footer(); ?>
</body>
</html>
