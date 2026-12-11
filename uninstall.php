<?php
/**
 * Remove plugin data on uninstall.
 *
 * @package CustomLoginPageOfYourWebsite
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$webclp_options = array(
	'webclp_background_type',
	'webclp_background_image',
	'webclp_gradient_color_1',
	'webclp_gradient_color_2',
	'webclp_custom_logo',
);

foreach ( $webclp_options as $webclp_option ) {
	delete_option( $webclp_option );
}

// Multisite: options are per site.
if ( is_multisite() ) {
	$webclp_site_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);

	foreach ( $webclp_site_ids as $webclp_site_id ) {
		switch_to_blog( $webclp_site_id );
		foreach ( $webclp_options as $webclp_option ) {
			delete_option( $webclp_option );
		}
		restore_current_blog();
	}
}
