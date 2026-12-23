<?php
/**
 * Tests for Filters::normalize().
 *
 * @package ListTrellis
 */

namespace ListTrellis\Tests\Unit;

use ListTrellis\Filters;
use PHPUnit\Framework\TestCase;

class FiltersTest extends TestCase {

	public function test_empty_input_gives_defaults() {
		$this->assertSame( Filters::defaults(), Filters::normalize( array() ) );
		$this->assertFalse( Filters::is_filtered( Filters::normalize( array() ) ) );
	}

	public function test_slugs_are_cleaned() {
		$filters = Filters::normalize(
			array(
				'category' => ' Restaurants<script>',
				'location' => 'old-town_2',
			)
		);
		$this->assertSame( 'restaurantsscript', $filters['category'] );
		$this->assertSame( 'old-town_2', $filters['location'] );
	}

	public function test_non_scalar_values_are_ignored() {
		$filters = Filters::normalize(
			array(
				'category' => array( 'a', 'b' ),
				'search'   => array( 'x' ),
				'orderby'  => array( 'title' ),
			)
		);
		$this->assertSame( '', $filters['category'] );
		$this->assertSame( '', $filters['search'] );
		$this->assertSame( 'newest', $filters['orderby'] );
	}

	public function test_search_strips_tags_collapses_space_and_is_limited() {
		$filters = Filters::normalize( array( 'search' => "  <b>pizza</b>\n\n  place " ) );
		$this->assertSame( 'pizza place', $filters['search'] );

		$long = Filters::normalize( array( 'search' => str_repeat( 'a', 300 ) ) );
		$this->assertSame( Filters::MAX_SEARCH, strlen( $long['search'] ) );
	}

	public function test_prices_are_parsed_and_invalid_values_dropped() {
		$filters = Filters::normalize(
			array(
				'min_price' => '10.555',
				'max_price' => 'abc',
			)
		);
		$this->assertSame( 10.56, $filters['min_price'] );
		$this->assertNull( $filters['max_price'] );
		$this->assertTrue( Filters::is_filtered( $filters ) );
	}

	public function test_negative_price_becomes_zero() {
		$filters = Filters::normalize( array( 'min_price' => '-5' ) );
		$this->assertSame( 0.0, $filters['min_price'] );
	}

	public function test_reversed_price_range_is_swapped() {
		$filters = Filters::normalize(
			array(
				'min_price' => 200,
				'max_price' => 50,
			)
		);
		$this->assertSame( 50.0, $filters['min_price'] );
		$this->assertSame( 200.0, $filters['max_price'] );
	}

	public function test_unknown_orderby_falls_back_to_newest() {
		$this->assertSame( 'newest', Filters::normalize( array( 'orderby' => 'rand' ) )['orderby'] );
		$this->assertSame( 'price_desc', Filters::normalize( array( 'orderby' => 'price_desc' ) )['orderby'] );
	}

	/**
	 * @dataProvider paging_provider
	 */
	public function test_paging_is_clamped( $page, $per_page, $expected_page, $expected_per_page ) {
		$filters = Filters::normalize(
			array(
				'page'     => $page,
				'per_page' => $per_page,
			)
		);
		$this->assertSame( $expected_page, $filters['page'] );
		$this->assertSame( $expected_per_page, $filters['per_page'] );
	}

	public function paging_provider() {
		return array(
			'normal'         => array( '3', '12', 3, 12 ),
			'zero and zero'  => array( 0, 0, 1, Filters::DEFAULT_PER_PAGE ),
			'negative'       => array( -4, -1, 1, Filters::DEFAULT_PER_PAGE ),
			'too many'       => array( 2, 500, 2, Filters::MAX_PER_PAGE ),
			'not numeric'    => array( 'x', 'y', 1, Filters::DEFAULT_PER_PAGE ),
		);
	}
}
