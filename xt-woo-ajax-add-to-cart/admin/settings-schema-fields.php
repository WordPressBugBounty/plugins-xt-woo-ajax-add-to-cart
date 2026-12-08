<?php
/**
 * Ajax Add To Cart settings fields (XT Framework 3), generated from the Add To Cart module's Customizer fields and then
 * kept by hand: ids, sections, defaults, choices and the Free / Pro split are the 1.1.x ones
 * (tests/test-schema-parity.php fails on any difference). Ids are public: add, never rename or remove.
 *
 * Storage-compatible: values stay in the 1.1.x `xt_framework_add-to-cart` option, in the 1.1.x shapes (codecs).
 *
 * @package XT_WOOATC
 */

defined( 'ABSPATH' ) || exit;

return array(
	array(
		'id'      => 'show_archive_add_to_cart_button',
		'section' => 'shop',
		'label'   => __( 'Force showing add to cart button on shop page', 'xt-woo-ajax-add-to-cart' ),
		'type'    => 'toggle',
		'codec'   => 'one-zero',
		'default' => false,
		'help'    => __( 'Some themes do not show the add to cart button on the catalog. This will force it to show. Disable it if you see a duplicated button.', 'xt-woo-ajax-add-to-cart' ),
		'preview' => array( 'mode' => 'reload', 'part' => 'shop' ),
	),
	array(
		'id'      => 'ajax_add_to_cart',
		'section' => 'shop',
		'label'   => __( 'Enable Ajax Add To Cart', 'xt-woo-ajax-add-to-cart' ),
		'type'    => 'toggle',
		'codec'   => 'one-zero',
		'default' => true,
		'help'    => __( 'Enable Ajax Add To Cart on Shop / Archive Pages', 'xt-woo-ajax-add-to-cart' ),
		'preview' => array( 'mode' => 'reload', 'part' => 'shop' ),
	),
	array(
		'id'      => 'hide_view_cart_button',
		'section' => 'shop',
		'label'   => __( 'Hide "View Cart" Link after add to cart', 'xt-woo-ajax-add-to-cart' ),
		'type'    => 'toggle',
		'codec'   => 'one-zero',
		'default' => false,
		'preview' => array( 'mode' => 'class', 'part' => 'page', 'class' => 'xt_atc_hide_view_cart', 'state' => 'adding' ),
	),
	array(
		'id'      => 'single_ajax_add_to_cart',
		'section' => 'single',
		'label'   => __( 'Enable Ajax Add To Cart', 'xt-woo-ajax-add-to-cart' ),
		'type'    => 'toggle',
		'codec'   => 'one-zero',
		'default' => true,
		'help'    => __( 'Enable Ajax Add To Cart on Single Product Pages', 'xt-woo-ajax-add-to-cart' ),
		'preview' => array( 'mode' => 'reload' ),
	),
	array(
		'id'      => 'single_refresh_fragments',
		'section' => 'single',
		'label'   => __( 'Force Refresh Fragments After Adding', 'xt-woo-ajax-add-to-cart' ),
		'type'    => 'toggle',
		'codec'   => 'one-zero',
		'default' => false,
		'help'    => __( 'Enable this only if you notice that after adding a product to the cart, the totals are not correct due to conflicts with your theme or other plugins.', 'xt-woo-ajax-add-to-cart' ),
		'show_if' => array(
			array( 'single_ajax_add_to_cart', 'truthy' ),
		),
		'preview' => array( 'mode' => 'reload' ),
	),
	array(
		'id'      => 'single_added_scroll_to_notice',
		'section' => 'single',
		'label'   => __( 'Scroll up to success notice', 'xt-woo-ajax-add-to-cart' ),
		'type'    => 'toggle',
		'codec'   => 'one-zero',
		'default' => true,
		'help'    => __( 'Scroll up to "Added to cart" notice after successfully adding to cart.', 'xt-woo-ajax-add-to-cart' ),
		'show_if' => array(
			array( 'single_ajax_add_to_cart', 'truthy' ),
		),
		'preview' => array( 'mode' => 'reload' ),
	),
	array(
		'id'      => 'override_spinner',
		'section' => 'spinner',
		'label'   => __( 'Add To Cart Button Loading Spinner', 'xt-woo-ajax-add-to-cart' ),
		'type'    => 'toggle',
		'codec'   => 'one-zero',
		'default' => true,
		'help'    => __( 'If your theme does not show a loading spinner on the add to cart button when adding a product, this option will try and add one', 'xt-woo-ajax-add-to-cart' ),
		'preview' => array( 'mode' => 'reload', 'part' => 'shop', 'state' => 'adding' ),
	),
	array(
		'id'      => 'spinner_icon',
		'section' => 'spinner',
		'label'   => __( 'Add To Cart Button Loading Spinner', 'xt-woo-ajax-add-to-cart' ),
		'type'    => 'icon',
		'options' => xt_wooatc_schema_icons( 'spinner' ),
		'default' => 'xt_icon-spinner2',
		'show_if' => array(
			array( 'override_spinner', 'truthy' ),
		),
		'preview' => array( 'mode' => 'reload', 'part' => 'shop', 'state' => 'adding' ),
	),
	array(
		'id'      => 'checkmark_icon',
		'section' => 'spinner',
		'label'   => __( 'Add To Cart Button Added Checkmark', 'xt-woo-ajax-add-to-cart' ),
		'type'    => 'icon',
		'options' => xt_wooatc_schema_icons( 'checkmark' ),
		'default' => 'xt_icon-checkmark',
		'show_if' => array(
			array( 'override_spinner', 'truthy' ),
		),
		'preview' => array( 'mode' => 'reload', 'part' => 'shop', 'state' => 'adding' ),
	),
	array(
		'id'      => 'spinner_size',
		'section' => 'spinner',
		'label'   => __( 'Spinner Size', 'xt-woo-ajax-add-to-cart' ),
		'type'    => 'range',
		'default' => 1.3,
		'min'     => 1,
		'max'     => 2,
		'step'    => 0.1,
		'unit'    => 'x',
		'show_if' => array(
			array( 'override_spinner', 'truthy' ),
		),
		'preview' => array( 'mode' => 'refresh', 'part' => 'styles', 'state' => 'adding' ),
	),
	array(
		'id'      => 'redirection_enabled',
		'section' => 'redirections',
		'label'   => __( 'Enable Add To Cart Redirection', 'xt-woo-ajax-add-to-cart' ),
		'type'    => 'toggle',
		'codec'   => 'one-zero',
		'default' => false,
		'preview' => array( 'mode' => 'reload' ),
	),
	array(
		'id'      => 'redirection_to',
		'section' => 'redirections',
		'label'   => __( 'Redirect To', 'xt-woo-ajax-add-to-cart' ),
		'type'    => 'choice-cards',
		'options' => array( 'cart' => __( 'Cart', 'xt-woo-ajax-add-to-cart' ), 'checkout' => __( 'Checkout', 'xt-woo-ajax-add-to-cart' ), 'custom' => __( 'Custom Page', 'xt-woo-ajax-add-to-cart' ) ),
		'default' => 'cart',
		'show_if' => array(
			array( 'redirection_enabled', 'truthy' ),
		),
		'preview' => array( 'mode' => 'reload' ),
	),
	array(
		'id'      => 'redirection_to_custom',
		'section' => 'redirections',
		'label'   => __( 'Redirect To Custom Page', 'xt-woo-ajax-add-to-cart' ),
		'type'    => 'page',
		'default' => '',
		'show_if' => array(
			array( 'redirection_enabled', 'truthy' ),
			array( 'redirection_to', '=', 'custom' ),
		),
		'preview' => array( 'mode' => 'reload' ),
	),
);
