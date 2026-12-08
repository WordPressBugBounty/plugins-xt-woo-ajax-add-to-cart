<?php
/**
 * Helpers the settings schema calls (XT Framework 3). Loaded before the schema.
 *
 * @package XT_WOOATC
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'xt_wooatc_schema_icons' ) ) {

	/**
	 * Icon options of a 2.x icon set: the icon font class is the stored value, and the settings app
	 * draws it with the framework's icon font (loaded on the settings screen).
	 *
	 * @param string $set Set id (spinner, checkmark).
	 * @return array value => { label, class }
	 */
	function xt_wooatc_schema_icons( $set ) {

		static $sets = null;

		if ( null === $sets ) {
			$sets = require __DIR__ . '/schema-icons.php';
		}

		$options = array();

		foreach ( isset( $sets[ $set ] ) ? $sets[ $set ] : array() as $class ) {
			$options[ $class ] = array(
				'label' => ucfirst( trim( str_replace( array( 'xt_icon-', '-' ), array( '', ' ' ), $class ) ) ),
				'class' => $class,
			);
		}

		return $options;
	}
}

if ( ! function_exists( 'xt_wooatc_schema_html' ) ) {

	/**
	 * Read-only notes of the settings app (the module has none).
	 *
	 * @param string $id Field id.
	 * @return string HTML.
	 */
	function xt_wooatc_schema_html( $id ) {
		return '';
	}
}
