<?php
/**
 * Directory filter form.
 *
 * A normal GET form: it works without JavaScript (the page reloads with the
 * filters in the URL); frontend.js upgrades it to instant AJAX filtering.
 *
 * Override by copying to yourtheme/listtrellis/filters.php.
 *
 * @package ListTrellis
 *
 * @var array      $filters         Current normalised filters.
 * @var array      $locked          Which taxonomies are fixed by the block/shortcode.
 * @var \WP_Term[] $categories      Category terms.
 * @var \WP_Term[] $locations       Location terms.
 * @var string     $prefix          URL parameter prefix.
 * @var string     $default_orderby Sort order set on the block/shortcode.
 */

defined( 'ABSPATH' ) || exit;

$listtrellis_uid     = wp_unique_id( 'listtrellis-' );
$listtrellis_orders  = array(
	'newest'     => __( 'Newest', 'listtrellis-listings-directory' ),
	'price_asc'  => __( 'Price: low to high', 'listtrellis-listings-directory' ),
	'price_desc' => __( 'Price: high to low', 'listtrellis-listings-directory' ),
	'title'      => __( 'Name (A-Z)', 'listtrellis-listings-directory' ),
);
$listtrellis_selects = array(
	'category' => array( __( 'Category', 'listtrellis-listings-directory' ), __( 'All categories', 'listtrellis-listings-directory' ), $categories ),
	'location' => array( __( 'Location', 'listtrellis-listings-directory' ), __( 'All locations', 'listtrellis-listings-directory' ), $locations ),
);
?>
<form class="listtrellis-filters" method="get" role="search" aria-label="<?php esc_attr_e( 'Filter listings', 'listtrellis-listings-directory' ); ?>">
	<div class="listtrellis-filters__field listtrellis-filters__field--search">
		<label for="<?php echo esc_attr( $listtrellis_uid ); ?>-search"><?php esc_html_e( 'Search', 'listtrellis-listings-directory' ); ?></label>
		<input type="search" id="<?php echo esc_attr( $listtrellis_uid ); ?>-search" name="<?php echo esc_attr( $prefix ); ?>search" value="<?php echo esc_attr( $filters['search'] ); ?>" placeholder="<?php esc_attr_e( 'Name or keyword', 'listtrellis-listings-directory' ); ?>">
	</div>

	<?php foreach ( $listtrellis_selects as $listtrellis_key => list( $listtrellis_label, $listtrellis_all, $listtrellis_terms ) ) : ?>
		<?php
		if ( $locked[ $listtrellis_key ] || ! $listtrellis_terms ) {
			continue;
		}
		?>
		<div class="listtrellis-filters__field">
			<label for="<?php echo esc_attr( $listtrellis_uid . '-' . $listtrellis_key ); ?>"><?php echo esc_html( $listtrellis_label ); ?></label>
			<select id="<?php echo esc_attr( $listtrellis_uid . '-' . $listtrellis_key ); ?>" name="<?php echo esc_attr( $prefix . $listtrellis_key ); ?>">
				<option value=""><?php echo esc_html( $listtrellis_all ); ?></option>
				<?php foreach ( $listtrellis_terms as $listtrellis_term ) : ?>
					<option value="<?php echo esc_attr( $listtrellis_term->slug ); ?>" <?php selected( $filters[ $listtrellis_key ], $listtrellis_term->slug ); ?>>
						<?php echo esc_html( $listtrellis_term->name ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</div>
	<?php endforeach; ?>

	<fieldset class="listtrellis-filters__field listtrellis-filters__price">
		<legend><?php esc_html_e( 'Price', 'listtrellis-listings-directory' ); ?></legend>
		<label class="screen-reader-text" for="<?php echo esc_attr( $listtrellis_uid ); ?>-min"><?php esc_html_e( 'Minimum price', 'listtrellis-listings-directory' ); ?></label>
		<input type="number" id="<?php echo esc_attr( $listtrellis_uid ); ?>-min" name="<?php echo esc_attr( $prefix ); ?>min_price" value="<?php echo esc_attr( (string) $filters['min_price'] ); ?>" min="0" step="any" inputmode="decimal" placeholder="<?php esc_attr_e( 'Min', 'listtrellis-listings-directory' ); ?>">
		<span aria-hidden="true">-</span>
		<label class="screen-reader-text" for="<?php echo esc_attr( $listtrellis_uid ); ?>-max"><?php esc_html_e( 'Maximum price', 'listtrellis-listings-directory' ); ?></label>
		<input type="number" id="<?php echo esc_attr( $listtrellis_uid ); ?>-max" name="<?php echo esc_attr( $prefix ); ?>max_price" value="<?php echo esc_attr( (string) $filters['max_price'] ); ?>" min="0" step="any" inputmode="decimal" placeholder="<?php esc_attr_e( 'Max', 'listtrellis-listings-directory' ); ?>">
	</fieldset>

	<div class="listtrellis-filters__field">
		<label for="<?php echo esc_attr( $listtrellis_uid ); ?>-orderby"><?php esc_html_e( 'Sort by', 'listtrellis-listings-directory' ); ?></label>
		<select id="<?php echo esc_attr( $listtrellis_uid ); ?>-orderby" name="<?php echo esc_attr( $prefix ); ?>orderby" data-default="<?php echo esc_attr( $default_orderby ); ?>">
			<?php foreach ( $listtrellis_orders as $listtrellis_value => $listtrellis_text ) : ?>
				<option value="<?php echo esc_attr( $listtrellis_value ); ?>" <?php selected( $filters['orderby'], $listtrellis_value ); ?>><?php echo esc_html( $listtrellis_text ); ?></option>
			<?php endforeach; ?>
		</select>
	</div>

	<div class="listtrellis-filters__actions">
		<button type="submit" class="listtrellis-filters__submit"><?php esc_html_e( 'Filter', 'listtrellis-listings-directory' ); ?></button>
		<button type="reset" class="listtrellis-filters__reset"><?php esc_html_e( 'Reset', 'listtrellis-listings-directory' ); ?></button>
	</div>
</form>
