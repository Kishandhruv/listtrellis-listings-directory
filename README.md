# ListTrellis - Listings & Directory Plugin for WordPress

![WordPress](https://img.shields.io/badge/WordPress-6.5%2B-21759B?logo=wordpress&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)
![REST API](https://img.shields.io/badge/REST%20API-listtrellis%2Fv1-0A7)
![CI](https://github.com/Kishandhruv/listtrellis/actions/workflows/ci.yml/badge.svg)
![License](https://img.shields.io/badge/license-GPLv2%2B-blue)

> 📘 **New here?** The [User Guide](USER_GUIDE.md) walks through installation and every feature step by step.

Build a **business directory, rental board or property listing site** on WordPress. Visitors filter by **category, location, price and keyword**, and the results update **instantly without a page reload**. Add the directory anywhere with a **Gutenberg block** or a **shortcode**, and read the data from your own apps through a **custom REST API endpoint**.

<!-- Add a GIF here: assets/screenshots/demo.gif (filters updating the grid) -->

## Features

- **"Listings" custom post type** with archive at `/listings/`, featured images, excerpts and block editor support.
- **Two taxonomies**: *Listing Categories* and *Locations* (hierarchical, shown as admin columns).
- **Listing details meta box** (native, no ACF needed): price, address, phone, email, website and a *Featured* flag. Saved with nonce + capability checks and per-field sanitising.
- **Instant AJAX filters**: search (debounced), category, location, min/max price and sort (newest, price ↑/↓, name).
  - The URL updates as you filter, so filtered views can be **shared and bookmarked**.
  - **Progressive enhancement**: without JavaScript the same form works with normal page loads.
  - Accessible: labelled fields, `aria-live` results, `aria-busy` while loading, real pagination links.
- **Gutenberg block "Listing Grid"**: live server-rendered preview, settings for per page, columns (1-4), fixed category/location, default sort and showing filters.
- **Shortcode** `[listtrellis]` with the same options.
- **Custom REST endpoint** `GET /wp-json/listtrellis/v1/listings` with validated arguments and `X-WP-Total` headers. Listing meta is also exposed in the core `wp/v2` endpoint.
- **Single listing details panel** (price, category, location, address, click-to-call phone, spam-protected email, website).
- **Theme-overridable templates** (`yourtheme/listtrellis/*.php`) and filters for query args, listing data and currency symbol.
- **WP-CLI demo data**: `wp listtrellis seed --count=12`.
- **Safe uninstall**: your listings are kept unless you opt in to removing them.

## How it works

```
 Filter form ──(fetch, debounced)──► GET /wp-json/listtrellis/v1/listings?…&html=1
 (block or shortcode)                         │
        ▲                                     ▼
        │                         Filters::normalize()   ◄── also used for URL params,
        │                                     │               block & shortcode options
        │                                     ▼
        │                         Query::args() ──► WP_Query
        │                                     │
        └──── results HTML + JSON ◄── Renderer (templates/results.php, listing-card.php)
```

Every input (URL, shortcode, block attributes, REST) goes through **one normaliser** (`Filters`), and one pure **query builder** (`Query`) turns it into `WP_Query` arguments. Both are pure PHP and covered by unit tests. The same PHP templates render the first page load and every AJAX update, so the markup never drifts apart.

## Installation

1. Download `listtrellis.zip` from the [latest release](https://github.com/Kishandhruv/listtrellis/releases).
2. **Plugins → Add New → Upload Plugin**, choose the zip, **Install Now → Activate**.
3. Add listings under **Listings → Add New**, or create demo data with `wp listtrellis seed`.
4. Add the **Listing Grid** block (or `[listtrellis]`) to any page.

## Usage

### Shortcode

```text
[listtrellis]
[listtrellis per_page="6" columns="2"]
[listtrellis category="restaurants" location="downtown" orderby="price_asc"]
[listtrellis show_filters="no"]
```

| Attribute | Default | Values |
|---|---|---|
| `per_page` | `9` | 1-50 |
| `columns` | `3` | 1-4 |
| `category` | *(any)* | category slug - fixes the category and hides its filter |
| `location` | *(any)* | location slug - fixes the location and hides its filter |
| `orderby` | `newest` | `newest`, `price_asc`, `price_desc`, `title` |
| `show_filters` | `yes` | `yes` / `no` |

### REST API

```http
GET /wp-json/listtrellis/v1/listings?category=restaurants&min_price=20&max_price=100&orderby=price_asc&page=1&per_page=9
```

| Parameter | Type | Notes |
|---|---|---|
| `category`, `location` | string | term slug |
| `search` | string | keyword |
| `min_price`, `max_price` | number | ≥ 0; a reversed range is swapped |
| `orderby` | enum | `newest` (default), `price_asc`, `price_desc`, `title` |
| `page` | integer | ≥ 1 |
| `per_page` | integer | 1-50, default 9 |
| `html` | boolean | also return rendered results HTML |

Response:

```json
{
  "total": 14,
  "pages": 2,
  "page": 1,
  "listings": [
    {
      "id": 42,
      "title": "Golden Restaurant 1",
      "link": "https://example.com/listings/golden-restaurant-1/",
      "excerpt": "A popular restaurant spot in Downtown…",
      "price": 47,
      "price_formatted": "$47",
      "address": "11 Park Ave, Downtown",
      "phone": "+1 555 0101",
      "email": "",
      "website": "https://example.com/",
      "featured": false,
      "image": "",
      "categories": ["Restaurants"],
      "locations": ["Downtown"]
    }
  ]
}
```

### Hooks

| Hook | Type | Use |
|---|---|---|
| `listtrellis_query_args` | filter | Change the `WP_Query` arguments (`$args`, `$filters`). |
| `listtrellis_listing_data` | filter | Add or change fields in cards and the REST response (`$data`, `$post`). |
| `listtrellis_currency_symbol` | filter | Currency symbol, default `$`. |

```php
add_filter( 'listtrellis_currency_symbol', fn() => '₹' );
```

### Template overrides

Copy any file from `templates/` to `yourtheme/listtrellis/` and edit it:
`filters.php`, `results.php`, `listing-card.php`, `listing-details.php`.

## Development

```bash
composer install
composer test     # PHPUnit: filter normalising, query builder, price formatting
composer lint     # PHPCS with WordPress Coding Standards
npx wp-env start  # local WordPress at http://localhost:8888 (needs Docker)
npx wp-env run cli wp listtrellis seed
```

The block editor script is plain JavaScript using the global `wp` packages, so there is **no build step**.

### Project structure

```
listtrellis/
├── listtrellis.php            # Plugin header, constants, bootstrap
├── includes/
│   ├── class-plugin.php       # Hooks: assets, shortcode, block, single details, CLI
│   ├── class-post-types.php   # CPT, taxonomies, registered meta
│   ├── class-listing.php      # Meta fields, sanitising, display data
│   ├── class-filters.php      # Input normaliser (pure PHP)
│   ├── class-query.php        # WP_Query args builder (pure PHP)
│   ├── class-renderer.php     # Directory output + template loader
│   ├── class-rest.php         # GET /listtrellis/v1/listings
│   ├── class-cli.php          # wp listtrellis seed
│   └── admin/class-meta-box.php
├── blocks/listing-grid/       # block.json, editor script, render.php
├── templates/                 # Theme-overridable templates
├── assets/                    # Front-end CSS and JS
└── tests/Unit/                # PHPUnit tests
```

## Releasing

Push a tag such as `v1.0.0`. The release workflow builds `listtrellis.zip` with `git archive` (dev files are excluded through `.gitattributes`) and attaches it to a GitHub Release.

## License

[GPLv2 or later](LICENSE) © Kishan Dhruv
