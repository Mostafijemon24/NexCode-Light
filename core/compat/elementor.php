<?php
/**
 * Elementor integration.
 *
 *  - Header & Footer builder: a "NexCode Light Template" post type edited with
 *    Elementor (works with the free plugin).
 *  - Elementor Pro Theme Builder locations.
 *  - A small set of site widgets for building headers and footers.
 *  - Keeps Elementor's container width and global colors in step with the theme.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------------------
 * Template post type
 * ------------------------------------------------------------------------ */

function nexcode_register_template_cpt() {
	register_post_type(
		'nexcode_template',
		array(
			'labels'              => array(
				'name'          => __( 'Header & Footer Builder', 'nexcode-light' ),
				'singular_name' => __( 'NexCode Light Template', 'nexcode-light' ),
				'add_new'       => __( 'Add New', 'nexcode-light' ),
				'add_new_item'  => __( 'Add New Template', 'nexcode-light' ),
				'edit_item'     => __( 'Edit Template', 'nexcode-light' ),
				'menu_name'     => __( 'Header & Footer Builder', 'nexcode-light' ),
				'all_items'     => __( 'Header & Footer Builder', 'nexcode-light' ),
				'not_found'     => __( 'No templates yet. Add a header or a footer and design it with Elementor.', 'nexcode-light' ),
			),
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => 'themes.php',
			'show_in_nav_menus'   => false,
			'show_in_rest'        => true,
			'exclude_from_search' => true,
			'has_archive'         => false,
			'rewrite'             => false,
			'query_var'           => true,
			'capability_type'     => 'page',
			'supports'            => array( 'title', 'editor', 'elementor', 'revisions' ),
		)
	);
}
add_action( 'init', 'nexcode_register_template_cpt' );

/** Templates are building blocks, not pages: keep visitors and crawlers out. */
function nexcode_template_guard() {
	if ( ! is_singular( 'nexcode_template' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_safe_redirect( home_url( '/' ), 302 );
		exit;
	}
	add_filter( 'wp_robots', 'wp_robots_no_robots' );
}
add_action( 'template_redirect', 'nexcode_template_guard' );

function nexcode_template_single( $template ) {
	return is_singular( 'nexcode_template' ) ? NEXCODE_DIR . 'templates/template-preview.php' : $template;
}
add_filter( 'template_include', 'nexcode_template_single', 99 );

function nexcode_template_type( $post_id ) {
	$type = get_post_meta( $post_id, '_nexcode_template_type', true );
	return in_array( $type, array( 'header', 'footer', 'block' ), true ) ? $type : 'header';
}

/* Admin: type meta box, list column and "use as" row action. */

function nexcode_template_metabox() {
	add_meta_box( 'nexcode-template-type', __( 'Template type', 'nexcode-light' ), 'nexcode_template_metabox_render', 'nexcode_template', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'nexcode_template_metabox' );

function nexcode_template_metabox_render( $post ) {
	wp_nonce_field( 'nexcode_template_type', 'nexcode_template_type_nonce' );
	$current = get_post_meta( $post->ID, '_nexcode_template_type', true );
	if ( ! $current && isset( $_GET['nexcode_type'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$current = sanitize_key( wp_unslash( $_GET['nexcode_type'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	}
	$types = array(
		'header' => __( 'Header', 'nexcode-light' ),
		'footer' => __( 'Footer', 'nexcode-light' ),
		'block'  => __( 'Reusable block', 'nexcode-light' ),
	);
	echo '<select name="nexcode_template_type" style="width:100%">';
	foreach ( $types as $key => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $key ), selected( $current, $key, false ), esc_html( $label ) );
	}
	echo '</select>';
	echo '<p class="description">' . esc_html__( 'Save, then click "Edit with Elementor". Activate the template in Customize → Header / Footer, or with the "Use as site header" link in the list.', 'nexcode-light' ) . '</p>';
}

function nexcode_template_save( $post_id ) {
	if ( ! isset( $_POST['nexcode_template_type_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['nexcode_template_type_nonce'] ) ), 'nexcode_template_type' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) || ! isset( $_POST['nexcode_template_type'] ) ) {
		return;
	}
	$type = sanitize_key( wp_unslash( $_POST['nexcode_template_type'] ) );
	if ( in_array( $type, array( 'header', 'footer', 'block' ), true ) ) {
		update_post_meta( $post_id, '_nexcode_template_type', $type );
	}
}
add_action( 'save_post_nexcode_template', 'nexcode_template_save' );

function nexcode_template_columns( $columns ) {
	$date = isset( $columns['date'] ) ? $columns['date'] : null;
	unset( $columns['date'] );
	$columns['nexcode_type'] = __( 'Type', 'nexcode-light' );
	if ( $date ) {
		$columns['date'] = $date;
	}
	return $columns;
}
add_filter( 'manage_nexcode_template_posts_columns', 'nexcode_template_columns' );

function nexcode_template_column( $column, $post_id ) {
	if ( 'nexcode_type' !== $column ) {
		return;
	}
	$type = nexcode_template_type( $post_id );
	echo esc_html( ucfirst( $type ) );
	if ( 'block' !== $type && (int) get_theme_mod( $type . '_source' ) === (int) $post_id ) {
		echo ' <span style="color:#00a32a;font-weight:600">● ' . esc_html__( 'Active', 'nexcode-light' ) . '</span>';
	}
}
add_action( 'manage_nexcode_template_posts_custom_column', 'nexcode_template_column', 10, 2 );

function nexcode_template_row_actions( $actions, $post ) {
	if ( 'nexcode_template' !== $post->post_type || 'publish' !== $post->post_status || ! current_user_can( 'edit_theme_options' ) ) {
		return $actions;
	}
	$type = nexcode_template_type( $post->ID );
	if ( 'block' === $type ) {
		$actions['nexcode_shortcode'] = '<code>[nexcode_template id="' . (int) $post->ID . '"]</code>';
		return $actions;
	}

	$active = (int) get_theme_mod( $type . '_source' ) === (int) $post->ID;
	$url    = wp_nonce_url( admin_url( 'admin-post.php?action=nexcode_use_template&id=' . $post->ID . ( $active ? '&off=1' : '' ) ), 'nexcode_use_template_' . $post->ID );
	if ( $active ) {
		$label = __( 'Stop using', 'nexcode-light' );
	} else {
		$label = ( 'header' === $type ) ? __( 'Use as site header', 'nexcode-light' ) : __( 'Use as site footer', 'nexcode-light' );
	}
	$actions['nexcode_use'] = '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';

	return $actions;
}
add_filter( 'post_row_actions', 'nexcode_template_row_actions', 10, 2 );
add_filter( 'page_row_actions', 'nexcode_template_row_actions', 10, 2 );

function nexcode_use_template() {
	$id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
	check_admin_referer( 'nexcode_use_template_' . $id );
	if ( ! current_user_can( 'edit_theme_options' ) || 'nexcode_template' !== get_post_type( $id ) ) {
		wp_die( esc_html__( 'You are not allowed to do that.', 'nexcode-light' ) );
	}
	$type = nexcode_template_type( $id );
	if ( 'block' !== $type ) {
		set_theme_mod( $type . '_source', empty( $_GET['off'] ) ? $id : 'theme' );
		NexCode_Dynamic_CSS::flush();
	}
	wp_safe_redirect( admin_url( 'edit.php?post_type=nexcode_template' ) );
	exit;
}
add_action( 'admin_post_nexcode_use_template', 'nexcode_use_template' );

/* ---------------------------------------------------------------------------
 * Rendering
 * ------------------------------------------------------------------------ */

/** HTML of an Elementor document, or '' when Elementor is missing. */
function nexcode_render_elementor_template( $id ) {
	static $stack = array();

	$id = (int) $id;
	if ( ! $id || ! did_action( 'elementor/loaded' ) || isset( $stack[ $id ] ) ) {
		return '';
	}
	// While a template is open in the editor, Elementor itself renders it.
	if ( is_singular( 'nexcode_template' ) && get_queried_object_id() === $id ) {
		return '';
	}

	$stack[ $id ] = true;
	try {
		$document = \Elementor\Plugin::$instance->documents->get( $id );
		$html     = ( $document && $document->is_built_with_elementor() ) ? \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $id ) : '';
	} catch ( \Throwable $e ) {
		$html = '';
	}
	unset( $stack[ $id ] );

	return $html;
}

function nexcode_template_shortcode( $atts ) {
	$atts = shortcode_atts( array( 'id' => 0 ), $atts, 'nexcode_template' );
	$id   = absint( $atts['id'] );
	if ( 'nexcode_template' !== get_post_type( $id ) || 'publish' !== get_post_status( $id ) ) {
		return '';
	}
	return nexcode_render_elementor_template( $id );
}
add_shortcode( 'nexcode_template', 'nexcode_template_shortcode' );

/** Put the CSS of the active header/footer templates in the head. */
function nexcode_enqueue_template_css() {
	if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Core\Files\CSS\Post' ) ) {
		return;
	}

	$ids = array();
	foreach ( array( 'header', 'footer' ) as $type ) {
		$active = nexcode_active_template( $type );
		if ( is_int( $active ) ) {
			$ids[] = $active;
		}
	}
	if ( is_404() && nexcode_opt( 'error_page' ) ) {
		$ids[] = (int) nexcode_opt( 'error_page' );
	}
	if ( ! $ids ) {
		return;
	}

	try {
		\Elementor\Plugin::$instance->frontend->enqueue_styles();
		foreach ( $ids as $id ) {
			\Elementor\Core\Files\CSS\Post::create( $id )->enqueue();
		}
	} catch ( \Throwable $e ) {
		return;
	}
}
add_action( 'wp_enqueue_scripts', 'nexcode_enqueue_template_css', 20 );

/* ---------------------------------------------------------------------------
 * Elementor hooks
 * ------------------------------------------------------------------------ */

/** Elementor Pro Theme Builder: header, footer, single and archive locations. */
function nexcode_register_elementor_locations( $manager ) {
	$manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'nexcode_register_elementor_locations' );

function nexcode_elementor_category( $manager ) {
	$manager->add_category( 'nexcode', array( 'title' => __( 'NexCode Light', 'nexcode-light' ), 'icon' => 'eicon-site-identity' ) );
}
add_action( 'elementor/elements/categories_registered', 'nexcode_elementor_category' );

function nexcode_register_elementor_widgets( $manager ) {
	require_once NEXCODE_DIR . 'core/elementor/widgets.php';

	$widgets = array( 'NexCode_Widget_Logo', 'NexCode_Widget_Menu', 'NexCode_Widget_Search', 'NexCode_Widget_Copyright', 'NexCode_Widget_Page_Title', 'NexCode_Widget_Breadcrumb', 'NexCode_Widget_Posts' );
	if ( class_exists( 'WooCommerce' ) ) {
		$widgets[] = 'NexCode_Widget_Cart';
	}
	foreach ( apply_filters( 'nexcode_elementor_widgets', $widgets ) as $class ) {
		if ( class_exists( $class ) ) {
			$manager->register( new $class() );
		}
	}
}
add_action( 'elementor/widgets/register', 'nexcode_register_elementor_widgets' );

/** Styles some widgets depend on; registered so Elementor can load them on demand. */
function nexcode_register_widget_styles() {
	wp_register_style( 'nexcode-blog', nexcode_asset( 'assets/css/blog.css' ), array( 'nexcode' ), NEXCODE_VERSION );
}
add_action( 'wp_enqueue_scripts', 'nexcode_register_widget_styles', 5 );
add_action( 'elementor/editor/after_enqueue_styles', 'nexcode_register_widget_styles' );

/** Align Elementor boxed containers with the theme container. */
function nexcode_elementor_width_css( $css ) {
	if ( did_action( 'elementor/loaded' ) && nexcode_on( 'elementor_width_sync' ) ) {
		$css .= 'body .e-con{--container-max-width:var(--v-container)}'
			. '.elementor-section.elementor-section-boxed>.elementor-container{max-width:var(--v-container)}';
	}
	return $css;
}
add_filter( 'nexcode_dynamic_css', 'nexcode_elementor_width_css' );

/** Copy the theme colors to Elementor's global colors when asked to. */
function nexcode_sync_elementor_colors() {
	if ( ! did_action( 'elementor/loaded' ) || ! nexcode_on( 'elementor_color_sync' ) ) {
		return;
	}

	$map = array(
		'primary'   => nexcode_opt( 'color_primary' ),
		'secondary' => nexcode_opt( 'color_secondary' ),
		'text'      => nexcode_opt( 'color_text' ),
		'accent'    => nexcode_opt( 'color_link' ),
	);

	try {
		$kit = \Elementor\Plugin::$instance->kits_manager->get_active_kit();
		if ( ! $kit || ! $kit->get_id() ) {
			return;
		}
		$colors = $kit->get_settings( 'system_colors' );
		if ( ! is_array( $colors ) ) {
			return;
		}
		foreach ( $colors as &$color ) {
			if ( isset( $color['_id'], $map[ $color['_id'] ] ) && $map[ $color['_id'] ] ) {
				$color['color'] = $map[ $color['_id'] ];
			}
		}
		unset( $color );
		$kit->update_settings( array( 'system_colors' => $colors ) );
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	} catch ( \Throwable $e ) {
		return;
	}
}
add_action( 'customize_save_after', 'nexcode_sync_elementor_colors', 20 );

/** Friendlier first run: Elementor should not redirect to its own wizard. */
function nexcode_elementor_no_redirect() {
	if ( get_transient( 'elementor_activation_redirect' ) && get_transient( 'nexcode_importing' ) ) {
		delete_transient( 'elementor_activation_redirect' );
	}
}
add_action( 'admin_init', 'nexcode_elementor_no_redirect', 1 );
