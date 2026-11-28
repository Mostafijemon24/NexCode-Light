<?php
/**
 * Appearance → NexCode Light: dashboard, starter sites and recommended plugins.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

class NexCode_Admin {

	const SLUG = 'nexcode';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'admin_post_nexcode_import', array( __CLASS__, 'handle_import' ) );
		add_action( 'after_switch_theme', array( __CLASS__, 'activated' ) );
		add_action( 'admin_init', array( __CLASS__, 'maybe_redirect' ) );
		add_action( 'admin_notices', array( __CLASS__, 'elementor_notice' ) );
	}

	public static function menu() {
		add_theme_page( __( 'NexCode Light', 'nexcode-light' ), __( 'NexCode Light', 'nexcode-light' ), 'edit_theme_options', self::SLUG, array( __CLASS__, 'render' ), 1 );
	}

	public static function assets( $hook ) {
		if ( 'appearance_page_' . self::SLUG === $hook ) {
			wp_enqueue_style( 'nexcode-admin', NEXCODE_URI . 'assets/css/admin.css', array(), NEXCODE_VERSION );
		}
	}

	public static function activated() {
		set_transient( 'nexcode_welcome', 1, 60 );
	}

	public static function maybe_redirect() {
		if ( ! get_transient( 'nexcode_welcome' ) ) {
			return;
		}
		delete_transient( 'nexcode_welcome' );
		if ( wp_doing_ajax() || is_network_admin() || isset( $_GET['activate-multi'] ) || ! current_user_can( 'edit_theme_options' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		wp_safe_redirect( self::url() );
		exit;
	}

	public static function url( $tab = '', $args = array() ) {
		$args = array_merge( array( 'page' => self::SLUG ), $tab ? array( 'tab' => $tab ) : array(), $args );
		return add_query_arg( $args, admin_url( 'themes.php' ) );
	}

	/** Plugins the theme works with. Only Elementor is needed for the builder features. */
	public static function plugins() {
		return array(
			'elementor'      => array( 'Elementor', 'elementor/elementor.php', __( 'Required for the header & footer builder and the starter sites.', 'nexcode-light' ), true ),
			'woocommerce'    => array( 'WooCommerce', 'woocommerce/woocommerce.php', __( 'Sell products. NexCode Light styles the shop, cart and checkout.', 'nexcode-light' ), false ),
			'contact-form-7' => array( 'Contact Form 7', 'contact-form-7/wp-contact-form-7.php', __( 'Simple contact forms for the starter site contact pages.', 'nexcode-light' ), false ),
		);
	}

	/** @return array( status, action url, action label ) */
	private static function plugin_state( $slug, $file ) {
		if ( ! function_exists( 'is_plugin_active' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}
		if ( is_plugin_active( $file ) ) {
			return array( 'active', '', '' );
		}
		if ( file_exists( WP_PLUGIN_DIR . '/' . $file ) ) {
			return array( 'installed', wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $file ) ), 'activate-plugin_' . $file ), __( 'Activate', 'nexcode-light' ) );
		}
		return array( 'missing', wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=' . $slug ), 'install-plugin_' . $slug ), __( 'Install', 'nexcode-light' ) );
	}

	public static function elementor_notice() {
		$screen = get_current_screen();
		if ( ! $screen || 'themes' !== $screen->id || did_action( 'elementor/loaded' ) || ! current_user_can( 'install_plugins' ) ) {
			return;
		}
		$plugins = self::plugins();
		$state   = self::plugin_state( 'elementor', $plugins['elementor'][1] );
		printf(
			'<div class="notice notice-info"><p>%s <a href="%s"><strong>%s</strong></a></p></div>',
			esc_html__( 'NexCode Light is built around Elementor. Install it to unlock the header & footer builder and the starter sites.', 'nexcode-light' ),
			esc_url( $state[1] ),
			esc_html( $state[2] . ' Elementor' )
		);
	}

	public static function render() {
		$tab  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'dashboard'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$tabs = array(
			'dashboard' => __( 'Dashboard', 'nexcode-light' ),
			'starter'   => __( 'Starter Sites', 'nexcode-light' ),
			'plugins'   => __( 'Plugins', 'nexcode-light' ),
		);
		if ( ! isset( $tabs[ $tab ] ) ) {
			$tab = 'dashboard';
		}

		echo '<div class="wrap nexcode-admin">';
		echo '<hr class="wp-header-end">'; // Admin notices from other plugins land here, above the page.
		echo '<div class="nexcode-admin__hero"><div><h1>' . esc_html__( 'NexCode Light', 'nexcode-light' ) . ' <small style="font-size:13px;font-weight:400;opacity:.7">' . esc_html( NEXCODE_VERSION ) . '</small></h1>';
		echo '<p>' . esc_html__( 'A featherweight, Elementor-first theme. Everything below is optional: the theme is fast out of the box.', 'nexcode-light' ) . '</p></div>';
		echo '<a class="button button-primary button-hero" href="' . esc_url( admin_url( 'customize.php' ) ) . '">' . esc_html__( 'Open the Customizer', 'nexcode-light' ) . '</a></div>';

		echo '<nav class="nexcode-admin__tabs">';
		foreach ( $tabs as $key => $label ) {
			printf( '<a href="%s" class="%s">%s</a>', esc_url( self::url( 'dashboard' === $key ? '' : $key ) ), $tab === $key ? 'is-active' : '', esc_html( $label ) );
		}
		echo '</nav>';

		if ( isset( $_GET['nexcode_done'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			echo '<div class="nexcode-notice">' . esc_html__( 'Starter site imported. Your pages, header, footer and colors are ready.', 'nexcode-light' ) . ' <a href="' . esc_url( home_url( '/' ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'View site', 'nexcode-light' ) . '</a></div>';
		} elseif ( isset( $_GET['nexcode_error'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			echo '<div class="nexcode-notice">' . esc_html( sanitize_text_field( wp_unslash( $_GET['nexcode_error'] ) ) ) . '</div>'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}

		call_user_func( array( __CLASS__, 'tab_' . $tab ) );
		echo '</div>';
	}

	private static function card( $title, $text, $url, $label ) {
		printf(
			'<div class="nexcode-card"><div class="nexcode-card__body"><h3>%s</h3><p>%s</p></div><div class="nexcode-card__foot"><a class="button" href="%s">%s</a></div></div>',
			esc_html( $title ),
			esc_html( $text ),
			esc_url( $url ),
			esc_html( $label )
		);
	}

	private static function customizer_url( $panel ) {
		return admin_url( 'customize.php?autofocus[panel]=' . $panel );
	}

	public static function tab_dashboard() {
		echo '<div class="nexcode-admin__grid">';
		self::card( __( 'Header & Footer Builder', 'nexcode-light' ), __( 'Design your header and footer with Elementor, then activate them with one click.', 'nexcode-light' ), admin_url( 'edit.php?post_type=nexcode_template' ), __( 'Open the builder', 'nexcode-light' ) );
		self::card( __( 'Starter Sites', 'nexcode-light' ), __( 'Import a complete site: pages, header, footer, colors and menu.', 'nexcode-light' ), self::url( 'starter' ), __( 'Browse starter sites', 'nexcode-light' ) );
		self::card( __( 'Colors & Typography', 'nexcode-light' ), __( 'Global colors, fonts and the site layout.', 'nexcode-light' ), self::customizer_url( 'nexcode_appearance' ), __( 'Customize', 'nexcode-light' ) );
		self::card( __( 'Header', 'nexcode-light' ), __( 'Nine header layouts, sticky and overlay modes, top bar and mobile menu.', 'nexcode-light' ), self::customizer_url( 'nexcode_header' ), __( 'Customize', 'nexcode-light' ) );
		self::card( __( 'Blog', 'nexcode-light' ), __( 'Ten listing layouts, single post options and comments.', 'nexcode-light' ), self::customizer_url( 'nexcode_blog' ), __( 'Customize', 'nexcode-light' ) );
		self::card( __( 'Pages & Title Bar', 'nexcode-light' ), __( 'Sidebars, content width and six title bar presets.', 'nexcode-light' ), self::customizer_url( 'nexcode_page' ), __( 'Customize', 'nexcode-light' ) );
		self::card( __( 'Footer', 'nexcode-light' ), __( 'Widget columns, bottom bar and reveal effect.', 'nexcode-light' ), self::customizer_url( 'nexcode_footer' ), __( 'Customize', 'nexcode-light' ) );
		self::card( __( 'Performance', 'nexcode-light' ), __( 'Fine tune what WordPress loads on each page.', 'nexcode-light' ), admin_url( 'customize.php?autofocus[section]=nexcode_performance' ), __( 'Customize', 'nexcode-light' ) );
		echo '</div>';
	}

	public static function tab_starter() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			echo '<div class="nexcode-notice">' . esc_html__( 'Starter sites are built with Elementor. Install and activate it first.', 'nexcode-light' ) . ' <a href="' . esc_url( self::url( 'plugins' ) ) . '">' . esc_html__( 'Go to plugins', 'nexcode-light' ) . '</a></div>';
		}

		echo '<p style="margin:22px 0 0;max-width:760px">' . esc_html__( 'Each starter site creates a Home, About, Services, Contact and Blog page, a header and a footer built with Elementor, a menu and a matching color palette. Images are neutral placeholders: replace them with your own. Importing never deletes your existing content.', 'nexcode-light' ) . '</p>';

		echo '<div class="nexcode-admin__grid">';
		foreach ( NexCode_Starter::sites() as $key => $site ) {
			$p = $site['palette'];
			echo '<form class="nexcode-card" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
			wp_nonce_field( 'nexcode_import' );
			echo '<input type="hidden" name="action" value="nexcode_import"><input type="hidden" name="site" value="' . esc_attr( $key ) . '">';
			echo '<div class="nexcode-card__thumb" style="background:' . esc_attr( $p['alt'] ) . ';color:' . esc_attr( $p['secondary'] ) . '"><i></i><i></i><i style="background:' . esc_attr( $p['primary'] ) . '"></i></div>';
			echo '<div class="nexcode-card__body"><h3>' . esc_html( $site['name'] ) . ' <span class="nexcode-badge">' . esc_html( $site['category'] ) . '</span></h3><p>' . esc_html( $site['tagline'] ) . '</p>';
			echo '<div class="nexcode-import-options">';
			$options = array(
				'pages'     => __( 'Pages', 'nexcode-light' ),
				'templates' => __( 'Header & footer', 'nexcode-light' ),
				'style'     => __( 'Colors & fonts', 'nexcode-light' ),
				'menu'      => __( 'Menu', 'nexcode-light' ),
				'home'      => __( 'Set as home page', 'nexcode-light' ),
			);
			foreach ( $options as $name => $label ) {
				echo '<label><input type="checkbox" name="opts[' . esc_attr( $name ) . ']" value="1" checked> ' . esc_html( $label ) . '</label>';
			}
			echo '</div></div>';
			echo '<div class="nexcode-card__foot"><div class="nexcode-card__swatches">';
			foreach ( array( 'primary', 'secondary', 'alt' ) as $swatch ) {
				echo '<span style="background:' . esc_attr( $p[ $swatch ] ) . '"></span>';
			}
			echo '</div><button type="submit" class="button button-primary"' . disabled( did_action( 'elementor/loaded' ), 0, false ) . '>' . esc_html__( 'Import', 'nexcode-light' ) . '</button></div>';
			echo '</form>';
		}
		echo '</div>';
	}

	public static function tab_plugins() {
		echo '<div class="nexcode-admin__grid">';
		foreach ( self::plugins() as $slug => $plugin ) {
			$state = self::plugin_state( $slug, $plugin[1] );
			echo '<div class="nexcode-card"><div class="nexcode-card__body"><h3>' . esc_html( $plugin[0] ) . ( $plugin[3] ? ' <span class="nexcode-badge nexcode-badge--off">' . esc_html__( 'Recommended', 'nexcode-light' ) . '</span>' : '' ) . '</h3><p>' . esc_html( $plugin[2] ) . '</p></div><div class="nexcode-card__foot">';
			if ( 'active' === $state[0] ) {
				echo '<span class="nexcode-badge">' . esc_html__( 'Active', 'nexcode-light' ) . '</span>';
			} elseif ( current_user_can( 'install_plugins' ) ) {
				echo '<a class="button button-primary" href="' . esc_url( $state[1] ) . '">' . esc_html( $state[2] ) . '</a>';
			}
			echo '</div></div>';
		}
		echo '</div>';
	}

	public static function handle_import() {
		check_admin_referer( 'nexcode_import' );
		if ( ! current_user_can( 'edit_theme_options' ) || ! current_user_can( 'publish_pages' ) ) {
			wp_die( esc_html__( 'You are not allowed to import starter sites.', 'nexcode-light' ) );
		}

		$site = isset( $_POST['site'] ) ? sanitize_key( wp_unslash( $_POST['site'] ) ) : '';
		$raw  = isset( $_POST['opts'] ) && is_array( $_POST['opts'] ) ? array_map( 'sanitize_key', wp_unslash( $_POST['opts'] ) ) : array();
		$opts = array();
		foreach ( array( 'pages', 'templates', 'style', 'menu', 'home' ) as $name ) {
			$opts[ $name ] = ! empty( $raw[ $name ] );
		}

		$result = NexCode_Starter::import( $site, $opts );

		wp_safe_redirect( is_wp_error( $result ) ? self::url( 'starter', array( 'nexcode_error' => rawurlencode( $result->get_error_message() ) ) ) : self::url( 'starter', array( 'nexcode_done' => 1 ) ) );
		exit;
	}
}

NexCode_Admin::init();
