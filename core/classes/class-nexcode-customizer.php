<?php
/**
 * Builds the customizer UI from the option definitions.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

class NexCode_Customizer {

	public static function init() {
		add_action( 'customize_register', array( __CLASS__, 'register' ) );
		add_action( 'customize_preview_init', array( __CLASS__, 'preview_script' ) );
		add_action( 'customize_controls_enqueue_scripts', array( __CLASS__, 'controls_assets' ) );
	}

	public static function register( $wp_customize ) {
		require_once NEXCODE_DIR . 'core/classes/class-nexcode-customize-heading.php';

		$data     = NexCode_Options::data();
		$priority = 30;

		foreach ( $data['panels'] as $id => $title ) {
			$wp_customize->add_panel( $id, array( 'title' => $title, 'priority' => $priority++ ) );
		}
		foreach ( $data['sections'] as $id => $section ) {
			$wp_customize->add_section( $id, array( 'title' => $section['title'], 'panel' => $section['panel'] ) );
		}

		foreach ( $data['fields'] as $id => $field ) {
			if ( 'typo' === $field['type'] ) {
				self::add_typography( $wp_customize, $id, $field );
			} else {
				self::add_field( $wp_customize, $id, $field );
			}
		}

		// Let the logo and title update without a full refresh.
		if ( isset( $wp_customize->selective_refresh ) ) {
			$wp_customize->selective_refresh->add_partial(
				'custom_logo',
				array(
					'selector'        => '.v-header__logo',
					'render_callback' => 'nexcode_logo',
				)
			);
		}
	}

	/** active_callback for a field with a `when` condition. */
	private static function condition( $field ) {
		if ( empty( $field['when'] ) ) {
			return null;
		}
		list( $other, $expected ) = $field['when'];

		return function ( $control ) use ( $other, $expected ) {
			$setting = $control->manager->get_setting( $other );
			if ( ! $setting ) {
				return true;
			}
			$value = $setting->value();
			if ( is_array( $expected ) ) {
				return in_array( (string) $value, array_map( 'strval', $expected ), true );
			}
			if ( 1 === $expected || 0 === $expected ) {
				return nexcode_truthy( $value ) === (bool) $expected;
			}
			return (string) $value === (string) $expected;
		};
	}

	private static function add_field( $wp_customize, $id, $field ) {
		$type    = $field['type'];
		$default = isset( $field['default'] ) ? $field['default'] : '';
		$live    = ! empty( $field['live'] ) && ! empty( $field['var'] );

		$sanitizers = array(
			'switch'   => 'nexcode_sanitize_switch',
			'text'     => 'sanitize_text_field',
			'url'      => 'esc_url_raw',
			'textarea' => 'nexcode_sanitize_html',
			'number'   => 'nexcode_sanitize_number',
			'color'    => 'nexcode_sanitize_color',
			'image'    => 'esc_url_raw',
			'page'     => 'absint',
		);

		if ( 'select' === $type ) {
			$choices  = $field['choices'];
			$sanitize = function ( $value ) use ( $choices, $default ) {
				return array_key_exists( (string) $value, $choices ) ? $value : $default;
			};
		} elseif ( 'template' === $type ) {
			$sanitize = function ( $value ) {
				return is_numeric( $value ) ? absint( $value ) : 'theme';
			};
		} else {
			$sanitize = isset( $sanitizers[ $type ] ) ? $sanitizers[ $type ] : 'sanitize_text_field';
		}

		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $default,
				'transport'         => $live ? 'postMessage' : 'refresh',
				'sanitize_callback' => $sanitize,
			)
		);

		$args = array(
			'label'       => isset( $field['label'] ) ? $field['label'] : '',
			'description' => isset( $field['desc'] ) ? $field['desc'] : '',
			'section'     => $field['section'],
		);
		$condition = self::condition( $field );
		if ( $condition ) {
			$args['active_callback'] = $condition;
		}

		switch ( $type ) {
			case 'color':
				if ( ! empty( $field['alpha'] ) ) {
					$args['type']        = 'text';
					$args['input_attrs'] = array( 'placeholder' => 'rgba(0,0,0,0.5)' );
					$wp_customize->add_control( $id, $args );
				} else {
					$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, $args ) );
				}
				return;

			case 'image':
				$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $id, $args ) );
				return;

			case 'switch':
				$args['type'] = 'checkbox';
				break;

			case 'page':
				$args['type'] = 'dropdown-pages';
				break;

			case 'template':
				$args['type']    = 'select';
				$args['choices'] = array( 'theme' => __( 'Built in (theme options)', 'nexcode-light' ) ) + nexcode_get_templates( $field['kind'] );
				break;

			case 'select':
				$args['type']    = 'select';
				$args['choices'] = $field['choices'];
				break;

			case 'number':
				$args['type']        = 'number';
				$args['input_attrs'] = isset( $field['attrs'] ) ? $field['attrs'] : array( 'min' => 0, 'step' => 1 );
				break;

			default:
				$args['type'] = $type; // text, url, textarea.
		}

		$wp_customize->add_control( $id, $args );
	}

	private static function add_typography( $wp_customize, $id, $field ) {
		$given = isset( $field['default'] ) && is_array( $field['default'] ) ? $field['default'] : array();
		$cond  = self::condition( $field );

		$heading_id = $id . '_heading';
		$wp_customize->add_setting( $heading_id, array( 'sanitize_callback' => '__return_empty_string' ) );
		$wp_customize->add_control(
			new NexCode_Customize_Heading(
				$wp_customize,
				$heading_id,
				array(
					'label'   => $field['label'],
					'section' => $field['section'],
				)
			)
		);

		$families = array();
		foreach ( nexcode_fonts() as $key => $font ) {
			$families[ $key ] = $font['label'];
		}

		$parts = array(
			'family'    => array( __( 'Font family', 'nexcode-light' ), 'select', $families ),
			'weight'    => array( __( 'Weight', 'nexcode-light' ), 'select', array( '' => __( 'Default', 'nexcode-light' ), '300' => '300 Light', '400' => '400 Regular', '500' => '500 Medium', '600' => '600 Semi bold', '700' => '700 Bold', '800' => '800 Extra bold', '900' => '900 Black' ) ),
			'size'      => array( __( 'Size (px)', 'nexcode-light' ), 'number', array( 'min' => 8, 'max' => 200, 'step' => 1 ) ),
			'lh'        => array( __( 'Line height', 'nexcode-light' ), 'number', array( 'min' => 0.8, 'max' => 3, 'step' => 0.05 ) ),
			'ls'        => array( __( 'Letter spacing (px)', 'nexcode-light' ), 'number', array( 'min' => -5, 'max' => 20, 'step' => 0.1 ) ),
			'transform' => array( __( 'Transform', 'nexcode-light' ), 'select', array( '' => __( 'Default', 'nexcode-light' ), 'none' => __( 'None', 'nexcode-light' ), 'uppercase' => __( 'Uppercase', 'nexcode-light' ), 'capitalize' => __( 'Capitalize', 'nexcode-light' ), 'lowercase' => __( 'Lowercase', 'nexcode-light' ) ) ),
			'color'     => array( __( 'Color', 'nexcode-light' ), 'color', null ),
		);

		foreach ( NexCode_Options::typo_parts( $field ) as $part ) {
			$sub     = $id . '_' . $part;
			$spec    = $parts[ $part ];
			$default = isset( $given[ $part ] ) ? $given[ $part ] : '';

			if ( 'select' === $spec[1] ) {
				$choices  = $spec[2];
				$sanitize = function ( $value ) use ( $choices ) {
					return array_key_exists( (string) $value, $choices ) ? $value : '';
				};
			} elseif ( 'number' === $spec[1] ) {
				$sanitize = 'nexcode_sanitize_number';
			} else {
				$sanitize = 'nexcode_sanitize_color';
			}

			$wp_customize->add_setting( $sub, array( 'default' => $default, 'sanitize_callback' => $sanitize ) );

			$args = array( 'label' => $spec[0], 'section' => $field['section'] );
			if ( $cond ) {
				$args['active_callback'] = $cond;
			}

			if ( 'color' === $spec[1] ) {
				$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $sub, $args ) );
				continue;
			}
			$args['type'] = $spec[1];
			if ( 'select' === $spec[1] ) {
				$args['choices'] = $spec[2];
			} else {
				$args['input_attrs'] = $spec[2];
			}
			$wp_customize->add_control( $sub, $args );
		}
	}

	/** Live preview: custom properties are set directly on the document. */
	public static function preview_script() {
		$map = array();
		foreach ( NexCode_Options::fields() as $id => $field ) {
			if ( ! empty( $field['live'] ) && ! empty( $field['var'] ) ) {
				$map[ $id ] = array( $field['var'], isset( $field['unit'] ) ? $field['unit'] : '' );
			}
		}

		$js = '(function(){var m=' . wp_json_encode( $map ) . ';Object.keys(m).forEach(function(k){wp.customize(k,function(s){s.bind(function(v){var r=document.documentElement.style;if(v===""||v===null){r.removeProperty(m[k][0])}else{r.setProperty(m[k][0],v+m[k][1])}})})})})();';

		wp_add_inline_script( 'customize-preview', $js );
	}

	public static function controls_assets() {
		wp_add_inline_style(
			'customize-controls',
			'.customize-control-nexcode-heading{margin:22px -12px 6px;padding:9px 12px;background:#fff;border-top:1px solid #dcdcde;border-bottom:1px solid #dcdcde}'
			. '.customize-control-nexcode-heading .customize-control-title{margin:0;font-size:12px;letter-spacing:.06em;text-transform:uppercase;color:#1d2327}'
		);
	}
}

NexCode_Customizer::init();
