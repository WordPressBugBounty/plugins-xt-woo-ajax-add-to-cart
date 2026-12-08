<?php
/**
 * XT Framework 3 parts of Ajax Add To Cart: the settings app's live preview, its icon font, Insights.
 *
 * Loaded only when the running framework copy is 3.0.0.22 or newer. Everything else (storefront,
 * Customizer, saved settings) is the 1.1.x code path, unchanged: the schema reads and writes the
 * same `xt_framework_add-to-cart` option (storage-compatible mode).
 *
 * @package XT_WOOATC
 */

defined( 'ABSPATH' ) || exit;

/**
 * Framework 3 glue.
 */
class XT_WOOATC_V3 {

	const SLUG = 'xt-woo-ajax-add-to-cart';

	/**
	 * Script handle of the framework's Add To Cart module (its `prefix()`).
	 */
	const MODULE_HANDLE = 'xt_framework_add-to-cart';

	/**
	 * Core.
	 *
	 * @var XT_WOOATC
	 */
	protected $core;

	/**
	 * Constructor.
	 *
	 * @param XT_WOOATC $core Core.
	 */
	public function __construct( $core ) {

		$this->core = $core;

		// Old settings screens (owner, 2026-11-20): the Customizer panel is no longer shown; its links and
		// the plugin row lead to the settings app. Xirki still registers the fields, so the storefront CSS
		// is unchanged, and the stored option stays the one source (nothing migrated or deleted).
		add_action( 'customize_register', array( $this, 'customizer_moved' ), 100000 );
		add_action( 'load-customize.php', array( $this, 'redirect_customizer_links' ) );
		add_filter( $core->plugin_prefix( 'admin_tabs' ), array( $this, 'admin_tabs' ), 999 );

		// Settings app: the icon font the spinner and check mark settings are drawn with.
		add_action( 'xtfw_admin_enqueue_' . self::SLUG, array( $this, 'admin_assets' ) );

		// Live preview: product page adds (AJAX) see the draft.
		add_action( 'wp_enqueue_scripts', array( $this, 'preview_ajax_url' ), 30 );

		// Insights.
		add_action( 'woocommerce_ajax_added_to_cart', array( $this, 'record_add' ) );
	}

	/**
	 * Is a module on (true while the framework has no module registry, e.g. on an older copy).
	 *
	 * @param string $id Module id.
	 * @return bool
	 */
	public function module_on( $id ) {
		$modules = $this->core->modules_v3();
		return ! $modules || $modules->is_on( $id );
	}

	/**
	 * Settings app assets.
	 */
	public function admin_assets() {
		if ( ! wp_style_is( 'xt-icons', 'registered' ) && defined( 'XTFW_DIR_CUSTOMIZER' ) ) {
			wp_register_style( 'xt-icons', xtfw_dir_url( XTFW_DIR_CUSTOMIZER ) . '/controls/xt_icons/css/xt-icons.css', array(), XTFW_VERSION );
		}
		wp_enqueue_style( 'xt-icons' );
	}

	/**
	 * In a preview frame the module's AJAX URL carries the preview token (the module's script variables
	 * have no filter, so the URL is completed before the script runs).
	 */
	public function preview_ajax_url() {

		if ( ! \XTFW\Preview\Preview::is_active( self::SLUG ) || ! wp_script_is( self::MODULE_HANDLE, 'enqueued' ) ) {
			return;
		}

		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Verified by the framework before is_active() is true.
		$token = isset( $_GET[ \XTFW\Preview\Preview::QUERY_TOKEN ] ) ? sanitize_text_field( wp_unslash( $_GET[ \XTFW\Preview\Preview::QUERY_TOKEN ] ) ) : '';
		// phpcs:enable WordPress.Security.NonceVerification.Recommended

		$query = http_build_query(
			array(
				\XTFW\Preview\Preview::QUERY_PLUGIN => self::SLUG,
				\XTFW\Preview\Preview::QUERY_TOKEN  => $token,
			)
		);

		wp_add_inline_script(
			self::MODULE_HANDLE,
			'if(window.XT_ATC&&XT_ATC.ajaxUrl){XT_ATC.ajaxUrl+=(XT_ATC.ajaxUrl.indexOf("?")>-1?"&":"?")+' . wp_json_encode( $query ) . ';}',
			'before'
		);

		wp_add_inline_script( self::MODULE_HANDLE, self::preview_states_js() );
	}

	/**
	 * Preview action of the schema's "Adding to cart" state (`xtWooatcPreview.adding`), without adding
	 * anything: the module's own WooCommerce events run on the first buttons of the grid. The first keeps
	 * its spinner, the second shows the check mark, the third has finished (WooCommerce adds its "View
	 * cart" link after it).
	 *
	 * @return string
	 */
	protected static function preview_states_js() {

		return <<<'JS'
window.xtWooatcPreview = {
	adding: function () {
		var $ = window.jQuery;
		if (!$ || !window.XT_ATC) { return; }
		var buttons = $('.add_to_cart_button, .single_add_to_cart_button, .wc-block-components-product-button__button').filter(function () { return this.offsetWidth > 0; });
		var body = $(document.body);
		buttons.each(function (i) {
			if (i > 2) { return false; }
			var b = $(this);
			body.trigger('adding_to_cart', [b, {}]);
			if (i === 1) {
				setTimeout(function () {
					b.find('.xt_atc-button-spinner').removeClass(XT_ATC.spinnerIcon).addClass(XT_ATC.checkmarkIcon);
				}, 50);
			}
			if (i === 2) {
				body.trigger('added_to_cart', [{}, '', b]);
			}
		});
	}
};
JS;
	}

	/**
	 * Insights: a product added to the cart without a page reload (WooCommerce's grid add, or the
	 * module's product page add).
	 *
	 * @param int $product_id Product.
	 */
	public function record_add( $product_id ) {

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Routing check only.
		$action = isset( $_GET['wc-ajax'] ) ? sanitize_key( wp_unslash( $_GET['wc-ajax'] ) ) : '';
		$event  = 'xt_atc_single' === $action ? 'single' : ( 'add_to_cart' === $action ? 'shop' : '' );

		if ( '' === $event || ! $this->module_on( 'insights' ) || ! class_exists( '\XTFW\Events\Recorder' ) ) {
			return;
		}

		\XTFW\Events\Recorder::record( self::SLUG, $event, array( 'object_id' => (int) $product_id ) );
	}

	/**
	 * Customizer config ids whose panels, sections and controls belong to this plugin.
	 *
	 * @return string[]
	 */
	protected function customizer_ids() {
		return array_filter( array( self::MODULE_HANDLE ) );
	}

	/**
	 * Does a Customizer panel, section or control id belong to this plugin.
	 *
	 * @param string $id Id.
	 * @return string The 2.x section key ('' for the panel itself), or null when not ours.
	 */
	protected function own_customizer_id( $id ) {
		foreach ( $this->customizer_ids() as $config ) {
			if ( $id === $config ) {
				return '';
			}
			if ( 0 === strpos( (string) $id, $config . '-' ) ) {
				return (string) substr( $id, strlen( $config ) + 1 );
			}
		}
		return null;
	}

	/**
	 * Settings app URL, optionally at a section.
	 *
	 * @param string $section Section id.
	 * @return string
	 */
	public function settings_url( $section = '' ) {
		$url = admin_url( 'admin.php?page=' . rawurlencode( $this->core->v3()->plugin()->menu_slug() ) );
		return '' !== $section ? $url . '#/settings/' . rawurlencode( $section ) : $url;
	}

	/**
	 * Customizer: drop the plugin's panel, sections and controls; one section says where the settings went.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer.
	 */
	public function customizer_moved( $wp_customize ) {

		foreach ( $wp_customize->controls() as $control ) {
			if ( null !== $this->own_customizer_id( $control->section ) ) {
				$wp_customize->remove_control( $control->id );
			}
		}
		foreach ( $wp_customize->sections() as $section ) {
			if ( null !== $this->own_customizer_id( $section->id ) || null !== $this->own_customizer_id( (string) $section->panel ) ) {
				$wp_customize->remove_section( $section->id );
			}
		}
		foreach ( $wp_customize->panels() as $panel ) {
			if ( null !== $this->own_customizer_id( $panel->id ) ) {
				$wp_customize->remove_panel( $panel->id );
			}
		}

		$id   = self::SLUG . '-moved';
		$name = $this->core->plugin_menu_name();
		$url  = $this->settings_url();

		$wp_customize->add_section(
			$id,
			array(
				'title'    => 'XT ' . $name,
				'priority' => 200,
			)
		);

		$wp_customize->add_control(
			new class( $wp_customize, $id, array( 'section' => $id, 'settings' => array() ), $name, $url ) extends WP_Customize_Control {
				public $type = 'xt-settings-moved';
				protected $xt_name;
				protected $xt_url;
				public function __construct( $manager, $id, $args, $name = '', $url = '' ) {
					parent::__construct( $manager, $id, $args );
					$this->xt_name = $name;
					$this->xt_url  = $url;
				}
				protected function render_content() {
					/* translators: %s: plugin name, e.g. Floating Cart */
					echo '<p>' . esc_html( sprintf( __( 'Settings have moved to XT → %s.', 'xt-woo-ajax-add-to-cart' ), $this->xt_name ) ) . '</p>';
					echo '<p><a class="button button-primary" target="_top" href="' . esc_url( $this->xt_url ) . '">' . esc_html__( 'Open the settings', 'xt-woo-ajax-add-to-cart' ) . '</a></p>';
				}
			}
		);
	}

	/**
	 * Links to the old Customizer panel or sections (bookmarks, XT dashboard, docs) open the settings app.
	 */
	public function redirect_customizer_links() {

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only routing.
		$focus = isset( $_GET['autofocus'] ) && is_array( $_GET['autofocus'] ) ? map_deep( wp_unslash( $_GET['autofocus'] ), 'sanitize_text_field' ) : array();

		foreach ( array( 'section', 'panel', 'control' ) as $type ) {
			if ( empty( $focus[ $type ] ) || ! is_string( $focus[ $type ] ) ) {
				continue;
			}
			$key = $this->own_customizer_id( $focus[ $type ] );
			if ( null !== $key ) {
				wp_safe_redirect( $this->settings_url( 'section' === $type ? $key : '' ) );
				exit;
			}
		}
	}

	/**
	 * Plugin tabs: the "Customize" tab and plugin row link become "Settings", opening the settings app.
	 *
	 * @param array $tabs Tabs.
	 * @return array
	 */
	public function admin_tabs( $tabs ) {

		foreach ( $tabs as $i => $tab ) {
			if ( isset( $tab['id'] ) && 'customizer' === $tab['id'] ) {
				$tabs[ $i ]['title']       = __( 'Settings', 'xt-woo-ajax-add-to-cart' );
				$tabs[ $i ]['redirect']    = $this->settings_url();
				$tabs[ $i ]['action_link'] = array(
					'url'   => $this->settings_url(),
					'title' => __( 'Settings', 'xt-woo-ajax-add-to-cart' ),
				);
			}
		}

		return $tabs;
	}
}
