<?php
/**
 * XT Ajax Add To Cart for WooCommerce
 *
 * @package     XT_WOOATC
 * @author      XplodedThemes
 * @copyright   2018 XplodedThemes
 * @license     GPL-2.0+
 *
 * @wordpress-plugin
 * Plugin Name: XT Ajax Add To Cart for WooCommerce
 * Plugin URI:  https://xplodedthemes.com/products/woo-ajax-add-to-cart/
 * Description: Shop / Single Ajax Add To Cart for WooCommerce will allow users to add single products or variable products to the cart without the need to reload the entire site each time.
 * Version:     1.2.1
 * WC requires at least: 4.0
 * WC tested up to: 11.2.1
 * Author:      XplodedThemes
 * Author URI:  https://xplodedthemes.com
 * Text Domain: xt-woo-ajax-add-to-cart
 * Domain Path: /languages/
 * License:     GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 *
  */
 
// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

global $xt_wooatc_plugin;

$market = '##XT_MARKET##';
$market = ( strpos( $market, 'XT_MARKET' ) !== false ) ? 'freemius' : $market;

$xt_wooatc_plugin = array(
    'version'       => '1.2.1',
    'name'          => 'Ajax Add To Cart for WooCommerce',
    'menu_name'     => 'Ajax Add To Cart',
    'url'           => 'https://xplodedthemes.com/products/woo-ajax-add-to-cart/',
    'icon'          => 'dashicons-image-filter',
    'slug'          => 'xt-woo-ajax-add-to-cart',
	'prefix'        => 'xt_wooatc',
	'short_prefix'  => 'xt_wooatc',
    'market'        => $market,
    'markets'      => array(
        'freemius' => array(
            'id'            => 8641,
            'key'           => 'pk_1905ddbe3a63322ab5b416656d21d',
            'url'           => 'https://xplodedthemes.com/products/xt-woo-ajax-add-to-cart/',
            'freemium_slug' => 'xt-woo-ajax-add-to-cart'
        )
    ),
    'dependencies'  => array(
		array(
			'name'  => 'WooCommerce',
            'class' => 'WooCommerce',
            'slug'  => 'woocommerce'
		)
	),
    'conflicts' => array(),
    // XT Framework 3: the settings app, live preview, modules and Insights come from this schema. It keeps
    // every setting in the 1.1.x `xt_framework_add-to-cart` option (storage-compatible), so nothing is
    // migrated. An older (2.x) framework copy ignores the key and runs the plugin exactly as before. Free
    // only (no Pro build), so it counts as a WordPress.org build without a `wporg` key.
    'schema'        => __DIR__ . '/admin/settings-schema.php',
    // No Pro build exists, so every build is a WordPress.org build (no licence gate, opt-in news feed).
    'wporg'         => true,
    'file'          => __FILE__
);

if ( function_exists( 'xt_wooatc' ) ) {

    xt_wooatc()->access_manager()->set_basename(true, __FILE__);

}else{

    /**
     * Require XT Framework
     *
     * @since    1.0.0
     */
    require_once plugin_dir_path(__FILE__) . 'xt-framework/start.php';

    /**
     * Start the plugin once the XT Framework is loaded. Most builds load the framework as soon as
     * start.php is included, so the plugin starts right away. WordPress.org builds load the newest
     * bundled framework copy on plugins_loaded, and the plugin starts right after it.
     *
     * @since    1.2.0
     */
    $xt_wooatc_boot = static function () {

        if ( function_exists( 'xt_wooatc' ) ) {
            // Another copy of this plugin started while this one waited for the framework.
            xt_wooatc()->access_manager()->set_basename( false, __FILE__ );
            return;
        }

        if ( ! class_exists( 'XT_Framework' ) ) {
            return;
        }

        require_once plugin_dir_path( __FILE__ ) . 'class-core.php';

        /**
         * Plugin instance.
         *
         * @return XT_WOOATC
         */
        function xt_wooatc() {

            global $xt_wooatc_plugin;

            return XT_WOOATC::instance( $xt_wooatc_plugin );
        }

        // Run Plugin.
        xt_wooatc();
    };

    if ( class_exists( 'XT_Framework' ) ) {
        $xt_wooatc_boot();
    } else {
        add_action( 'plugins_loaded', $xt_wooatc_boot, -9999 );
    }

}
