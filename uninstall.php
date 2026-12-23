<?php
/**
 * Uninstall.
 *
 * Listings, their terms and meta are the site owner's content, so they are
 * kept. Define LISTTRELLIS_REMOVE_ALL_DATA as true in wp-config.php before
 * deleting the plugin to remove them too.
 *
 * @package ListTrellis
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

if ( ! defined( 'LISTTRELLIS_REMOVE_ALL_DATA' ) || true !== LISTTRELLIS_REMOVE_ALL_DATA ) {
	return;
}

$listtrellis_ids = get_posts(
	array(
		'post_type'      => 'listtrellis_listing',
		'post_status'    => array_keys( get_post_stati() ),
		'posts_per_page' => -1,
		'fields'         => 'ids',
	)
);
foreach ( $listtrellis_ids as $listtrellis_id ) {
	wp_delete_post( $listtrellis_id, true );
}

foreach ( array( 'listtrellis_category', 'listtrellis_location' ) as $listtrellis_taxonomy ) {
	// Taxonomies are not registered during uninstall; register them so terms can be deleted.
	register_taxonomy( $listtrellis_taxonomy, 'listtrellis_listing' );
	$listtrellis_terms = get_terms(
		array(
			'taxonomy'   => $listtrellis_taxonomy,
			'hide_empty' => false,
			'fields'     => 'ids',
		)
	);
	if ( ! is_wp_error( $listtrellis_terms ) ) {
		foreach ( $listtrellis_terms as $listtrellis_term ) {
			wp_delete_term( $listtrellis_term, $listtrellis_taxonomy );
		}
	}
}
