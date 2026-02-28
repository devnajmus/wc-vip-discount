<?php
/**
 * Plugin Name: WooCommerce VIP Discount
 * Plugin URI: https://github.com/devnajmus/WooCommerce-VIP-Discount
 * Description: Automatically applies a VIP Discount line item to the cart for logged-in customers whose lifetime spend exceeds a configurable threshold.
 * Version: 1.0.0
 * Author: MD Najmus Shadat
 * Author URI: https://github.com/devnajmus/
 * License: GPL-2.0+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wc-vip-discount
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * WC requires at least: 6.0
 * WC tested up to: 8.9
 *
 * @package WC_VIP_Discount
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

// Plugin constants
define( 'WC_VIP_DISCOUNT_VERSION',  '1.0.0' );
define( 'WC_VIP_DISCOUNT_FILE',     __FILE__ );
define( 'WC_VIP_DISCOUNT_PATH',     plugin_dir_path( __FILE__ ) );
define( 'WC_VIP_DISCOUNT_URL',      plugin_dir_url( __FILE__ ) );
define( 'WC_VIP_DISCOUNT_BASENAME', plugin_basename( __FILE__ ) );

// Autoloader
require_once WC_VIP_DISCOUNT_PATH . 'includes/class-autoloader.php';
\WC_VIP_Discount\Autoloader::register();

// Boot the plugin after all plugins have loaded
add_action( 'plugins_loaded', [ \WC_VIP_Discount\Plugin::class, 'instance' ] );
