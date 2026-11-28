<?php
/**
 * Sidebars are printed by nexcode_layout_close(); this file exists for plugins
 * that call get_sidebar() directly.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

$nexcode_sidebars = nexcode_sidebar_ids();
nexcode_sidebar( $nexcode_sidebars[0], 'primary' );
