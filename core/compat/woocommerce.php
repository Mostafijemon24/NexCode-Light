<?php
/**
 * WooCommerce integration: wrappers, sidebar, columns, header cart.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

function nexcode_woocommerce_setup() {
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'nexcode_woocommerce_setup' );

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

// Use the theme layout instead of WooCommerce's default wrappers and sidebar.
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
add_action( 'woocommerce_before_main_content', 'nexcode_layout_open', 10, 0 );
add_action( 'woocommerce_after_main_content', 'nexcode_layout_close', 10, 0 );

function nexcode_woocommerce_hide_title( $show ) {
	return nexcode_titlebar_shows_title() ? false : $show;
}
add_filter( 'woocommerce_show_page_title', 'nexcode_woocommerce_hide_title' );

function nexcode_woocommerce_columns() {
	return max( 2, (int) nexcode_opt( 'shop_columns', 3 ) );
}
add_filter( 'loop_shop_columns', 'nexcode_woocommerce_columns' );

function nexcode_woocommerce_per_page( $count ) {
	$custom = (int) nexcode_opt( 'shop_per_page', 12 );
	return $custom > 0 ? $custom : $count;
}
add_filter( 'loop_shop_per_page', 'nexcode_woocommerce_per_page', 20 );

function nexcode_woocommerce_related_args( $args ) {
	$args['posts_per_page'] = nexcode_woocommerce_columns();
	$args['columns']        = nexcode_woocommerce_columns();
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'nexcode_woocommerce_related_args' );

function nexcode_woocommerce_assets() {
	if ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) {
		wp_enqueue_style( 'nexcode-woocommerce', nexcode_asset( 'assets/css/woocommerce.css' ), array( 'nexcode' ), NEXCODE_VERSION );
	}
}
add_action( 'wp_enqueue_scripts', 'nexcode_woocommerce_assets', 15 );

/** Cart icon with a live item count. */
function nexcode_cart_link() {
	$count = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
	return sprintf(
		'<a class="v-icon-btn v-cart" href="%1$s" aria-label="%2$s">%3$s<span class="v-cart__count"%5$s>%4$d</span></a>',
		esc_url( wc_get_cart_url() ),
		esc_attr__( 'Cart', 'nexcode-light' ),
		nexcode_icon( 'cart' ),
		$count,
		$count ? '' : ' hidden'
	);
}

function nexcode_cart_fragment( $fragments ) {
	$fragments['a.v-cart'] = nexcode_cart_link();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'nexcode_cart_fragment' );

function nexcode_header_shop_tools() {
	if ( nexcode_on( 'header_account' ) ) {
		printf( '<a class="v-icon-btn v-account" href="%s" aria-label="%s">%s</a>', esc_url( wc_get_page_permalink( 'myaccount' ) ), esc_attr__( 'My account', 'nexcode-light' ), nexcode_icon( 'user' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	if ( nexcode_on( 'header_cart' ) ) {
		echo nexcode_cart_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action( 'nexcode_header_tools', 'nexcode_header_shop_tools' );
