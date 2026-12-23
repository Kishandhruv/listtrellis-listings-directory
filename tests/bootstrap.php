<?php
/**
 * PHPUnit bootstrap.
 *
 * Filters, Query and Listing::format_price() are pure PHP, so they are tested
 * without loading WordPress.
 *
 * @package ListTrellis
 */

define( 'ABSPATH', __DIR__ . '/' );

require_once dirname( __DIR__ ) . '/vendor/autoload.php';
require_once dirname( __DIR__ ) . '/includes/class-filters.php';
require_once dirname( __DIR__ ) . '/includes/class-query.php';
require_once dirname( __DIR__ ) . '/includes/class-listing.php';
