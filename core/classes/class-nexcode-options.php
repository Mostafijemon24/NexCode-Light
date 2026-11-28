<?php
/**
 * Option registry: loads the definitions once and exposes them.
 *
 * @package NexCode_Light
 */

defined( 'ABSPATH' ) || exit;

class NexCode_Options {

	/** @var array|null */
	private static $data = null;

	/** @var array|null */
	private static $defaults = null;

	/** Sub controls of a typography group. */
	const TYPO_PARTS = array( 'family', 'weight', 'size', 'lh', 'ls', 'transform', 'color' );

	public static function data() {
		if ( null === self::$data ) {
			self::$data = require NEXCODE_DIR . 'content/options.php';
		}
		return self::$data;
	}

	public static function fields() {
		$data = self::data();
		return $data['fields'];
	}

	/** Parts offered by a typography field. */
	public static function typo_parts( $field ) {
		return empty( $field['parts'] ) ? self::TYPO_PARTS : $field['parts'];
	}

	/** Flat id => default map, with typography groups expanded. */
	public static function defaults() {
		if ( null !== self::$defaults ) {
			return self::$defaults;
		}

		$defaults = array();
		foreach ( self::fields() as $id => $field ) {
			if ( 'typo' === $field['type'] ) {
				$given = isset( $field['default'] ) && is_array( $field['default'] ) ? $field['default'] : array();
				foreach ( self::typo_parts( $field ) as $part ) {
					$defaults[ $id . '_' . $part ] = isset( $given[ $part ] ) ? $given[ $part ] : '';
				}
				continue;
			}
			$defaults[ $id ] = isset( $field['default'] ) ? $field['default'] : '';
		}

		self::$defaults = $defaults;
		return $defaults;
	}

	/** Forget cached data (used after the starter importer changes options). */
	public static function reset() {
		self::$data     = null;
		self::$defaults = null;
	}
}
