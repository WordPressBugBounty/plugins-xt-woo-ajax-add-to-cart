=== XT Ajax Add To Cart for WooCommerce ===

Plugin Name: XT Ajax Add To Cart for WooCommerce
Contributors: XplodedThemes
Author: XplodedThemes
Author URI: https://www.xplodedthemes.com
Tags: add to cart, ajax add to cart, woocommerce, woocommerce add to cart, add to cart redirect
Requires at least: 6.6
Tested up to: 7.1
Stable tag: 1.2.1
Requires PHP: 7.4
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

"XT Ajax Add To Cart for WooCommerce" allows users to add single products or variable products to the cart without the need to reload the entire site each time.

== Description ==

"XT Ajax Add To Cart for WooCommerce" allows users to add single products or variable products to the cart without the need to reload the entire site each time.

It is one of those plugins for WooCommerce you need in your list. It comes with lots of loading spinner choices. Furthermore, it also has an add to cart redirection option. You can either redirect to the checkout or the cart page, or even a custom page.

The plugin is totally free! It is also included and loaded by our other plugins:

- [Floating Cart for WooCommerce][1]
- [Quick View for WooCommerce][2]
- [Variation Swatches for WooCommerce][3]

[1]: https://xplodedthemes.com/woo-floating-cart/
[2]: https://xplodedthemes.com/woo-quick-view/
[3]: https://xplodedthemes.com/woo-variation-swatches/

**Demo**

[https://demos.xplodedthemes.com/woo-ajax-add-to-cart/](https://demos.xplodedthemes.com/woo-ajax-add-to-cart/)

**Features**

* Can be enabled for both the shop and single product pages.
- Set a loading spinner and a checkmark icon to your add to cart buttons.
- Option to redirect user to the Cart, Checkout or a Custom Page after adding to the cart.

**Translations**

- English - default

*Note:* All our plugins are localized / translatable by default. This is very important for all users worldwide. So please contribute your language to the plugin to make it even more useful.

== Changelog ==

#### V.1.2.1 - 2026-12-08
- **security**: XT Framework 3.0.0.43: the Plans and Pricing screen no longer acts on redirect messages posted by other websites (one could send the screen to any address, javascript: links included), and the plugin's admin screens now tell the browser to cut the link to a window from another site that opened them
- **new**: the first release on XT Framework 3: a new settings screen with a live preview of your shop and product pages, search, Insights and Modules. Every saved setting stays exactly as it is
- **update**: Versions 1.2.0 below were not released separately; their changes ship in this version

#### V.1.2.0 - not released separately
- **new**: A new settings screen (XT Framework 3) with a live preview of your shop and product pages, and search. Every setting you saved stays exactly as it is: same values, same storefront, nothing to migrate, and the Customizer keeps working on the same settings
- **new**: Insights: anonymous counts of products added to the cart without a page reload, from grids and product pages, with the most added products. Can be switched off under Modules
- **update**: XT Framework 3.0.0.40: the cart refreshes right away when products are added or removed with WooCommerce blocks, "Force showing add to cart button" also covers block product grids, and the add to cart scripts load in the footer
- **fix**: No early translation loading notice on WordPress 6.7+

#### V.1.1.11 - 2026-10-21
- **update**: XT Framework 2.5.17 (includes 2.5.16), fixing the pricing page showing "/ year" for monthly plans, adding annual and lifetime savings badges inside the billing cycle switcher, making the System Status IP and TLS lookups opt-in, updating Select2 to 4.1.0, SelectWoo to 1.0.10 and the alpha color picker to 3.0.4, removing the unused Xirki telemetry module, and hardening settings preview requests and saved settings values
- **update**: Tested with WordPress 7.1 and WooCommerce 11.2

#### V.1.1.10 - 2026-09-16
- **update**: XT Framework 2.5.15, preventing the "Follow Us" widget from being injected twice in XT admin pages, restoring the Browse Plugins grid layout on modern WordPress, keeping the grid at three columns on very large screens, and updating the bundled Freemius SDK to v2.13.4

#### V.1.1.9 - 2026-07-16
- **update**: XT Framework 2.5.14, preventing first-request fatal errors and repeated upgrade redirects while switching to a newer embedded framework

#### V.1.1.8 - 2026-07-16
- **update**: XT Framework 2.5.13, preserving generated Freemius pricing and Xirki vendor assets during synchronization
- **support**: WordPress 7.0.1 and WooCommerce 10.9.4 compatibility

#### V.1.1.7 - 2026-03-27
- **update**: Maintenance release

#### V.1.1.6 - 10.03.2025
- **fix**: Minor CSS fixed within the customizer panels
- **update**: XT Framework update

#### V.1.1.5 - 04.11.2024
- **security**: Removed SVG upload support for security reasons. To enable SVG uploads, please use a plugin like "Safe SVG" https://wordpress.org/plugins/safe-svg/
- **update**: XT Framework update

#### V.1.1.4 - 04.11.2024
- **update**: Freemius SDK update v2.9.0
- **support**: Fixed deprecated code causing "Creation of dynamic property" log errors in PHP 8.2

#### V.1.1.3 - 14.09.2024
- **update**: Freemius SDK update v2.8.0
- **fix**: Security Fix

#### V.1.1.2 - 29.07.2024
- **update**: Freemius SDK update v2.7.3
- **support**: WordPress 6.6
- **support**: WooCommerce 9.1

#### V.1.1.1 - 01.02.2024
- **update**: Freemius SDK update v2.6.2
- **support**: WordPress 6.4

#### V.1.1.0 - 25.08.2023
- **update**: Added WooCommerce HPOS Support

#### V.1.0.7 - 24.07.2023
- **update**: Freemius SDK update v2.5.10

#### V.1.0.6 - 08.03.2023
- **update**: XT Framework update

#### V.1.0.5 - 12.09.2022
- **update**: XT Framework update

#### V.1.0.4 - 03.03.2022
- **fix**: Freemius Security Fix
- **update**: XT Framework update

#### V.1.0.3 - 02.02.2022
- **update**: XT Framework update

#### V.1.0.2 - 16.11.2021
- **fix**: Fix error in backend
- **update**: XT Framework update

#### V.1.0.1 - 10.11.2021
- **update**: Modify plugin name to avoid trademark violation with WooCommerce

#### V.1.0.0 - 07-05-2021
- **Initial**: Initial Version
