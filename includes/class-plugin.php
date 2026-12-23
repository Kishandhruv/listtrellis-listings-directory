<?php
/**
 * Plugin bootstrap: assets, shortcode, block and single-listing details.
 *
 * @package ListTrellis
 */

namespace ListTrellis;

defined( 'ABSPATH' ) || exit;

/**
 * Wires up all components.
 */
final class Plugin {

	/**
	 * Boot (runs on plugins_loaded).
	 */
	public static function boot() {
		( new Post_Types() )->init();
		( new Rest() )->init();

		add_action( 'init', array( __CLASS__, 'register_assets' ) );
		add_action( 'init', array( __CLASS__, 'register_block' ) );
		add_shortcode( 'listtrellis', array( __CLASS__, 'shortcode' ) );
		add_filter( 'the_content', array( __CLASS__, 'single_details' ) );

		if ( is_admin() ) {
			require_once LISTTRELLIS_DIR . 'includes/admin/class-meta-box.php';
			( new Admin\Meta_Box() )->init();
		}

		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			require_once LISTTRELLIS_DIR . 'includes/class-cli.php';
			\WP_CLI::add_command( 'listtrellis', CLI::class );
		}
	}

	/**
	 * Activation: register the post type, then refresh permalinks so
	 * /listings/ works straight away.
	 */
	public static function activate() {
		Post_Types::register();
		flush_rewrite_rules();
	}

	/**
	 * Deactivation: remove our rewrite rules.
	 */
	public static function deactivate() {
		flush_rewrite_rules();
	}

	/**
	 * Register (not enqueue) front-end assets; the renderer enqueues them
	 * only on pages that show a directory.
	 */
	public static function register_assets() {
		wp_register_style( 'listtrellis-frontend', LISTTRELLIS_URL . 'assets/css/frontend.css', array(), LISTTRELLIS_VERSION );
		wp_register_script(
			'listtrellis-frontend',
			LISTTRELLIS_URL . 'assets/js/frontend.js',
			array(),
			LISTTRELLIS_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		wp_localize_script(
			'listtrellis-frontend',
			'listtrellisData',
			array(
				'restUrl' => esc_url_raw( rest_url( Rest::NAMESPACE_V1 . '/listings' ) ),
				'prefix'  => Renderer::PARAM_PREFIX,
				'i18n'    => array(
					'error' => __( 'Could not load listings. Please try again.', 'listtrellis-listings-directory' ),
				),
			)
		);
	}

	/**
	 * Register the dynamic "Listing Grid" block (rendered by PHP).
	 */
	public static function register_block() {
		register_block_type( LISTTRELLIS_DIR . 'blocks/listing-grid' );
	}

	/**
	 * [listtrellis] shortcode.
	 *
	 * Example: [listtrellis per_page="6" columns="2" category="restaurants" show_filters="no"]
	 *
	 * @param array|string $atts Shortcode attributes.
	 * @return string
	 */
	public static function shortcode( $atts ) {
		$atts = shortcode_atts( Renderer::default_options(), is_array( $atts ) ? $atts : array(), 'listtrellis' );
		return Renderer::directory( $atts );
	}

	/**
	 * Show the listing details panel above the content on single listings.
	 *
	 * @param string $content Post content.
	 * @return string
	 */
	public static function single_details( $content ) {
		if ( ! is_singular( Query::POST_TYPE ) || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}

		// Building a listing excerpt can run the_content again. Do not render
		// the single-listing panel recursively while that excerpt is generated.
		static $rendering_details = false;
		if ( $rendering_details || doing_filter( 'get_the_excerpt' ) ) {
			return $content;
		}

		wp_enqueue_style( 'listtrellis-frontend' );

		$rendering_details = true;
		$buffer_level      = ob_get_level();
		ob_start();
		try {
			Renderer::template( 'listing-details.php', array( 'listing' => Listing::data( get_post() ) ) );
			$details = ob_get_clean();
		} finally {
			while ( ob_get_level() > $buffer_level ) {
				ob_end_clean();
			}
			$rendering_details = false;
		}

		return $details . $content;
	}
}
