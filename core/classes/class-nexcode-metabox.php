<?php
/**
 * "NexCode Light Settings" meta box: per page overrides of the theme options.
 *
 * Every field defaults to "Theme default", in which case nothing is stored
 * and the value comes from the customizer.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

class NexCode_Metabox {

	const NONCE = 'nexcode_metabox_nonce';

	public static function init() {
		add_action( 'add_meta_boxes', array( __CLASS__, 'add' ) );
		add_action( 'save_post', array( __CLASS__, 'save' ), 10, 2 );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
	}

	public static function post_types() {
		$types = get_post_types( array( 'public' => true ) );
		unset( $types['attachment'], $types['nexcode_template'], $types['elementor_library'] );
		return apply_filters( 'nexcode_metabox_post_types', array_values( $types ) );
	}

	/** Tabs and fields. `for` limits a field to some post types. */
	public static function fields() {
		$inherit = array( '' => __( 'Theme default', 'nexcode-light' ) );
		$show    = $inherit + array( '1' => __( 'Show', 'nexcode-light' ), '0' => __( 'Hide', 'nexcode-light' ) );
		$on_off  = $inherit + array( '1' => __( 'On', 'nexcode-light' ), '0' => __( 'Off', 'nexcode-light' ) );
		$defs    = NexCode_Options::fields();

		$menus = array();
		foreach ( wp_get_nav_menus() as $menu ) {
			$menus[ $menu->term_id ] = $menu->name;
		}

		$sidebars = array();
		global $wp_registered_sidebars;
		foreach ( (array) $wp_registered_sidebars as $sidebar ) {
			$sidebars[ $sidebar['id'] ] = $sidebar['name'];
		}

		$template_choices = function ( $kind ) use ( $inherit ) {
			return $inherit + array(
				'theme' => __( 'Built in (theme options)', 'nexcode-light' ),
				'none'  => __( 'Hidden on this page', 'nexcode-light' ),
			) + nexcode_get_templates( $kind );
		};

		$tabs = array(
			'layout'   => array(
				'title'  => __( 'Layout', 'nexcode-light' ),
				'fields' => array(
					'sidebar_position' => array( 'select', __( 'Sidebar position', 'nexcode-light' ), $inherit + $defs['page_sidebar_position']['choices'] ),
					'sidebar_style'    => array( 'select', __( 'Sidebar style', 'nexcode-light' ), $inherit + $defs['page_sidebar_style']['choices'] ),
					'sidebar_id'       => array( 'select', __( 'Widget area', 'nexcode-light' ), $inherit + $sidebars ),
					'content_layout'   => array( 'select', __( 'Content layout', 'nexcode-light' ), $inherit + array( 'boxed' => __( 'Boxed', 'nexcode-light' ), 'full' => __( 'Full width', 'nexcode-light' ) ) ),
					'max_width'        => array( 'select', __( 'Max width', 'nexcode-light' ), $inherit + array_diff_key( $defs['page_max_width']['choices'], array( '' => 1 ) ) ),
					'top_margin'       => array( 'select', __( 'Content top margin', 'nexcode-light' ), $on_off ),
					'hide_title'       => array( 'checkbox', __( 'Hide the title in the content', 'nexcode-light' ) ),
					'hide_media'       => array( 'checkbox', __( 'Hide the featured image on the single view', 'nexcode-light' ) ),
				),
			),
			'titlebar' => array(
				'title'  => __( 'Title Bar', 'nexcode-light' ),
				'fields' => array(
					'titlebar'          => array( 'select', __( 'Title bar', 'nexcode-light' ), $show ),
					'titlebar_preset'   => array( 'select', __( 'Layout preset', 'nexcode-light' ), $inherit + $defs['page_titlebar_preset']['choices'] ),
					'title'             => array( 'text', __( 'Custom title', 'nexcode-light' ) ),
					'subtitle'          => array( 'text', __( 'Subtitle', 'nexcode-light' ) ),
					'titlebar_height'   => array( 'select', __( 'Height', 'nexcode-light' ), $inherit + array_diff_key( $defs['page_titlebar_height']['choices'], array( 'auto' => 1 ) ) ),
					'titlebar_align'    => array( 'select', __( 'Text align', 'nexcode-light' ), $inherit + array_diff_key( $defs['page_titlebar_align']['choices'], array( 'auto' => 1 ) ) ),
					'titlebar_scheme'   => array( 'select', __( 'Color mode', 'nexcode-light' ), $inherit + array_diff_key( $defs['page_titlebar_scheme']['choices'], array( 'auto' => 1 ) ) ),
					'titlebar_bg_color' => array( 'color', __( 'Background color', 'nexcode-light' ) ),
					'titlebar_bg_image' => array( 'image', __( 'Background image', 'nexcode-light' ) ),
					'titlebar_overlay'  => array( 'color', __( 'Overlay color', 'nexcode-light' ) ),
				),
			),
			'header'   => array(
				'title'  => __( 'Header & Footer', 'nexcode-light' ),
				'fields' => array(
					'header'         => array( 'select', __( 'Header', 'nexcode-light' ), $template_choices( 'header' ) ),
					'header_overlay' => array( 'select', __( 'Overlay header', 'nexcode-light' ), $on_off ),
					'header_scheme'  => array( 'select', __( 'Overlay header text', 'nexcode-light' ), $inherit + array( 'light' => __( 'Light', 'nexcode-light' ), 'dark' => __( 'Dark', 'nexcode-light' ) ) ),
					'menu'           => array( 'select', __( 'Menu', 'nexcode-light' ), $inherit + $menus ),
					'logo'           => array( 'image_id', __( 'Custom logo', 'nexcode-light' ) ),
					'footer'         => array( 'select', __( 'Footer', 'nexcode-light' ), $template_choices( 'footer' ) ),
				),
			),
			'style'    => array(
				'title'  => __( 'Style', 'nexcode-light' ),
				'fields' => array(
					'accent_color' => array( 'color', __( 'Accent color', 'nexcode-light' ) ),
					'bg_color'     => array( 'color', __( 'Page background color', 'nexcode-light' ) ),
					'bg_image'     => array( 'image', __( 'Content background image', 'nexcode-light' ) ),
				),
			),
		);

		return apply_filters( 'nexcode_metabox_fields', $tabs );
	}

	public static function add() {
		foreach ( self::post_types() as $type ) {
			add_meta_box( 'nexcode-settings', __( 'NexCode Light Settings', 'nexcode-light' ), array( __CLASS__, 'render' ), $type, 'normal', 'default' );
		}
	}

	public static function assets( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->post_type, self::post_types(), true ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'nexcode-admin', NEXCODE_URI . 'assets/css/admin.css', array(), NEXCODE_VERSION );
		wp_enqueue_script( 'nexcode-admin', NEXCODE_URI . 'assets/js/admin.js', array(), NEXCODE_VERSION, true );
	}

	public static function render( $post ) {
		wp_nonce_field( self::NONCE, self::NONCE );

		$tabs  = self::fields();
		$first = true;

		echo '<div class="nexcode-mb"><ul class="nexcode-mb__tabs" role="tablist">';
		foreach ( $tabs as $key => $tab ) {
			printf( '<li><button type="button" role="tab" class="%s" data-tab="%s">%s</button></li>', $first ? 'is-active' : '', esc_attr( $key ), esc_html( $tab['title'] ) );
			$first = false;
		}
		echo '</ul>';

		$first = true;
		foreach ( $tabs as $key => $tab ) {
			printf( '<div class="nexcode-mb__panel%s" data-panel="%s">', $first ? ' is-active' : '', esc_attr( $key ) );
			$first = false;

			foreach ( $tab['fields'] as $id => $field ) {
				$name  = 'nexcode_meta[' . $id . ']';
				$value = get_post_meta( $post->ID, '_nexcode_' . $id, true );
				$dom   = 'nexcode-' . $id;

				echo '<div class="nexcode-mb__row"><label for="' . esc_attr( $dom ) . '">' . esc_html( $field[1] ) . '</label><div class="nexcode-mb__control">';

				switch ( $field[0] ) {
					case 'select':
						echo '<select id="' . esc_attr( $dom ) . '" name="' . esc_attr( $name ) . '">';
						foreach ( $field[2] as $opt => $label ) {
							printf( '<option value="%s"%s>%s</option>', esc_attr( $opt ), selected( (string) $value, (string) $opt, false ), esc_html( $label ) );
						}
						echo '</select>';
						break;

					case 'checkbox':
						printf( '<input type="checkbox" id="%s" name="%s" value="1"%s>', esc_attr( $dom ), esc_attr( $name ), checked( nexcode_truthy( $value ), true, false ) );
						break;

					case 'color':
						printf( '<input type="text" id="%s" name="%s" value="%s" class="nexcode-mb__color" placeholder="#000000 / rgba()">', esc_attr( $dom ), esc_attr( $name ), esc_attr( $value ) );
						break;

					case 'image':
					case 'image_id':
						$preview = ( 'image_id' === $field[0] && $value ) ? wp_get_attachment_image_url( (int) $value, 'medium' ) : $value;
						printf(
							'<div class="nexcode-mb__image" data-return="%1$s"><input type="hidden" id="%2$s" name="%3$s" value="%4$s"><img src="%5$s" alt=""%6$s><button type="button" class="button nexcode-mb__pick">%7$s</button> <button type="button" class="button-link nexcode-mb__clear"%6$s>%8$s</button></div>',
							'image_id' === $field[0] ? 'id' : 'url',
							esc_attr( $dom ),
							esc_attr( $name ),
							esc_attr( $value ),
							esc_url( (string) $preview ),
							$preview ? '' : ' hidden',
							esc_html__( 'Select image', 'nexcode-light' ),
							esc_html__( 'Remove', 'nexcode-light' )
						);
						break;

					default:
						printf( '<input type="text" id="%s" name="%s" value="%s" class="widefat">', esc_attr( $dom ), esc_attr( $name ), esc_attr( $value ) );
				}

				echo '</div></div>';
			}
			echo '</div>';
		}
		echo '</div>';
	}

	public static function save( $post_id, $post ) {
		if ( ! isset( $_POST[ self::NONCE ] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST[ self::NONCE ] ) ), self::NONCE ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		if ( ! in_array( $post->post_type, self::post_types(), true ) ) {
			return;
		}

		$input = isset( $_POST['nexcode_meta'] ) && is_array( $_POST['nexcode_meta'] ) ? wp_unslash( $_POST['nexcode_meta'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		foreach ( self::fields() as $tab ) {
			foreach ( $tab['fields'] as $id => $field ) {
				$raw = isset( $input[ $id ] ) ? $input[ $id ] : '';

				switch ( $field[0] ) {
					case 'select':
						$value = array_key_exists( (string) $raw, $field[2] ) ? (string) $raw : '';
						break;
					case 'checkbox':
						$value = $raw ? '1' : '';
						break;
					case 'color':
						$value = nexcode_sanitize_color( $raw );
						break;
					case 'image':
						$value = esc_url_raw( $raw );
						break;
					case 'image_id':
						$value = absint( $raw ) ? (string) absint( $raw ) : '';
						break;
					default:
						$value = sanitize_text_field( $raw );
				}

				if ( '' === $value ) {
					delete_post_meta( $post_id, '_nexcode_' . $id );
				} else {
					update_post_meta( $post_id, '_nexcode_' . $id, $value );
				}
			}
		}
	}
}

NexCode_Metabox::init();
