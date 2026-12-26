<?php
/**
 * Removes the plugin's settings when it is deleted.
 *
 * @package Cpatrut_Booking_Widgets
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'cpatrut_bw_settings' );
