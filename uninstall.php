<?php
/**
 * Uninstall cleanup for SinoEV China EV VIN Decoder.
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'sinoev_vin_settings' );

global $wpdb;
$sinoev_vin_like_transient = $wpdb->esc_like( '_transient_sinoev_vin_chk_' ) . '%';
$sinoev_vin_like_timeout   = $wpdb->esc_like( '_transient_timeout_sinoev_vin_chk_' ) . '%';

// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Removing plugin-prefixed transients on uninstall.
$wpdb->query(
	$wpdb->prepare(
		"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
		$sinoev_vin_like_transient,
		$sinoev_vin_like_timeout
	)
);
