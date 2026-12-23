<?php
/**
 * WP-CLI commands.
 *
 * @package ListTrellis
 */

namespace ListTrellis;

defined( 'ABSPATH' ) || exit;

/**
 * Manage ListTrellis demo content.
 */
final class CLI {

	/**
	 * Create demo categories, locations and listings.
	 *
	 * ## OPTIONS
	 *
	 * [--count=<number>]
	 * : How many listings to create.
	 * ---
	 * default: 12
	 * ---
	 *
	 * ## EXAMPLES
	 *
	 *     wp listtrellis seed --count=20
	 *
	 * @param array $args       Positional arguments.
	 * @param array $assoc_args Named arguments.
	 */
	public function seed( $args, $assoc_args ) {
		$count = max( 1, (int) ( $assoc_args['count'] ?? 12 ) );

		$categories = array( 'Restaurants', 'Cafés', 'Hotels', 'Gyms', 'Coworking' );
		$locations  = array( 'Downtown', 'Riverside', 'Old Town', 'Harbor' );
		$adjectives = array( 'Golden', 'Blue', 'Green', 'Urban', 'Cozy', 'Bright', 'Quiet', 'Royal' );
		$streets    = array( 'Main St', 'Park Ave', 'Lake Rd', 'Hill St', 'Market Sq' );

		foreach ( array_merge( $categories, $locations ) as $i => $name ) {
			$taxonomy = $i < count( $categories ) ? Query::TAX_CATEGORY : Query::TAX_LOCATION;
			if ( ! term_exists( $name, $taxonomy ) ) {
				wp_insert_term( $name, $taxonomy );
			}
		}

		for ( $i = 1; $i <= $count; $i++ ) {
			$category = $categories[ ( $i - 1 ) % count( $categories ) ];
			$location = $locations[ ( $i - 1 ) % count( $locations ) ];
			$title    = sprintf( '%s %s %d', $adjectives[ ( $i - 1 ) % count( $adjectives ) ], rtrim( $category, 's' ), $i );

			$post_id = wp_insert_post(
				array(
					'post_type'    => Query::POST_TYPE,
					'post_status'  => 'publish',
					'post_title'   => $title,
					'post_excerpt' => sprintf( 'A popular %s spot in %s, loved by locals and visitors alike.', strtolower( rtrim( $category, 's' ) ), $location ),
					'post_content' => '<!-- wp:paragraph --><p>Demo listing created by ListTrellis. Replace this text with a real description.</p><!-- /wp:paragraph -->',
				),
				true
			);

			if ( is_wp_error( $post_id ) ) {
				\WP_CLI::warning( $post_id->get_error_message() );
				continue;
			}

			wp_set_object_terms( $post_id, $category, Query::TAX_CATEGORY );
			wp_set_object_terms( $post_id, $location, Query::TAX_LOCATION );
			update_post_meta( $post_id, '_listtrellis_price', ( ( $i * 37 ) % 250 ) + 10 );
			update_post_meta( $post_id, '_listtrellis_address', sprintf( '%d %s, %s', 10 + $i, $streets[ $i % count( $streets ) ], $location ) );
			update_post_meta( $post_id, '_listtrellis_phone', sprintf( '+1 555 01%02d', $i % 100 ) );
			update_post_meta( $post_id, '_listtrellis_website', 'https://example.com/' );
			if ( 0 === $i % 4 ) {
				update_post_meta( $post_id, '_listtrellis_featured', true );
			}
		}

		\WP_CLI::success( sprintf( 'Created %d demo listings.', $count ) );
	}
}
