=== ListTrellis - Listings & Directory ===
Contributors: kishand01
Tags: directory, listings, business directory, real estate, ajax filter
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A listings directory with instant AJAX filters, a Gutenberg block, a shortcode and a REST API.

== Description ==

ListTrellis turns WordPress into a directory for businesses, rentals or properties.

* "Listings" post type with categories and locations
* Listing details: price, address, phone, email, website and a Featured badge
* Instant filters by keyword, category, location, price range and sort order, without page reloads
* Filtered views have their own URL, so they can be shared and bookmarked
* Works without JavaScript too
* "Listing Grid" block with a live preview, or the [listtrellis] shortcode
* REST API endpoint: /wp-json/listtrellis/v1/listings
* Theme-overridable templates and developer filters
* WP-CLI command to create demo listings: wp listtrellis seed

== Installation ==

1. Upload the plugin zip in Plugins → Add New → Upload Plugin, then activate it.
2. Add listings in Listings → Add New. Set categories, locations and details.
3. Add the "Listing Grid" block, or the [listtrellis] shortcode, to any page.

== Frequently Asked Questions ==

= How do I show only one category? =

In the block settings choose a Category, or use [listtrellis category="your-category-slug"]. The category filter is then hidden.

= How do I change the currency symbol? =

Add this to your theme's functions.php or a code snippets plugin:
add_filter( 'listtrellis_currency_symbol', function () { return '€'; } );

= Will deleting the plugin delete my listings? =

No. Your listings are kept. To remove them as well, add define( 'LISTTRELLIS_REMOVE_ALL_DATA', true ); to wp-config.php before deleting the plugin.

= Can I change how the cards look? =

Yes. Copy a file from the plugin's templates folder to yourtheme/listtrellis/ and edit it.

== Changelog ==

= 1.0.0 =
* First release.
