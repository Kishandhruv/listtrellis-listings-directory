<?php
/**
 * One listing card in the grid.
 *
 * Override by copying to yourtheme/listtrellis/listing-card.php.
 *
 * @package ListTrellis
 *
 * @var array $listing Listing data (see Listing::data()).
 */

defined( 'ABSPATH' ) || exit;
?>
<article class="listtrellis-card<?php echo $listing['featured'] ? ' is-featured' : ''; ?>">
	<a class="listtrellis-card__media" href="<?php echo esc_url( $listing['link'] ); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( $listing['image'] ) : ?>
			<img src="<?php echo esc_url( $listing['image'] ); ?>" alt="" loading="lazy" decoding="async">
		<?php else : ?>
			<span class="listtrellis-card__placeholder"></span>
		<?php endif; ?>
		<?php if ( $listing['featured'] ) : ?>
			<span class="listtrellis-card__badge"><?php esc_html_e( 'Featured', 'listtrellis-listings-directory' ); ?></span>
		<?php endif; ?>
	</a>
	<div class="listtrellis-card__body">
		<?php if ( $listing['categories'] ) : ?>
			<p class="listtrellis-card__category"><?php echo esc_html( implode( ', ', $listing['categories'] ) ); ?></p>
		<?php endif; ?>
		<h3 class="listtrellis-card__title"><a href="<?php echo esc_url( $listing['link'] ); ?>"><?php echo esc_html( $listing['title'] ); ?></a></h3>
		<?php if ( $listing['excerpt'] ) : ?>
			<p class="listtrellis-card__excerpt"><?php echo esc_html( $listing['excerpt'] ); ?></p>
		<?php endif; ?>
		<div class="listtrellis-card__meta">
			<?php if ( $listing['locations'] ) : ?>
				<span class="listtrellis-card__location"><?php echo esc_html( implode( ', ', $listing['locations'] ) ); ?></span>
			<?php endif; ?>
			<?php if ( '' !== $listing['price_formatted'] ) : ?>
				<span class="listtrellis-card__price"><?php echo esc_html( $listing['price_formatted'] ); ?></span>
			<?php endif; ?>
		</div>
	</div>
</article>
