<?php
/**
 * NexCode Light widgets for Elementor.
 *
 * These reuse the theme's own markup, CSS and script, so a header built with
 * them adds no extra assets to the page.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

abstract class NexCode_Widget extends Widget_Base {

	public function get_categories() {
		return array( 'nexcode' );
	}

	/** Left / center / right alignment control. */
	protected function add_align_control( $selector, $property = 'justify-content' ) {
		$flex = ( 'justify-content' === $property );
		$this->add_responsive_control(
			'align',
			array(
				'label'     => __( 'Alignment', 'nexcode-light' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					$flex ? 'flex-start' : 'left'  => array( 'title' => __( 'Left', 'nexcode-light' ), 'icon' => 'eicon-text-align-left' ),
					'center'                       => array( 'title' => __( 'Center', 'nexcode-light' ), 'icon' => 'eicon-text-align-center' ),
					$flex ? 'flex-end' : 'right'   => array( 'title' => __( 'Right', 'nexcode-light' ), 'icon' => 'eicon-text-align-right' ),
				),
				'selectors' => array( '{{WRAPPER}} ' . $selector => $property . ': {{VALUE}};' ),
			)
		);
	}
}

/* ---------------------------------------------------------------------------
 * Site logo
 * ------------------------------------------------------------------------ */

class NexCode_Widget_Logo extends NexCode_Widget {

	public function get_name() {
		return 'nexcode-logo';
	}

	public function get_title() {
		return __( 'Site Logo', 'nexcode-light' );
	}

	public function get_icon() {
		return 'eicon-site-logo';
	}

	public function get_keywords() {
		return array( 'logo', 'site', 'brand', 'nexcode' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_logo', array( 'label' => __( 'Logo', 'nexcode-light' ) ) );

		$this->add_control(
			'source',
			array(
				'label'   => __( 'Logo', 'nexcode-light' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'site',
				'options' => array(
					'site'   => __( 'Site logo', 'nexcode-light' ),
					'custom' => __( 'Custom image', 'nexcode-light' ),
				),
			)
		);
		$this->add_control(
			'image',
			array(
				'label'     => __( 'Image', 'nexcode-light' ),
				'type'      => Controls_Manager::MEDIA,
				'condition' => array( 'source' => 'custom' ),
			)
		);
		$this->add_responsive_control(
			'width',
			array(
				'label'      => __( 'Width', 'nexcode-light' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 20, 'max' => 500 ) ),
				'selectors'  => array( '{{WRAPPER}} .v-logo__img' => 'width: {{SIZE}}{{UNIT}}; max-height: none;' ),
			)
		);
		$this->add_align_control( '.v-elogo' );

		$this->end_controls_section();

		$this->start_controls_section( 'section_logo_style', array( 'label' => __( 'Text logo', 'nexcode-light' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'color', array( 'label' => __( 'Color', 'nexcode-light' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .v-logo__title' => 'color: {{VALUE}};' ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'typography', 'selector' => '{{WRAPPER}} .v-logo__title' ) );
		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		echo '<div class="v-elogo">';
		if ( 'custom' === $settings['source'] && ! empty( $settings['image']['url'] ) ) {
			printf(
				'<a class="v-logo" href="%s" rel="home"><img class="v-logo__img" src="%s" alt="%s" loading="eager" decoding="async"></a>',
				esc_url( home_url( '/' ) ),
				esc_url( $settings['image']['url'] ),
				esc_attr( get_bloginfo( 'name' ) )
			);
		} else {
			echo nexcode_logo( 'elementor' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</div>';
	}
}

/* ---------------------------------------------------------------------------
 * Navigation menu
 * ------------------------------------------------------------------------ */

class NexCode_Widget_Menu extends NexCode_Widget {

	public function get_name() {
		return 'nexcode-menu';
	}

	public function get_title() {
		return __( 'Nav Menu', 'nexcode-light' );
	}

	public function get_icon() {
		return 'eicon-nav-menu';
	}

	public function get_keywords() {
		return array( 'menu', 'nav', 'navigation', 'burger', 'nexcode' );
	}

	protected function register_controls() {
		$menus = array( '' => __( 'Header menu location', 'nexcode-light' ) );
		foreach ( wp_get_nav_menus() as $menu ) {
			$menus[ $menu->term_id ] = $menu->name;
		}

		$this->start_controls_section( 'section_menu', array( 'label' => __( 'Menu', 'nexcode-light' ) ) );

		$this->add_control( 'menu', array( 'label' => __( 'Menu', 'nexcode-light' ), 'type' => Controls_Manager::SELECT, 'default' => '', 'options' => $menus ) );
		$this->add_control(
			'layout',
			array(
				'label'   => __( 'Layout', 'nexcode-light' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'horizontal',
				'options' => array( 'horizontal' => __( 'Horizontal', 'nexcode-light' ), 'vertical' => __( 'Vertical', 'nexcode-light' ) ),
			)
		);
		$this->add_align_control( '.v-emenu' );
		$this->add_control(
			'burger',
			array(
				'label'   => __( 'Collapse to burger', 'nexcode-light' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'tablet',
				'options' => array(
					'never'  => __( 'Never', 'nexcode-light' ),
					'mobile' => __( 'On phones', 'nexcode-light' ),
					'tablet' => __( 'On tablets and phones', 'nexcode-light' ),
					'always' => __( 'Always', 'nexcode-light' ),
				),
			)
		);
		$this->add_control(
			'panel',
			array(
				'label'   => __( 'Mobile menu type', 'nexcode-light' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'offcanvas',
				'options' => array( 'offcanvas' => __( 'Off-canvas panel', 'nexcode-light' ), 'fullscreen' => __( 'Fullscreen overlay', 'nexcode-light' ) ),
			)
		);
		$this->add_control(
			'side',
			array(
				'label'     => __( 'Off-canvas side', 'nexcode-light' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'right',
				'options'   => array( 'left' => __( 'Left', 'nexcode-light' ), 'right' => __( 'Right', 'nexcode-light' ) ),
				'condition' => array( 'panel' => 'offcanvas' ),
			)
		);
		$this->add_control(
			'submenu_skin',
			array(
				'label'   => __( 'Submenu skin', 'nexcode-light' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'light',
				'options' => array( 'light' => __( 'Light', 'nexcode-light' ), 'bordered' => __( 'Bordered', 'nexcode-light' ), 'dark' => __( 'Dark', 'nexcode-light' ), 'accent' => __( 'Accent line', 'nexcode-light' ) ),
			)
		);
		$this->add_control(
			'hover',
			array(
				'label'   => __( 'Hover effect', 'nexcode-light' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'color',
				'options' => array( 'color' => __( 'Color', 'nexcode-light' ), 'underline' => __( 'Underline', 'nexcode-light' ), 'pill' => __( 'Pill', 'nexcode-light' ) ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section( 'section_menu_style', array( 'label' => __( 'Menu', 'nexcode-light' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'typography', 'selector' => '{{WRAPPER}} .v-menu > li > a' ) );
		$this->add_control( 'color', array( 'label' => __( 'Text color', 'nexcode-light' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}}' => '--v-header-color: {{VALUE}};' ) ) );
		$this->add_control( 'accent', array( 'label' => __( 'Hover / active color', 'nexcode-light' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}}' => '--v-header-accent: {{VALUE}};' ) ) );
		$this->add_responsive_control(
			'gap',
			array(
				'label'     => __( 'Space between items', 'nexcode-light' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'selectors' => array( '{{WRAPPER}}' => '--v-menu-gap: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_control( 'burger_color', array( 'label' => __( 'Burger color', 'nexcode-light' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .v-burger' => 'color: {{VALUE}};' ) ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = 'v-mmenu-' . $this->get_id();

		$args = array(
			'container'   => false,
			'menu_class'  => 'v-menu',
			'depth'       => 4,
			'walker'      => new NexCode_Nav_Walker(),
			'fallback_cb' => 'nexcode_menu_fallback',
			'echo'        => false,
		);
		if ( ! empty( $s['menu'] ) ) {
			$args['menu'] = (int) $s['menu'];
		} else {
			$args['theme_location'] = 'primary';
		}

		$classes = array(
			'v-emenu',
			'v-emenu--' . $s['layout'],
			'v-emenu--burger-' . $s['burger'],
			'v-submenu--' . $s['submenu_skin'],
			'v-menu-hover--' . $s['hover'],
			'v-subfx--slide',
		);

		echo '<div class="' . nexcode_classes( $classes ) . '">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '<nav class="v-nav v-nav--main" aria-label="' . esc_attr__( 'Primary', 'nexcode-light' ) . '">' . wp_nav_menu( $args ) . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		if ( 'never' !== $s['burger'] ) {
			printf(
				'<button type="button" class="v-burger v-burger--lines" data-v-toggle="mmenu" aria-controls="%s" aria-expanded="false" aria-label="%s"><span class="v-burger__box"><i></i><i></i><i></i></span></button>',
				esc_attr( $id ),
				esc_attr__( 'Open menu', 'nexcode-light' )
			);

			$args['menu_class'] = 'v-mmenu__list';
			echo '<div class="v-mmenu v-mmenu--' . esc_attr( $s['panel'] ) . ' v-mmenu--' . esc_attr( $s['side'] ) . '" id="' . esc_attr( $id ) . '" hidden>';
			echo '<div class="v-mmenu__backdrop" data-v-toggle="mmenu" aria-controls="' . esc_attr( $id ) . '"></div><div class="v-mmenu__panel">';
			echo '<button type="button" class="v-icon-btn v-mmenu__close" data-v-toggle="mmenu" aria-controls="' . esc_attr( $id ) . '" aria-label="' . esc_attr__( 'Close menu', 'nexcode-light' ) . '">' . nexcode_icon( 'close', 24 ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '<nav class="v-nav v-nav--mobile" aria-label="' . esc_attr__( 'Mobile', 'nexcode-light' ) . '">' . wp_nav_menu( $args ) . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '</div></div>';
		}

		echo '</div>';
	}
}

/* ---------------------------------------------------------------------------
 * Search
 * ------------------------------------------------------------------------ */

class NexCode_Widget_Search extends NexCode_Widget {

	public function get_name() {
		return 'nexcode-search';
	}

	public function get_title() {
		return __( 'Site Search', 'nexcode-light' );
	}

	public function get_icon() {
		return 'eicon-search';
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_search', array( 'label' => __( 'Search', 'nexcode-light' ) ) );
		$this->add_control(
			'style',
			array(
				'label'   => __( 'Style', 'nexcode-light' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'overlay',
				'options' => array(
					'overlay' => __( 'Icon – fullscreen overlay', 'nexcode-light' ),
					'form'    => __( 'Inline search field', 'nexcode-light' ),
				),
			)
		);
		$this->add_align_control( '.v-esearch' );
		$this->add_control( 'color', array( 'label' => __( 'Icon color', 'nexcode-light' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .v-icon-btn, {{WRAPPER}} .v-searchform__btn' => 'color: {{VALUE}};' ) ) );
		$this->add_responsive_control(
			'size',
			array(
				'label'     => __( 'Icon size', 'nexcode-light' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 12, 'max' => 48 ) ),
				'selectors' => array( '{{WRAPPER}} .v-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		echo '<div class="v-esearch">';
		if ( 'form' === $s['style'] ) {
			get_search_form();
		} else {
			echo '<button type="button" class="v-icon-btn" data-v-toggle="search" aria-controls="v-search" aria-expanded="false" aria-label="' . esc_attr__( 'Search', 'nexcode-light' ) . '">' . nexcode_icon( 'search' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			if ( did_action( 'wp_footer' ) || \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				nexcode_search_overlay();
			} else {
				add_action( 'wp_footer', 'nexcode_search_overlay', 5 );
			}
		}
		echo '</div>';
	}
}

/* ---------------------------------------------------------------------------
 * Copyright
 * ------------------------------------------------------------------------ */

class NexCode_Widget_Copyright extends NexCode_Widget {

	public function get_name() {
		return 'nexcode-copyright';
	}

	public function get_title() {
		return __( 'Copyright', 'nexcode-light' );
	}

	public function get_icon() {
		return 'eicon-t-letter';
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_copy', array( 'label' => __( 'Copyright', 'nexcode-light' ) ) );
		$this->add_control(
			'text',
			array(
				'label'       => __( 'Text', 'nexcode-light' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => '© {year} {site}. All rights reserved.',
				'description' => __( 'Tokens: {year}, {site}, {tagline}. The year updates by itself.', 'nexcode-light' ),
			)
		);
		$this->add_align_control( '.v-ecopy', 'text-align' );
		$this->end_controls_section();

		$this->start_controls_section( 'section_copy_style', array( 'label' => __( 'Text', 'nexcode-light' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'color', array( 'label' => __( 'Color', 'nexcode-light' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .v-ecopy' => 'color: {{VALUE}};' ) ) );
		$this->add_control( 'link_color', array( 'label' => __( 'Link color', 'nexcode-light' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .v-ecopy a' => 'color: {{VALUE}};' ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'typography', 'selector' => '{{WRAPPER}} .v-ecopy' ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo '<div class="v-ecopy">' . wp_kses_post( nexcode_replace_tokens( $s['text'] ) ) . '</div>';
	}
}

/* ---------------------------------------------------------------------------
 * Page title
 * ------------------------------------------------------------------------ */

class NexCode_Widget_Page_Title extends NexCode_Widget {

	public function get_name() {
		return 'nexcode-page-title';
	}

	public function get_title() {
		return __( 'Page Title', 'nexcode-light' );
	}

	public function get_icon() {
		return 'eicon-post-title';
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_title', array( 'label' => __( 'Title', 'nexcode-light' ) ) );
		$this->add_control(
			'tag',
			array(
				'label'   => __( 'HTML tag', 'nexcode-light' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => array( 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'div' => 'div', 'p' => 'p' ),
			)
		);
		$this->add_align_control( '.v-etitle', 'text-align' );
		$this->end_controls_section();

		$this->start_controls_section( 'section_title_style', array( 'label' => __( 'Title', 'nexcode-light' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'color', array( 'label' => __( 'Color', 'nexcode-light' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .v-etitle' => 'color: {{VALUE}};' ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'typography', 'selector' => '{{WRAPPER}} .v-etitle' ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s   = $this->get_settings_for_display();
		$tag = in_array( $s['tag'], array( 'h1', 'h2', 'h3', 'div', 'p' ), true ) ? $s['tag'] : 'h1';
		printf( '<%1$s class="v-etitle">%2$s</%1$s>', $tag, wp_kses_post( nexcode_get_page_title() ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/* ---------------------------------------------------------------------------
 * Breadcrumb
 * ------------------------------------------------------------------------ */

class NexCode_Widget_Breadcrumb extends NexCode_Widget {

	public function get_name() {
		return 'nexcode-breadcrumb';
	}

	public function get_title() {
		return __( 'Breadcrumb', 'nexcode-light' );
	}

	public function get_icon() {
		return 'eicon-product-breadcrumbs';
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_crumb', array( 'label' => __( 'Breadcrumb', 'nexcode-light' ) ) );
		$this->add_align_control( '.v-breadcrumb ol' );
		$this->add_control( 'color', array( 'label' => __( 'Text color', 'nexcode-light' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .v-breadcrumb' => 'color: {{VALUE}};' ) ) );
		$this->add_control( 'link_color', array( 'label' => __( 'Link color', 'nexcode-light' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .v-breadcrumb a' => 'color: {{VALUE}};' ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'typography', 'selector' => '{{WRAPPER}} .v-breadcrumb' ) );
		$this->end_controls_section();
	}

	protected function render() {
		$html = NexCode_Breadcrumb::render();
		if ( ! $html && \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			$html = '<nav class="v-breadcrumb"><ol><li>' . esc_html( nexcode_opt( 'breadcrumb_home' ) ) . '<span class="v-breadcrumb__sep">/</span></li><li>' . esc_html__( 'Current page', 'nexcode-light' ) . '</li></ol></nav>';
		}
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/* ---------------------------------------------------------------------------
 * Posts
 * ------------------------------------------------------------------------ */

class NexCode_Widget_Posts extends NexCode_Widget {

	public function get_name() {
		return 'nexcode-posts';
	}

	public function get_title() {
		return __( 'Posts', 'nexcode-light' );
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	public function get_keywords() {
		return array( 'blog', 'posts', 'grid', 'masonry', 'timeline', 'nexcode' );
	}

	public function get_style_depends() {
		return array( 'nexcode-blog' );
	}

	protected function register_controls() {
		$cats = array();
		foreach ( get_categories( array( 'hide_empty' => false, 'number' => 200 ) ) as $cat ) {
			$cats[ $cat->term_id ] = $cat->name;
		}

		$this->start_controls_section( 'section_posts', array( 'label' => __( 'Layout', 'nexcode-light' ) ) );
		$this->add_control( 'layout', array( 'label' => __( 'Layout', 'nexcode-light' ), 'type' => Controls_Manager::SELECT, 'default' => 'grid', 'options' => nexcode_blog_layouts() ) );
		$this->add_control( 'columns', array( 'label' => __( 'Columns', 'nexcode-light' ), 'type' => Controls_Manager::SELECT, 'default' => '3', 'options' => array( '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5' ) ) );
		$this->add_control( 'columns_tablet', array( 'label' => __( 'Columns on tablets', 'nexcode-light' ), 'type' => Controls_Manager::SELECT, 'default' => '2', 'options' => array( '1' => '1', '2' => '2', '3' => '3' ) ) );
		$this->add_control( 'columns_mobile', array( 'label' => __( 'Columns on phones', 'nexcode-light' ), 'type' => Controls_Manager::SELECT, 'default' => '1', 'options' => array( '1' => '1', '2' => '2' ) ) );
		$this->add_control( 'card_style', array( 'label' => __( 'Card style', 'nexcode-light' ), 'type' => Controls_Manager::SELECT, 'default' => 'plain', 'options' => array( 'plain' => __( 'Plain', 'nexcode-light' ), 'boxed' => __( 'Boxed', 'nexcode-light' ) ) ) );
		$this->add_control( 'ratio', array( 'label' => __( 'Image ratio', 'nexcode-light' ), 'type' => Controls_Manager::SELECT, 'default' => '16/9', 'options' => array( 'auto' => __( 'Original', 'nexcode-light' ), '16/9' => '16:9', '3/2' => '3:2', '4/3' => '4:3', '1/1' => '1:1', '3/4' => '3:4' ) ) );
		$this->add_control( 'show_media', array( 'label' => __( 'Featured image', 'nexcode-light' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
		$this->add_control( 'meta', array( 'label' => __( 'Post info', 'nexcode-light' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
		$this->add_control( 'excerpt', array( 'label' => __( 'Summary', 'nexcode-light' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
		$this->add_control( 'excerpt_length', array( 'label' => __( 'Summary length (words)', 'nexcode-light' ), 'type' => Controls_Manager::NUMBER, 'default' => 20, 'condition' => array( 'excerpt' => 'yes' ) ) );
		$this->add_control( 'readmore', array( 'label' => __( 'Read more text', 'nexcode-light' ), 'type' => Controls_Manager::TEXT, 'default' => __( 'Read more', 'nexcode-light' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'section_query', array( 'label' => __( 'Query', 'nexcode-light' ) ) );
		$this->add_control( 'count', array( 'label' => __( 'Posts', 'nexcode-light' ), 'type' => Controls_Manager::NUMBER, 'default' => 6, 'min' => 1, 'max' => 48 ) );
		$this->add_control( 'category', array( 'label' => __( 'Categories', 'nexcode-light' ), 'type' => Controls_Manager::SELECT2, 'multiple' => true, 'options' => $cats, 'label_block' => true ) );
		$this->add_control( 'offset', array( 'label' => __( 'Offset', 'nexcode-light' ), 'type' => Controls_Manager::NUMBER, 'default' => 0, 'min' => 0 ) );
		$this->add_control(
			'orderby',
			array(
				'label'   => __( 'Order by', 'nexcode-light' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'date',
				'options' => array( 'date' => __( 'Date', 'nexcode-light' ), 'modified' => __( 'Last modified', 'nexcode-light' ), 'title' => __( 'Title', 'nexcode-light' ), 'comment_count' => __( 'Comments', 'nexcode-light' ), 'rand' => __( 'Random', 'nexcode-light' ) ),
			)
		);
		$this->add_control( 'order', array( 'label' => __( 'Order', 'nexcode-light' ), 'type' => Controls_Manager::SELECT, 'default' => 'DESC', 'options' => array( 'DESC' => __( 'Descending', 'nexcode-light' ), 'ASC' => __( 'Ascending', 'nexcode-light' ) ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'section_posts_style', array( 'label' => __( 'Typography', 'nexcode-light' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'title_color', array( 'label' => __( 'Title color', 'nexcode-light' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .v-post__title a' => 'color: {{VALUE}};' ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'title_typography', 'label' => __( 'Title', 'nexcode-light' ), 'selector' => '{{WRAPPER}} .v-post__title' ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'excerpt_typography', 'label' => __( 'Summary', 'nexcode-light' ), 'selector' => '{{WRAPPER}} .v-post__excerpt' ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$query_args = array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => max( 1, (int) $s['count'] ),
			'offset'              => max( 0, (int) $s['offset'] ),
			'orderby'             => $s['orderby'],
			'order'               => 'ASC' === $s['order'] ? 'ASC' : 'DESC',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		);
		if ( ! empty( $s['category'] ) ) {
			$query_args['category__in'] = array_map( 'absint', (array) $s['category'] );
		}

		nexcode_render_loop(
			new WP_Query( apply_filters( 'nexcode_posts_widget_query', $query_args, $s ) ),
			array(
				'layout'         => $s['layout'],
				'columns'        => (int) $s['columns'],
				'columns_tablet' => (int) $s['columns_tablet'],
				'columns_mobile' => (int) $s['columns_mobile'],
				'card_style'     => $s['card_style'],
				'ratio'          => $s['ratio'],
				'show_media'     => 'yes' === $s['show_media'],
				'meta'           => 'yes' === $s['meta'],
				'content'        => 'yes' === $s['excerpt'] ? 'excerpt' : 'none',
				'excerpt_length' => (int) $s['excerpt_length'],
				'footer'         => $s['readmore'] ? 'readmore' : 'none',
				'readmore'       => $s['readmore'],
				'title_tag'      => 'h3',
				'pagination'     => 'none',
			)
		);
	}
}

/* ---------------------------------------------------------------------------
 * Cart (WooCommerce)
 * ------------------------------------------------------------------------ */

class NexCode_Widget_Cart extends NexCode_Widget {

	public function get_name() {
		return 'nexcode-cart';
	}

	public function get_title() {
		return __( 'Cart Icon', 'nexcode-light' );
	}

	public function get_icon() {
		return 'eicon-cart';
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_cart', array( 'label' => __( 'Cart', 'nexcode-light' ) ) );
		$this->add_align_control( '.v-ecart' );
		$this->add_control( 'color', array( 'label' => __( 'Icon color', 'nexcode-light' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .v-cart' => 'color: {{VALUE}};' ) ) );
		$this->end_controls_section();
	}

	protected function render() {
		echo '<div class="v-ecart">';
		if ( function_exists( 'nexcode_cart_link' ) ) {
			echo nexcode_cart_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</div>';
	}
}
