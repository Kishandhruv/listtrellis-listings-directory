<?php
/**
 * Filter normalisation.
 *
 * Every entry point (page URL, shortcode attributes, block attributes and the
 * REST endpoint) passes its raw input through Filters::normalize(), so the
 * query builder only ever sees clean, typed values. Pure PHP, unit tested.
 *
 * @package ListTrellis
 */

namespace ListTrellis;

defined( 'ABSPATH' ) || exit;

/**
 * Turns untrusted input into a clean filter set.
 */
final class Filters {

	const DEFAULT_PER_PAGE = 9;
	const MAX_PER_PAGE     = 50;
	const MAX_SEARCH       = 100;

	/**
	 * Allowed sort orders.
	 *
	 * @var string[]
	 */
	const ORDERS = array( 'newest', 'price_asc', 'price_desc', 'title' );

	/**
	 * Default (empty) filter set.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'category'  => '',
			'location'  => '',
			'min_price' => null,
			'max_price' => null,
			'search'    => '',
			'orderby'   => 'newest',
			'page'      => 1,
			'per_page'  => self::DEFAULT_PER_PAGE,
		);
	}

	/**
	 * Normalise raw input.
	 *
	 * @param array $input Raw values (strings or numbers), e.g. from a request.
	 * @return array Clean filter set with every key from defaults().
	 */
	public static function normalize( array $input ) {
		$filters = self::defaults();

		$filters['category'] = self::slug( $input['category'] ?? '' );
		$filters['location'] = self::slug( $input['location'] ?? '' );
		$filters['search']   = self::text( $input['search'] ?? '' );

		$min = self::price( $input['min_price'] ?? null );
		$max = self::price( $input['max_price'] ?? null );
		if ( null !== $min && null !== $max && $min > $max ) {
			list( $min, $max ) = array( $max, $min );
		}
		$filters['min_price'] = $min;
		$filters['max_price'] = $max;

		$orderby            = is_string( $input['orderby'] ?? null ) ? $input['orderby'] : '';
		$filters['orderby'] = in_array( $orderby, self::ORDERS, true ) ? $orderby : 'newest';

		$filters['page'] = max( 1, self::int( $input['page'] ?? 1 ) );

		$per_page            = self::int( $input['per_page'] ?? self::DEFAULT_PER_PAGE );
		$filters['per_page'] = $per_page < 1 ? self::DEFAULT_PER_PAGE : min( $per_page, self::MAX_PER_PAGE );

		return $filters;
	}

	/**
	 * Whether any narrowing filter (not paging or sorting) is set.
	 *
	 * @param array $filters Normalised filters.
	 * @return bool
	 */
	public static function is_filtered( array $filters ) {
		return '' !== $filters['category']
			|| '' !== $filters['location']
			|| '' !== $filters['search']
			|| null !== $filters['min_price']
			|| null !== $filters['max_price'];
	}

	/**
	 * Term slug: lowercase letters, digits, hyphens and underscores only.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	private static function slug( $value ) {
		if ( ! is_scalar( $value ) ) {
			return '';
		}
		$slug = strtolower( trim( (string) $value ) );
		return (string) preg_replace( '/[^a-z0-9_-]/', '', $slug );
	}

	/**
	 * Single-line search text without tags, trimmed to MAX_SEARCH characters.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	private static function text( $value ) {
		if ( ! is_scalar( $value ) ) {
			return '';
		}
		$text = (string) preg_replace( '/<[^>]*>/', '', (string) $value );
		$text = trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
		return function_exists( 'mb_substr' ) ? mb_substr( $text, 0, self::MAX_SEARCH ) : substr( $text, 0, self::MAX_SEARCH );
	}

	/**
	 * Non-negative price, or null when empty or not a number.
	 *
	 * @param mixed $value Raw value.
	 * @return float|null
	 */
	private static function price( $value ) {
		if ( null === $value || '' === $value || ! is_numeric( $value ) ) {
			return null;
		}
		return max( 0.0, round( (float) $value, 2 ) );
	}

	/**
	 * Integer from a raw value (0 when not numeric).
	 *
	 * @param mixed $value Raw value.
	 * @return int
	 */
	private static function int( $value ) {
		return is_numeric( $value ) ? (int) $value : 0;
	}
}
