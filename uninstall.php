<?php
/**
 * Runs when the plugin is deleted from the Plugins screen: removes the
 * caches it leaves behind. On multisite every site is cleaned up.
 *
 * @package Smart_Product_Export
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Remove the plugin's data from the current site.
 */
function spe_uninstall_site() {
	global $wpdb;

	delete_transient( 'spe_categories' );
	delete_transient( 'spe_tags' );
	delete_transient( 'spe_attributes' );
}

if ( is_multisite() ) {
	foreach ( get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	) as $spe_site_id ) {
		switch_to_blog( $spe_site_id );
		spe_uninstall_site();
		restore_current_blog();
	}
} else {
	spe_uninstall_site();
}
