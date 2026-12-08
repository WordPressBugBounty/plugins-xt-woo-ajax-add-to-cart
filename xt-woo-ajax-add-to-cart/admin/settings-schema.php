<?php
/**
 * XT Ajax Add To Cart settings schema (XT Framework 3).
 *
 * The plugin's settings are the framework's shared Add To Cart module (also loaded by Floating Cart).
 * Storage-compatible: every setting stays where 1.1.x keeps it, in the module's
 * `xt_framework_add-to-cart` Customizer array, under the same key and in the same shape
 * (framework-3.md 10.2). Field ids are the module's Customizer ids (admin/settings-schema-fields.php),
 * so nothing is migrated, the Customizer keeps working on the same values and a downgrade shows the
 * same settings. Ids are public: only add, never rename or remove. The plugin has no Pro tier.
 *
 * @package XT_WOOATC
 */

defined( 'ABSPATH' ) || exit;

return array(
	'version'   => 1,
	'storage'   => array(
		'type'   => 'array',
		'option' => 'xt_framework_add-to-cart',
	),

	'groups'    => array(
		array(
			'id'    => 'store',
			'title' => __( 'On your store', 'xt-woo-ajax-add-to-cart' ),
		),
		array(
			'id'    => 'behaviour',
			'title' => __( 'After adding', 'xt-woo-ajax-add-to-cart' ),
		),
	),

	// Section ids are the module's Customizer section ids.
	'sections'  => array(
		array(
			'id'          => 'shop',
			'group'       => 'store',
			'icon'        => 'grid',
			'part'        => 'shop',
			'visual'      => true,
			'title'       => __( 'Shop and category pages', 'xt-woo-ajax-add-to-cart' ),
			'description' => __( 'Add to cart without a page reload from product grids.', 'xt-woo-ajax-add-to-cart' ),
		),
		array(
			'id'          => 'single',
			'group'       => 'store',
			'icon'        => 'page',
			'part'        => 'single',
			'visual'      => true,
			'title'       => __( 'Product pages', 'xt-woo-ajax-add-to-cart' ),
			'description' => __( 'Add to cart without a page reload from the product page form.', 'xt-woo-ajax-add-to-cart' ),
		),
		array(
			'id'          => 'spinner',
			'group'       => 'store',
			'icon'        => 'refresh',
			'part'        => 'shop',
			'visual'      => true,
			'title'       => __( 'Loading spinner', 'xt-woo-ajax-add-to-cart' ),
			'description' => __( 'The spinner and check mark shown on the button while adding.', 'xt-woo-ajax-add-to-cart' ),
		),
		array(
			'id'          => 'redirections',
			'group'       => 'behaviour',
			'icon'        => 'external',
			'visual'      => false,
			'why'         => __( 'These settings decide where shoppers go after adding a product, not how the store looks.', 'xt-woo-ajax-add-to-cart' ),
			'title'       => __( 'Redirect after adding', 'xt-woo-ajax-add-to-cart' ),
			'description' => __( 'Send shoppers to the cart, the checkout or a page of your choice.', 'xt-woo-ajax-add-to-cart' ),
		),
	),

	'fields'    => require __DIR__ . '/settings-schema-fields.php',

	'modules'   => array(
		array(
			'id'          => 'core',
			'title'       => __( 'Ajax Add To Cart', 'xt-woo-ajax-add-to-cart' ),
			'description' => __( 'Add to cart without reloading the page, on shop and product pages.', 'xt-woo-ajax-add-to-cart' ),
			'default'     => true,
			'locked'      => true,
			'group'       => 'core',
			'section'     => 'shop',
		),
		array(
			'id'          => 'insights',
			'title'       => __( 'Insights', 'xt-woo-ajax-add-to-cart' ),
			'description' => __( 'Anonymous counts of products added to the cart without a page reload, from grids and product pages, with the most added products.', 'xt-woo-ajax-add-to-cart' ),
			'default'     => true,
			'group'       => 'features',
			'cost'        => __( 'No extra files on your store', 'xt-woo-ajax-add-to-cart' ),
		),
	),

	'preview'   => array(
		'url'    => 'shop',
		// Product page adds go through this AJAX action: it sees the unsaved values too.
		'ajax'   => array( 'xt_atc_single' ),
		'parts'  => array(
			array(
				// The 2.x Customizer CSS (selector rules): swapped in place from the server, no reload.
				'id'       => 'styles',
				'title'    => __( 'Styles', 'xt-woo-ajax-add-to-cart' ),
				'selector' => '#xirki-inline-styles-inline-css',
			),
			array(
				'id'       => 'shop',
				'title'    => __( 'Add to cart buttons in grids', 'xt-woo-ajax-add-to-cart' ),
				'selector' => '.add_to_cart_button',
				'section'  => 'shop',
			),
			array(
				'id'       => 'single',
				'title'    => __( 'Product page add to cart', 'xt-woo-ajax-add-to-cart' ),
				'selector' => 'form.cart',
				'section'  => 'single',
			),
			array(
				// Body classes the buttons read (hide the "View cart" link): instant class swap only.
				'id'       => 'page',
				'title'    => __( 'Page', 'xt-woo-ajax-add-to-cart' ),
				'selector' => 'body',
			),
		),
		'states' => array(
			array(
				'id'    => 'default',
				'title' => __( 'Shop', 'xt-woo-ajax-add-to-cart' ),
				'url'   => 'shop',
			),
			array(
				'id'    => 'product',
				'title' => __( 'Product page', 'xt-woo-ajax-add-to-cart' ),
				'url'   => 'product',
			),
			array(
				// The spinner, the check mark and the "View cart" link show only while and after adding.
				'id'     => 'adding',
				'title'  => __( 'Adding to cart', 'xt-woo-ajax-add-to-cart' ),
				'url'    => 'shop',
				'action' => 'xtWooatcPreview.adding',
			),
		),
	),

	'events'    => array(
		array(
			'id'     => 'shop',
			'label'  => __( 'Added to cart from a grid', 'xt-woo-ajax-add-to-cart' ),
			'object' => 'product',
			'ga4'    => 'add_to_cart',
		),
		array(
			'id'     => 'single',
			'label'  => __( 'Added to cart from a product page', 'xt-woo-ajax-add-to-cart' ),
			'object' => 'product',
			'ga4'    => 'add_to_cart',
		),
	),

	'reports'   => array(
		array(
			'id'     => 'summary',
			'title'  => __( 'Summary', 'xt-woo-ajax-add-to-cart' ),
			'type'   => 'totals',
			'events' => array( 'shop', 'single' ),
		),
		array(
			'id'    => 'adds',
			'title' => __( 'Adds from grids per day', 'xt-woo-ajax-add-to-cart' ),
			'type'  => 'series',
			'event' => 'shop',
		),
		array(
			'id'    => 'most_added',
			'title' => __( 'Most added from product pages', 'xt-woo-ajax-add-to-cart' ),
			'type'  => 'top',
			'event' => 'single',
			'limit' => 20,
		),
	),

	'analytics' => array(
		'retention_days' => 365,
	),

	'privacy'   => array(
		'data' => array(
			array(
				'type'  => 'events',
				'erase' => 'anonymize',
			),
		),
	),

	// New installs only (sites updating from 1.1.x never see it).
	'wizard'    => array(
		'steps' => array(
			array(
				'id'     => 'where',
				'title'  => __( 'Where should products be added without a page reload?', 'xt-woo-ajax-add-to-cart' ),
				'fields' => array( 'ajax_add_to_cart', 'single_ajax_add_to_cart' ),
			),
		),
	),
);
