<?php
/**
 * WP_Query argument builder.
 *
 * Pure PHP (no WordPress calls), so the exact arguments are unit tested.
 *
 * @package ListTrellis
 */

namespace ListTrellis;

defined( 'ABSPATH' ) || exit;

/**
 * Builds WP_Query arguments from a normalised filter set.
 */
final class Query {

	const POST_TYPE    = 'listtrellis_listing';
	const TAX_CATEGORY = 'listtrellis_category';
	const TAX_LOCATION = 'listtrellis_location';
	const META_PRICE   = '_listtrellis_price';

	/**
	 * Build the arguments.
	 *
	 * @param array $filters Output of Filters::normalize().
	 * @return array WP_Query arguments.
	 */
	public static function args( array $filters ) {
		$args = array(
			'post_type'           => self::POST_TYPE,
			'post_status'         => 'publish',
			'posts_per_page'      => $filters['per_page'],
			'paged'               => $filters['page'],
			'ignore_sticky_posts' => true,
		);

		if ( '' !== $filters['search'] ) {
			$args['s'] = $filters['search'];
		}

		$tax_query = array();
		if ( '' !== $filters['category'] ) {
			$tax_query[] = self::term_clause( self::TAX_CATEGORY, $filters['category'] );
		}
		if ( '' !== $filters['location'] ) {
			$tax_query[] = self::term_clause( self::TAX_LOCATION, $filters['location'] );
		}
		if ( $tax_query ) {
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Filtering by term is the feature.
			$args['tax_query'] = array_merge( array( 'relation' => 'AND' ), $tax_query );
		}

		$meta_query = array();
		$price      = self::price_clause( $filters['min_price'], $filters['max_price'] );
		if ( $price ) {
			$meta_query['price_range'] = $price;
		}

		switch ( $filters['orderby'] ) {
			case 'price_asc':
			case 'price_desc':
				$direction = 'price_asc' === $filters['orderby'] ? 'ASC' : 'DESC';
				if ( ! $price ) {
					/*
					 * Ordering by a plain meta_key would drop listings that have
					 * no price. The EXISTS / NOT EXISTS pair keeps them (they sort
					 * as if empty) while still giving a named clause to order by.
					 */
					$meta_query['price_range'] = array(
						'relation'  => 'OR',
						'price_set' => array(
							'key'     => self::META_PRICE,
							'compare' => 'EXISTS',
							'type'    => 'DECIMAL(12,2)',
						),
						array(
							'key'     => self::META_PRICE,
							'compare' => 'NOT EXISTS',
						),
					);

					$args['orderby'] = array(
						'price_set' => $direction,
						'date'      => 'DESC',
					);
				} else {
					$args['orderby'] = array(
						'price_range' => $direction,
						'date'        => 'DESC',
					);
				}
				break;
			case 'title':
				$args['orderby'] = array( 'title' => 'ASC' );
				break;
			default:
				$args['orderby'] = array( 'date' => 'DESC' );
		}

		if ( $meta_query ) {
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Price range filter is the feature.
			$args['meta_query'] = $meta_query;
		}

		return $args;
	}

	/**
	 * Tax query clause for one slug.
	 *
	 * @param string $taxonomy Taxonomy.
	 * @param string $slug     Term slug.
	 * @return array
	 */
	private static function term_clause( $taxonomy, $slug ) {
		return array(
			'taxonomy' => $taxonomy,
			'field'    => 'slug',
			'terms'    => array( $slug ),
		);
	}

	/**
	 * Meta query clause for a price range, or null when no bound is set.
	 *
	 * @param float|null $min Minimum price.
	 * @param float|null $max Maximum price.
	 * @return array|null
	 */
	private static function price_clause( $min, $max ) {
		if ( null === $min && null === $max ) {
			return null;
		}

		$clause = array(
			'key'  => self::META_PRICE,
			'type' => 'DECIMAL(12,2)',
		);

		if ( null !== $min && null !== $max ) {
			$clause['value']   = array( $min, $max );
			$clause['compare'] = 'BETWEEN';
		} elseif ( null !== $min ) {
			$clause['value']   = $min;
			$clause['compare'] = '>=';
		} else {
			$clause['value']   = $max;
			$clause['compare'] = '<=';
		}

		return $clause;
	}
}
