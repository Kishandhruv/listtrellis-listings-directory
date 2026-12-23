<?php
/**
 * Plugin Name:       ListTrellis - Listings & Directory
 * Plugin URI:        https://github.com/Kishandhruv/listtrellis
 * Description:       A listings directory for businesses, rentals or properties: custom post type, categories and locations, instant AJAX filters, a shortcode, a Gutenberg block and a REST API endpoint.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Kishan Dhruv
 * Author URI:        https://kishandhruv.netlify.app
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       listtrellis-listings-directory
 * Domain Path:       /languages
 *
 * @package ListTrellis
 */

defined( 'ABSPATH' ) || exit;

define( 'LISTTRELLIS_VERSION', '1.0.0' );
define( 'LISTTRELLIS_FILE', __FILE__ );
define( 'LISTTRELLIS_DIR', plugin_dir_path( __FILE__ ) );
define( 'LISTTRELLIS_URL', plugin_dir_url( __FILE__ ) );

require_once LISTTRELLIS_DIR . 'includes/class-filters.php';
require_once LISTTRELLIS_DIR . 'includes/class-query.php';
require_once LISTTRELLIS_DIR . 'includes/class-listing.php';
require_once LISTTRELLIS_DIR . 'includes/class-post-types.php';
require_once LISTTRELLIS_DIR . 'includes/class-renderer.php';
require_once LISTTRELLIS_DIR . 'includes/class-rest.php';
require_once LISTTRELLIS_DIR . 'includes/class-plugin.php';

register_activation_hook( __FILE__, array( ListTrellis\Plugin::class, 'activate' ) );
register_deactivation_hook( __FILE__, array( ListTrellis\Plugin::class, 'deactivate' ) );

add_action( 'plugins_loaded', array( ListTrellis\Plugin::class, 'boot' ) );
