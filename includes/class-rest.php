<?php
/**
 * REST API: GET /wp-json/listtrellis/v1/listings
 *
 * Public, read-only. Returns listing data as JSON plus the rendered results
 * HTML that the front-end filter script swaps in without a page reload.
 *
 * @package ListTrellis
 */

namespace ListTrellis;

defined( 'ABSPATH' ) || exit;

/**
 * Custom REST endpoint.
 */
final class Rest {

	const NAMESPACE_V1 = 'listtrellis/v1';

	/**
	 * Hook registration.
	 */
	public function init() {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	/**
	 * Register routes.
	 */
	public function register_routes() {
		register_rest_route(
			self::NAMESPACE_V1,
			'/listings',
			array(
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => array( $this, 'get_listings' ),
				'permission_callback' => '__return_true',
				'args'                => $this->args(),
			)
		);
	}

	/**
	 * Endpoint arguments (documented in the REST index at /wp-json/listtrellis/v1).
	 *
	 * @return array
	 */
	private function args() {
		$string = array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
		);
		$number = array(
			'type'    => 'number',
			'minimum' => 0,
		);

		return array(
			'category'  => $string + array( 'description' => __( 'Listing category slug.', 'listtrellis-listings-directory' ) ),
			'location'  => $string + array( 'description' => __( 'Location slug.', 'listtrellis-listings-directory' ) ),
			'search'    => $string + array( 'description' => __( 'Search text.', 'listtrellis-listings-directory' ) ),
			'min_price' => $number + array( 'description' => __( 'Minimum price.', 'listtrellis-listings-directory' ) ),
			'max_price' => $number + array( 'description' => __( 'Maximum price.', 'listtrellis-listings-directory' ) ),
			'orderby'   => array(
				'type'        => 'string',
				'enum'        => Filters::ORDERS,
				'default'     => 'newest',
				'description' => __( 'Sort order.', 'listtrellis-listings-directory' ),
			),
			'page'      => array(
				'type'    => 'integer',
				'minimum' => 1,
				'default' => 1,
			),
			'per_page'  => array(
				'type'    => 'integer',
				'minimum' => 1,
				'maximum' => Filters::MAX_PER_PAGE,
				'default' => Filters::DEFAULT_PER_PAGE,
			),
			'html'      => array(
				'type'        => 'boolean',
				'default'     => false,
				'description' => __( 'Include rendered results HTML (used by the directory filters).', 'listtrellis-listings-directory' ),
			),
		);
	}

	/**
	 * Handle GET /listings.
	 *
	 * @param \WP_REST_Request $request Request.
	 * @return \WP_REST_Response
	 */
	public function get_listings( \WP_REST_Request $request ) {
		$filters = Filters::normalize( $request->get_params() );
		$query   = Renderer::query( $filters );

		$data = array(
			'total'    => (int) $query->found_posts,
			'pages'    => (int) $query->max_num_pages,
			'page'     => $filters['page'],
			'listings' => array_map( array( Listing::class, 'data' ), $query->posts ),
		);

		if ( $request->get_param( 'html' ) ) {
			$data['html'] = Renderer::results( $filters, $query );
		}

		$response = rest_ensure_response( $data );
		$response->header( 'X-WP-Total', (string) $data['total'] );
		$response->header( 'X-WP-TotalPages', (string) $data['pages'] );
		return $response;
	}
}
