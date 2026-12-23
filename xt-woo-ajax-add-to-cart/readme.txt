=== XT Ajax Add To Cart for WooCommerce ===
Contributors: xplodedthemes
Tags: ajax add to cart, add to cart, woocommerce add to cart, add to cart redirect, ajax cart
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Requires Plugins: woocommerce
Stable tag: 1.2.2
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Ajax add to cart for WooCommerce: shoppers add products from shop and product pages without a page reload, with a spinner and a tick.

== Description ==

XT Ajax Add To Cart brings ajax add to cart to WooCommerce shop, category and product pages: the product goes into the cart in the background, the button shows a spinner and then a tick, and the page stays where it was. Shoppers who add several products keep their place instead of waiting for a reload after every click. XT Ajax Add To Cart is free, all of it.

**[See the live demo](https://demos.xplodedthemes.com/woo-ajax-add-to-cart/)** · **[Plugin page](https://xplodedthemes.com/products/woo-ajax-add-to-cart/)**

= What shoppers get with ajax add to cart =

* Add to cart on shop and category pages works without reloading the page.
* On product pages the product is added in place, with its quantity and the chosen variation.
* Simple, variable and grouped products each add from their own form. External products keep their own link.
* The button shows a loading spinner, then a tick once the product is in the cart.
* After an add on a product page, the page scrolls up to WooCommerce's success notice and its View cart button.
* Required options from product add-on plugins are checked before the add, and an empty one is pointed out.

= What you get =

* Turn ajax add to cart on for shop grids and for product pages separately.
* Bring back the Add to cart button where a theme leaves it out of the shop grid, block product grids included.
* Keep or hide the View cart link that appears after an add.
* Pick the loading spinner and the tick, and their size.
* Send shoppers to the cart, the checkout or any page after they add a product, if you'd rather they go on.
* A "force refresh" switch for themes whose cart widgets don't update after an add.
* One settings screen with a live preview of your own store, search across every setting, and Insights: products added without a reload, from grids and from product pages, with the products added most.

= Works with your store =

* Block and classic themes; colours follow your theme's palette and dark mode.
* WooCommerce blocks: the cart refreshes right away when products are added or removed with WooCommerce blocks.
* Divi's shop button, High-Performance Order Storage (HPOS) and translation-ready.
* The same ajax add to cart runs inside XT Floating Cart, XT Quick View and XT Variation Swatches, so a product added from a quick view lands in the cart the same way.

= Free vs Pro =

There is no Pro version. Everything above is free, with no time limit, no licence and no account needed.

= More XT plugins for WooCommerce =

* [XT Floating Cart](https://wordpress.org/plugins/woo-floating-cart-lite/) · [XT Quick View](https://wordpress.org/plugins/xt-woo-quick-view-lite/) · [XT Variation Swatches](https://wordpress.org/plugins/xt-woo-variation-swatches/) · [XT Points & Rewards](https://wordpress.org/plugins/xt-woo-points-rewards/) · [XT Catalog Mode](https://wordpress.org/plugins/xplodedthemes-catalog-mode-woocommerce/)

== Installation ==

1. Install and activate WooCommerce.
2. In Plugins > Add New, search for "XT Ajax Add To Cart", install it and activate it.
3. Ajax add to cart works on your shop and product pages right away. Open XT Plugins > Ajax Add To Cart to change anything, with a live preview of your store.

== Frequently Asked Questions ==

= How do I add ajax add to cart to WooCommerce? =

Install XT Ajax Add To Cart and activate it. Ajax add to cart then runs on shop, category and product pages, with a spinner and a tick on the button. You can switch it on or off for grids and product pages separately in XT Plugins > Ajax Add To Cart.

= Does it work with variable and grouped products? =

Yes. Simple, variable and grouped products each add from their own form, with the chosen variation and quantities. External products keep their own link.

= Does it work with my theme, block themes and WooCommerce blocks? =

Yes. It works with block and classic themes, the cart refreshes right away when products are added or removed with WooCommerce blocks, and "Force showing add to cart button" also covers block product grids. If your theme's cart totals don't update after an add, turn on Force Refresh Fragments After Adding.

= Can shoppers go straight to the cart or checkout after adding? =

Yes. Turn on Add To Cart Redirection and pick the cart, the checkout or any page of your store.

= What happens with required product options? =

Required fields from product add-on plugins are checked before the add. An empty one gets a red ring instead of the product going into the cart without it.

= Is it really free? =

Yes, all of it. There is no Pro version and nothing to buy.

= Where are my account and licence? =

You don't need one for this plugin. For other XT plugins: https://xplodedthemes.com/my-account/.

== Screenshots ==

1. On shop and category pages Add to cart works without reloading the page, and the button shows a tick once the product is in the cart.
2. On product pages Add to cart adds the product in place, quantity included, and the success notice appears without a page reload.
3. On phones shoppers stay where they were on the page while products go into the cart.
4. Loading spinner, tick, View cart link and redirect after adding, on one settings screen with a live preview of your store.

== External services ==

This plugin works without any account or outside service. It contacts these services only in the cases below:

* Freemius (optional). The plugin includes the Freemius SDK for an optional usage opt-in, account management, support, licensing and upgrades. It contacts Freemius only when an administrator opts in or opens one of those screens. Depending on the action, Freemius may receive the site address, WordPress, PHP and plugin versions, the administrator's name and email, and purchase or licence data. [Terms](https://freemius.com/terms/), [privacy policy](https://freemius.com/privacy/).
* XplodedThemes news. The XT dashboard shows news that ships with the plugin. Only on sites whose administrator opted in to usage sharing (above), it also reads the latest list once a day from https://xplodedthemes.com/wp-json/xt/v1/announcements. That request sends no site or user data. [Privacy policy](https://xplodedthemes.com/privacy-policy/).

== Changelog ==

= 1.2.2 - 2026-12-22 =
* New: XT Framework 3.0.0.51: the notices of every XT plugin now share one "XT Plugins" card at the top of the WordPress admin, with a count and the name of the plugin each one comes from. Each notice can be dismissed without a reload, and notices from WordPress and other plugins are unchanged
* New: XT dashboard, Browse plugins lists every XT plugin with a link to its page; plugins on WordPress.org install from there in one click
* Fix: the newest XT Framework copy runs whatever order XT plugins load in

= 1.2.1 - 2026-12-08 =
* Security: XT Framework 3.0.0.43: the Plans and Pricing screen no longer acts on redirect messages posted by other websites (one could send the screen to any address, javascript: links included), and the plugin's admin screens now tell the browser to cut the link to a window from another site that opened them
* New: The first release on XT Framework 3: a new settings screen with a live preview of your shop and product pages, search, Insights and Modules. Every saved setting stays exactly as it is
* Update: Versions 1.2.0 below were not released separately; their changes ship in this version

= 1.2.0 - not released separately =
* New: A new settings screen (XT Framework 3) with a live preview of your shop and product pages, and search. Every setting you saved stays exactly as it is: same values, same storefront, nothing to migrate, and the Customizer keeps working on the same settings
* New: Insights: anonymous counts of products added to the cart without a page reload, from grids and product pages, with the most added products. Can be switched off under Modules
* Update: XT Framework 3.0.0.40: the cart refreshes right away when products are added or removed with WooCommerce blocks, "Force showing add to cart button" also covers block product grids, and the add to cart scripts load in the footer
* Fix: No early translation loading notice on WordPress 6.7+

= 1.1.11 - 2026-10-21 =
* Update: XT Framework 2.5.17 (includes 2.5.16), fixing the pricing page showing "/ year" for monthly plans, adding annual and lifetime savings badges inside the billing cycle switcher, making the System Status IP and TLS lookups opt-in, updating Select2 to 4.1.0, SelectWoo to 1.0.10 and the alpha color picker to 3.0.4, removing the unused Xirki telemetry module, and hardening settings preview requests and saved settings values
* Update: Tested with WordPress 7.1 and WooCommerce 11.2

= 1.1.10 - 2026-09-16 =
* Update: XT Framework 2.5.15, preventing the "Follow Us" widget from being injected twice in XT admin pages, restoring the Browse Plugins grid layout on modern WordPress, keeping the grid at three columns on very large screens, and updating the bundled Freemius SDK to v2.13.4

= 1.1.9 - 2026-07-16 =
* Update: XT Framework 2.5.14, preventing first-request fatal errors and repeated upgrade redirects while switching to a newer embedded framework

= 1.1.8 - 2026-07-16 =
* Update: XT Framework 2.5.13, preserving generated Freemius pricing and Xirki vendor assets during synchronization
* Update: WordPress 7.0.1 and WooCommerce 10.9.4 compatibility

= 1.1.7 - 2026-03-27 =
* Update: Maintenance release

[Full changelog on xplodedthemes.com](https://xplodedthemes.com/products/woo-ajax-add-to-cart/#changelog)

== Upgrade Notice ==

= 1.2.1 =
The settings move to one screen under XT Plugins > Ajax Add To Cart, with search and a live preview of your shop and product pages. Every saved setting stays exactly as it is.
