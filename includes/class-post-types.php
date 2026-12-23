<?php
/**
 * Custom post type, taxonomies and post meta.
 *
 * @package ListTrellis
 */

namespace ListTrellis;

defined( 'ABSPATH' ) || exit;

/**
 * Registers the "Listing" post type, "Listing Category" and "Location".
 */
final class Post_Types {

	/**
	 * Hook registration.
	 */
	public function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
	}

	/**
	 * Register everything (also called on activation before flushing rewrites).
	 */
	public static function register() {
		register_post_type(
			Query::POST_TYPE,
			array(
				'labels'       => array(
					'name'               => __( 'Listings', 'listtrellis-listings-directory' ),
					'singular_name'      => __( 'Listing', 'listtrellis-listings-directory' ),
					'add_new_item'       => __( 'Add New Listing', 'listtrellis-listings-directory' ),
					'edit_item'          => __( 'Edit Listing', 'listtrellis-listings-directory' ),
					'new_item'           => __( 'New Listing', 'listtrellis-listings-directory' ),
					'view_item'          => __( 'View Listing', 'listtrellis-listings-directory' ),
					'search_items'       => __( 'Search Listings', 'listtrellis-listings-directory' ),
					'not_found'          => __( 'No listings found.', 'listtrellis-listings-directory' ),
					'not_found_in_trash' => __( 'No listings found in Trash.', 'listtrellis-listings-directory' ),
					'all_items'          => __( 'All Listings', 'listtrellis-listings-directory' ),
					'menu_name'          => __( 'Listings', 'listtrellis-listings-directory' ),
				),
				'public'       => true,
				'has_archive'  => true,
				'rewrite'      => array( 'slug' => 'listings' ),
				'menu_icon'    => 'dashicons-location-alt',
				'show_in_rest' => true,
				'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
			)
		);

		register_taxonomy(
			Query::TAX_CATEGORY,
			Query::POST_TYPE,
			array(
				'labels'            => array(
					'name'          => __( 'Listing Categories', 'listtrellis-listings-directory' ),
					'singular_name' => __( 'Listing Category', 'listtrellis-listings-directory' ),
					'all_items'     => __( 'All Categories', 'listtrellis-listings-directory' ),
					'add_new_item'  => __( 'Add New Category', 'listtrellis-listings-directory' ),
					'menu_name'     => __( 'Categories', 'listtrellis-listings-directory' ),
				),
				'hierarchical'      => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => 'listing-category' ),
			)
		);

		register_taxonomy(
			Query::TAX_LOCATION,
			Query::POST_TYPE,
			array(
				'labels'            => array(
					'name'          => __( 'Locations', 'listtrellis-listings-directory' ),
					'singular_name' => __( 'Location', 'listtrellis-listings-directory' ),
					'all_items'     => __( 'All Locations', 'listtrellis-listings-directory' ),
					'add_new_item'  => __( 'Add New Location', 'listtrellis-listings-directory' ),
					'menu_name'     => __( 'Locations', 'listtrellis-listings-directory' ),
				),
				'hierarchical'      => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => 'listing-location' ),
			)
		);

		foreach ( Listing::FIELDS as $key => $type ) {
			register_post_meta(
				Query::POST_TYPE,
				$key,
				array(
					'type'              => $type,
					'single'            => true,
					'show_in_rest'      => true,
					'sanitize_callback' => static function ( $value ) use ( $key ) {
						return Listing::sanitize( $key, $value );
					},
					'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) {
						return current_user_can( 'edit_post', $post_id );
					},
				)
			);
		}
	}
}
