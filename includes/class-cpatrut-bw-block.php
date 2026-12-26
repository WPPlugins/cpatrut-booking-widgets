<?php
/**
 * "Cpatrut Booking Widgets" block (server-rendered).
 *
 * @package Cpatrut_Booking_Widgets
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the block.
 */
class Cpatrut_BW_Block {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
	}

	/**
	 * Registers the block from block.json.
	 */
	public static function register() {
		register_block_type(
			CPATRUT_BW_DIR . 'blocks/widget',
			array( 'render_callback' => array( __CLASS__, 'render' ) )
		);
		wp_set_script_translations( 'cpatrut-bw-widget-editor-script', 'cpatrut-booking-widgets', CPATRUT_BW_DIR . 'languages' );
	}

	/**
	 * Renders the block.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	public static function render( $attributes ) {
		$html = Cpatrut_BW_Widgets::render(
			array(
				'widget' => isset( $attributes['widget'] ) ? (string) $attributes['widget'] : 'booking',
				'slug'   => isset( $attributes['slug'] ) ? (string) $attributes['slug'] : '',
				'locale' => isset( $attributes['locale'] ) ? (string) $attributes['locale'] : 'auto',
				'height' => isset( $attributes['height'] ) ? (int) $attributes['height'] : 0,
				'align'  => isset( $attributes['align'] ) ? (string) $attributes['align'] : 'center',
			)
		);
		if ( '' === $html ) {
			return '';
		}
		return '<div ' . get_block_wrapper_attributes() . '>' . $html . '</div>';
	}
}
