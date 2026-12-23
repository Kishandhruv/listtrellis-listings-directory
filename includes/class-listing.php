<?php
/**
 * Listing data: meta field definitions, sanitising and display helpers.
 *
 * @package ListTrellis
 */

namespace ListTrellis;

defined( 'ABSPATH' ) || exit;

/**
 * One listing's details.
 */
final class Listing {

	/**
	 * Meta fields: key => type. Used for registration, the meta box and saving.
	 *
	 * @var array<string,string>
	 */
	const FIELDS = array(
		'_listtrellis_price'    => 'number',
		'_listtrellis_address'  => 'string',
		'_listtrellis_phone'    => 'string',
		'_listtrellis_email'    => 'string',
		'_listtrellis_website'  => 'string',
		'_listtrellis_featured' => 'boolean',
	);

	/**
	 * Sanitise a raw meta value for its field.
	 *
	 * @param string $key   Meta key from FIELDS.
	 * @param mixed  $value Raw value.
	 * @return mixed Clean value; '' (or false for booleans) means "not set".
	 */
	public static function sanitize( $key, $value ) {
		switch ( $key ) {
			case '_listtrellis_price':
				return ( is_numeric( $value ) && (float) $value >= 0 ) ? round( (float) $value, 2 ) : '';
			case '_listtrellis_featured':
				return (bool) $value;
			case '_listtrellis_email':
				return sanitize_email( (string) $value );
			case '_listtrellis_website':
				return esc_url_raw( trim( (string) $value ), array( 'http', 'https' ) );
			case '_listtrellis_phone':
				return (string) preg_replace( '/[^0-9+()\-.\s]/', '', sanitize_text_field( (string) $value ) );
			default:
				return sanitize_text_field( (string) $value );
		}
	}

	/**
	 * Format a price for display. Pure PHP, unit tested.
	 *
	 * Whole amounts are shown without decimals ($1,200), others with two ($9.50).
	 *
	 * @param mixed  $price  Price value.
	 * @param string $symbol Currency symbol.
	 * @return string Empty string when there is no price.
	 */
	public static function format_price( $price, $symbol = '$' ) {
		if ( '' === $price || null === $price || ! is_numeric( $price ) ) {
			return '';
		}
		$price    = (float) $price;
		$decimals = ( floor( $price ) === $price ) ? 0 : 2;
		return $symbol . number_format( $price, $decimals );
	}

	/**
	 * All display data for one listing (used by templates and the REST API).
	 *
	 * @param \WP_Post $post Listing post.
	 * @return array
	 */
	public static function data( \WP_Post $post ) {
		$price = get_post_meta( $post->ID, '_listtrellis_price', true );

		/**
		 * Filters the currency symbol shown before prices.
		 *
		 * @param string $symbol Default '$'.
		 */
		$symbol = (string) apply_filters( 'listtrellis_currency_symbol', '$' );

		$data = array(
			'id'              => $post->ID,
			'title'           => get_the_title( $post ),
			'link'            => get_permalink( $post ),
			'excerpt'         => wp_trim_words( get_the_excerpt( $post ), 22 ),
			'price'           => '' === $price ? null : (float) $price,
			'price_formatted' => self::format_price( $price, $symbol ),
			'address'         => (string) get_post_meta( $post->ID, '_listtrellis_address', true ),
			'phone'           => (string) get_post_meta( $post->ID, '_listtrellis_phone', true ),
			'email'           => (string) get_post_meta( $post->ID, '_listtrellis_email', true ),
			'website'         => (string) get_post_meta( $post->ID, '_listtrellis_website', true ),
			'featured'        => (bool) get_post_meta( $post->ID, '_listtrellis_featured', true ),
			'image'           => get_the_post_thumbnail_url( $post, 'medium_large' ) ? get_the_post_thumbnail_url( $post, 'medium_large' ) : '',
			'categories'      => self::term_names( $post->ID, Query::TAX_CATEGORY ),
			'locations'       => self::term_names( $post->ID, Query::TAX_LOCATION ),
		);

		/**
		 * Filters a listing's display data.
		 *
		 * @param array    $data Listing data.
		 * @param \WP_Post $post Listing post.
		 */
		return apply_filters( 'listtrellis_listing_data', $data, $post );
	}

	/**
	 * Term names for a listing.
	 *
	 * @param int    $post_id  Post ID.
	 * @param string $taxonomy Taxonomy.
	 * @return string[]
	 */
	private static function term_names( $post_id, $taxonomy ) {
		$terms = get_the_terms( $post_id, $taxonomy );
		return ( $terms && ! is_wp_error( $terms ) ) ? wp_list_pluck( $terms, 'name' ) : array();
	}
}
