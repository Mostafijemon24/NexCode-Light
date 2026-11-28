<?php
/**
 * Document head and site header.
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
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="v-site">
<?php
do_action( 'nexcode_before_header' );
do_action( 'nexcode_header' );
do_action( 'nexcode_after_header' );
