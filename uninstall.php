<?php
/**
 * Removes the plugin's data when it is deleted.
 *
 * @package CF7_Popup
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

if ( is_multisite() ) {
	$cf7_popup_site_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);
	foreach ( $cf7_popup_site_ids as $cf7_popup_site_id ) {
		delete_blog_option( $cf7_popup_site_id, 'cf7_popup_settings' );
	}
} else {
	delete_option( 'cf7_popup_settings' );
}
