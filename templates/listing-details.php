<?php
/**
 * Details panel shown above the content on a single listing.
 *
 * Override by copying to yourtheme/listtrellis/listing-details.php.
 *
 * @package ListTrellis
 *
 * @var array $listing Listing data (see Listing::data()).
 */

defined( 'ABSPATH' ) || exit;

$listtrellis_rows = array_filter(
	array(
		__( 'Price', 'listtrellis-listings-directory' )    => esc_html( $listing['price_formatted'] ),
		__( 'Category', 'listtrellis-listings-directory' ) => esc_html( implode( ', ', $listing['categories'] ) ),
		__( 'Location', 'listtrellis-listings-directory' ) => esc_html( implode( ', ', $listing['locations'] ) ),
		__( 'Address', 'listtrellis-listings-directory' )  => esc_html( $listing['address'] ),
		__( 'Phone', 'listtrellis-listings-directory' )    => $listing['phone'] ? sprintf( '<a href="tel:%s">%s</a>', esc_attr( preg_replace( '/[^0-9+]/', '', $listing['phone'] ) ), esc_html( $listing['phone'] ) ) : '',
		__( 'Email', 'listtrellis-listings-directory' )    => $listing['email'] ? sprintf( '<a href="mailto:%1$s">%1$s</a>', esc_html( antispambot( $listing['email'] ) ) ) : '',
		__( 'Website', 'listtrellis-listings-directory' )  => $listing['website'] ? sprintf( '<a href="%s" rel="noopener nofollow">%s</a>', esc_url( $listing['website'] ), esc_html( wp_parse_url( $listing['website'], PHP_URL_HOST ) ) ) : '',
	)
);

if ( ! $listtrellis_rows ) {
	return;
}
?>
<div class="listtrellis-details<?php echo $listing['featured'] ? ' is-featured' : ''; ?>">
	<?php if ( $listing['featured'] ) : ?>
		<span class="listtrellis-card__badge"><?php esc_html_e( 'Featured', 'listtrellis-listings-directory' ); ?></span>
	<?php endif; ?>
	<dl class="listtrellis-details__list">
		<?php foreach ( $listtrellis_rows as $listtrellis_label => $listtrellis_value ) : ?>
			<div>
				<dt><?php echo esc_html( $listtrellis_label ); ?></dt>
				<dd><?php echo wp_kses_post( $listtrellis_value ); ?></dd>
			</div>
		<?php endforeach; ?>
	</dl>
</div>
