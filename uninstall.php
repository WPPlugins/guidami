<?php
/**
 * Uninstall: remove settings, purge caches so the script disappears.
 * The asset stays in the Guidami account.
 *
 * @package Guidami
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

require_once __DIR__ . '/includes/class-guidami-settings.php';
require_once __DIR__ . '/includes/class-guidami-cache.php';

/**
 * Deletes plugin data for the current blog.
 */
function guidami_uninstall_site() {
	delete_option( Guidami_Settings::OPTION );
	delete_transient( Guidami_Settings::PENDING );
	delete_transient( Guidami_Settings::VERIFY_SECRET );
	delete_transient( Guidami_Settings::SELF_TEST );
	delete_transient( 'guidami_detected' );
	delete_option( Guidami_Settings::LAST_EMAIL );
	delete_option( Guidami_Settings::ADOPT_DISMISSED );
	Guidami_Cache::purge_all();
}

if ( is_multisite() ) {
	foreach ( get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	) as $guidami_blog_id ) {
		switch_to_blog( $guidami_blog_id );
		guidami_uninstall_site();
		restore_current_blog();
	}
} else {
	guidami_uninstall_site();
}
