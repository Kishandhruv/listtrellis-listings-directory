# ListTrellis User Guide

This guide explains how to install ListTrellis and use every feature. No coding needed. For developer documentation see [README.md](README.md).

## Contents

1. [Installation](#1-installation)
2. [Add categories and locations](#2-add-categories-and-locations)
3. [Add a listing](#3-add-a-listing)
4. [Show the directory on a page](#4-show-the-directory-on-a-page)
5. [How visitors use the filters](#5-how-visitors-use-the-filters)
6. [The single listing page](#6-the-single-listing-page)
7. [Demo data](#7-demo-data)
8. [Change the currency symbol](#8-change-the-currency-symbol)
9. [Change the design](#9-change-the-design)
10. [Troubleshooting](#10-troubleshooting)
11. [Uninstalling](#11-uninstalling)

## 1. Installation

1. In your WordPress admin go to **Plugins → Add New → Upload Plugin**.
2. Choose `listtrellis.zip` and click **Install Now**, then **Activate**.
3. A new **Listings** menu appears in the admin sidebar.

Your listings are available at `yoursite.com/listings/`. If that page shows "Not found", go to **Settings → Permalinks** and click **Save Changes** once.

## 2. Add categories and locations

- **Listings → Categories**: what the listing is, e.g. *Restaurants*, *Hotels*, *Apartments*.
- **Listings → Locations**: where it is, e.g. *Downtown*, *Riverside*.

Both can have parent items (e.g. *India → Mumbai*). Only categories and locations that have at least one published listing appear in the filters.

## 3. Add a listing

1. Go to **Listings → Add New**.
2. Enter the **title** and a **description**.
3. In the right sidebar, choose a **Category** and a **Location**, and set a **Featured image** (shown on the card).
4. Optional: fill in an **Excerpt**, the short text shown on the card.
5. Scroll down to the **Listing details** box:

| Field | Shown where |
|---|---|
| Price | Card and details panel. Used by the price filter and price sorting. Leave empty if there is no price. |
| Address | Details panel |
| Phone | Details panel, as a click-to-call link |
| Email | Details panel (hidden from spam bots) |
| Website | Details panel |
| Featured | Shows a **Featured** badge on the card |

6. Click **Publish**.

The **All Listings** screen shows the price, featured star, category and location for each listing.

## 4. Show the directory on a page

### Option A: the block (recommended)

1. Edit any page and click **+** (Add block).
2. Search for **Listing Grid** and insert it. A live preview appears.
3. Use the settings sidebar on the right:

| Setting | What it does |
|---|---|
| Listings per page | How many cards before pagination (1-50) |
| Columns | 1-4 cards per row on desktop. Tablets show up to 2, phones 1. |
| Show filters | Turn the filter bar on or off |
| Category | Show only one category. Its filter is hidden. |
| Location | Show only one location. Its filter is hidden. |
| Default sort | Newest, Price low→high, Price high→low, or Name A-Z |

### Option B: the shortcode

Add a **Shortcode** block (or paste into the Classic editor):

```text
[listtrellis]
```

Examples:

| You want | Shortcode |
|---|---|
| 6 listings, 2 columns | `[listtrellis per_page="6" columns="2"]` |
| Only restaurants | `[listtrellis category="restaurants"]` |
| Cheapest first | `[listtrellis orderby="price_asc"]` |
| No filter bar | `[listtrellis show_filters="no"]` |

Use the **slug** of a category or location (see **Listings → Categories**, "Slug" column).

## 5. How visitors use the filters

- **Search**: results update shortly after typing stops.
- **Category / Location**: results update right away.
- **Price**: enter a minimum, a maximum, or both. If they're the wrong way round, they are swapped.
- **Sort by**: newest, price or name.
- **Reset** clears everything.
- **Page numbers** load the next page without reloading.

The address bar updates while filtering (e.g. `?lt_category=hotels&lt_max_price=150`), so visitors can bookmark or share a filtered view. If JavaScript is off, a **Filter** button appears and the page reloads with the results.

## 6. The single listing page

Clicking a card opens the listing. A **details panel** above the description shows price, category, location, address, phone, email and website. Only filled-in fields are shown.

## 7. Demo data

To try the plugin quickly, run this with [WP-CLI](https://wp-cli.org/):

```bash
wp listtrellis seed --count=12
```

It creates 5 categories, 4 locations and 12 listings with prices, addresses and some featured listings. Delete them afterwards under **Listings → All Listings** (select all → Move to Trash).

## 8. Change the currency symbol

Prices show with `$` by default. To use another symbol, add this to your theme's `functions.php` or a code snippets plugin:

```php
add_filter( 'listtrellis_currency_symbol', function () {
	return '€';
} );
```

## 9. Change the design

- **Colors**: the accent color comes from your theme's *Primary* color when it has one.
- **Your own CSS**: add it in **Appearance → Customize → Additional CSS** (or the Site Editor's Styles → Additional CSS). Example:

```css
.listtrellis { --listtrellis-accent: #c2410c; --listtrellis-radius: 0; }
```

- **Change the HTML**: copy a file from `wp-content/plugins/listtrellis/templates/` into `wp-content/themes/your-theme/listtrellis/` and edit the copy. Your copy is used instead and survives plugin updates.

## 10. Troubleshooting

| Problem | Fix |
|---|---|
| `/listings/` or a listing shows "Not found" | **Settings → Permalinks → Save Changes** |
| A category is missing from the filter | It has no published listings yet |
| A listing doesn't appear in a price filter | Give it a price. Listings without a price only match when no price filter is set. |
| Filters reload the whole page | JavaScript is blocked or failed. Check the browser console. The plain form still works. |
| "Could not load listings" | A security plugin may block the REST API. Allow `/wp-json/listtrellis/v1/`. |

## 11. Uninstalling

Deactivating or deleting the plugin **keeps your listings** in the database. If you reinstall, everything comes back.

To delete all listings, categories and locations too, add this line to `wp-config.php` **before** deleting the plugin:

```php
define( 'LISTTRELLIS_REMOVE_ALL_DATA', true );
```
