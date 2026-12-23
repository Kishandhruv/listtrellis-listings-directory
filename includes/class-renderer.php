<?php
/**
 * Front-end directory output, shared by the shortcode, the block and the
 * REST endpoint (which returns freshly rendered results for AJAX filtering).
 *
 * @package ListTrellis
 */

namespace ListTrellis;

defined( 'ABSPATH' ) || exit;

/**
 * Renders the filter form, the listing grid and pagination.
 */
final class Renderer {

	/**
	 * URL parameter prefix, so filters never clash with WordPress's own
	 * query vars (s, paged, category...).
	 */
	const PARAM_PREFIX = 'lt_';

	/**
	 * Filter keys that can come from the page URL.
	 *
	 * @var string[]
	 */
	const URL_KEYS = array( 'category', 'location', 'min_price', 'max_price', 'search', 'orderby', 'page' );

	/**
	 * Default display options (shortcode attributes / block attributes).
	 *
	 * @return array
	 */
	public static function default_options() {
		return array(
			'per_page'     => Filters::DEFAULT_PER_PAGE,
			'columns'      => 3,
			'category'     => '',
			'location'     => '',
			'orderby'      => 'newest',
			'show_filters' => true,
		);
	}

	/**
	 * Render the whole directory.
	 *
	 * @param array $options Display options (see default_options()).
	 * @return string HTML.
	 */
	public static function directory( array $options ) {
		$options = self::clean_options( $options );

		// Values from the URL (shareable, and works without JavaScript).
		$from_url = array();
		foreach ( self::URL_KEYS as $key ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only public filters; normalised below.
			if ( isset( $_GET[ self::PARAM_PREFIX . $key ] ) ) {
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitised by Filters::normalize().
				$from_url[ $key ] = wp_unslash( $_GET[ self::PARAM_PREFIX . $key ] );
			}
		}

		$filters = self::filters_for( $options, $from_url );

		wp_enqueue_style( 'listtrellis-frontend' );
		wp_enqueue_script( 'listtrellis-frontend' );

		$config = array(
			'perPage'  => $options['per_page'],
			'category' => $options['category'],
			'location' => $options['location'],
		);

		ob_start();
		?>
		<div class="listtrellis" style="--listtrellis-columns: <?php echo (int) $options['columns']; ?>;" data-listtrellis="<?php echo esc_attr( (string) wp_json_encode( $config ) ); ?>">
			<?php
			if ( $options['show_filters'] ) {
				self::template(
					'filters.php',
					array(
						'filters'         => $filters,
						'locked'          => array(
							'category' => '' !== $options['category'],
							'location' => '' !== $options['location'],
						),
						'categories'      => self::terms( Query::TAX_CATEGORY ),
						'locations'       => self::terms( Query::TAX_LOCATION ),
						'prefix'          => self::PARAM_PREFIX,
						'default_orderby' => $options['orderby'],
					)
				);
			}
			?>
			<div class="listtrellis__results" aria-live="polite">
				<?php echo self::results( $filters ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in templates. ?>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	/**
	 * Merge display options with user-chosen filters. Locked options (a
	 * category or location set on the block/shortcode) cannot be overridden.
	 *
	 * @param array $options Clean display options.
	 * @param array $input   Raw user filters (URL or REST).
	 * @return array Normalised filters.
	 */
	public static function filters_for( array $options, array $input ) {
		$merged = array_merge(
			array( 'orderby' => $options['orderby'] ),
			$input,
			array( 'per_page' => $options['per_page'] )
		);
		foreach ( array( 'category', 'location' ) as $key ) {
			if ( '' !== $options[ $key ] ) {
				$merged[ $key ] = $options[ $key ];
			}
		}
		return Filters::normalize( $merged );
	}

	/**
	 * Clean display options.
	 *
	 * @param array $options Raw options.
	 * @return array
	 */
	public static function clean_options( array $options ) {
		$options = array_merge( self::default_options(), $options );
		$clean   = Filters::normalize(
			array(
				'per_page' => $options['per_page'],
				'category' => $options['category'],
				'location' => $options['location'],
				'orderby'  => $options['orderby'],
			)
		);

		return array(
			'per_page'     => $clean['per_page'],
			'columns'      => min( 4, max( 1, (int) $options['columns'] ) ),
			'category'     => $clean['category'],
			'location'     => $clean['location'],
			'orderby'      => $clean['orderby'],
			'show_filters' => filter_var( $options['show_filters'], FILTER_VALIDATE_BOOLEAN ),
		);
	}

	/**
	 * Run the query and render the result count, grid and pagination.
	 *
	 * @param array          $filters Normalised filters.
	 * @param \WP_Query|null $query   Already-run query for these filters (optional).
	 * @return string HTML.
	 */
	public static function results( array $filters, $query = null ) {
		$query = $query instanceof \WP_Query ? $query : self::query( $filters );

		ob_start();
		self::template(
			'results.php',
			array(
				'query'    => $query,
				'filters'  => $filters,
				'listings' => array_map( array( Listing::class, 'data' ), $query->posts ),
				'prefix'   => self::PARAM_PREFIX,
			)
		);
		return (string) ob_get_clean();
	}

	/**
	 * Run the listing query.
	 *
	 * @param array $filters Normalised filters.
	 * @return \WP_Query
	 */
	public static function query( array $filters ) {
		/**
		 * Filters the WP_Query arguments used for the directory.
		 *
		 * @param array $args    Query arguments.
		 * @param array $filters Normalised filters.
		 */
		$args = apply_filters( 'listtrellis_query_args', Query::args( $filters ), $filters );
		return new \WP_Query( $args );
	}

	/**
	 * Include a template; a theme can override it in /listtrellis/<name>.
	 *
	 * @param string $name Template file name.
	 * @param array  $vars Variables available in the template.
	 */
	public static function template( $name, array $vars = array() ) {
		$file = locate_template( 'listtrellis/' . $name );
		if ( ! $file ) {
			$file = LISTTRELLIS_DIR . 'templates/' . $name;
		}
		// phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- Simple template variables.
		extract( $vars, EXTR_SKIP );
		include $file;
	}

	/**
	 * Terms for a filter dropdown.
	 *
	 * @param string $taxonomy Taxonomy.
	 * @return \WP_Term[]
	 */
	private static function terms( $taxonomy ) {
		$terms = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => true,
			)
		);
		return is_wp_error( $terms ) ? array() : $terms;
	}
}
