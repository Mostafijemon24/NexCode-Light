<?php
/**
 * Starter sites.
 *
 * Sites are described as compact PHP arrays (core/starter/sites.php) and turned
 * into Elementor documents at import time, so the theme ships a full set of
 * ready made layouts in a few kilobytes and without bundled photos.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

class NexCode_Starter {

	/** @var array Site being built. */
	private static $site = array();

	/* -----------------------------------------------------------------------
	 * Element primitives
	 * -------------------------------------------------------------------- */

	private static function id() {
		return substr( md5( uniqid( 'v', true ) . wp_rand() ), 0, 7 );
	}

	private static function dims( $top, $right = null, $bottom = null, $left = null, $unit = 'px' ) {
		$right  = null === $right ? $top : $right;
		$bottom = null === $bottom ? $top : $bottom;
		$left   = null === $left ? $right : $left;
		return array( 'unit' => $unit, 'top' => (string) $top, 'right' => (string) $right, 'bottom' => (string) $bottom, 'left' => (string) $left, 'isLinked' => false );
	}

	private static function gap( $px ) {
		return array( 'unit' => 'px', 'size' => $px, 'column' => (string) $px, 'row' => (string) $px, 'isLinked' => true );
	}

	private static function size( $size, $unit = 'px' ) {
		return array( 'unit' => $unit, 'size' => $size, 'sizes' => array() );
	}

	/** Width for an item in a wrapping row of $cols columns with a pixel gap. */
	private static function col_width( $cols, $gap ) {
		if ( $cols < 2 ) {
			return self::size( 100, '%' );
		}
		return array( 'unit' => 'custom', 'size' => sprintf( 'calc((100%% - %dpx) / %d)', $gap * ( $cols - 1 ), $cols ), 'sizes' => array() );
	}

	private static function global_color( $settings, $control, $id ) {
		if ( ! isset( $settings['__globals__'] ) ) {
			$settings['__globals__'] = array();
		}
		$settings['__globals__'][ $control ] = 'globals/colors?id=' . $id;
		return $settings;
	}

	private static function con( $settings = array(), $children = array(), $inner = true ) {
		return array(
			'id'       => self::id(),
			'elType'   => 'container',
			'settings' => $settings,
			'elements' => array_values( array_filter( $children ) ),
			'isInner'  => $inner,
		);
	}

	private static function w( $type, $settings = array() ) {
		return array(
			'id'         => self::id(),
			'elType'     => 'widget',
			'widgetType' => $type,
			'settings'   => $settings,
			'elements'   => array(),
		);
	}

	private static function img( $kind = 'wide' ) {
		return array( 'url' => NEXCODE_URI . 'assets/img/ph-' . $kind . '.svg', 'id' => '' );
	}

	private static function heading( $text, $tag = 'h2', $extra = array() ) {
		return self::w( 'heading', array_merge( array( 'title' => $text, 'header_size' => $tag ), $extra ) );
	}

	private static function text( $html, $extra = array() ) {
		return self::w( 'text-editor', array_merge( array( 'editor' => '<p>' . $html . '</p>' ), $extra ) );
	}

	private static function eyebrow( $text, $light = false ) {
		if ( ! $text ) {
			return null;
		}
		$settings = array(
			'title'                         => $text,
			'header_size'                   => 'div',
			'typography_typography'         => 'custom',
			'typography_font_size'          => self::size( 13 ),
			'typography_font_weight'        => '700',
			'typography_text_transform'     => 'uppercase',
			'typography_letter_spacing'     => self::size( 1.6 ),
		);
		if ( $light ) {
			$settings['title_color'] = 'rgba(255,255,255,0.78)';
		} else {
			$settings = self::global_color( $settings, 'title_color', 'primary' );
		}
		return self::w( 'heading', $settings );
	}

	/** @param string $style primary|ghost|light */
	private static function button( $text, $url = '#', $style = 'primary', $extra = array() ) {
		$settings = array(
			'text'                          => $text,
			'link'                          => array( 'url' => $url, 'is_external' => '', 'nofollow' => '' ),
			'border_radius'                 => self::dims( 8 ),
			'text_padding'                  => self::dims( 15, 28 ),
			'typography_typography'         => 'custom',
			'typography_font_size'          => self::size( 16 ),
			'typography_font_weight'        => '600',
		);
		if ( 'ghost' === $style ) {
			$settings['background_color']      = 'rgba(0,0,0,0)';
			$settings['border_border']         = 'solid';
			$settings['border_width']          = self::dims( 2 );
			$settings['text_padding']          = self::dims( 13, 26 );
			$settings                          = self::global_color( $settings, 'button_text_color', 'secondary' );
			$settings                          = self::global_color( $settings, 'border_color', 'secondary' );
		} elseif ( 'light' === $style ) {
			$settings['background_color']  = '#ffffff';
			$settings                      = self::global_color( $settings, 'button_text_color', 'secondary' );
		} elseif ( 'ghost-light' === $style ) {
			$settings['background_color']  = 'rgba(0,0,0,0)';
			$settings['button_text_color'] = '#ffffff';
			$settings['border_border']     = 'solid';
			$settings['border_width']      = self::dims( 2 );
			$settings['border_color']      = 'rgba(255,255,255,0.55)';
			$settings['text_padding']      = self::dims( 13, 26 );
		} else {
			$settings['button_text_color'] = '#ffffff';
			$settings                      = self::global_color( $settings, 'background_color', 'primary' );
		}
		return self::w( 'button', array_merge( $settings, $extra ) );
	}

	private static function buttons( $buttons, $dark = false, $center = false ) {
		$items = array();
		foreach ( (array) $buttons as $i => $b ) {
			if ( empty( $b ) ) {
				continue;
			}
			$style   = 0 === $i ? 'primary' : ( $dark ? 'ghost-light' : 'ghost' );
			$items[] = self::button( $b[0], isset( $b[1] ) ? $b[1] : '#', $style );
		}
		if ( ! $items ) {
			return null;
		}
		return self::con(
			array(
				'content_width'          => 'full',
				'flex_direction'         => 'row',
				'flex_wrap'              => 'wrap',
				'flex_gap'               => self::gap( 12 ),
				'flex_justify_content'   => $center ? 'center' : 'flex-start',
				'padding'                => self::dims( 8, 0, 0, 0 ),
			),
			$items
		);
	}

	/** A top level, boxed, padded section. $bg: ''|alt|dark|primary */
	private static function section( $children, $bg = '', $extra = array() ) {
		$settings = array(
			'content_width'  => 'boxed',
			'flex_direction' => 'column',
			'flex_gap'       => self::gap( 48 ),
			'flex_gap_mobile' => self::gap( 32 ),
			'padding'        => self::dims( 96, 24 ),
			'padding_tablet' => self::dims( 72, 24 ),
			'padding_mobile' => self::dims( 56, 20 ),
		);
		if ( 'alt' === $bg ) {
			$settings['background_background'] = 'classic';
			$settings['background_color']      = self::$site['palette']['alt'];
		} elseif ( 'dark' === $bg || 'primary' === $bg ) {
			$settings['background_background'] = 'classic';
			$settings                          = self::global_color( $settings, 'background_color', 'dark' === $bg ? 'secondary' : 'primary' );
		}
		return self::con( array_merge( $settings, $extra ), $children, false );
	}

	/** Eyebrow + title + text block used at the top of most sections. */
	private static function intro( $a, $dark = false, $center = true, $tag = 'h2' ) {
		$color = $dark ? array( 'title_color' => '#ffffff' ) : array();
		$align = $center ? array( 'align' => 'center' ) : array();

		$items = array();
		if ( ! empty( $a['eyebrow'] ) ) {
			$eyebrow = self::eyebrow( $a['eyebrow'], $dark );
			if ( $center ) {
				$eyebrow['settings']['align'] = 'center';
			}
			$items[] = $eyebrow;
		}
		if ( ! empty( $a['title'] ) ) {
			$items[] = self::heading( $a['title'], $tag, $color + $align );
		}
		if ( ! empty( $a['text'] ) ) {
			$items[] = self::text( $a['text'], $align + ( $dark ? array( 'text_color' => 'rgba(255,255,255,0.8)' ) : array() ) );
		}
		if ( ! $items ) {
			return null;
		}

		return self::con(
			array(
				'content_width'    => 'full',
				'flex_direction'   => 'column',
				'flex_gap'         => self::gap( 14 ),
				'flex_align_items' => $center ? 'center' : 'flex-start',
				'width'            => self::size( 760 ),
				'width_mobile'     => self::size( 100, '%' ),
				'_flex_align_self' => $center ? 'center' : 'flex-start',
			),
			$items
		);
	}

	private static function row( $children, $gap = 28, $extra = array() ) {
		return self::con(
			array_merge(
				array(
					'content_width'         => 'full',
					'flex_direction'        => 'row',
					'flex_direction_mobile' => 'column',
					'flex_wrap'             => 'wrap',
					'flex_gap'              => self::gap( $gap ),
					'flex_align_items'      => 'stretch',
				),
				$extra
			),
			$children
		);
	}

	private static function card( $children, $cols, $gap = 28, $extra = array() ) {
		return self::con(
			array_merge(
				array(
					'content_width'         => 'full',
					'flex_direction'        => 'column',
					'flex_gap'              => self::gap( 12 ),
					'width'                 => self::col_width( $cols, $gap ),
					'width_tablet'          => self::col_width( min( 2, $cols ), $gap ),
					'width_mobile'          => self::size( 100, '%' ),
					'padding'               => self::dims( 32 ),
					'background_background' => 'classic',
					'background_color'      => '#ffffff',
					'border_border'         => 'solid',
					'border_width'          => self::dims( 1 ),
					'border_color'          => 'rgba(17,24,39,0.09)',
					'border_radius'         => self::dims( 14 ),
				),
				$extra
			),
			$children
		);
	}

	/* -----------------------------------------------------------------------
	 * Sections
	 * -------------------------------------------------------------------- */

	private static function s_hero( $a ) {
		$style = isset( $a['style'] ) ? $a['style'] : 'split';
		$dark  = ( 'dark' === $style );

		$h1 = self::heading(
			$a['title'],
			'h1',
			array(
				'typography_typography'         => 'custom',
				'typography_font_size'          => self::size( 'split' === $style ? 56 : 64 ),
				'typography_font_size_tablet'   => self::size( 44 ),
				'typography_font_size_mobile'   => self::size( 34 ),
				'typography_line_height'        => self::size( 1.08, 'em' ),
			) + ( $dark ? array( 'title_color' => '#ffffff' ) : array() ) + ( 'split' === $style ? array() : array( 'align' => 'center' ) )
		);

		$eyebrow = self::eyebrow( isset( $a['eyebrow'] ) ? $a['eyebrow'] : '', $dark );
		$text    = self::text(
			$a['text'],
			array(
				'typography_typography' => 'custom',
				'typography_font_size'  => self::size( 19 ),
				'typography_font_size_mobile' => self::size( 17 ),
			) + ( $dark ? array( 'text_color' => 'rgba(255,255,255,0.82)' ) : array() ) + ( 'split' === $style ? array() : array( 'align' => 'center' ) )
		);
		$buttons = self::buttons( isset( $a['buttons'] ) ? $a['buttons'] : array(), $dark, 'split' !== $style );

		if ( 'split' === $style ) {
			$copy = self::con(
				array( 'content_width' => 'full', 'flex_direction' => 'column', 'flex_gap' => self::gap( 20 ), 'flex_justify_content' => 'center', 'width' => self::size( 52, '%' ), 'width_mobile' => self::size( 100, '%' ) ),
				array( $eyebrow, $h1, $text, $buttons )
			);
			$media = self::con(
				array( 'content_width' => 'full', 'width' => self::size( 48, '%' ), 'width_mobile' => self::size( 100, '%' ) ),
				array( self::w( 'image', array( 'image' => self::img( isset( $a['image'] ) ? $a['image'] : 'wide' ), 'image_size' => 'full', 'image_border_radius' => self::dims( 18 ) ) ) )
			);
			return self::section(
				array( $copy, $media ),
				isset( $a['bg'] ) ? $a['bg'] : 'alt',
				array( 'flex_direction' => 'row', 'flex_direction_mobile' => 'column', 'flex_align_items' => 'center', 'flex_gap' => self::gap( 56 ), 'flex_gap_mobile' => self::gap( 32 ) )
			);
		}

		if ( $eyebrow ) {
			$eyebrow['settings']['align'] = 'center';
		}
		$inner = self::con(
			array( 'content_width' => 'full', 'flex_direction' => 'column', 'flex_gap' => self::gap( 22 ), 'flex_align_items' => 'center', 'width' => self::size( 860 ), 'width_mobile' => self::size( 100, '%' ), '_flex_align_self' => 'center' ),
			array( $eyebrow, $h1, $text, $buttons )
		);

		$extra = array( 'flex_justify_content' => 'center' );
		if ( $dark ) {
			$extra['min_height']        = self::size( 82, 'vh' );
			$extra['padding']           = self::dims( 150, 24, 110, 24 );
			$extra['padding_mobile']    = self::dims( 130, 20, 72, 20 );
		}
		$children = array( $inner );
		if ( ! $dark && ! empty( $a['image'] ) ) {
			$children[] = self::w( 'image', array( 'image' => self::img( 'wide' ), 'image_size' => 'full', 'image_border_radius' => self::dims( 20 ) ) );
		}
		return self::section( $children, $dark ? 'dark' : ( isset( $a['bg'] ) ? $a['bg'] : '' ), $extra );
	}

	private static function s_page_hero( $a ) {
		return self::section(
			array( self::intro( $a, false, true, 'h1' ) ),
			'alt',
			array( 'padding' => self::dims( 84, 24 ), 'padding_mobile' => self::dims( 56, 20 ) )
		);
	}

	private static function s_features( $a ) {
		$cols  = isset( $a['cols'] ) ? (int) $a['cols'] : 3;
		$bg    = isset( $a['bg'] ) ? $a['bg'] : '';
		$dark  = ( 'dark' === $bg );
		$plain = ! empty( $a['plain'] );
		$cards = array();

		foreach ( $a['items'] as $n => $item ) {
			if ( ! empty( $a['numbered'] ) ) {
				$number = self::heading( sprintf( '%02d', $n + 1 ), 'div', array( 'typography_typography' => 'custom', 'typography_font_size' => self::size( 40 ), 'typography_font_weight' => '800' ) );
				$number['settings'] = self::global_color( $number['settings'], 'title_color', 'primary' );
				$inner = array(
					$number,
					self::heading( $item[1], 'h3', array( 'typography_typography' => 'custom', 'typography_font_size' => self::size( 20 ) ) + ( $dark ? array( 'title_color' => '#ffffff' ) : array() ) ),
					self::text( $item[2], $dark ? array( 'text_color' => 'rgba(255,255,255,0.75)' ) : array() ),
				);
			} else {
				$box = array(
					'selected_icon'    => array( 'value' => 'fas fa-' . $item[0], 'library' => 'fa-solid' ),
					'title_text'       => $item[1],
					'description_text' => $item[2],
					'title_size'       => 'h3',
					'position'         => 'top',
					'text_align'       => 'left',
					'icon_size'        => self::size( 30 ),
					'title_typography_typography' => 'custom',
					'title_typography_font_size'  => self::size( 20 ),
				);
				$box = self::global_color( $box, 'primary_color', 'primary' );
				if ( $dark ) {
					$box['title_color']       = '#ffffff';
					$box['description_color'] = 'rgba(255,255,255,0.75)';
				}
				$inner = array( self::w( 'icon-box', $box ) );
			}

			$extra = array();
			if ( $plain || $dark ) {
				$extra = array( 'background_color' => $dark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0)', 'border_border' => $dark ? 'solid' : '', 'border_color' => 'rgba(255,255,255,0.12)' );
				if ( $plain && ! $dark ) {
					$extra['padding'] = self::dims( 0 );
				}
			}
			$cards[] = self::card( $inner, $cols, 28, $extra );
		}

		return self::section( array( self::intro( $a, $dark ), self::row( $cards ) ), $bg );
	}

	private static function s_split( $a ) {
		$dark  = isset( $a['bg'] ) && 'dark' === $a['bg'];
		$items = array();
		foreach ( isset( $a['bullets'] ) ? $a['bullets'] : array() as $bullet ) {
			$items[] = array( '_id' => self::id(), 'text' => $bullet, 'selected_icon' => array( 'value' => 'fas fa-check', 'library' => 'fa-solid' ) );
		}

		$list = null;
		if ( $items ) {
			$settings = array( 'icon_list' => $items, 'space_between' => self::size( 10 ), 'icon_size' => self::size( 15 ) );
			$settings = self::global_color( $settings, 'icon_color', 'primary' );
			if ( $dark ) {
				$settings['text_color'] = 'rgba(255,255,255,0.85)';
			}
			$list = self::w( 'icon-list', $settings );
		}

		$intro = self::intro( $a, $dark, false );
		$intro['settings']['width'] = self::size( 100, '%' );

		$copy = self::con(
			array( 'content_width' => 'full', 'flex_direction' => 'column', 'flex_gap' => self::gap( 22 ), 'flex_justify_content' => 'center', 'width' => self::size( 50, '%' ), 'width_mobile' => self::size( 100, '%' ) ),
			array( $intro, $list, self::buttons( isset( $a['buttons'] ) ? $a['buttons'] : array(), $dark ) )
		);
		$media = self::con(
			array( 'content_width' => 'full', 'width' => self::size( 50, '%' ), 'width_mobile' => self::size( 100, '%' ) ),
			array( self::w( 'image', array( 'image' => self::img( isset( $a['image'] ) ? $a['image'] : 'square' ), 'image_size' => 'full', 'image_border_radius' => self::dims( 18 ) ) ) )
		);

		return self::section(
			array( $media, $copy ),
			isset( $a['bg'] ) ? $a['bg'] : '',
			array( 'flex_direction' => empty( $a['reverse'] ) ? 'row' : 'row-reverse', 'flex_direction_mobile' => 'column', 'flex_align_items' => 'center', 'flex_gap' => self::gap( 64 ), 'flex_gap_mobile' => self::gap( 32 ) )
		);
	}

	private static function s_stats( $a ) {
		$bg    = isset( $a['bg'] ) ? $a['bg'] : 'dark';
		$light = in_array( $bg, array( 'dark', 'primary' ), true );
		$items = array();

		foreach ( $a['items'] as $item ) {
			$settings = array(
				'starting_number' => 0,
				'ending_number'   => $item[0],
				'suffix'          => $item[1],
				'title'           => $item[2],
				'typography_number_typography' => 'custom',
				'typography_number_font_size'  => self::size( 48 ),
				'typography_number_font_weight' => '800',
				'typography_title_typography'   => 'custom',
				'typography_title_font_size'    => self::size( 15 ),
				'typography_title_line_height'  => self::size( 1.4, 'em' ),
			);
			if ( $light ) {
				$settings['number_color'] = '#ffffff';
				$settings['title_color']  = 'rgba(255,255,255,0.75)';
			} else {
				$settings = self::global_color( $settings, 'number_color', 'primary' );
			}
			$items[] = self::con(
				array( 'content_width' => 'full', 'width' => self::col_width( count( $a['items'] ), 28 ), 'width_tablet' => self::col_width( 2, 28 ), 'width_mobile' => self::col_width( 2, 28 ) ),
				array( self::w( 'counter', $settings ) )
			);
		}

		return self::section(
			array( self::row( $items, 28, array( 'flex_direction_mobile' => 'row' ) ) ),
			$bg,
			array( 'padding' => self::dims( 64, 24 ), 'padding_mobile' => self::dims( 48, 20 ) )
		);
	}

	private static function s_testimonials( $a ) {
		$cards = array();
		foreach ( $a['items'] as $item ) {
			$cards[] = self::card(
				array(
					self::w(
						'testimonial',
						array(
							'testimonial_content'   => $item[0],
							'testimonial_name'      => $item[1],
							'testimonial_job'       => $item[2],
							'testimonial_image'     => self::img( 'avatar' ),
							'testimonial_alignment' => 'left',
							'testimonial_image_position' => 'aside',
						)
					),
				),
				count( $a['items'] )
			);
		}
		return self::section( array( self::intro( $a ), self::row( $cards ) ), isset( $a['bg'] ) ? $a['bg'] : 'alt' );
	}

	private static function s_pricing( $a ) {
		$cards = array();
		foreach ( $a['plans'] as $plan ) {
			$list = array();
			foreach ( $plan[3] as $feature ) {
				$list[] = array( '_id' => self::id(), 'text' => $feature, 'selected_icon' => array( 'value' => 'fas fa-check', 'library' => 'fa-solid' ) );
			}
			$featured = ! empty( $plan[4] );
			$price    = self::heading( $plan[1], 'div', array( 'typography_typography' => 'custom', 'typography_font_size' => self::size( 46 ), 'typography_font_weight' => '800' ) );
			$extra    = array( 'flex_gap' => self::gap( 16 ), 'padding' => self::dims( 36 ) );
			if ( $featured ) {
				$extra['border_width'] = self::dims( 2 );
				$extra                 = self::global_color( $extra, 'border_color', 'primary' );
			}
			$cards[] = self::card(
				array(
					self::heading( $plan[0], 'h3', array( 'typography_typography' => 'custom', 'typography_font_size' => self::size( 20 ) ) ),
					$price,
					self::text( $plan[2] ),
					self::w( 'icon-list', self::global_color( array( 'icon_list' => $list, 'space_between' => self::size( 10 ), 'icon_size' => self::size( 14 ) ), 'icon_color', 'primary' ) ),
					self::button( isset( $a['button'] ) ? $a['button'] : __( 'Get started', 'nexcode-light' ), '#', $featured ? 'primary' : 'ghost', array( 'align' => 'justify' ) ),
				),
				count( $a['plans'] ),
				28,
				$extra
			);
		}
		return self::section( array( self::intro( $a ), self::row( $cards ) ), isset( $a['bg'] ) ? $a['bg'] : '' );
	}

	private static function s_team( $a ) {
		$cards = array();
		foreach ( $a['members'] as $member ) {
			$cards[] = self::card(
				array(
					self::w( 'image', array( 'image' => self::img( 'square' ), 'image_size' => 'full', 'image_border_radius' => self::dims( 12 ) ) ),
					self::heading( $member[0], 'h3', array( 'typography_typography' => 'custom', 'typography_font_size' => self::size( 19 ) ) ),
					self::text( $member[1] ),
				),
				count( $a['members'] ),
				28,
				array( 'padding' => self::dims( 0 ), 'border_border' => '', 'background_color' => 'rgba(0,0,0,0)', 'flex_gap' => self::gap( 6 ) )
			);
		}
		return self::section( array( self::intro( $a ), self::row( $cards ) ), isset( $a['bg'] ) ? $a['bg'] : '' );
	}

	private static function s_faq( $a ) {
		$tabs = array();
		foreach ( $a['items'] as $item ) {
			$tabs[] = array( '_id' => self::id(), 'tab_title' => $item[0], 'tab_content' => '<p>' . $item[1] . '</p>' );
		}
		$toggle = self::w( 'accordion', array( 'tabs' => $tabs, 'title_html_tag' => 'h3' ) );
		$wrap   = self::con( array( 'content_width' => 'full', 'width' => self::size( 820 ), 'width_mobile' => self::size( 100, '%' ), '_flex_align_self' => 'center' ), array( $toggle ) );

		return self::section( array( self::intro( $a ), $wrap ), isset( $a['bg'] ) ? $a['bg'] : '' );
	}

	private static function s_cta( $a ) {
		$box = array(
			'content_width'         => 'full',
			'flex_direction'        => 'column',
			'flex_align_items'      => 'center',
			'flex_gap'              => self::gap( 18 ),
			'padding'               => self::dims( 72, 40 ),
			'padding_mobile'        => self::dims( 48, 24 ),
			'background_background' => 'classic',
			'border_radius'         => self::dims( 24 ),
		);
		$box = self::global_color( $box, 'background_color', empty( $a['dark'] ) ? 'primary' : 'secondary' );

		$buttons = array();
		foreach ( $a['buttons'] as $i => $b ) {
			$buttons[] = self::button( $b[0], isset( $b[1] ) ? $b[1] : '#', 0 === $i ? 'light' : 'ghost-light' );
		}

		$inner = self::con(
			$box,
			array(
				self::heading( $a['title'], 'h2', array( 'align' => 'center', 'title_color' => '#ffffff' ) ),
				self::text( $a['text'], array( 'align' => 'center', 'text_color' => 'rgba(255,255,255,0.88)' ) ),
				self::con( array( 'content_width' => 'full', 'flex_direction' => 'row', 'flex_wrap' => 'wrap', 'flex_justify_content' => 'center', 'flex_gap' => self::gap( 12 ) ), $buttons ),
			)
		);

		return self::section( array( $inner ), isset( $a['bg'] ) ? $a['bg'] : '', array( 'padding' => self::dims( 72, 24 ), 'padding_mobile' => self::dims( 48, 20 ) ) );
	}

	private static function s_contact( $a ) {
		$list = array();
		foreach ( $a['info'] as $info ) {
			$list[] = array( '_id' => self::id(), 'text' => $info[1], 'selected_icon' => array( 'value' => 'fas fa-' . $info[0], 'library' => 'fa-solid' ) );
		}
		$intro = self::intro( $a, false, false );
		$intro['settings']['width'] = self::size( 100, '%' );

		$left = self::con(
			array( 'content_width' => 'full', 'flex_direction' => 'column', 'flex_gap' => self::gap( 24 ), 'width' => self::size( 46, '%' ), 'width_mobile' => self::size( 100, '%' ) ),
			array( $intro, self::w( 'icon-list', self::global_color( array( 'icon_list' => $list, 'space_between' => self::size( 16 ), 'icon_size' => self::size( 18 ) ), 'icon_color', 'primary' ) ) )
		);

		$form = isset( $a['form'] ) ? $a['form'] : __( 'Place your contact form here: drop a Shortcode widget in this box and paste the shortcode of Contact Form 7, WPForms or any other form plugin.', 'nexcode-light' );
		$right = self::card(
			array(
				self::heading( isset( $a['form_title'] ) ? $a['form_title'] : __( 'Send us a message', 'nexcode-light' ), 'h3' ),
				self::text( $form ),
				self::button( __( 'Email us', 'nexcode-light' ), 'mailto:hello@example.com' ),
			),
			1,
			0,
			array( 'width' => self::size( 54, '%' ), 'width_tablet' => self::size( 54, '%' ), 'padding' => self::dims( 40 ), 'flex_gap' => self::gap( 16 ) )
		);

		return self::section( array( $left, $right ), isset( $a['bg'] ) ? $a['bg'] : '', array( 'flex_direction' => 'row', 'flex_direction_mobile' => 'column', 'flex_gap' => self::gap( 56 ), 'flex_align_items' => 'flex-start' ) );
	}

	private static function s_posts( $a ) {
		$posts = self::w( 'nexcode-posts', array( 'layout' => 'grid', 'columns' => '3', 'count' => 3, 'card_style' => 'plain' ) );
		return self::section( array( self::intro( $a ), $posts ), isset( $a['bg'] ) ? $a['bg'] : '' );
	}

	/** Price list, e.g. a restaurant menu or a treatment list. */
	private static function s_pricelist( $a ) {
		$rows = array();
		foreach ( $a['items'] as $item ) {
			$price = self::heading( $item[2], 'div', array( 'typography_typography' => 'custom', 'typography_font_size' => self::size( 19 ), 'typography_font_weight' => '700' ) );
			$price['settings'] = self::global_color( $price['settings'], 'title_color', 'primary' );

			$rows[] = self::con(
				array(
					'content_width'         => 'full',
					'flex_direction'        => 'row',
					'flex_direction_mobile' => 'row',
					'flex_justify_content'  => 'space-between',
					'flex_align_items'      => 'flex-start',
					'flex_gap'              => self::gap( 20 ),
					'width'                 => self::col_width( 2, 56 ),
					'width_tablet'          => self::size( 100, '%' ),
					'width_mobile'          => self::size( 100, '%' ),
					'padding'               => self::dims( 0, 0, 20, 0 ),
					'border_border'         => 'solid',
					'border_width'          => self::dims( 0, 0, 1, 0 ),
					'border_color'          => 'rgba(17,24,39,0.12)',
				),
				array(
					self::con(
						array( 'content_width' => 'full', 'flex_direction' => 'column', 'flex_gap' => self::gap( 4 ) ),
						array( self::heading( $item[0], 'h3', array( 'typography_typography' => 'custom', 'typography_font_size' => self::size( 19 ) ) ), self::text( $item[1] ) )
					),
					$price,
				)
			);
		}
		return self::section( array( self::intro( $a ), self::row( $rows, 56 ) ), isset( $a['bg'] ) ? $a['bg'] : '' );
	}

	private static function s_gallery( $a ) {
		$cols  = isset( $a['cols'] ) ? (int) $a['cols'] : 3;
		$items = array();
		foreach ( $a['items'] as $i => $caption ) {
			$items[] = self::con(
				array( 'content_width' => 'full', 'flex_direction' => 'column', 'flex_gap' => self::gap( 12 ), 'width' => self::col_width( $cols, 28 ), 'width_tablet' => self::col_width( 2, 28 ), 'width_mobile' => self::size( 100, '%' ) ),
				array(
					self::w( 'image', array( 'image' => self::img( 0 === $i % 3 ? 'tall' : 'square' ), 'image_size' => 'full', 'image_border_radius' => self::dims( 14 ) ) ),
					self::heading( $caption[0], 'h3', array( 'typography_typography' => 'custom', 'typography_font_size' => self::size( 19 ) ) ),
					self::text( $caption[1] ),
				)
			);
		}
		return self::section( array( self::intro( $a ), self::row( $items ) ), isset( $a['bg'] ) ? $a['bg'] : '' );
	}

	/* -----------------------------------------------------------------------
	 * Header and footer templates
	 * -------------------------------------------------------------------- */

	private static function header_elements( $site ) {
		$cta = self::button( $site['cta'][0], $site['cta'][1], 'primary', array( 'text_padding' => self::dims( 12, 22 ), 'typography_font_size' => self::size( 15 ), 'hide_mobile' => 'hidden-mobile' ) );

		return array(
			self::con(
				array(
					'content_width'         => 'boxed',
					'flex_direction'        => 'row',
					'flex_direction_mobile' => 'row',
					'flex_wrap'             => 'nowrap',
					'flex_justify_content'  => 'space-between',
					'flex_align_items'      => 'center',
					'flex_gap'              => self::gap( 24 ),
					'padding'               => self::dims( 16, 24 ),
					'padding_mobile'        => self::dims( 12, 20 ),
					'background_background' => 'classic',
					'background_color'      => '#ffffff',
					'border_border'         => 'solid',
					'border_width'          => self::dims( 0, 0, 1, 0 ),
					'border_color'          => 'rgba(17,24,39,0.08)',
				),
				array(
					self::w( 'nexcode-logo', array( 'source' => 'site' ) ),
					self::con(
						array( 'content_width' => 'full', 'flex_direction' => 'row', 'flex_direction_mobile' => 'row', 'flex_align_items' => 'center', 'flex_justify_content' => 'flex-end', 'flex_gap' => self::gap( 28 ), 'width' => self::size( 78, '%' ), 'width_tablet' => self::size( 50, '%' ), 'width_mobile' => self::size( 30, '%' ) ),
						array( self::w( 'nexcode-menu', array( 'burger' => 'tablet', 'hover' => 'color' ) ), $cta )
					),
				),
				false
			),
		);
	}

	private static function footer_elements( $site, $pages ) {
		$links = array();
		foreach ( $pages as $page ) {
			$links[] = array( '_id' => self::id(), 'text' => $page['title'], 'link' => array( 'url' => $page['url'], 'is_external' => '', 'nofollow' => '' ), 'selected_icon' => array( 'value' => '', 'library' => '' ) );
		}
		$contact = array();
		foreach ( $site['contact'] as $info ) {
			$contact[] = array( '_id' => self::id(), 'text' => $info[1], 'selected_icon' => array( 'value' => 'fas fa-' . $info[0], 'library' => 'fa-solid' ) );
		}

		$muted      = 'rgba(255,255,255,0.72)';
		$list_style = array( 'text_color' => $muted, 'text_color_hover' => '#ffffff', 'icon_color' => $muted, 'space_between' => self::size( 10 ), 'icon_size' => self::size( 14 ) );
		$col_title  = array( 'title_color' => '#ffffff', 'typography_typography' => 'custom', 'typography_font_size' => self::size( 16 ) );

		$col = function ( $children, $width ) {
			return self::con( array( 'content_width' => 'full', 'flex_direction' => 'column', 'flex_gap' => self::gap( 16 ), 'width' => self::size( $width, '%' ), 'width_tablet' => self::size( 100, '%' ), 'width_mobile' => self::size( 100, '%' ) ), $children );
		};

		$top = self::con(
			array( 'content_width' => 'full', 'flex_direction' => 'row', 'flex_direction_tablet' => 'column', 'flex_direction_mobile' => 'column', 'flex_justify_content' => 'space-between', 'flex_gap' => self::gap( 48 ) ),
			array(
				$col(
					array(
						self::heading( '{site}' === $site['footer_title'] ? get_bloginfo( 'name' ) : $site['footer_title'], 'div', array( 'title_color' => '#ffffff', 'typography_typography' => 'custom', 'typography_font_size' => self::size( 24 ), 'typography_font_weight' => '800' ) ),
						self::text( $site['footer_text'], array( 'text_color' => $muted ) ),
					),
					40
				),
				$col( array( self::heading( __( 'Explore', 'nexcode-light' ), 'h3', $col_title ), self::w( 'icon-list', array( 'icon_list' => $links ) + $list_style ) ), 22 ),
				$col( array( self::heading( __( 'Contact', 'nexcode-light' ), 'h3', $col_title ), self::w( 'icon-list', array( 'icon_list' => $contact ) + $list_style ) ), 28 ),
			)
		);

		$bottom = self::con(
			array( 'content_width' => 'full', 'padding' => self::dims( 24, 0, 0, 0 ), 'border_border' => 'solid', 'border_width' => self::dims( 1, 0, 0, 0 ), 'border_color' => 'rgba(255,255,255,0.14)' ),
			array( self::w( 'nexcode-copyright', array( 'text' => '© {year} {site}. ' . __( 'All rights reserved.', 'nexcode-light' ), 'color' => $muted, 'typography_typography' => 'custom', 'typography_font_size' => self::size( 14 ) ) ) )
		);

		$settings = array(
			'content_width'         => 'boxed',
			'flex_direction'        => 'column',
			'flex_gap'              => self::gap( 48 ),
			'padding'               => self::dims( 80, 24, 32, 24 ),
			'padding_mobile'        => self::dims( 56, 20, 28, 20 ),
			'background_background' => 'classic',
		);
		$settings = self::global_color( $settings, 'background_color', 'secondary' );

		return array( self::con( $settings, array( $top, $bottom ), false ) );
	}

	/* -----------------------------------------------------------------------
	 * Catalogue and import
	 * -------------------------------------------------------------------- */

	public static function sites() {
		static $sites = null;
		if ( null === $sites ) {
			$sites = apply_filters( 'nexcode_starter_sites', require NEXCODE_DIR . 'core/starter/sites.php' );
		}
		return $sites;
	}

	/** Build the Elementor element tree of one page. */
	public static function build_page( $site, $sections ) {
		self::$site = $site;
		$elements   = array();
		foreach ( $sections as $section ) {
			$method = 's_' . $section[0];
			if ( method_exists( __CLASS__, $method ) ) {
				$elements[] = self::$method( $section[1] );
			}
		}
		return $elements;
	}

	/** Create or update a post that carries the starter marker. */
	private static function upsert( $post_type, $title, $slug, $marker, $extra = array() ) {
		$existing = get_posts(
			array(
				'post_type'      => $post_type,
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'meta_key'       => '_nexcode_starter', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => $marker, // phpcs:ignore WordPress.DB.SlowDBQuery
				'fields'         => 'ids',
			)
		);

		$data = array_merge(
			array(
				'post_type'    => $post_type,
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_content' => '',
			),
			$extra
		);
		if ( $existing ) {
			$data['ID'] = $existing[0];
			$id         = wp_update_post( wp_slash( $data ), true );
		} else {
			$id = wp_insert_post( wp_slash( $data ), true );
		}
		if ( is_wp_error( $id ) ) {
			return 0;
		}
		update_post_meta( $id, '_nexcode_starter', $marker );
		return (int) $id;
	}

	/** Store an element tree on a post as an Elementor document. */
	private static function save_elementor( $post_id, $elements ) {
		update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $post_id, '_elementor_template_type', 'page' === get_post_type( $post_id ) ? 'wp-page' : 'wp-post' );
		if ( defined( 'ELEMENTOR_VERSION' ) ) {
			update_post_meta( $post_id, '_elementor_version', ELEMENTOR_VERSION );
		}

		try {
			$document = \Elementor\Plugin::$instance->documents->get( $post_id, false );
			if ( $document ) {
				$document->save( array( 'elements' => $elements, 'settings' => array( 'post_status' => 'publish' ) ) );
				return;
			}
		} catch ( \Throwable $e ) {
			unset( $e );
		}

		// Fallback: write the data directly.
		update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $elements ) ) );
	}

	/**
	 * Import a starter site.
	 *
	 * @param string $key  Site key.
	 * @param array  $opts pages|templates|style|home|menu => bool
	 * @return true|WP_Error
	 */
	public static function import( $key, $opts ) {
		$sites = self::sites();
		if ( empty( $sites[ $key ] ) ) {
			return new WP_Error( 'nexcode_unknown_site', __( 'Unknown starter site.', 'nexcode-light' ) );
		}
		if ( ! did_action( 'elementor/loaded' ) ) {
			return new WP_Error( 'nexcode_no_elementor', __( 'Elementor must be installed and active to import a starter site.', 'nexcode-light' ) );
		}

		$site = $sites[ $key ];
		$opts = wp_parse_args( $opts, array( 'pages' => true, 'templates' => true, 'style' => true, 'home' => true, 'menu' => true ) );
		set_transient( 'nexcode_importing', 1, 5 * MINUTE_IN_SECONDS );

		// Containers are required by the layouts.
		if ( 'active' !== get_option( 'elementor_experiment-container' ) ) {
			update_option( 'elementor_experiment-container', 'active' );
		}

		// Style first: the kit colors are referenced by the elements.
		if ( $opts['style'] ) {
			self::apply_style( $site );
		}

		$pages = array();
		if ( $opts['pages'] ) {
			foreach ( $site['pages'] as $slug => $page ) {
				$marker = $key . ':' . $slug;
				if ( 'blog' === $slug ) {
					$id = self::upsert( 'page', $page['title'], $slug, $marker );
					if ( $id ) {
						update_post_meta( $id, '_wp_page_template', 'nexcode-blog-grid' );
					}
				} else {
					$id = self::upsert( 'page', $page['title'], $slug, $marker );
					if ( $id ) {
						self::save_elementor( $id, self::build_page( $site, $page['sections'] ) );
					}
				}
				if ( $id ) {
					$pages[ $slug ] = array( 'id' => $id, 'title' => $page['title'], 'url' => get_permalink( $id ) );
				}
			}
		}

		if ( $opts['templates'] ) {
			self::$site = $site;

			$header_id = self::upsert( 'nexcode_template', $site['name'] . ' – ' . __( 'Header', 'nexcode-light' ), $key . '-header', $key . ':header' );
			if ( $header_id ) {
				update_post_meta( $header_id, '_nexcode_template_type', 'header' );
				self::save_elementor( $header_id, self::header_elements( $site ) );
				set_theme_mod( 'header_source', $header_id );
			}

			$footer_id = self::upsert( 'nexcode_template', $site['name'] . ' – ' . __( 'Footer', 'nexcode-light' ), $key . '-footer', $key . ':footer' );
			if ( $footer_id ) {
				update_post_meta( $footer_id, '_nexcode_template_type', 'footer' );
				self::save_elementor( $footer_id, self::footer_elements( $site, $pages ) );
				set_theme_mod( 'footer_source', $footer_id );
			}
		}

		if ( $opts['menu'] && $pages ) {
			self::create_menu( $site, $pages );
		}

		if ( $opts['home'] && isset( $pages['home'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $pages['home']['id'] );
			if ( isset( $pages['blog'] ) ) {
				update_option( 'page_for_posts', $pages['blog']['id'] );
			}
		}

		NexCode_Dynamic_CSS::flush();
		try {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		} catch ( \Throwable $e ) {
			unset( $e );
		}
		delete_transient( 'nexcode_importing' );

		return true;
	}

	/** Theme colors and fonts, mirrored to Elementor's global colors. */
	private static function apply_style( $site ) {
		$p = $site['palette'];

		$mods = array(
			'color_primary'        => $p['primary'],
			'color_primary_hover'  => $p['hover'],
			'color_link'           => $p['primary'],
			'color_link_hover'     => $p['hover'],
			'color_secondary'      => $p['secondary'],
			'color_heading'        => $p['heading'],
			'color_text'           => $p['text'],
			'color_surface_alt'    => $p['alt'],
			'typo_body_family'     => $site['fonts'][1],
			'typo_headings_family' => $site['fonts'][0],
			'typo_headings_weight' => isset( $site['fonts'][2] ) ? $site['fonts'][2] : '700',
			'blog_layout'          => 'grid',
			'blog_sidebar_position' => 'none',
			'blog_titlebar_preset' => 'center',
			'page_titlebar_preset' => 'center',
		);
		foreach ( $mods as $id => $value ) {
			set_theme_mod( $id, $value );
		}

		// Let the theme, not Elementor's defaults, set base fonts and colors.
		update_option( 'elementor_disable_color_schemes', 'yes' );
		update_option( 'elementor_disable_typography_schemes', 'yes' );

		try {
			$kit = \Elementor\Plugin::$instance->kits_manager->get_active_kit();
			if ( $kit && $kit->get_id() ) {
				$map    = array( 'primary' => $p['primary'], 'secondary' => $p['secondary'], 'text' => $p['text'], 'accent' => $p['hover'] );
				$colors = $kit->get_settings( 'system_colors' );
				if ( ! is_array( $colors ) || ! $colors ) {
					$colors = array();
					foreach ( $map as $id => $color ) {
						$colors[] = array( '_id' => $id, 'title' => ucfirst( $id ), 'color' => $color );
					}
				} else {
					foreach ( $colors as &$color ) {
						if ( isset( $color['_id'], $map[ $color['_id'] ] ) ) {
							$color['color'] = $map[ $color['_id'] ];
						}
					}
					unset( $color );
				}
				$update = array( 'system_colors' => $colors );

				// Elementor's default global fonts would pull Roboto from Google on
				// every page. Blank families make widgets inherit the theme fonts.
				$fonts = $kit->get_settings( 'system_typography' );
				if ( is_array( $fonts ) ) {
					foreach ( $fonts as &$font ) {
						$font['typography_font_family'] = '';
					}
					unset( $font );
					$update['system_typography'] = $fonts;
				}

				$kit->update_settings( $update );
			}
		} catch ( \Throwable $e ) {
			unset( $e );
		}
	}

	private static function create_menu( $site, $pages ) {
		$name    = $site['name'] . ' ' . __( 'Menu', 'nexcode-light' );
		$menu    = wp_get_nav_menu_object( $name );
		$menu_id = $menu ? (int) $menu->term_id : wp_create_nav_menu( $name );
		if ( is_wp_error( $menu_id ) || ! $menu_id ) {
			return;
		}

		// Start clean so re-importing does not duplicate items.
		foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $item ) {
			wp_delete_post( $item->ID, true );
		}
		foreach ( $pages as $page ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => $page['title'],
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $page['id'],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		}

		$locations            = (array) get_theme_mod( 'nav_menu_locations' );
		$locations['primary'] = $menu_id;
		$locations['footer']  = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}
}
