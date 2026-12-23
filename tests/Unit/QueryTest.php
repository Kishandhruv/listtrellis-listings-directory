<?php
/**
 * Tests for Query::args() and Listing::format_price().
 *
 * @package ListTrellis
 */

namespace ListTrellis\Tests\Unit;

use ListTrellis\Filters;
use ListTrellis\Listing;
use ListTrellis\Query;
use PHPUnit\Framework\TestCase;

class QueryTest extends TestCase {

	private function args( array $input ) {
		return Query::args( Filters::normalize( $input ) );
	}

	public function test_defaults_query_published_listings_newest_first() {
		$args = $this->args( array() );

		$this->assertSame( 'listtrellis_listing', $args['post_type'] );
		$this->assertSame( 'publish', $args['post_status'] );
		$this->assertSame( Filters::DEFAULT_PER_PAGE, $args['posts_per_page'] );
		$this->assertSame( 1, $args['paged'] );
		$this->assertSame( array( 'date' => 'DESC' ), $args['orderby'] );
		$this->assertArrayNotHasKey( 's', $args );
		$this->assertArrayNotHasKey( 'tax_query', $args );
		$this->assertArrayNotHasKey( 'meta_query', $args );
	}

	public function test_search_and_terms() {
		$args = $this->args(
			array(
				'search'   => 'pizza',
				'category' => 'restaurants',
				'location' => 'downtown',
			)
		);

		$this->assertSame( 'pizza', $args['s'] );
		$this->assertSame( 'AND', $args['tax_query']['relation'] );
		$this->assertSame(
			array(
				'taxonomy' => 'listtrellis_category',
				'field'    => 'slug',
				'terms'    => array( 'restaurants' ),
			),
			$args['tax_query'][0]
		);
		$this->assertSame( 'listtrellis_location', $args['tax_query'][1]['taxonomy'] );
	}

	public function test_price_between() {
		$clause = $this->args(
			array(
				'min_price' => 10,
				'max_price' => 100,
			)
		)['meta_query']['price_range'];

		$this->assertSame( '_listtrellis_price', $clause['key'] );
		$this->assertSame( 'BETWEEN', $clause['compare'] );
		$this->assertSame( array( 10.0, 100.0 ), $clause['value'] );
		$this->assertSame( 'DECIMAL(12,2)', $clause['type'] );
	}

	public function test_price_min_only_and_max_only() {
		$min = $this->args( array( 'min_price' => 20 ) )['meta_query']['price_range'];
		$this->assertSame( '>=', $min['compare'] );
		$this->assertSame( 20.0, $min['value'] );

		$max = $this->args( array( 'max_price' => 0 ) )['meta_query']['price_range'];
		$this->assertSame( '<=', $max['compare'] );
		$this->assertSame( 0.0, $max['value'] );
	}

	public function test_price_sort_without_range_keeps_listings_without_price() {
		$args = $this->args( array( 'orderby' => 'price_asc' ) );

		$this->assertSame( 'OR', $args['meta_query']['price_range']['relation'] );
		$this->assertSame( 'EXISTS', $args['meta_query']['price_range']['price_set']['compare'] );
		$this->assertSame( 'NOT EXISTS', $args['meta_query']['price_range'][0]['compare'] );
		$this->assertSame(
			array(
				'price_set' => 'ASC',
				'date'      => 'DESC',
			),
			$args['orderby']
		);
	}

	public function test_price_sort_with_range_orders_by_range_clause() {
		$args = $this->args(
			array(
				'orderby'   => 'price_desc',
				'min_price' => 5,
			)
		);

		$this->assertSame( '>=', $args['meta_query']['price_range']['compare'] );
		$this->assertSame(
			array(
				'price_range' => 'DESC',
				'date'        => 'DESC',
			),
			$args['orderby']
		);
	}

	public function test_title_sort() {
		$this->assertSame( array( 'title' => 'ASC' ), $this->args( array( 'orderby' => 'title' ) )['orderby'] );
	}

	/**
	 * @dataProvider price_provider
	 */
	public function test_format_price( $price, $symbol, $expected ) {
		$this->assertSame( $expected, Listing::format_price( $price, $symbol ) );
	}

	public function price_provider() {
		return array(
			'whole'     => array( 1200, '$', '$1,200' ),
			'decimal'   => array( '9.5', '$', '$9.50' ),
			'zero'      => array( 0, '€', '€0' ),
			'empty'     => array( '', '$', '' ),
			'null'      => array( null, '$', '' ),
			'not a num' => array( 'free', '$', '' ),
		);
	}
}
