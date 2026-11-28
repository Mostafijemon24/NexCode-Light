<?php
/**
 * A label-only customizer control used to title a group of controls.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

if ( class_exists( 'WP_Customize_Control' ) && ! class_exists( 'NexCode_Customize_Heading' ) ) {

	class NexCode_Customize_Heading extends WP_Customize_Control {

		public $type = 'nexcode-heading';

		public function render_content() {
			echo '<span class="customize-control-title">' . esc_html( $this->label ) . '</span>';
		}
	}
}
