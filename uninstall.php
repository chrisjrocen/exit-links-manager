<?php
/**
 * Clean up when the plugin is deleted.
 *
 * @package Exit_Links_Manager
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Remove the leaving page and stored data from the current site.
 */
function exit_links_manager_uninstall_site() {
	delete_option( 'exit_links_manager_settings' );
	delete_transient( 'exit_links_manager_flush_rewrite_rules' );

	$leaving_page = get_page_by_path( 'leaving' );

	// Only delete the page this plugin created, never a page the site owner wrote or edited.
	if ( $leaving_page && '<!-- This page is automatically managed by Exit Links Manager plugin -->' === trim( $leaving_page->post_content ) ) {
		wp_delete_post( $leaving_page->ID, true );
	}
}

if ( is_multisite() ) {
	$exit_links_manager_site_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);

	foreach ( $exit_links_manager_site_ids as $exit_links_manager_site_id ) {
		switch_to_blog( $exit_links_manager_site_id );
		exit_links_manager_uninstall_site();
		restore_current_blog();
	}
} else {
	exit_links_manager_uninstall_site();
}
