<?php
/**
 * Plugin Name:       WC Modern Crypto Donate
 * Plugin URI:        https://dippo.fr
 * Description:       Modern donation button connected to WooCommerce (Credit Card) and up to 8 cryptocurrencies.
 * Version:           1.1.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            DIPPO
 * Author URI:        https://dippo.fr
 * License:           GPLv3 or later
 * License URI:       https://gnu.org
 * Text Domain:       wc-modern-crypto-donate
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WCMD_VERSION', '1.1.0' );
define( 'WCMD_PATH', plugin_dir_path( __FILE__ ) );
define( 'WCMD_URL', plugin_dir_url( __FILE__ ) );

add_action( 'init', static function (): void {
	$locale    = determine_locale();
	$loco_file = WP_LANG_DIR . '/loco/plugins/wc-modern-crypto-donate-' . $locale . '.mo';
	if ( file_exists( $loco_file ) ) {
		load_textdomain( 'wc-modern-crypto-donate', $loco_file );
	} else {
		load_plugin_textdomain(
			'wc-modern-crypto-donate',
			false,
			dirname( plugin_basename( __FILE__ ) ) . '/languages'
		);
	}
}, 0 );

add_action( 'plugins_loaded', static function (): void {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	require_once WCMD_PATH . 'includes/class-wcmd-icons.php';
	require_once WCMD_PATH . 'includes/class-donate-settings.php';
	require_once WCMD_PATH . 'includes/class-donate-woocommerce.php';
	require_once WCMD_PATH . 'includes/class-donate-tester.php';

	new WCMD_Settings();
	new WCMD_WooCommerce();
	new WCMD_Tester();
} );
