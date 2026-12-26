<?php
/**
 * Plugin Name:       Cpatrut Booking Widgets
 * Plugin URI:        https://pointr.org/docs/frameworks/wordpress
 * Description:       Booking, availability, reviews and calendar widgets, plus a floating "Book now" button. Requires a free account on pointr.org.
 * Version:           1.1.6
 * Requires at least: 6.1
 * Requires PHP:      7.4
 * Author:            Catalin Patrut
 * Author URI:        https://pointr.org
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       cpatrut-booking-widgets
 * Domain Path:       /languages
 *
 * @package Cpatrut_Booking_Widgets
 */

defined( 'ABSPATH' ) || exit;

define( 'CPATRUT_BW_VERSION', '1.1.6' );
define( 'CPATRUT_BW_DIR', plugin_dir_path( __FILE__ ) );
define( 'CPATRUT_BW_URL', plugin_dir_url( __FILE__ ) );
define( 'CPATRUT_BW_OPTION', 'cpatrut_bw_settings' );

require_once CPATRUT_BW_DIR . 'includes/class-cpatrut-bw-widgets.php';
require_once CPATRUT_BW_DIR . 'includes/class-cpatrut-bw-settings.php';
require_once CPATRUT_BW_DIR . 'includes/class-cpatrut-bw-frontend.php';
require_once CPATRUT_BW_DIR . 'includes/class-cpatrut-bw-block.php';

add_action(
	'plugins_loaded',
	static function () {
		Cpatrut_BW_Settings::init();
		Cpatrut_BW_Frontend::init();
		Cpatrut_BW_Block::init();
	}
);

add_filter(
	'plugin_action_links_' . plugin_basename( __FILE__ ),
	static function ( $links ) {
		$url = admin_url( 'options-general.php?page=cpatrut-booking-widgets' );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'cpatrut-booking-widgets' ) . '</a>' );
		return $links;
	}
);
