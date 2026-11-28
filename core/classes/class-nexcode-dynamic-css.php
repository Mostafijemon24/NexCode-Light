<?php
/**
 * Turns saved options into a small block of CSS.
 *
 * Only values that differ from their defaults are printed, so an untouched
 * site outputs just the mobile menu breakpoint rules.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

class NexCode_Dynamic_CSS {

	const CACHE_KEY = 'nexcode_dynamic_css';

	public static function init() {
		add_action( 'customize_save_after', array( __CLASS__, 'flush' ) );
		add_action( 'after_switch_theme', array( __CLASS__, 'flush' ) );
		add_action( 'upgrader_process_complete', array( __CLASS__, 'flush' ) );
	}

	public static function flush() {
		delete_transient( self::CACHE_KEY );
	}

	/** Cached CSS for the front end. */
	public static function get() {
		if ( is_customize_preview() ) {
			return self::build();
		}

		$cached = get_transient( self::CACHE_KEY );
		if ( is_array( $cached ) && isset( $cached['v'], $cached['css'] ) && NEXCODE_VERSION === $cached['v'] ) {
			return $cached['css'];
		}

		$css = self::build();
		set_transient( self::CACHE_KEY, array( 'v' => NEXCODE_VERSION, 'css' => $css ) );

		return $css;
	}

	/** Font size that scales down on small screens for large values. */
	private static function fluid_size( $px ) {
		$px = (float) $px;
		if ( $px < 28 ) {
			return $px . 'px';
		}
		return sprintf( 'clamp(%spx,%svw,%spx)', round( $px * 0.62 ), round( $px / 13, 2 ), $px );
	}

	private static function typo_declarations( $id, $field, &$vars ) {
		$fonts = nexcode_fonts();
		$map   = isset( $field['vars'] ) ? $field['vars'] : array();
		$out   = array();

		foreach ( NexCode_Options::typo_parts( $field ) as $part ) {
			$value = nexcode_opt( $id . '_' . $part );
			if ( '' === $value || null === $value ) {
				continue;
			}

			switch ( $part ) {
				case 'family':
					if ( empty( $fonts[ $value ]['stack'] ) ) {
						continue 2;
					}
					$decl = array( 'font-family', $fonts[ $value ]['stack'] );
					break;
				case 'weight':
					$decl = array( 'font-weight', (int) $value );
					break;
				case 'size':
					$decl = array( 'font-size', isset( $map['size'] ) ? (float) $value . 'px' : self::fluid_size( $value ) );
					break;
				case 'lh':
					$decl = array( 'line-height', (float) $value );
					break;
				case 'ls':
					$decl = array( 'letter-spacing', (float) $value . 'px' );
					break;
				case 'transform':
					$decl = array( 'text-transform', sanitize_key( $value ) );
					break;
				case 'color':
					$color = nexcode_sanitize_color( $value );
					if ( ! $color ) {
						continue 2;
					}
					$decl = array( 'color', $color );
					break;
				default:
					continue 2;
			}

			if ( isset( $map[ $part ] ) ) {
				$vars[ $map[ $part ] ] = $decl[1];
			} else {
				$out[] = $decl[0] . ':' . $decl[1];
			}
		}

		return $out;
	}

	public static function build() {
		$defaults = NexCode_Options::defaults();
		$vars     = array();
		$rules    = array();

		foreach ( NexCode_Options::fields() as $id => $field ) {
			if ( 'typo' === $field['type'] ) {
				$decl = self::typo_declarations( $id, $field, $vars );
				if ( $decl && ! empty( $field['selector'] ) ) {
					$rules[] = $field['selector'] . '{' . implode( ';', $decl ) . '}';
				}
				continue;
			}

			if ( empty( $field['var'] ) && empty( $field['css'] ) ) {
				continue;
			}

			$value = nexcode_opt( $id );
			if ( '' === $value || null === $value || (string) $value === (string) $defaults[ $id ] ) {
				continue;
			}

			if ( 'color' === $field['type'] ) {
				$value = nexcode_sanitize_color( $value );
				if ( ! $value ) {
					continue;
				}
			} elseif ( 'number' === $field['type'] ) {
				$value = (float) $value;
			} else {
				$value = preg_replace( '/[;{}<>]/', '', (string) $value );
			}

			$unit = isset( $field['unit'] ) ? $field['unit'] : '';

			if ( ! empty( $field['var'] ) ) {
				$vars[ $field['var'] ] = $value . $unit;
			}
			if ( ! empty( $field['css'] ) ) {
				foreach ( $field['css'] as $rule ) {
					$rules[] = $rule[0] . '{' . $rule[1] . ':' . $value . ( isset( $rule[2] ) ? $rule[2] : $unit ) . '}';
				}
			}
		}

		$css = '';
		if ( $vars ) {
			$pairs = array();
			foreach ( $vars as $name => $value ) {
				$pairs[] = $name . ':' . $value;
			}
			$css .= ':root{' . implode( ';', $pairs ) . '}';
		}
		$css .= implode( '', $rules );
		$css .= self::extras();

		return apply_filters( 'nexcode_dynamic_css', $css );
	}

	/** Rules that cannot be expressed as a single variable. */
	private static function extras() {
		$css = '';

		// Body background image.
		$bg = nexcode_opt( 'body_bg_image' );
		if ( $bg ) {
			$css .= sprintf(
				'body{background-image:url(%s);background-size:%s;background-repeat:%s;background-position:%s;%s}',
				esc_url( $bg ),
				esc_attr( nexcode_opt( 'body_bg_size' ) ),
				esc_attr( nexcode_opt( 'body_bg_repeat' ) ),
				esc_attr( nexcode_opt( 'body_bg_position' ) ),
				nexcode_on( 'body_bg_fixed' ) ? 'background-attachment:fixed' : ''
			);
		}

		$footer_bg = nexcode_opt( 'footer_widgets_bg_image' );
		if ( $footer_bg ) {
			$css .= sprintf( '.v-footer-widgets{background-image:url(%s);background-size:cover;background-position:center}', esc_url( $footer_bg ) );
		}

		// Mobile menu breakpoint. Media queries cannot read custom properties,
		// so these few rules are generated with the chosen width.
		$bp   = max( 480, (int) nexcode_opt( 'mobile_breakpoint' ) );
		$css .= '@media(max-width:' . $bp . 'px){'
			. '.v-header:not(.v-header--burger) .v-nav--main,.v-header .v-header__cta,.v-header__message,.v-header__row2{display:none}'
			. '.v-header__tools .v-burger{display:inline-flex}'
			. '.v-header--stacked .v-header__inner{display:flex}'
			. '.v-has-vheader{padding-inline-start:0}'
			. '.v-header--vertical{position:relative;inset:auto;width:auto;overflow:visible;border:0;border-bottom:1px solid var(--v-border)}'
			. '.v-header--vertical .v-header__inner{flex-direction:row;align-items:center;height:var(--v-header-h);padding:0 var(--v-gutter)}'
			. '.v-header--vertical .v-header__foot{display:none}'
			. '}';

		return $css;
	}

	/** URL of the Google Fonts stylesheet for the selected families, or ''. */
	public static function google_fonts_url() {
		$fonts    = nexcode_fonts();
		$families = array();

		foreach ( NexCode_Options::fields() as $id => $field ) {
			if ( 'typo' !== $field['type'] ) {
				continue;
			}
			$family = nexcode_opt( $id . '_family' );
			if ( ! $family || empty( $fonts[ $family ]['google'] ) ) {
				continue;
			}
			if ( ! isset( $families[ $family ] ) ) {
				$families[ $family ] = array();
			}
			$weight = (int) nexcode_opt( $id . '_weight' );
			if ( $weight ) {
				$families[ $family ][ $weight ] = true;
			}
			if ( 'typo_body' === $id ) {
				$families[ $family ][400] = true;
				$families[ $family ][600] = true;
				$families[ $family ][700] = true;
			} elseif ( ! $weight ) {
				$families[ $family ][ 'typo_headings' === $id ? 700 : 400 ] = true;
			}
		}

		$families = apply_filters( 'nexcode_google_font_families', $families );
		if ( ! $families ) {
			return '';
		}

		$parts = array();
		foreach ( $families as $family => $weights ) {
			$w = array_keys( $weights );
			sort( $w );
			$parts[] = str_replace( ' ', '+', $family ) . ':' . implode( ',', $w );
		}

		return 'https://fonts.googleapis.com/css?family=' . implode( '%7C', $parts ) . '&display=' . sanitize_key( nexcode_opt( 'perf_fonts_display' ) );
	}
}

NexCode_Dynamic_CSS::init();
