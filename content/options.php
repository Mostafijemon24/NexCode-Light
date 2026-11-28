<?php
/**
 * Theme option definitions.
 *
 * Every option is declared once here. The customizer UI, the defaults used by
 * `nexcode_opt()` and the generated CSS are all derived from this file.
 *
 * Field keys:
 *   section, type, label, desc, default, choices
 *   when     array( option_id, value|array )  show only when another option matches
 *   var      CSS custom property to set on :root          (+ unit)
 *   css      list of array( selector, property[, unit] ) rules
 *   selector for `typo` fields: the selector the typography applies to
 *   parts    for `typo` fields: which sub controls to offer
 *   live     true to update the preview without a refresh (var/css fields)
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

$yes_no_inherit = array(
	''  => __( 'Theme default', 'nexcode-light' ),
	'1' => __( 'Show', 'nexcode-light' ),
	'0' => __( 'Hide', 'nexcode-light' ),
);

$sidebar_positions = array(
	'none'        => __( 'No sidebar', 'nexcode-light' ),
	'right'       => __( 'Right sidebar', 'nexcode-light' ),
	'left'        => __( 'Left sidebar', 'nexcode-light' ),
	'left-left'   => __( 'Two sidebars on the left', 'nexcode-light' ),
	'right-right' => __( 'Two sidebars on the right', 'nexcode-light' ),
	'left-right'  => __( 'One sidebar on each side', 'nexcode-light' ),
);

$sidebar_styles = array(
	'plain'  => __( 'Plain', 'nexcode-light' ),
	'border' => __( 'Divider line', 'nexcode-light' ),
	'boxed'  => __( 'Boxed widgets', 'nexcode-light' ),
);

$blog_layouts = array(
	'classic'    => __( 'Classic – large image on top', 'nexcode-light' ),
	'list'       => __( 'List – image left', 'nexcode-light' ),
	'list-right' => __( 'List – image right', 'nexcode-light' ),
	'zigzag'     => __( 'List – alternating sides', 'nexcode-light' ),
	'minimal'    => __( 'Minimal – text only', 'nexcode-light' ),
	'grid'       => __( 'Grid', 'nexcode-light' ),
	'masonry'    => __( 'Masonry', 'nexcode-light' ),
	'timeline'   => __( 'Timeline', 'nexcode-light' ),
	'land'       => __( 'Land – wide cover cards', 'nexcode-light' ),
	'tiles'      => __( 'Tiles – mosaic', 'nexcode-light' ),
);

$max_widths = array(
	''     => __( 'Site width', 'nexcode-light' ),
	'720'  => '720px',
	'860'  => '860px',
	'1000' => '1000px',
	'1400' => '1400px',
	'1600' => '1600px',
	'full' => __( 'Full width', 'nexcode-light' ),
);

$bg_sizes     = array( 'cover' => __( 'Cover', 'nexcode-light' ), 'contain' => __( 'Contain', 'nexcode-light' ), 'auto' => __( 'Original size', 'nexcode-light' ) );
$bg_repeats   = array( 'no-repeat' => __( 'No repeat', 'nexcode-light' ), 'repeat' => __( 'Tile', 'nexcode-light' ), 'repeat-x' => __( 'Tile horizontally', 'nexcode-light' ), 'repeat-y' => __( 'Tile vertically', 'nexcode-light' ) );
$bg_positions = array( 'center center' => __( 'Center', 'nexcode-light' ), 'center top' => __( 'Top', 'nexcode-light' ), 'center bottom' => __( 'Bottom', 'nexcode-light' ), 'left center' => __( 'Left', 'nexcode-light' ), 'right center' => __( 'Right', 'nexcode-light' ) );

$panels = array(
	'nexcode_general'    => __( 'General', 'nexcode-light' ),
	'nexcode_appearance' => __( 'Appearance', 'nexcode-light' ),
	'nexcode_header'     => __( 'Header', 'nexcode-light' ),
	'nexcode_blog'       => __( 'Blog', 'nexcode-light' ),
	'nexcode_page'       => __( 'Page', 'nexcode-light' ),
	'nexcode_footer'     => __( 'Footer', 'nexcode-light' ),
	'nexcode_extras'     => __( 'Extras', 'nexcode-light' ),
);

$sections = array(
	// General.
	'nexcode_layout'        => array( 'panel' => 'nexcode_general', 'title' => __( 'Site Layout', 'nexcode-light' ) ),
	'nexcode_typography'    => array( 'panel' => 'nexcode_general', 'title' => __( 'Typography', 'nexcode-light' ) ),
	'nexcode_logo'          => array( 'panel' => 'nexcode_general', 'title' => __( 'Logo', 'nexcode-light' ) ),
	'nexcode_preload'       => array( 'panel' => 'nexcode_general', 'title' => __( 'Preloader & Page Transition', 'nexcode-light' ) ),
	// Appearance.
	'nexcode_colors'        => array( 'panel' => 'nexcode_appearance', 'title' => __( 'Global Colors', 'nexcode-light' ) ),
	'nexcode_background'    => array( 'panel' => 'nexcode_appearance', 'title' => __( 'Site Background', 'nexcode-light' ) ),
	'nexcode_frame'         => array( 'panel' => 'nexcode_appearance', 'title' => __( 'Site Frame', 'nexcode-light' ) ),
	'nexcode_buttons'       => array( 'panel' => 'nexcode_appearance', 'title' => __( 'Buttons & Forms', 'nexcode-light' ) ),
	'nexcode_sidebars'      => array( 'panel' => 'nexcode_appearance', 'title' => __( 'Sidebars & Widgets', 'nexcode-light' ) ),
	'nexcode_pagination'    => array( 'panel' => 'nexcode_appearance', 'title' => __( 'Pagination', 'nexcode-light' ) ),
	// Header.
	'nexcode_header_source' => array( 'panel' => 'nexcode_header', 'title' => __( 'Header Builder', 'nexcode-light' ) ),
	'nexcode_header_layout' => array( 'panel' => 'nexcode_header', 'title' => __( 'Header Layout', 'nexcode-light' ) ),
	'nexcode_header_sticky' => array( 'panel' => 'nexcode_header', 'title' => __( 'Sticky & Overlay', 'nexcode-light' ) ),
	'nexcode_header_menu'   => array( 'panel' => 'nexcode_header', 'title' => __( 'Menu', 'nexcode-light' ) ),
	'nexcode_header_mobile' => array( 'panel' => 'nexcode_header', 'title' => __( 'Mobile Menu', 'nexcode-light' ) ),
	'nexcode_topbar'        => array( 'panel' => 'nexcode_header', 'title' => __( 'Top Bar', 'nexcode-light' ) ),
	'nexcode_socials'       => array( 'panel' => 'nexcode_header', 'title' => __( 'Social Profiles', 'nexcode-light' ) ),
	// Blog.
	'nexcode_blog_archive'  => array( 'panel' => 'nexcode_blog', 'title' => __( 'Blog Page', 'nexcode-light' ) ),
	'nexcode_blog_tax'      => array( 'panel' => 'nexcode_blog', 'title' => __( 'Category, Tag & Author', 'nexcode-light' ) ),
	'nexcode_blog_single'   => array( 'panel' => 'nexcode_blog', 'title' => __( 'Single Post', 'nexcode-light' ) ),
	'nexcode_blog_title'    => array( 'panel' => 'nexcode_blog', 'title' => __( 'Blog Title Bar', 'nexcode-light' ) ),
	'nexcode_post_title'    => array( 'panel' => 'nexcode_blog', 'title' => __( 'Single Post Title Bar', 'nexcode-light' ) ),
	'nexcode_comments'      => array( 'panel' => 'nexcode_blog', 'title' => __( 'Comments', 'nexcode-light' ) ),
	// Page.
	'nexcode_page_layout'   => array( 'panel' => 'nexcode_page', 'title' => __( 'Page Layout', 'nexcode-light' ) ),
	'nexcode_page_title'    => array( 'panel' => 'nexcode_page', 'title' => __( 'Page Title Bar', 'nexcode-light' ) ),
	'nexcode_404'           => array( 'panel' => 'nexcode_page', 'title' => __( '404 Page', 'nexcode-light' ) ),
	// Footer.
	'nexcode_footer_source' => array( 'panel' => 'nexcode_footer', 'title' => __( 'Footer Builder', 'nexcode-light' ) ),
	'nexcode_footer_widgets' => array( 'panel' => 'nexcode_footer', 'title' => __( 'Footer Widgets', 'nexcode-light' ) ),
	'nexcode_footer_bottom' => array( 'panel' => 'nexcode_footer', 'title' => __( 'Bottom Bar', 'nexcode-light' ) ),
	// Extras.
	'nexcode_gototop'       => array( 'panel' => 'nexcode_extras', 'title' => __( 'Go to Top Button', 'nexcode-light' ) ),
	'nexcode_breadcrumbs'   => array( 'panel' => 'nexcode_extras', 'title' => __( 'Breadcrumbs', 'nexcode-light' ) ),
	'nexcode_performance'   => array( 'panel' => 'nexcode_extras', 'title' => __( 'Performance', 'nexcode-light' ) ),
);

$f = array();

/* ---------------------------------------------------------------------------
 * General
 * ------------------------------------------------------------------------ */

$f['site_layout'] = array(
	'section' => 'nexcode_layout',
	'type'    => 'select',
	'label'   => __( 'Website layout', 'nexcode-light' ),
	'default' => 'wide',
	'choices' => array( 'wide' => __( 'Full width', 'nexcode-light' ), 'boxed' => __( 'Boxed', 'nexcode-light' ) ),
);
$f['site_width'] = array(
	'section' => 'nexcode_layout',
	'type'    => 'number',
	'label'   => __( 'Content width (px)', 'nexcode-light' ),
	'desc'    => __( 'Maximum width of the content container.', 'nexcode-light' ),
	'default' => 1200,
	'var'     => '--v-container',
	'unit'    => 'px',
	'live'    => true,
	'attrs'   => array( 'min' => 600, 'max' => 2400, 'step' => 10 ),
);
$f['boxed_width'] = array(
	'section' => 'nexcode_layout',
	'type'    => 'number',
	'label'   => __( 'Boxed layout width (px)', 'nexcode-light' ),
	'default' => 1320,
	'var'     => '--v-boxed',
	'unit'    => 'px',
	'when'    => array( 'site_layout', 'boxed' ),
);
$f['elementor_width_sync'] = array(
	'section' => 'nexcode_layout',
	'type'    => 'switch',
	'label'   => __( 'Use this width for Elementor containers', 'nexcode-light' ),
	'desc'    => __( 'Keeps Elementor boxed containers aligned with the theme container.', 'nexcode-light' ),
	'default' => 1,
);
$f['content_spacing'] = array(
	'section' => 'nexcode_layout',
	'type'    => 'number',
	'label'   => __( 'Space above and below content (px)', 'nexcode-light' ),
	'default' => 64,
	'var'     => '--v-content-gap',
	'unit'    => 'px',
	'live'    => true,
);

$f['typo_body'] = array(
	'section'  => 'nexcode_typography',
	'type'     => 'typo',
	'label'    => __( 'Body', 'nexcode-light' ),
	'selector' => 'body',
	'vars'     => array( 'family' => '--v-font', 'size' => '--v-font-size', 'lh' => '--v-lh', 'color' => '--v-text' ),
);
$f['typo_headings'] = array(
	'section'  => 'nexcode_typography',
	'type'     => 'typo',
	'label'    => __( 'All headings', 'nexcode-light' ),
	'selector' => 'h1,h2,h3,h4,h5,h6',
	'parts'    => array( 'family', 'weight', 'lh', 'ls', 'transform', 'color' ),
	'vars'     => array( 'family' => '--v-font-heading', 'weight' => '--v-heading-weight', 'color' => '--v-heading' ),
);
foreach ( array( 1, 2, 3, 4, 5 ) as $n ) {
	$f[ 'typo_h' . $n ] = array(
		'section'  => 'nexcode_typography',
		'type'     => 'typo',
		/* translators: %d: heading level */
		'label'    => sprintf( __( 'Heading %d', 'nexcode-light' ), $n ),
		'selector' => 'h' . $n . ',.h' . $n,
		'parts'    => array( 'size', 'weight', 'lh', 'ls' ),
	);
}

$f['logo_width'] = array(
	'section' => 'nexcode_logo',
	'type'    => 'number',
	'label'   => __( 'Logo width (px)', 'nexcode-light' ),
	'desc'    => __( 'Upload the logo in Site Identity. Leave empty for the natural size.', 'nexcode-light' ),
	'default' => '',
	'var'     => '--v-logo-w',
	'unit'    => 'px',
	'live'    => true,
);
$f['logo_max_height'] = array(
	'section' => 'nexcode_logo',
	'type'    => 'number',
	'label'   => __( 'Logo max height (px)', 'nexcode-light' ),
	'default' => 48,
	'var'     => '--v-logo-h',
	'unit'    => 'px',
	'live'    => true,
);
$f['logo_alt'] = array(
	'section' => 'nexcode_logo',
	'type'    => 'image',
	'label'   => __( 'Alternate logo', 'nexcode-light' ),
	'desc'    => __( 'Used on overlay (transparent) headers with light text.', 'nexcode-light' ),
	'default' => '',
);
$f['logo_show_title'] = array(
	'section' => 'nexcode_logo',
	'type'    => 'switch',
	'label'   => __( 'Show site title when no logo is set', 'nexcode-light' ),
	'default' => 1,
);
$f['logo_show_tagline'] = array(
	'section' => 'nexcode_logo',
	'type'    => 'switch',
	'label'   => __( 'Show tagline next to the title', 'nexcode-light' ),
	'default' => 0,
);

$f['preloader'] = array(
	'section' => 'nexcode_preload',
	'type'    => 'switch',
	'label'   => __( 'Enable page preloader', 'nexcode-light' ),
	'default' => 0,
);
$f['preloader_style'] = array(
	'section' => 'nexcode_preload',
	'type'    => 'select',
	'label'   => __( 'Preloader style', 'nexcode-light' ),
	'default' => 'spinner',
	'choices' => array( 'spinner' => __( 'Spinner', 'nexcode-light' ), 'bar' => __( 'Progress bar', 'nexcode-light' ), 'dots' => __( 'Dots', 'nexcode-light' ), 'logo' => __( 'Pulsing logo', 'nexcode-light' ) ),
	'when'    => array( 'preloader', 1 ),
);
$f['preloader_color'] = array(
	'section' => 'nexcode_preload',
	'type'    => 'color',
	'label'   => __( 'Preloader color', 'nexcode-light' ),
	'default' => '',
	'var'     => '--v-preloader',
	'when'    => array( 'preloader', 1 ),
);
$f['preloader_bg'] = array(
	'section' => 'nexcode_preload',
	'type'    => 'color',
	'label'   => __( 'Preloader background', 'nexcode-light' ),
	'default' => '',
	'var'     => '--v-preloader-bg',
	'when'    => array( 'preloader', 1 ),
);
$f['page_transition'] = array(
	'section' => 'nexcode_preload',
	'type'    => 'select',
	'label'   => __( 'Page transition', 'nexcode-light' ),
	'desc'    => __( 'A short CSS animation when a page opens. Uses native view transitions where the browser supports them.', 'nexcode-light' ),
	'default' => 'none',
	'choices' => array( 'none' => __( 'None', 'nexcode-light' ), 'fade' => __( 'Fade', 'nexcode-light' ), 'slide-up' => __( 'Slide up', 'nexcode-light' ) ),
);

/* ---------------------------------------------------------------------------
 * Appearance
 * ------------------------------------------------------------------------ */

$colors = array(
	'color_primary'       => array( __( 'Primary', 'nexcode-light' ), '#e8532b', '--v-primary' ),
	'color_primary_hover' => array( __( 'Primary – hover', 'nexcode-light' ), '#c9401c', '--v-primary-hover' ),
	'color_secondary'     => array( __( 'Secondary', 'nexcode-light' ), '#14213d', '--v-secondary' ),
	'color_heading'       => array( __( 'Headings', 'nexcode-light' ), '#111827', '--v-heading' ),
	'color_text'          => array( __( 'Body text', 'nexcode-light' ), '#4b5563', '--v-text' ),
	'color_muted'         => array( __( 'Muted text', 'nexcode-light' ), '#6b7280', '--v-muted' ),
	'color_link'          => array( __( 'Links', 'nexcode-light' ), '#e8532b', '--v-link' ),
	'color_link_hover'    => array( __( 'Links – hover', 'nexcode-light' ), '#c9401c', '--v-link-hover' ),
	'color_border'        => array( __( 'Borders', 'nexcode-light' ), '#e5e7eb', '--v-border' ),
	'color_surface'       => array( __( 'Content background', 'nexcode-light' ), '#ffffff', '--v-surface' ),
	'color_surface_alt'   => array( __( 'Alternate background', 'nexcode-light' ), '#f6f5f2', '--v-surface-alt' ),
);
foreach ( $colors as $id => $c ) {
	$f[ $id ] = array(
		'section' => 'nexcode_colors',
		'type'    => 'color',
		'label'   => $c[0],
		'default' => $c[1],
		'var'     => $c[2],
		'live'    => true,
	);
}
$f['elementor_color_sync'] = array(
	'section' => 'nexcode_colors',
	'type'    => 'switch',
	'label'   => __( 'Push these colors to Elementor global colors', 'nexcode-light' ),
	'desc'    => __( 'On save, Primary, Secondary, Text and Accent in the Elementor site settings are updated to match.', 'nexcode-light' ),
	'default' => 0,
);

$f['body_bg_color'] = array(
	'section' => 'nexcode_background',
	'type'    => 'color',
	'label'   => __( 'Background color', 'nexcode-light' ),
	'desc'    => __( 'Visible around the content in the boxed layout.', 'nexcode-light' ),
	'default' => '',
	'var'     => '--v-body-bg',
	'live'    => true,
);
$f['body_bg_image'] = array(
	'section' => 'nexcode_background',
	'type'    => 'image',
	'label'   => __( 'Background image', 'nexcode-light' ),
	'default' => '',
);
$f['body_bg_size'] = array( 'section' => 'nexcode_background', 'type' => 'select', 'label' => __( 'Background size', 'nexcode-light' ), 'default' => 'cover', 'choices' => $bg_sizes );
$f['body_bg_repeat'] = array( 'section' => 'nexcode_background', 'type' => 'select', 'label' => __( 'Background repeat', 'nexcode-light' ), 'default' => 'no-repeat', 'choices' => $bg_repeats );
$f['body_bg_position'] = array( 'section' => 'nexcode_background', 'type' => 'select', 'label' => __( 'Background position', 'nexcode-light' ), 'default' => 'center center', 'choices' => $bg_positions );
$f['body_bg_fixed'] = array( 'section' => 'nexcode_background', 'type' => 'switch', 'label' => __( 'Fixed background', 'nexcode-light' ), 'default' => 0 );
$f['toolbar_color'] = array(
	'section' => 'nexcode_background',
	'type'    => 'color',
	'label'   => __( 'Mobile browser address bar color', 'nexcode-light' ),
	'default' => '',
);

$f['frame'] = array( 'section' => 'nexcode_frame', 'type' => 'switch', 'label' => __( 'Enable site frame', 'nexcode-light' ), 'desc' => __( 'A fixed border around the browser window.', 'nexcode-light' ), 'default' => 0 );
$f['frame_color'] = array( 'section' => 'nexcode_frame', 'type' => 'color', 'label' => __( 'Frame color', 'nexcode-light' ), 'default' => '#111827', 'var' => '--v-frame', 'when' => array( 'frame', 1 ), 'live' => true );
$f['frame_width'] = array( 'section' => 'nexcode_frame', 'type' => 'number', 'label' => __( 'Frame thickness (px)', 'nexcode-light' ), 'default' => 14, 'var' => '--v-frame-w', 'unit' => 'px', 'when' => array( 'frame', 1 ), 'live' => true );

$f['button_style'] = array(
	'section' => 'nexcode_buttons',
	'type'    => 'select',
	'label'   => __( 'Button style', 'nexcode-light' ),
	'default' => 'fill',
	'choices' => array( 'fill' => __( 'Filled', 'nexcode-light' ), 'outline' => __( 'Outline', 'nexcode-light' ) ),
);
$f['button_radius'] = array( 'section' => 'nexcode_buttons', 'type' => 'number', 'label' => __( 'Button corner radius (px)', 'nexcode-light' ), 'default' => 8, 'var' => '--v-btn-radius', 'unit' => 'px', 'live' => true );
$f['typo_button'] = array( 'section' => 'nexcode_buttons', 'type' => 'typo', 'label' => __( 'Button text', 'nexcode-light' ), 'selector' => '.v-btn,button,input[type=submit],.wp-block-button__link', 'parts' => array( 'family', 'weight', 'size', 'ls', 'transform' ) );
$f['form_skin'] = array(
	'section' => 'nexcode_buttons',
	'type'    => 'select',
	'label'   => __( 'Form field style', 'nexcode-light' ),
	'default' => 'outline',
	'choices' => array( 'outline' => __( 'Outlined', 'nexcode-light' ), 'filled' => __( 'Filled', 'nexcode-light' ), 'underline' => __( 'Underlined', 'nexcode-light' ) ),
);
$f['input_radius'] = array( 'section' => 'nexcode_buttons', 'type' => 'number', 'label' => __( 'Field corner radius (px)', 'nexcode-light' ), 'default' => 8, 'var' => '--v-input-radius', 'unit' => 'px', 'live' => true );

$f['sidebar_width'] = array( 'section' => 'nexcode_sidebars', 'type' => 'number', 'label' => __( 'Sidebar width (px)', 'nexcode-light' ), 'default' => 300, 'var' => '--v-sidebar', 'unit' => 'px', 'live' => true );
$f['sidebar_gap'] = array( 'section' => 'nexcode_sidebars', 'type' => 'number', 'label' => __( 'Gap between content and sidebar (px)', 'nexcode-light' ), 'default' => 56, 'var' => '--v-sidebar-gap', 'unit' => 'px', 'live' => true );
$f['sidebar_sticky'] = array( 'section' => 'nexcode_sidebars', 'type' => 'switch', 'label' => __( 'Sticky sidebar', 'nexcode-light' ), 'default' => 0 );
$f['sidebar_title_style'] = array(
	'section' => 'nexcode_sidebars',
	'type'    => 'select',
	'label'   => __( 'Widget title style', 'nexcode-light' ),
	'default' => 'plain',
	'choices' => array( 'plain' => __( 'Plain', 'nexcode-light' ), 'underline' => __( 'Underlined', 'nexcode-light' ), 'accent' => __( 'Accent bar', 'nexcode-light' ) ),
);
$f['sidebar_toggle'] = array( 'section' => 'nexcode_sidebars', 'type' => 'switch', 'label' => __( 'Collapsible widgets', 'nexcode-light' ), 'desc' => __( 'Widget titles toggle their content.', 'nexcode-light' ), 'default' => 0 );
$f['sidebar_expanded'] = array( 'section' => 'nexcode_sidebars', 'type' => 'switch', 'label' => __( 'Start expanded', 'nexcode-light' ), 'default' => 1, 'when' => array( 'sidebar_toggle', 1 ) );
$f['typo_widget_title'] = array( 'section' => 'nexcode_sidebars', 'type' => 'typo', 'label' => __( 'Widget title', 'nexcode-light' ), 'selector' => '.v-sidebar .widget-title', 'parts' => array( 'family', 'weight', 'size', 'ls', 'transform', 'color' ) );
$f['typo_widget'] = array( 'section' => 'nexcode_sidebars', 'type' => 'typo', 'label' => __( 'Widget text', 'nexcode-light' ), 'selector' => '.v-sidebar', 'parts' => array( 'size', 'lh', 'color' ) );

$f['pagination_skin'] = array(
	'section' => 'nexcode_pagination',
	'type'    => 'select',
	'label'   => __( 'Pagination style', 'nexcode-light' ),
	'default' => 'boxed',
	'choices' => array( 'boxed' => __( 'Boxed', 'nexcode-light' ), 'round' => __( 'Round', 'nexcode-light' ), 'minimal' => __( 'Minimal', 'nexcode-light' ) ),
);
$f['typo_pagination'] = array( 'section' => 'nexcode_pagination', 'type' => 'typo', 'label' => __( 'Pagination text', 'nexcode-light' ), 'selector' => '.v-pagination', 'parts' => array( 'family', 'weight', 'size', 'color' ) );

/* ---------------------------------------------------------------------------
 * Header
 * ------------------------------------------------------------------------ */

$f['header_source'] = array(
	'section' => 'nexcode_header_source',
	'type'    => 'template',
	'kind'    => 'header',
	'label'   => __( 'Header', 'nexcode-light' ),
	'desc'    => __( 'Use the built in header, or pick a header you designed with Elementor (Appearance → NexCode Light → Header & Footer Builder).', 'nexcode-light' ),
	'default' => 'theme',
);

$f['header_layout'] = array(
	'section' => 'nexcode_header_layout',
	'type'    => 'select',
	'label'   => __( 'Header layout', 'nexcode-light' ),
	'default' => 'logo-left',
	'choices' => array(
		'logo-left'          => __( 'Logo left, menu right', 'nexcode-light' ),
		'logo-left-burger'   => __( 'Logo left, burger menu right', 'nexcode-light' ),
		'logo-right'         => __( 'Logo right, menu left', 'nexcode-light' ),
		'logo-right-burger'  => __( 'Logo right, burger menu left', 'nexcode-light' ),
		'logo-center'        => __( 'Logo centered on top, menu below', 'nexcode-light' ),
		'logo-top-left'      => __( 'Logo left on top, menu below', 'nexcode-light' ),
		'menu-center'        => __( 'Logo left, menu centered', 'nexcode-light' ),
		'logo-left-message'  => __( 'Logo left, message and burger right', 'nexcode-light' ),
		'vertical'           => __( 'Vertical side header', 'nexcode-light' ),
	),
);
$f['header_width'] = array( 'section' => 'nexcode_header_layout', 'type' => 'select', 'label' => __( 'Header width', 'nexcode-light' ), 'default' => 'boxed', 'choices' => array( 'boxed' => __( 'Boxed', 'nexcode-light' ), 'full' => __( 'Full width', 'nexcode-light' ) ) );
$f['header_height'] = array( 'section' => 'nexcode_header_layout', 'type' => 'number', 'label' => __( 'Header height (px)', 'nexcode-light' ), 'default' => 80, 'var' => '--v-header-h', 'unit' => 'px', 'live' => true );
$f['header_bg'] = array( 'section' => 'nexcode_header_layout', 'type' => 'color', 'label' => __( 'Header background', 'nexcode-light' ), 'default' => '', 'var' => '--v-header-bg', 'live' => true );
$f['header_color'] = array( 'section' => 'nexcode_header_layout', 'type' => 'color', 'label' => __( 'Header text and menu color', 'nexcode-light' ), 'default' => '', 'var' => '--v-header-color', 'live' => true );
$f['header_accent'] = array( 'section' => 'nexcode_header_layout', 'type' => 'color', 'label' => __( 'Menu hover and active color', 'nexcode-light' ), 'default' => '', 'var' => '--v-header-accent', 'live' => true );
$f['header_border'] = array( 'section' => 'nexcode_header_layout', 'type' => 'select', 'label' => __( 'Bottom edge', 'nexcode-light' ), 'default' => 'border', 'choices' => array( 'none' => __( 'None', 'nexcode-light' ), 'border' => __( 'Border', 'nexcode-light' ), 'shadow' => __( 'Shadow', 'nexcode-light' ) ) );
$f['header_search'] = array( 'section' => 'nexcode_header_layout', 'type' => 'switch', 'label' => __( 'Search button', 'nexcode-light' ), 'default' => 1 );
$f['header_search_style'] = array( 'section' => 'nexcode_header_layout', 'type' => 'select', 'label' => __( 'Search style', 'nexcode-light' ), 'default' => 'overlay', 'choices' => array( 'overlay' => __( 'Fullscreen overlay', 'nexcode-light' ), 'dropdown' => __( 'Dropdown field', 'nexcode-light' ) ), 'when' => array( 'header_search', 1 ) );
$f['header_socials'] = array( 'section' => 'nexcode_header_layout', 'type' => 'switch', 'label' => __( 'Social icons', 'nexcode-light' ), 'default' => 0 );
$f['header_cart'] = array( 'section' => 'nexcode_header_layout', 'type' => 'switch', 'label' => __( 'Cart icon (WooCommerce)', 'nexcode-light' ), 'default' => 1 );
$f['header_account'] = array( 'section' => 'nexcode_header_layout', 'type' => 'switch', 'label' => __( 'My account icon (WooCommerce)', 'nexcode-light' ), 'default' => 0 );
$f['header_button_text'] = array( 'section' => 'nexcode_header_layout', 'type' => 'text', 'label' => __( 'Call to action button text', 'nexcode-light' ), 'desc' => __( 'Leave empty to hide the button.', 'nexcode-light' ), 'default' => '' );
$f['header_button_url'] = array( 'section' => 'nexcode_header_layout', 'type' => 'url', 'label' => __( 'Call to action button link', 'nexcode-light' ), 'default' => '' );
$f['header_message'] = array( 'section' => 'nexcode_header_layout', 'type' => 'textarea', 'label' => __( 'Header message', 'nexcode-light' ), 'desc' => __( 'Shown by the "message" header layout. Basic HTML allowed.', 'nexcode-light' ), 'default' => '', 'when' => array( 'header_layout', 'logo-left-message' ) );
$f['vertical_header_bg'] = array( 'section' => 'nexcode_header_layout', 'type' => 'color', 'label' => __( 'Vertical header background', 'nexcode-light' ), 'default' => '', 'var' => '--v-vheader-bg', 'when' => array( 'header_layout', 'vertical' ) );
$f['vertical_header_align'] = array( 'section' => 'nexcode_header_layout', 'type' => 'select', 'label' => __( 'Vertical header alignment', 'nexcode-light' ), 'default' => 'left', 'choices' => array( 'left' => __( 'Left', 'nexcode-light' ), 'center' => __( 'Center', 'nexcode-light' ) ), 'when' => array( 'header_layout', 'vertical' ) );

$f['header_sticky'] = array(
	'section' => 'nexcode_header_sticky',
	'type'    => 'select',
	'label'   => __( 'Sticky header', 'nexcode-light' ),
	'desc'    => __( 'Also applies to headers built with Elementor.', 'nexcode-light' ),
	'default' => 'none',
	'choices' => array( 'none' => __( 'Off', 'nexcode-light' ), 'always' => __( 'Always visible', 'nexcode-light' ), 'smart' => __( 'Show when scrolling up', 'nexcode-light' ) ),
);
$f['header_sticky_height'] = array( 'section' => 'nexcode_header_sticky', 'type' => 'number', 'label' => __( 'Sticky header height (px)', 'nexcode-light' ), 'default' => 64, 'var' => '--v-header-sticky-h', 'unit' => 'px' );
$f['header_sticky_bg'] = array( 'section' => 'nexcode_header_sticky', 'type' => 'color', 'label' => __( 'Sticky header background', 'nexcode-light' ), 'default' => '', 'var' => '--v-header-sticky-bg' );
$f['header_sticky_logo_scale'] = array( 'section' => 'nexcode_header_sticky', 'type' => 'switch', 'label' => __( 'Shrink the logo when sticky', 'nexcode-light' ), 'default' => 1 );
$f['header_overlay'] = array( 'section' => 'nexcode_header_sticky', 'type' => 'switch', 'label' => __( 'Overlay header', 'nexcode-light' ), 'desc' => __( 'The header sits transparently on top of the page. Can be changed per page.', 'nexcode-light' ), 'default' => 0 );
$f['header_overlay_scheme'] = array( 'section' => 'nexcode_header_sticky', 'type' => 'select', 'label' => __( 'Overlay header text', 'nexcode-light' ), 'default' => 'light', 'choices' => array( 'light' => __( 'Light text (for dark backgrounds)', 'nexcode-light' ), 'dark' => __( 'Dark text (for light backgrounds)', 'nexcode-light' ) ) );

$f['menu_hover'] = array( 'section' => 'nexcode_header_menu', 'type' => 'select', 'label' => __( 'Menu item hover effect', 'nexcode-light' ), 'default' => 'color', 'choices' => array( 'color' => __( 'Color change', 'nexcode-light' ), 'underline' => __( 'Underline', 'nexcode-light' ), 'pill' => __( 'Pill background', 'nexcode-light' ) ) );
$f['menu_gap'] = array( 'section' => 'nexcode_header_menu', 'type' => 'number', 'label' => __( 'Space between menu items (px)', 'nexcode-light' ), 'default' => 30, 'var' => '--v-menu-gap', 'unit' => 'px', 'live' => true );
$f['menu_splitter'] = array( 'section' => 'nexcode_header_menu', 'type' => 'switch', 'label' => __( 'Divider between menu items', 'nexcode-light' ), 'default' => 0 );
$f['submenu_indicator'] = array( 'section' => 'nexcode_header_menu', 'type' => 'switch', 'label' => __( 'Submenu arrow', 'nexcode-light' ), 'default' => 1 );
$f['submenu_skin'] = array( 'section' => 'nexcode_header_menu', 'type' => 'select', 'label' => __( 'Submenu skin', 'nexcode-light' ), 'default' => 'light', 'choices' => array( 'light' => __( 'Light with shadow', 'nexcode-light' ), 'bordered' => __( 'Light with border', 'nexcode-light' ), 'dark' => __( 'Dark', 'nexcode-light' ), 'accent' => __( 'Accent top line', 'nexcode-light' ) ) );
$f['submenu_effect'] = array( 'section' => 'nexcode_header_menu', 'type' => 'select', 'label' => __( 'Submenu animation', 'nexcode-light' ), 'default' => 'slide', 'choices' => array( 'none' => __( 'None', 'nexcode-light' ), 'fade' => __( 'Fade', 'nexcode-light' ), 'slide' => __( 'Slide up', 'nexcode-light' ) ) );
$f['submenu_width'] = array( 'section' => 'nexcode_header_menu', 'type' => 'number', 'label' => __( 'Submenu width (px)', 'nexcode-light' ), 'default' => 220, 'var' => '--v-submenu-w', 'unit' => 'px' );
$f['typo_menu'] = array( 'section' => 'nexcode_header_menu', 'type' => 'typo', 'label' => __( 'Menu', 'nexcode-light' ), 'selector' => '.v-menu > li > a', 'parts' => array( 'family', 'weight', 'size', 'ls', 'transform' ) );
$f['typo_submenu'] = array( 'section' => 'nexcode_header_menu', 'type' => 'typo', 'label' => __( 'Submenu', 'nexcode-light' ), 'selector' => '.v-menu .sub-menu a', 'parts' => array( 'family', 'weight', 'size', 'ls', 'transform' ) );
$f['typo_site_title'] = array( 'section' => 'nexcode_header_menu', 'type' => 'typo', 'label' => __( 'Site title (text logo)', 'nexcode-light' ), 'selector' => '.v-logo__title', 'parts' => array( 'family', 'weight', 'size', 'ls', 'transform', 'color' ) );

$f['mobile_breakpoint'] = array( 'section' => 'nexcode_header_mobile', 'type' => 'select', 'label' => __( 'Switch to the mobile menu below', 'nexcode-light' ), 'default' => '1024', 'choices' => array( '1280' => '1280px', '1024' => '1024px', '880' => '880px', '768' => '768px' ) );
$f['mobile_menu_type'] = array( 'section' => 'nexcode_header_mobile', 'type' => 'select', 'label' => __( 'Mobile menu type', 'nexcode-light' ), 'default' => 'offcanvas', 'choices' => array( 'dropdown' => __( 'Dropdown under the header', 'nexcode-light' ), 'offcanvas' => __( 'Off-canvas panel', 'nexcode-light' ), 'fullscreen' => __( 'Fullscreen overlay', 'nexcode-light' ) ) );
$f['offcanvas_side'] = array( 'section' => 'nexcode_header_mobile', 'type' => 'select', 'label' => __( 'Off-canvas side', 'nexcode-light' ), 'default' => 'right', 'choices' => array( 'left' => __( 'Left', 'nexcode-light' ), 'right' => __( 'Right', 'nexcode-light' ) ), 'when' => array( 'mobile_menu_type', 'offcanvas' ) );
$f['burger_style'] = array( 'section' => 'nexcode_header_mobile', 'type' => 'select', 'label' => __( 'Burger button style', 'nexcode-light' ), 'default' => 'lines', 'choices' => array( 'lines' => __( 'Three lines', 'nexcode-light' ), 'short' => __( 'Staggered lines', 'nexcode-light' ), 'two' => __( 'Two lines', 'nexcode-light' ), 'label' => __( 'Lines with "Menu" label', 'nexcode-light' ) ) );
$f['mobile_menu_bg'] = array( 'section' => 'nexcode_header_mobile', 'type' => 'color', 'label' => __( 'Mobile menu background', 'nexcode-light' ), 'default' => '', 'var' => '--v-mmenu-bg' );
$f['mobile_menu_color'] = array( 'section' => 'nexcode_header_mobile', 'type' => 'color', 'label' => __( 'Mobile menu text color', 'nexcode-light' ), 'default' => '', 'var' => '--v-mmenu-color' );
$f['mobile_menu_socials'] = array( 'section' => 'nexcode_header_mobile', 'type' => 'switch', 'label' => __( 'Social icons in the mobile menu', 'nexcode-light' ), 'default' => 1 );

$f['topbar'] = array( 'section' => 'nexcode_topbar', 'type' => 'switch', 'label' => __( 'Show top bar', 'nexcode-light' ), 'default' => 0 );
$f['topbar_layout'] = array(
	'section' => 'nexcode_topbar',
	'type'    => 'select',
	'label'   => __( 'Top bar layout', 'nexcode-light' ),
	'default' => 'message-menu',
	'choices' => array(
		'message-menu'    => __( 'Message left, menu right', 'nexcode-light' ),
		'message-socials' => __( 'Message left, social icons right', 'nexcode-light' ),
		'menu-socials'    => __( 'Menu left, social icons right', 'nexcode-light' ),
		'messages'        => __( 'Message left, second message right', 'nexcode-light' ),
		'center'          => __( 'Centered message', 'nexcode-light' ),
	),
	'when'    => array( 'topbar', 1 ),
);
$f['topbar_message'] = array( 'section' => 'nexcode_topbar', 'type' => 'textarea', 'label' => __( 'Message', 'nexcode-light' ), 'desc' => __( 'Basic HTML allowed. Tokens: {year}, {site}.', 'nexcode-light' ), 'default' => '', 'when' => array( 'topbar', 1 ) );
$f['topbar_message2'] = array( 'section' => 'nexcode_topbar', 'type' => 'textarea', 'label' => __( 'Second message', 'nexcode-light' ), 'default' => '', 'when' => array( 'topbar', 1 ) );
$f['topbar_bg'] = array( 'section' => 'nexcode_topbar', 'type' => 'color', 'label' => __( 'Background color', 'nexcode-light' ), 'default' => '', 'var' => '--v-topbar-bg', 'when' => array( 'topbar', 1 ), 'live' => true );
$f['topbar_color'] = array( 'section' => 'nexcode_topbar', 'type' => 'color', 'label' => __( 'Text color', 'nexcode-light' ), 'default' => '', 'var' => '--v-topbar-color', 'when' => array( 'topbar', 1 ), 'live' => true );
$f['topbar_hide_mobile'] = array( 'section' => 'nexcode_topbar', 'type' => 'switch', 'label' => __( 'Hide on phones', 'nexcode-light' ), 'default' => 1, 'when' => array( 'topbar', 1 ) );
$f['typo_topbar'] = array( 'section' => 'nexcode_topbar', 'type' => 'typo', 'label' => __( 'Top bar text', 'nexcode-light' ), 'selector' => '.v-topbar', 'parts' => array( 'family', 'weight', 'size', 'ls', 'transform' ) );

foreach ( nexcode_social_networks() as $key => $label ) {
	$f[ 'social_' . $key ] = array( 'section' => 'nexcode_socials', 'type' => 'url', 'label' => $label, 'default' => '' );
}
$f['socials_new_tab'] = array( 'section' => 'nexcode_socials', 'type' => 'switch', 'label' => __( 'Open in a new tab', 'nexcode-light' ), 'default' => 1 );
$f['socials_hide_tablet'] = array( 'section' => 'nexcode_socials', 'type' => 'switch', 'label' => __( 'Hide header socials on tablets', 'nexcode-light' ), 'default' => 0 );
$f['socials_hide_mobile'] = array( 'section' => 'nexcode_socials', 'type' => 'switch', 'label' => __( 'Hide header socials on phones', 'nexcode-light' ), 'default' => 1 );

/* ---------------------------------------------------------------------------
 * Blog
 * ------------------------------------------------------------------------ */

$f['blog_layout'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'select', 'label' => __( 'Blog template', 'nexcode-light' ), 'default' => 'classic', 'choices' => $blog_layouts );
$f['blog_columns'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'select', 'label' => __( 'Columns', 'nexcode-light' ), 'default' => '3', 'choices' => array( '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5' ), 'when' => array( 'blog_layout', array( 'grid', 'masonry', 'land', 'tiles' ) ) );
$f['blog_columns_tablet'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'select', 'label' => __( 'Columns on tablets', 'nexcode-light' ), 'default' => '2', 'choices' => array( '1' => '1', '2' => '2', '3' => '3' ), 'when' => array( 'blog_layout', array( 'grid', 'masonry', 'land', 'tiles' ) ) );
$f['blog_columns_mobile'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'select', 'label' => __( 'Columns on phones', 'nexcode-light' ), 'default' => '1', 'choices' => array( '1' => '1', '2' => '2' ), 'when' => array( 'blog_layout', array( 'grid', 'masonry', 'land', 'tiles' ) ) );
$f['blog_card_style'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'select', 'label' => __( 'Card style', 'nexcode-light' ), 'default' => 'plain', 'choices' => array( 'plain' => __( 'Plain', 'nexcode-light' ), 'boxed' => __( 'Boxed', 'nexcode-light' ) ), 'when' => array( 'blog_layout', array( 'grid', 'masonry' ) ) );
$f['blog_timeline_align'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'select', 'label' => __( 'Timeline alignment', 'nexcode-light' ), 'default' => 'center', 'choices' => array( 'center' => __( 'Center', 'nexcode-light' ), 'left' => __( 'Left', 'nexcode-light' ), 'right' => __( 'Right', 'nexcode-light' ) ), 'when' => array( 'blog_layout', 'timeline' ) );
$f['blog_sidebar_position'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'select', 'label' => __( 'Sidebar position', 'nexcode-light' ), 'default' => 'right', 'choices' => $sidebar_positions );
$f['blog_sidebar_style'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'select', 'label' => __( 'Sidebar style', 'nexcode-light' ), 'default' => 'plain', 'choices' => $sidebar_styles );
$f['blog_max_width'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'select', 'label' => __( 'Custom max width', 'nexcode-light' ), 'default' => '', 'choices' => $max_widths );
$f['blog_show_media'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'switch', 'label' => __( 'Show featured image', 'nexcode-light' ), 'default' => 1 );
$f['blog_image_ratio'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'select', 'label' => __( 'Image aspect ratio', 'nexcode-light' ), 'default' => '16/9', 'choices' => array( 'auto' => __( 'Original', 'nexcode-light' ), '16/9' => '16:9', '3/2' => '3:2', '4/3' => '4:3', '1/1' => '1:1', '3/4' => '3:4', '21/9' => '21:9' ) );
$f['blog_exclude_no_media'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'switch', 'label' => __( 'Exclude posts without a featured image', 'nexcode-light' ), 'default' => 0 );
$f['blog_meta'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'switch', 'label' => __( 'Show post info', 'nexcode-light' ), 'default' => 1 );
$f['blog_meta_position'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'select', 'label' => __( 'Post info position', 'nexcode-light' ), 'default' => 'after-title', 'choices' => array( 'before-title' => __( 'Before the title', 'nexcode-light' ), 'after-title' => __( 'After the title', 'nexcode-light' ) ), 'when' => array( 'blog_meta', 1 ) );
$f['blog_meta_date'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'switch', 'label' => __( 'Date', 'nexcode-light' ), 'default' => 1, 'when' => array( 'blog_meta', 1 ) );
$f['blog_meta_author'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'switch', 'label' => __( 'Author', 'nexcode-light' ), 'default' => 1, 'when' => array( 'blog_meta', 1 ) );
$f['blog_meta_categories'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'switch', 'label' => __( 'Categories', 'nexcode-light' ), 'default' => 1, 'when' => array( 'blog_meta', 1 ) );
$f['blog_meta_comments'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'switch', 'label' => __( 'Comment count', 'nexcode-light' ), 'default' => 0, 'when' => array( 'blog_meta', 1 ) );
$f['blog_content'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'select', 'label' => __( 'Content on the listing', 'nexcode-light' ), 'default' => 'excerpt', 'choices' => array( 'excerpt' => __( 'Summary', 'nexcode-light' ), 'full' => __( 'Full content', 'nexcode-light' ), 'none' => __( 'None', 'nexcode-light' ) ) );
$f['blog_excerpt_length'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'number', 'label' => __( 'Summary length (words)', 'nexcode-light' ), 'default' => 28, 'when' => array( 'blog_content', 'excerpt' ) );
$f['blog_footer'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'select', 'label' => __( 'Card footer', 'nexcode-light' ), 'default' => 'readmore', 'choices' => array( 'readmore' => __( 'Read more link', 'nexcode-light' ), 'author' => __( 'Author with avatar', 'nexcode-light' ), 'none' => __( 'Nothing', 'nexcode-light' ) ) );
$f['blog_readmore_text'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'text', 'label' => __( 'Read more text', 'nexcode-light' ), 'default' => __( 'Read more', 'nexcode-light' ), 'when' => array( 'blog_footer', 'readmore' ) );
$f['blog_pagination'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'select', 'label' => __( 'Load more type', 'nexcode-light' ), 'default' => 'numbers', 'choices' => array( 'numbers' => __( 'Page numbers', 'nexcode-light' ), 'prev-next' => __( 'Older / Newer links', 'nexcode-light' ), 'button' => __( 'Load more button', 'nexcode-light' ), 'infinite' => __( 'Infinite scroll', 'nexcode-light' ) ) );
$f['typo_card_title'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'typo', 'label' => __( 'Post title on listings', 'nexcode-light' ), 'selector' => '.v-post__title', 'parts' => array( 'family', 'weight', 'size', 'lh', 'ls', 'transform', 'color' ) );
$f['typo_card_meta'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'typo', 'label' => __( 'Post info', 'nexcode-light' ), 'selector' => '.v-meta', 'parts' => array( 'family', 'weight', 'size', 'transform', 'color' ) );
$f['typo_card_excerpt'] = array( 'section' => 'nexcode_blog_archive', 'type' => 'typo', 'label' => __( 'Summary text', 'nexcode-light' ), 'selector' => '.v-post__excerpt', 'parts' => array( 'size', 'lh', 'color' ) );

$f['tax_layout'] = array( 'section' => 'nexcode_blog_tax', 'type' => 'select', 'label' => __( 'Archive template', 'nexcode-light' ), 'default' => 'inherit', 'choices' => array( 'inherit' => __( 'Same as the blog page', 'nexcode-light' ) ) + $blog_layouts );
$f['tax_sidebar_position'] = array( 'section' => 'nexcode_blog_tax', 'type' => 'select', 'label' => __( 'Sidebar position', 'nexcode-light' ), 'default' => 'inherit', 'choices' => array( 'inherit' => __( 'Same as the blog page', 'nexcode-light' ) ) + $sidebar_positions );
$f['tax_sidebar_style'] = array( 'section' => 'nexcode_blog_tax', 'type' => 'select', 'label' => __( 'Sidebar style', 'nexcode-light' ), 'default' => 'inherit', 'choices' => array( 'inherit' => __( 'Same as the blog page', 'nexcode-light' ) ) + $sidebar_styles );
$f['tax_description'] = array( 'section' => 'nexcode_blog_tax', 'type' => 'switch', 'label' => __( 'Show the archive description', 'nexcode-light' ), 'default' => 1 );
$f['tax_pagination'] = array( 'section' => 'nexcode_blog_tax', 'type' => 'select', 'label' => __( 'Load more type', 'nexcode-light' ), 'default' => 'inherit', 'choices' => array( 'inherit' => __( 'Same as the blog page', 'nexcode-light' ), 'numbers' => __( 'Page numbers', 'nexcode-light' ), 'prev-next' => __( 'Older / Newer links', 'nexcode-light' ), 'button' => __( 'Load more button', 'nexcode-light' ), 'infinite' => __( 'Infinite scroll', 'nexcode-light' ) ) );

$f['post_sidebar_position'] = array( 'section' => 'nexcode_blog_single', 'type' => 'select', 'label' => __( 'Sidebar position', 'nexcode-light' ), 'default' => 'right', 'choices' => $sidebar_positions );
$f['post_sidebar_style'] = array( 'section' => 'nexcode_blog_single', 'type' => 'select', 'label' => __( 'Sidebar style', 'nexcode-light' ), 'default' => 'plain', 'choices' => $sidebar_styles );
$f['post_content_style'] = array( 'section' => 'nexcode_blog_single', 'type' => 'select', 'label' => __( 'Content style', 'nexcode-light' ), 'desc' => __( 'Applies when there is no sidebar.', 'nexcode-light' ), 'default' => 'medium', 'choices' => array( 'narrow' => __( 'Narrow', 'nexcode-light' ), 'medium' => __( 'Medium', 'nexcode-light' ), 'wide' => __( 'Full container', 'nexcode-light' ) ) );
$f['post_max_width'] = array( 'section' => 'nexcode_blog_single', 'type' => 'select', 'label' => __( 'Custom max width', 'nexcode-light' ), 'default' => '', 'choices' => $max_widths );
$f['post_top_margin'] = array( 'section' => 'nexcode_blog_single', 'type' => 'switch', 'label' => __( 'Content top margin', 'nexcode-light' ), 'default' => 1 );
$f['post_title_position'] = array( 'section' => 'nexcode_blog_single', 'type' => 'select', 'label' => __( 'Title position', 'nexcode-light' ), 'default' => 'content', 'choices' => array( 'content' => __( 'Above the content', 'nexcode-light' ), 'titlebar' => __( 'In the title bar only', 'nexcode-light' ) ) );
$f['post_title_align'] = array( 'section' => 'nexcode_blog_single', 'type' => 'select', 'label' => __( 'Title alignment', 'nexcode-light' ), 'default' => 'left', 'choices' => array( 'left' => __( 'Left', 'nexcode-light' ), 'center' => __( 'Center', 'nexcode-light' ) ) );
$f['post_show_media'] = array( 'section' => 'nexcode_blog_single', 'type' => 'switch', 'label' => __( 'Show featured image', 'nexcode-light' ), 'default' => 1 );
$f['post_media_position'] = array( 'section' => 'nexcode_blog_single', 'type' => 'select', 'label' => __( 'Featured image position', 'nexcode-light' ), 'default' => 'above', 'choices' => array( 'above' => __( 'Above the title', 'nexcode-light' ), 'below' => __( 'Below the title', 'nexcode-light' ) ), 'when' => array( 'post_show_media', 1 ) );
$f['post_meta'] = array( 'section' => 'nexcode_blog_single', 'type' => 'switch', 'label' => __( 'Show post info', 'nexcode-light' ), 'default' => 1 );
$f['post_meta_date'] = array( 'section' => 'nexcode_blog_single', 'type' => 'switch', 'label' => __( 'Date', 'nexcode-light' ), 'default' => 1, 'when' => array( 'post_meta', 1 ) );
$f['post_meta_author'] = array( 'section' => 'nexcode_blog_single', 'type' => 'switch', 'label' => __( 'Author', 'nexcode-light' ), 'default' => 1, 'when' => array( 'post_meta', 1 ) );
$f['post_meta_categories'] = array( 'section' => 'nexcode_blog_single', 'type' => 'switch', 'label' => __( 'Categories', 'nexcode-light' ), 'default' => 1, 'when' => array( 'post_meta', 1 ) );
$f['post_meta_comments'] = array( 'section' => 'nexcode_blog_single', 'type' => 'switch', 'label' => __( 'Comment count', 'nexcode-light' ), 'default' => 1, 'when' => array( 'post_meta', 1 ) );
$f['post_meta_reading_time'] = array( 'section' => 'nexcode_blog_single', 'type' => 'switch', 'label' => __( 'Reading time', 'nexcode-light' ), 'default' => 0, 'when' => array( 'post_meta', 1 ) );
$f['post_tags'] = array( 'section' => 'nexcode_blog_single', 'type' => 'switch', 'label' => __( 'Show tags', 'nexcode-light' ), 'default' => 1 );
$f['post_share'] = array( 'section' => 'nexcode_blog_single', 'type' => 'switch', 'label' => __( 'Show share buttons', 'nexcode-light' ), 'desc' => __( 'Plain links, no third party scripts.', 'nexcode-light' ), 'default' => 1 );
$f['post_author_box'] = array( 'section' => 'nexcode_blog_single', 'type' => 'switch', 'label' => __( 'Show author box', 'nexcode-light' ), 'default' => 1 );
$f['post_author_bio'] = array( 'section' => 'nexcode_blog_single', 'type' => 'switch', 'label' => __( 'Author biography', 'nexcode-light' ), 'default' => 1, 'when' => array( 'post_author_box', 1 ) );
$f['post_nav'] = array( 'section' => 'nexcode_blog_single', 'type' => 'switch', 'label' => __( 'Show next and previous posts', 'nexcode-light' ), 'default' => 1 );
$f['post_nav_skin'] = array( 'section' => 'nexcode_blog_single', 'type' => 'select', 'label' => __( 'Next / previous skin', 'nexcode-light' ), 'default' => 'minimal', 'choices' => array( 'minimal' => __( 'Minimal', 'nexcode-light' ), 'thumb' => __( 'Thumbnail with title', 'nexcode-light' ), 'boxed' => __( 'Boxed with background image', 'nexcode-light' ), 'arrows' => __( 'Arrows only', 'nexcode-light' ) ), 'when' => array( 'post_nav', 1 ) );
$f['post_related'] = array( 'section' => 'nexcode_blog_single', 'type' => 'switch', 'label' => __( 'Show related posts', 'nexcode-light' ), 'default' => 1 );
$f['post_related_count'] = array( 'section' => 'nexcode_blog_single', 'type' => 'select', 'label' => __( 'Related posts', 'nexcode-light' ), 'default' => '3', 'choices' => array( '2' => '2', '3' => '3', '4' => '4' ), 'when' => array( 'post_related', 1 ) );
$f['post_featured_color'] = array( 'section' => 'nexcode_blog_single', 'type' => 'color', 'label' => __( 'Single post accent color', 'nexcode-light' ), 'default' => '' );
$f['typo_post_title'] = array( 'section' => 'nexcode_blog_single', 'type' => 'typo', 'label' => __( 'Post title', 'nexcode-light' ), 'selector' => '.v-single__title', 'parts' => array( 'family', 'weight', 'size', 'lh', 'ls', 'transform', 'color' ) );
$f['typo_post_content'] = array( 'section' => 'nexcode_blog_single', 'type' => 'typo', 'label' => __( 'Post content', 'nexcode-light' ), 'selector' => '.v-single .entry-content', 'parts' => array( 'family', 'size', 'lh', 'color' ) );

$f['comments_skin'] = array( 'section' => 'nexcode_comments', 'type' => 'select', 'label' => __( 'Comment form skin', 'nexcode-light' ), 'default' => 'classic', 'choices' => array( 'classic' => __( 'Classic', 'nexcode-light' ), 'boxed' => __( 'Boxed', 'nexcode-light' ), 'minimal' => __( 'Minimal', 'nexcode-light' ) ) );
$f['comments_fields'] = array( 'section' => 'nexcode_comments', 'type' => 'select', 'label' => __( 'Fields to display', 'nexcode-light' ), 'default' => 'all', 'choices' => array( 'all' => __( 'Name, email and website', 'nexcode-light' ), 'no-url' => __( 'Name and email', 'nexcode-light' ) ) );
$f['comments_labels'] = array( 'section' => 'nexcode_comments', 'type' => 'switch', 'label' => __( 'Show field labels', 'nexcode-light' ), 'desc' => __( 'When off, placeholders are used instead.', 'nexcode-light' ), 'default' => 1 );
$f['comments_reply_title'] = array( 'section' => 'nexcode_comments', 'type' => 'text', 'label' => __( 'Reply title', 'nexcode-light' ), 'default' => '' );
$f['comments_notes'] = array( 'section' => 'nexcode_comments', 'type' => 'textarea', 'label' => __( 'Comment form notes', 'nexcode-light' ), 'default' => '' );
$f['comments_cookies'] = array( 'section' => 'nexcode_comments', 'type' => 'switch', 'label' => __( 'Cookie consent checkbox', 'nexcode-light' ), 'default' => 1 );
$f['comments_avatar'] = array( 'section' => 'nexcode_comments', 'type' => 'number', 'label' => __( 'Avatar size (px)', 'nexcode-light' ), 'default' => 48 );

/* ---------------------------------------------------------------------------
 * Page
 * ------------------------------------------------------------------------ */

$f['page_sidebar_position'] = array( 'section' => 'nexcode_page_layout', 'type' => 'select', 'label' => __( 'Sidebar position', 'nexcode-light' ), 'default' => 'none', 'choices' => $sidebar_positions );
$f['page_sidebar_style'] = array( 'section' => 'nexcode_page_layout', 'type' => 'select', 'label' => __( 'Sidebar style', 'nexcode-light' ), 'default' => 'plain', 'choices' => $sidebar_styles );
$f['page_top_margin'] = array( 'section' => 'nexcode_page_layout', 'type' => 'switch', 'label' => __( 'Content top margin', 'nexcode-light' ), 'default' => 1 );
$f['page_max_width'] = array( 'section' => 'nexcode_page_layout', 'type' => 'select', 'label' => __( 'Custom max width', 'nexcode-light' ), 'default' => '', 'choices' => $max_widths );
$f['page_content_layout'] = array( 'section' => 'nexcode_page_layout', 'type' => 'select', 'label' => __( 'Content layout', 'nexcode-light' ), 'default' => 'boxed', 'choices' => array( 'boxed' => __( 'Boxed', 'nexcode-light' ), 'full' => __( 'Full width', 'nexcode-light' ) ) );
$f['page_elementor_full'] = array( 'section' => 'nexcode_page_layout', 'type' => 'switch', 'label' => __( 'Elementor pages: full width, no title bar', 'nexcode-light' ), 'desc' => __( 'Pages built with Elementor skip the theme container, sidebar and title bar unless a page says otherwise.', 'nexcode-light' ), 'default' => 1 );

// Shop options live in the Page panel to keep the panel count small.
if ( class_exists( 'WooCommerce' ) ) {
	$sections['nexcode_shop'] = array( 'panel' => 'nexcode_page', 'title' => __( 'WooCommerce', 'nexcode-light' ) );
	$f['shop_sidebar_position'] = array( 'section' => 'nexcode_shop', 'type' => 'select', 'label' => __( 'Shop sidebar position', 'nexcode-light' ), 'default' => 'none', 'choices' => $sidebar_positions );
	$f['shop_sidebar_style'] = array( 'section' => 'nexcode_shop', 'type' => 'select', 'label' => __( 'Shop sidebar style', 'nexcode-light' ), 'default' => 'plain', 'choices' => $sidebar_styles );
	$f['shop_max_width'] = array( 'section' => 'nexcode_shop', 'type' => 'select', 'label' => __( 'Shop max width', 'nexcode-light' ), 'default' => '', 'choices' => $max_widths );
	$f['shop_columns'] = array( 'section' => 'nexcode_shop', 'type' => 'select', 'label' => __( 'Products per row', 'nexcode-light' ), 'default' => '3', 'choices' => array( '2' => '2', '3' => '3', '4' => '4', '5' => '5' ) );
	$f['shop_per_page'] = array( 'section' => 'nexcode_shop', 'type' => 'number', 'label' => __( 'Products per page', 'nexcode-light' ), 'default' => 12 );
	$f['product_sidebar_position'] = array( 'section' => 'nexcode_shop', 'type' => 'select', 'label' => __( 'Single product sidebar position', 'nexcode-light' ), 'default' => 'none', 'choices' => $sidebar_positions );
	$f['product_sidebar_style'] = array( 'section' => 'nexcode_shop', 'type' => 'select', 'label' => __( 'Single product sidebar style', 'nexcode-light' ), 'default' => 'plain', 'choices' => $sidebar_styles );
	$f['product_max_width'] = array( 'section' => 'nexcode_shop', 'type' => 'select', 'label' => __( 'Single product max width', 'nexcode-light' ), 'default' => '', 'choices' => $max_widths );
	$f['shop_titlebar'] = array( 'section' => 'nexcode_shop', 'type' => 'switch', 'label' => __( 'Show the title bar on shop pages', 'nexcode-light' ), 'default' => 1 );
}

// Title bar: one identical group for pages, single posts and blog archives.
$titlebar_groups = array(
	'page' => array( 'nexcode_page_title', 1 ),
	'post' => array( 'nexcode_post_title', 0 ),
	'blog' => array( 'nexcode_blog_title', 1 ),
);
foreach ( $titlebar_groups as $ctx => $group ) {
	$s = $group[0];
	$p = $ctx . '_titlebar';

	$f[ $p ] = array( 'section' => $s, 'type' => 'switch', 'label' => __( 'Show title bar', 'nexcode-light' ), 'default' => $group[1] );
	$f[ $p . '_preset' ] = array(
		'section' => $s,
		'type'    => 'select',
		'label'   => __( 'Layout preset', 'nexcode-light' ),
		'default' => 'simple',
		'choices' => array(
			'simple'       => __( 'Simple – title left, breadcrumb right', 'nexcode-light' ),
			'stacked'      => __( 'Stacked – breadcrumb above the title', 'nexcode-light' ),
			'center'       => __( 'Centered', 'nexcode-light' ),
			'banner-light' => __( 'Banner with light overlay', 'nexcode-light' ),
			'banner-dark'  => __( 'Banner with dark overlay', 'nexcode-light' ),
			'hero'         => __( 'Fullscreen hero', 'nexcode-light' ),
		),
		'when'    => array( $p, 1 ),
	);
	$f[ $p . '_width' ] = array( 'section' => $s, 'type' => 'select', 'label' => __( 'Content width', 'nexcode-light' ), 'default' => 'boxed', 'choices' => array( 'boxed' => __( 'Boxed', 'nexcode-light' ), 'full' => __( 'Full width', 'nexcode-light' ) ), 'when' => array( $p, 1 ) );
	$f[ $p . '_height' ] = array( 'section' => $s, 'type' => 'select', 'label' => __( 'Section height', 'nexcode-light' ), 'default' => 'auto', 'choices' => array( 'auto' => __( 'From the preset', 'nexcode-light' ), 'small' => __( 'Small', 'nexcode-light' ), 'medium' => __( 'Medium', 'nexcode-light' ), 'large' => __( 'Large', 'nexcode-light' ), 'full' => __( 'Full screen', 'nexcode-light' ) ), 'when' => array( $p, 1 ) );
	$f[ $p . '_align' ] = array( 'section' => $s, 'type' => 'select', 'label' => __( 'Text align', 'nexcode-light' ), 'default' => 'auto', 'choices' => array( 'auto' => __( 'From the preset', 'nexcode-light' ), 'left' => __( 'Left', 'nexcode-light' ), 'center' => __( 'Center', 'nexcode-light' ), 'right' => __( 'Right', 'nexcode-light' ) ), 'when' => array( $p, 1 ) );
	$f[ $p . '_valign' ] = array( 'section' => $s, 'type' => 'select', 'label' => __( 'Vertical position', 'nexcode-light' ), 'default' => 'middle', 'choices' => array( 'top' => __( 'Top', 'nexcode-light' ), 'middle' => __( 'Middle', 'nexcode-light' ), 'bottom' => __( 'Bottom', 'nexcode-light' ) ), 'when' => array( $p, 1 ) );
	$f[ $p . '_title' ] = array( 'section' => $s, 'type' => 'switch', 'label' => __( 'Show the title', 'nexcode-light' ), 'default' => 1, 'when' => array( $p, 1 ) );
	$f[ $p . '_boxed_title' ] = array( 'section' => $s, 'type' => 'switch', 'label' => __( 'Boxed title', 'nexcode-light' ), 'default' => 0, 'when' => array( $p, 1 ) );
	$f[ $p . '_breadcrumb' ] = array( 'section' => $s, 'type' => 'switch', 'label' => __( 'Show breadcrumb', 'nexcode-light' ), 'default' => 1, 'when' => array( $p, 1 ) );
	$f[ $p . '_meta' ] = array( 'section' => $s, 'type' => 'switch', 'label' => __( 'Show post info (single posts)', 'nexcode-light' ), 'default' => 0, 'when' => array( $p, 1 ) );
	$f[ $p . '_scheme' ] = array( 'section' => $s, 'type' => 'select', 'label' => __( 'Color mode', 'nexcode-light' ), 'default' => 'auto', 'choices' => array( 'auto' => __( 'From the preset', 'nexcode-light' ), 'dark' => __( 'Dark text', 'nexcode-light' ), 'light' => __( 'Light text', 'nexcode-light' ) ), 'when' => array( $p, 1 ) );
	$f[ $p . '_bg_color' ] = array( 'section' => $s, 'type' => 'color', 'label' => __( 'Background color', 'nexcode-light' ), 'default' => '', 'when' => array( $p, 1 ) );
	$f[ $p . '_bg_image' ] = array( 'section' => $s, 'type' => 'image', 'label' => __( 'Background image', 'nexcode-light' ), 'default' => '', 'when' => array( $p, 1 ) );
	$f[ $p . '_featured_bg' ] = array( 'section' => $s, 'type' => 'switch', 'label' => __( 'Use the featured image as background', 'nexcode-light' ), 'default' => 0, 'when' => array( $p, 1 ) );
	$f[ $p . '_bg_size' ] = array( 'section' => $s, 'type' => 'select', 'label' => __( 'Background size', 'nexcode-light' ), 'default' => 'cover', 'choices' => $bg_sizes, 'when' => array( $p, 1 ) );
	$f[ $p . '_parallax' ] = array( 'section' => $s, 'type' => 'switch', 'label' => __( 'Parallax background', 'nexcode-light' ), 'default' => 0, 'when' => array( $p, 1 ) );
	$f[ $p . '_overlay' ] = array( 'section' => $s, 'type' => 'color', 'label' => __( 'Overlay color', 'nexcode-light' ), 'desc' => __( 'Use a color with transparency, e.g. rgba(0,0,0,0.5).', 'nexcode-light' ), 'default' => '', 'alpha' => true, 'when' => array( $p, 1 ) );
	$f[ $p . '_video' ] = array( 'section' => $s, 'type' => 'url', 'label' => __( 'Background video (MP4 or WebM URL)', 'nexcode-light' ), 'default' => '', 'when' => array( $p, 1 ) );
	$f[ $p . '_arrow' ] = array( 'section' => $s, 'type' => 'switch', 'label' => __( 'Scroll down arrow', 'nexcode-light' ), 'default' => 0, 'when' => array( $p, 1 ) );
}
$f['typo_titlebar_title'] = array( 'section' => 'nexcode_page_title', 'type' => 'typo', 'label' => __( 'Title bar title', 'nexcode-light' ), 'selector' => '.v-titlebar__title', 'parts' => array( 'family', 'weight', 'size', 'lh', 'ls', 'transform', 'color' ) );
$f['typo_titlebar_subtitle'] = array( 'section' => 'nexcode_page_title', 'type' => 'typo', 'label' => __( 'Title bar subtitle', 'nexcode-light' ), 'selector' => '.v-titlebar__subtitle', 'parts' => array( 'family', 'weight', 'size', 'color' ) );
$f['typo_breadcrumb'] = array( 'section' => 'nexcode_page_title', 'type' => 'typo', 'label' => __( 'Breadcrumb', 'nexcode-light' ), 'selector' => '.v-breadcrumb', 'parts' => array( 'family', 'weight', 'size', 'transform', 'color' ) );

$f['error_title'] = array( 'section' => 'nexcode_404', 'type' => 'text', 'label' => __( 'Title', 'nexcode-light' ), 'default' => __( 'Page not found', 'nexcode-light' ) );
$f['error_text'] = array( 'section' => 'nexcode_404', 'type' => 'textarea', 'label' => __( 'Text', 'nexcode-light' ), 'default' => __( 'The page you are looking for was moved, renamed or never existed. Try a search, or head back home.', 'nexcode-light' ) );
$f['error_search'] = array( 'section' => 'nexcode_404', 'type' => 'switch', 'label' => __( 'Show a search field', 'nexcode-light' ), 'default' => 1 );
$f['error_page'] = array( 'section' => 'nexcode_404', 'type' => 'page', 'label' => __( 'Use a page as 404 content', 'nexcode-light' ), 'desc' => __( 'Design your own 404 with Elementor and select it here.', 'nexcode-light' ), 'default' => 0 );

/* ---------------------------------------------------------------------------
 * Footer
 * ------------------------------------------------------------------------ */

$f['footer_source'] = array(
	'section' => 'nexcode_footer_source',
	'type'    => 'template',
	'kind'    => 'footer',
	'label'   => __( 'Footer', 'nexcode-light' ),
	'desc'    => __( 'Use the built in footer, or pick a footer you designed with Elementor.', 'nexcode-light' ),
	'default' => 'theme',
);
$f['footer_sticky'] = array( 'section' => 'nexcode_footer_source', 'type' => 'switch', 'label' => __( 'Reveal footer', 'nexcode-light' ), 'desc' => __( 'The footer stays fixed behind the page and is revealed while scrolling to the end.', 'nexcode-light' ), 'default' => 0 );

$f['footer_bar'] = array( 'section' => 'nexcode_footer_widgets', 'type' => 'switch', 'label' => __( 'Show the footer call-out bar', 'nexcode-light' ), 'desc' => __( 'A single full width widget area above the footer columns.', 'nexcode-light' ), 'default' => 0 );
$f['footer_bar_bg'] = array( 'section' => 'nexcode_footer_widgets', 'type' => 'color', 'label' => __( 'Call-out bar background', 'nexcode-light' ), 'default' => '', 'var' => '--v-fbar-bg', 'when' => array( 'footer_bar', 1 ) );
$f['footer_bar_color'] = array( 'section' => 'nexcode_footer_widgets', 'type' => 'color', 'label' => __( 'Call-out bar text color', 'nexcode-light' ), 'default' => '', 'var' => '--v-fbar-color', 'when' => array( 'footer_bar', 1 ) );
$f['footer_widgets'] = array( 'section' => 'nexcode_footer_widgets', 'type' => 'switch', 'label' => __( 'Show footer widgets', 'nexcode-light' ), 'default' => 1 );
$f['footer_widgets_layout'] = array(
	'section' => 'nexcode_footer_widgets',
	'type'    => 'select',
	'label'   => __( 'Columns layout', 'nexcode-light' ),
	'default' => '1-1-1-1',
	'choices' => array(
		'1'         => __( '1 column', 'nexcode-light' ),
		'1-1'       => __( '2 columns – 1/2 1/2', 'nexcode-light' ),
		'2-1'       => __( '2 columns – 2/3 1/3', 'nexcode-light' ),
		'1-2'       => __( '2 columns – 1/3 2/3', 'nexcode-light' ),
		'1-1-1'     => __( '3 columns', 'nexcode-light' ),
		'2-1-1'     => __( '3 columns – 1/2 1/4 1/4', 'nexcode-light' ),
		'1-1-2'     => __( '3 columns – 1/4 1/4 1/2', 'nexcode-light' ),
		'1-1-1-1'   => __( '4 columns', 'nexcode-light' ),
		'2-1-1-1'   => __( '4 columns – wide first', 'nexcode-light' ),
		'1-1-1-1-1' => __( '5 columns', 'nexcode-light' ),
	),
	'when'    => array( 'footer_widgets', 1 ),
);
$f['footer_widgets_bg'] = array( 'section' => 'nexcode_footer_widgets', 'type' => 'color', 'label' => __( 'Background color', 'nexcode-light' ), 'default' => '', 'var' => '--v-footer-bg', 'live' => true );
$f['footer_widgets_bg_image'] = array( 'section' => 'nexcode_footer_widgets', 'type' => 'image', 'label' => __( 'Background image', 'nexcode-light' ), 'default' => '' );
$f['footer_widgets_color'] = array( 'section' => 'nexcode_footer_widgets', 'type' => 'color', 'label' => __( 'Text color', 'nexcode-light' ), 'default' => '', 'var' => '--v-footer-color', 'live' => true );
$f['footer_widgets_heading'] = array( 'section' => 'nexcode_footer_widgets', 'type' => 'color', 'label' => __( 'Widget title color', 'nexcode-light' ), 'default' => '', 'var' => '--v-footer-heading', 'live' => true );
$f['footer_widgets_link'] = array( 'section' => 'nexcode_footer_widgets', 'type' => 'color', 'label' => __( 'Link hover color', 'nexcode-light' ), 'default' => '', 'var' => '--v-footer-accent', 'live' => true );
$f['footer_widgets_border'] = array( 'section' => 'nexcode_footer_widgets', 'type' => 'color', 'label' => __( 'Top border color', 'nexcode-light' ), 'default' => '', 'var' => '--v-footer-border' );
$f['footer_widgets_padding'] = array( 'section' => 'nexcode_footer_widgets', 'type' => 'number', 'label' => __( 'Vertical padding (px)', 'nexcode-light' ), 'default' => 72, 'var' => '--v-footer-pad', 'unit' => 'px', 'live' => true );
$f['footer_widgets_hide_tablet'] = array( 'section' => 'nexcode_footer_widgets', 'type' => 'switch', 'label' => __( 'Hide on tablets', 'nexcode-light' ), 'default' => 0 );
$f['footer_widgets_hide_mobile'] = array( 'section' => 'nexcode_footer_widgets', 'type' => 'switch', 'label' => __( 'Hide on phones', 'nexcode-light' ), 'default' => 0 );
$f['typo_footer_title'] = array( 'section' => 'nexcode_footer_widgets', 'type' => 'typo', 'label' => __( 'Widget title', 'nexcode-light' ), 'selector' => '.v-footer-widgets .widget-title', 'parts' => array( 'family', 'weight', 'size', 'ls', 'transform' ) );
$f['typo_footer_text'] = array( 'section' => 'nexcode_footer_widgets', 'type' => 'typo', 'label' => __( 'Widget text', 'nexcode-light' ), 'selector' => '.v-footer-widgets', 'parts' => array( 'family', 'size', 'lh' ) );

$f['footer_bottom'] = array( 'section' => 'nexcode_footer_bottom', 'type' => 'switch', 'label' => __( 'Show bottom bar', 'nexcode-light' ), 'default' => 1 );
$f['footer_bottom_layout'] = array(
	'section' => 'nexcode_footer_bottom',
	'type'    => 'select',
	'label'   => __( 'Layout', 'nexcode-light' ),
	'default' => 'copy-menu',
	'choices' => array(
		'copy-menu'    => __( 'Copyright left, menu right', 'nexcode-light' ),
		'copy-socials' => __( 'Copyright left, social icons right', 'nexcode-light' ),
		'logo-menu'    => __( 'Logo and copyright left, menu right', 'nexcode-light' ),
		'center'       => __( 'Centered – menu, socials, copyright', 'nexcode-light' ),
		'menu-copy'    => __( 'Menu left, copyright right', 'nexcode-light' ),
	),
	'when'    => array( 'footer_bottom', 1 ),
);
$f['copyright'] = array( 'section' => 'nexcode_footer_bottom', 'type' => 'textarea', 'label' => __( 'Copyright text', 'nexcode-light' ), 'desc' => __( 'Basic HTML allowed. Tokens: {year}, {site}.', 'nexcode-light' ), 'default' => '&copy; {year} {site}. ' . __( 'All rights reserved.', 'nexcode-light' ) );
$f['footer_privacy_link'] = array( 'section' => 'nexcode_footer_bottom', 'type' => 'switch', 'label' => __( 'Show the privacy policy link', 'nexcode-light' ), 'default' => 0 );
$f['footer_attribution'] = array( 'section' => 'nexcode_footer_bottom', 'type' => 'switch', 'label' => __( 'Show theme attribution', 'nexcode-light' ), 'default' => 0 );
$f['footer_bottom_bg'] = array( 'section' => 'nexcode_footer_bottom', 'type' => 'color', 'label' => __( 'Background color', 'nexcode-light' ), 'default' => '', 'var' => '--v-bottom-bg', 'live' => true );
$f['footer_bottom_color'] = array( 'section' => 'nexcode_footer_bottom', 'type' => 'color', 'label' => __( 'Text color', 'nexcode-light' ), 'default' => '', 'var' => '--v-bottom-color', 'live' => true );
$f['footer_bottom_border'] = array( 'section' => 'nexcode_footer_bottom', 'type' => 'color', 'label' => __( 'Top separator color', 'nexcode-light' ), 'default' => '', 'var' => '--v-bottom-border' );
$f['footer_bottom_border_width'] = array( 'section' => 'nexcode_footer_bottom', 'type' => 'number', 'label' => __( 'Top separator thickness (px)', 'nexcode-light' ), 'default' => 1, 'var' => '--v-bottom-border-w', 'unit' => 'px' );
$f['typo_copyright'] = array( 'section' => 'nexcode_footer_bottom', 'type' => 'typo', 'label' => __( 'Bottom bar text', 'nexcode-light' ), 'selector' => '.v-bottom', 'parts' => array( 'family', 'weight', 'size', 'transform' ) );

/* ---------------------------------------------------------------------------
 * Extras
 * ------------------------------------------------------------------------ */

$f['gototop'] = array( 'section' => 'nexcode_gototop', 'type' => 'switch', 'label' => __( 'Show the go to top button', 'nexcode-light' ), 'default' => 1 );
$f['gototop_position'] = array( 'section' => 'nexcode_gototop', 'type' => 'select', 'label' => __( 'Position', 'nexcode-light' ), 'default' => 'right', 'choices' => array( 'right' => __( 'Right', 'nexcode-light' ), 'left' => __( 'Left', 'nexcode-light' ), 'center' => __( 'Center', 'nexcode-light' ) ), 'when' => array( 'gototop', 1 ) );
$f['gototop_shape'] = array( 'section' => 'nexcode_gototop', 'type' => 'select', 'label' => __( 'Shape', 'nexcode-light' ), 'default' => 'round', 'choices' => array( 'round' => __( 'Round', 'nexcode-light' ), 'square' => __( 'Square', 'nexcode-light' ) ), 'when' => array( 'gototop', 1 ) );

$f['breadcrumb_separator'] = array( 'section' => 'nexcode_breadcrumbs', 'type' => 'select', 'label' => __( 'Separator', 'nexcode-light' ), 'default' => 'slash', 'choices' => array( 'slash' => '/', 'chevron' => '›', 'arrow' => '→', 'dot' => '·', 'pipe' => '|' ) );
$f['breadcrumb_home'] = array( 'section' => 'nexcode_breadcrumbs', 'type' => 'text', 'label' => __( 'Home label', 'nexcode-light' ), 'default' => __( 'Home', 'nexcode-light' ) );
$f['breadcrumb_max_length'] = array( 'section' => 'nexcode_breadcrumbs', 'type' => 'number', 'label' => __( 'Maximum title length (characters)', 'nexcode-light' ), 'default' => 40 );

$f['perf_emoji'] = array( 'section' => 'nexcode_performance', 'type' => 'switch', 'label' => __( 'Remove the WordPress emoji script', 'nexcode-light' ), 'default' => 1 );
$f['perf_embed'] = array( 'section' => 'nexcode_performance', 'type' => 'switch', 'label' => __( 'Remove the oEmbed host script', 'nexcode-light' ), 'default' => 1 );
$f['perf_block_css'] = array( 'section' => 'nexcode_performance', 'type' => 'switch', 'label' => __( 'Skip block editor CSS on Elementor pages', 'nexcode-light' ), 'desc' => __( 'Pages built with Elementor do not need the block library and global styles.', 'nexcode-light' ), 'default' => 1 );
$f['perf_block_assets'] = array( 'section' => 'nexcode_performance', 'type' => 'switch', 'label' => __( 'Load block styles only for blocks in use', 'nexcode-light' ), 'desc' => __( 'Instead of the full block library stylesheet, WordPress prints just the CSS of the blocks on the page.', 'nexcode-light' ), 'default' => 1 );
$f['perf_head_cleanup'] = array( 'section' => 'nexcode_performance', 'type' => 'switch', 'label' => __( 'Tidy the document head', 'nexcode-light' ), 'desc' => __( 'Removes the generator tag, RSD, shortlink and Windows Live Writer links.', 'nexcode-light' ), 'default' => 1 );
$f['perf_fonts_display'] = array( 'section' => 'nexcode_performance', 'type' => 'select', 'label' => __( 'Google Fonts loading', 'nexcode-light' ), 'default' => 'swap', 'choices' => array( 'swap' => __( 'Swap (text visible immediately)', 'nexcode-light' ), 'optional' => __( 'Optional (no layout shift)', 'nexcode-light' ), 'block' => __( 'Block', 'nexcode-light' ) ) );
$f['perf_image_fade'] = array( 'section' => 'nexcode_performance', 'type' => 'switch', 'label' => __( 'Fade images in as they load', 'nexcode-light' ), 'default' => 0 );
$f['perf_image_fade_duration'] = array( 'section' => 'nexcode_performance', 'type' => 'number', 'label' => __( 'Fade duration (ms)', 'nexcode-light' ), 'default' => 400, 'var' => '--v-img-fade', 'unit' => 'ms', 'when' => array( 'perf_image_fade', 1 ) );

return array(
	'panels'   => $panels,
	'sections' => $sections,
	'fields'   => apply_filters( 'nexcode_option_fields', $f ),
);
