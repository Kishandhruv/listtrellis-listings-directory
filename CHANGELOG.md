# Changelog

All notable changes to this project are documented here. The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/).

## [1.0.0] - 2026-11-27

### Added
- "Listings" custom post type with *Listing Categories* and *Locations* taxonomies.
- Listing details meta box: price, address, phone, email, website, featured.
- Instant AJAX filters (search, category, location, price range, sort) with shareable URLs and a no-JavaScript fallback.
- "Listing Grid" Gutenberg block and `[listtrellis]` shortcode.
- REST endpoint `GET /wp-json/listtrellis/v1/listings`.
- Single listing details panel.
- Theme-overridable templates and the `listtrellis_query_args`, `listtrellis_listing_data` and `listtrellis_currency_symbol` filters.
- `wp listtrellis seed` WP-CLI command for demo data.
- PHPUnit tests, PHPCS (WordPress Coding Standards) and GitHub Actions CI and release workflows.
