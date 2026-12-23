<?php
/**
 * Result count, listing grid and pagination.
 *
 * Also returned by the REST endpoint (html=1) for AJAX filtering.
 * Override by copying to yourtheme/listtrellis/results.php.
 *
 * @package ListTrellis
 *
 * @var \WP_Query $query    Listing query.
 * @var array     $filters  Normalised filters.
 * @var array[]   $listings Listing data (see Listing::data()).
 * @var string    $prefix   URL parameter prefix.
 */

defined( 'ABSPATH' ) || exit;

$listtrellis_total = (int) $query->found_posts;
$listtrellis_pages = (int) $query->max_num_pages;
?>
<p class="listtrellis__count">
	<?php
	/* translators: %s: number of listings. */
	echo esc_html( sprintf( _n( '%s listing found', '%s listings found', $listtrellis_total, 'listtrellis-listings-directory' ), number_format_i18n( $listtrellis_total ) ) );
	?>
</p>

<?php if ( $listings ) : ?>
	<ul class="listtrellis__grid">
		<?php foreach ( $listings as $listtrellis_listing ) : ?>
			<li class="listtrellis__item">
				<?php ListTrellis\Renderer::template( 'listing-card.php', array( 'listing' => $listtrellis_listing ) ); ?>
			</li>
		<?php endforeach; ?>
	</ul>
<?php else : ?>
	<p class="listtrellis__empty"><?php esc_html_e( 'No listings match your filters. Try removing a filter or searching for something else.', 'listtrellis-listings-directory' ); ?></p>
<?php endif; ?>

<?php if ( $listtrellis_pages > 1 ) : ?>
	<nav class="listtrellis__pagination" aria-label="<?php esc_attr_e( 'Listings pages', 'listtrellis-listings-directory' ); ?>">
		<?php for ( $listtrellis_i = 1; $listtrellis_i <= $listtrellis_pages; $listtrellis_i++ ) : ?>
			<?php if ( $listtrellis_i === $filters['page'] ) : ?>
				<span class="listtrellis__page is-current" aria-current="page"><?php echo esc_html( number_format_i18n( $listtrellis_i ) ); ?></span>
			<?php else : ?>
				<a class="listtrellis__page" data-page="<?php echo esc_attr( (string) $listtrellis_i ); ?>" href="<?php echo esc_url( add_query_arg( $prefix . 'page', $listtrellis_i ) ); ?>">
					<span class="screen-reader-text"><?php esc_html_e( 'Page', 'listtrellis-listings-directory' ); ?> </span><?php echo esc_html( number_format_i18n( $listtrellis_i ) ); ?>
				</a>
			<?php endif; ?>
		<?php endfor; ?>
	</nav>
<?php endif; ?>
