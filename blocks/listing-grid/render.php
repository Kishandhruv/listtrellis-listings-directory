<?php
/**
 * Server-side render for the Listing Grid block.
 *
 * @package ListTrellis
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$listtrellis_html = ListTrellis\Renderer::directory(
	array(
		'per_page'     => $attributes['perPage'] ?? 9,
		'columns'      => $attributes['columns'] ?? 3,
		'category'     => $attributes['category'] ?? '',
		'location'     => $attributes['location'] ?? '',
		'orderby'      => $attributes['orderby'] ?? 'newest',
		'show_filters' => $attributes['showFilters'] ?? true,
	)
);

printf(
	'<div %s>%s</div>',
	get_block_wrapper_attributes(), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes it.
	$listtrellis_html // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in templates.
);
