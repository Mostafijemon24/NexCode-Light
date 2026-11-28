<?php
/**
 * Core loader: constants and file includes.
 *
 * Layout of the theme:
 *   core/     framework (options engine, customizer, meta box, template tags, integrations)
 *   content/  theme specific data (option definitions)
 *   templates/ template parts
 *   assets/   front end and admin assets
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

final class NexCode {

	const VERSION = '1.0.0';

	/** @var NexCode|null */
	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		define( 'NEXCODE_VERSION', self::VERSION );
		define( 'NEXCODE_DIR', trailingslashit( get_template_directory() ) );
		define( 'NEXCODE_URI', trailingslashit( get_template_directory_uri() ) );

		$this->includes();
	}

	private function includes() {
		$core = NEXCODE_DIR . 'core/';

		require $core . 'helpers.php';
		require $core . 'classes/class-nexcode-options.php';
		require $core . 'classes/class-nexcode-dynamic-css.php';
		require $core . 'classes/class-nexcode-nav-walker.php';
		require $core . 'classes/class-nexcode-breadcrumb.php';
		require $core . 'setup.php';
		require $core . 'assets.php';
		require $core . 'template-tags.php';
		require $core . 'template-header.php';
		require $core . 'template-footer.php';
		require $core . 'template-post.php';
		require $core . 'hooks.php';

		require $core . 'classes/class-nexcode-customizer.php';
		require $core . 'classes/class-nexcode-metabox.php';

		// Integrations load themselves only when their plugin is present.
		require $core . 'compat/elementor.php';
		require $core . 'compat/woocommerce.php';
		require $core . 'compat/misc.php';

		if ( is_admin() ) {
			require $core . 'admin/class-nexcode-admin.php';
			require $core . 'starter/class-nexcode-starter.php';
		}
	}
}

NexCode::instance();
