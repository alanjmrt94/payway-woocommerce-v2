<?php
/**
 * Plugin alanjmrt94 Community Payment Gateway for Payway — gateway de pago para WooCommerce (fork independiente).
 * Copyright (C) 2026 Alan Martinez
 *
 * Based on prior work © IURCO / Prisma SA where applicable.
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, see <https://www.gnu.org/licenses/>.
 *
 * @package alanjmrt94-community-gateway-payway
 * @license GPL-2.0-or-later
 */
/**
 * @author IURCO - Prisma SA
 */

defined( 'ABSPATH' ) || exit;

final class PaywayWC {
	/**
	 * The single instance of the class
	 *
	 * @var PaywayWC
	 */
	protected static $instance = null;

	/**
	 * @var Payway_WC_Promotion_Factory
	 */
	public $promotion = null;

	/**
	 * @var Payway_WC_Bank_Factory
	 */
	public $bank = null;

	/**
	 * @var Payway_WC_Card_Factory
	 */
	public $card = null;

	/**
	 *
	 */
	public function __construct() {
		$this->define_constants();
		$this->includes();
		$this->init_hooks();
		// Instance boots on plugins_loaded:10 — load locale immediately (not only via late hooks).
		$this->load_localization_files();

		if ( is_admin() ) {
			add_action('init', array($this, 'init_admin_menu'));
		}
	}

	/**
	 * Cloning is forbidden.
	 */
	public function __clone() {
		wc_doing_it_wrong( __FUNCTION__, __( 'Cloning is forbidden.', 'alanjmrt94-community-gateway-payway' ), '0.1.0' );
	}

	/**
	 * Unserializing instances of this class is forbidden.
	 */
	public function __wakeup() {
		wc_doing_it_wrong( __FUNCTION__, __( 'Unserializing instances of this class is forbidden.', 'alanjmrt94-community-gateway-payway' ), '0.1.0' );
	}

	/**
	 * Main Payway Instance.
	 *
	 * @static
	 * @return PaywayWC - Main instance.
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Registers activation / deactivation / uninstall and early boot hooks.
	 * Called once from the plugin bootstrap file.
	 *
	 * @return void
	 */
	public static function register_lifecycle_hooks() {
		register_activation_hook( WC_PAYWAY_PLUGIN_FILE, array( 'WC_Payway_Activator', 'activate' ) );
		register_deactivation_hook( WC_PAYWAY_PLUGIN_FILE, array( __CLASS__, 'deactivate' ) );
		register_uninstall_hook( WC_PAYWAY_PLUGIN_FILE, array( 'WC_Payway_Activator', 'uninstall' ) );

		add_action( 'plugins_loaded', array( __CLASS__, 'instance' ) );

		add_action(
			'before_woocommerce_init',
			static function () {
				if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
					\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
						'custom_order_tables',
						WC_PAYWAY_PLUGIN_FILE,
						true
					);
				}
			}
		);
	}

	/**
	 * Soft deactivation: drop caches/transients, keep tables and settings.
	 *
	 * @return void
	 */
	public static function deactivate() {
		if ( function_exists( 'wc_payway_invalidate_config_options_cache' ) ) {
			wc_payway_invalidate_config_options_cache();
		}
		if ( class_exists( 'WC_Payway_Promotion_Factory' ) ) {
			WC_Payway_Promotion_Factory::invalidate_applicable_promotions_cache();
		}
		delete_transient( 'payway_activation_redirect' );
		if ( class_exists( 'WC_Payway_Activator' ) ) {
			WC_Payway_Activator::deactivate();
		}
	}

	/**
	* Adds the Payment Gateway into WooCommerce gateways' pool
	* @see WC filter `woocommerce_payment_gateways`
	*/
	public function payway_add_gateway_class( $gateways ) {
		if ( ! class_exists( 'WC_Payment_Gateway' ) ) {
			return;
		}

		if ( ! class_exists( 'WC_Payway_Gateway' ) ) {
			require_once dirname( WC_PAYWAY_PLUGIN_FILE ) . '/wc-payment-gateway-payway.php';
		}

		$gateways[] = 'WC_Payway_Gateway';
		return $gateways;
	}

	/**
	 * Defines global constants used across the entire plugin
	 */
	private function define_constants() {
		$upload_dir = wp_upload_dir( null, false );

		$this->define( 'WC_PAYWAY_PLUGIN_VERSION', wc_payway_get_version() );
		$this->define( 'WC_PAYWAY_PLUGIN_SDK_VERSION', wc_payway_get_sdk_version() );
		$this->define( 'WC_PAYWAY_PLUGIN_VERSION_CODEBASE', wc_payway_get_version_in_codebase() );
		$this->define( 'WC_PAYWAY_PLUGIN_SDK_VERSION_CODEBASE', wc_payway_get_sdk_version_in_codebase() );
		$this->define( 'WC_PAYWAY_ABSPATH', dirname( WC_PAYWAY_PLUGIN_FILE ) . '/' );
	}

	public function init_admin_menu() {
		$this->load_localization_files();
		new WC_Payway_Admin_Menu;
	}

	/**
	 * Define constant if not already set.
	 *
	 * @param string $name  Constant name.
	 * @param string|bool $value Constant value.
	 */
	private function define( $name, $value ) {
		if ( ! defined( $name ) ) {
			define( $name, $value );
		}
	}

	/**
	 * Includes required classes
	 */
	private function includes() {
		require_once WC_PAYWAY_ABSPATH . 'includes/interfaces/class-wc-payway-config-interface.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/interfaces/class-wc-payway-meta-interface.php';

		require_once WC_PAYWAY_ABSPATH . 'includes/class-wc-payway-compatibility.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/class-wc-payway-errors.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/class-payway-logger.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/class-payway-activator.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/class-payway-core-functions.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/class-payway-bank-factory.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/class-payway-card-factory.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/class-payway-promotion-factory.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/class-wc-payway-integrity-validator.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/class-payway-meta.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/class-payway-default-catalog.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/class-payway-setup-status.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/class-payway-checkout-request.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/class-payway-decidir-adapter.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/Payway/Support/Status.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/blocks/class-payway-blocks-bootstrap.php';

		if ( is_admin() ) {
			require_once WC_PAYWAY_ABSPATH . 'includes/admin/class-payway-admin-menu.php';
		}
	}

	/**
	 * Process all required files to execute a Payment Request against Payway SDK
	 *
	 * @return void
	 */
	public function init_payway_request_includes() {
		// Interfaces
		require_once WC_PAYWAY_ABSPATH . 'includes/interfaces/class-wc-payway-config-interface.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/interfaces/class-wc-payway-rest-interface.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/interfaces/class-wc-payway-request-processor-interface.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/interfaces/class-wc-payway-cybersource-validator-interface.php';

		// Request and builder classes
		require_once WC_PAYWAY_ABSPATH . 'includes/class-wc-payway-gateway-request-builder.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/class-wc-payway-gateway-request.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/class-wc-payway-gateway-api-handler.php';

		// Request Processors
		require_once WC_PAYWAY_ABSPATH . 'includes/processors/class-wc-payway-request-token.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/processors/class-wc-payway-request-general.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/processors/class-wc-payway-request-customer.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/processors/class-wc-payway-request-order.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/processors/class-wc-payway-request-payment.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/processors/class-wc-payway-request-cybersource.php';
		require_once WC_PAYWAY_ABSPATH . 'includes/processors/class-wc-payway-request-subpayments.php';
	}

	/**
	 * Loads languages for this plugin.
	 *
	 * Policy: any Spanish locale (es, es_ES, es_MX, es_AR, …) uses es_AR.
	 * Every other locale keeps English source strings (msgid) — no .mo loaded.
	 */
	public function load_localization_files() {
		static $locale_filter_added = false;
		if ( ! $locale_filter_added ) {
			add_filter( 'plugin_locale', array( $this, 'filter_plugin_locale' ), 10, 2 );
			$locale_filter_added = true;
		}

		// Force reload so admin/user language switches apply in the same request.
		if ( function_exists( 'unload_textdomain' ) ) {
			unload_textdomain( 'alanjmrt94-community-gateway-payway', true );
		}

		$locale = $this->resolve_plugin_locale();
		if ( 'es_AR' !== $locale ) {
			return;
		}

		$mofile = WC_PAYWAY_ABSPATH . 'i18n/languages/alanjmrt94-community-gateway-payway-es_AR.mo';
		if ( is_readable( $mofile ) ) {
			load_textdomain( 'alanjmrt94-community-gateway-payway', $mofile );
		}
	}

	/**
	 * Maps WP locale to the plugin locale we ship.
	 *
	 * @return string es_AR|en_US
	 */
	public function resolve_plugin_locale() {
		$locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
		$locale = is_string( $locale ) ? $locale : '';

		if ( preg_match( '/^es([_-]|$)/i', $locale ) ) {
			return 'es_AR';
		}

		return 'en_US';
	}

	/**
	 * @param string $locale
	 * @param string $domain
	 * @return string
	 */
	public function filter_plugin_locale( $locale, $domain ) {
		if ( 'alanjmrt94-community-gateway-payway' !== $domain ) {
			return $locale;
		}

		return $this->resolve_plugin_locale();
	}

	/**
	 * Hook into actions and filters.
	 */
	private function init_hooks() {
		// Carga temprano para i18n en checkout (#33/#43).
		add_action( 'plugins_loaded', array( $this, 'load_localization_files' ), 1 );
		add_action( 'init', array( $this, 'load_localization_files' ), 0 );
		add_action( 'before_wc_payway_gateway_init', array( $this, 'load_localization_files' ) );

		// adds Payway into the Payment Gateways list
		add_filter( 'woocommerce_payment_gateways', array( $this, 'payway_add_gateway_class'));

		WC_Payway_Blocks_Bootstrap::init();

		// initialize dependencies
		add_action( 'init', array( $this, 'init' ), 0 );
		// Schema upgrade temprano (admin + storefront): promos query necesita no_expiry.
		add_action( 'plugins_loaded', array( 'WC_Payway_Activator', 'maybe_upgrade' ), 20 );
		add_action( 'init', array( 'WC_Payway_Activator', 'maybe_upgrade' ), 1 );

		// Order payment details (admin)
		add_action( 'woocommerce_admin_order_data_after_shipping_address', array( $this, 'render_order_payment_details' ) );
		add_action( 'add_meta_boxes', array( $this, 'register_order_payment_metabox' ) );
		add_action( 'admin_init', array( 'WC_Payway_Activator', 'maybe_redirect_to_setup' ) );
	}

	/**
	 * Registers a dedicated meta box for Payway payment details on orders.
	 *
	 * @return void
	 */
	public function register_order_payment_metabox() {
		$screens = array( 'shop_order', 'woocommerce_page_wc-orders' );
		foreach ( $screens as $screen ) {
			add_meta_box(
				'payway_payment_details',
				__( 'Payway Payment Information', 'alanjmrt94-community-gateway-payway' ),
				array( $this, 'render_order_payment_metabox' ),
				$screen,
				'side',
				'default'
			);
		}
	}

	/**
	 * @param WP_Post|WC_Order $post_or_order
	 * @return void
	 */
	public function render_order_payment_metabox( $post_or_order ) {
		$order = ( $post_or_order instanceof WC_Order )
			? $post_or_order
			: wc_get_order( $post_or_order->ID ?? 0 );
		if ( ! $order ) {
			return;
		}
		$this->render_order_payment_details( $order );
	}

	/**
	 * Boots factories (they register admin create/update filters).
	 *
	 * @see self::init_hooks()
	 */
	public function init() {
		do_action( 'before_wc_payway_gateway_init' );

		$this->bank      = WC_Payway_Bank_Factory::instance();
		$this->card      = WC_Payway_Card_Factory::instance();
		$this->promotion = WC_Payway_Promotion_Factory::instance();
	}

	/**
	 * Renders custom information within the WooCommerce Order view screen
	 * TODO: convert into a meta box and move to it's own class
	 *
	 * @param WC_Order $order
	 * @return string
	 */
	public function render_order_payment_details( $order ) {
		// Ensure the current Order was payed through Payway
		if ( wc_payway_get_payment_code() !== $order->get_payment_method() ) {
			return;
		}

		$order_id = $order->get_id();
		$payway_transaction_id = WC_Payway_Meta::get_order_transaction_id( $order_id, true );
		$payway_site_transaction_id = WC_Payway_Meta::get_order_site_transaction_id( $order_id, true );
		$payment_data = WC_Payway_Meta::get_order_payment_data( $order_id, true );
		$promo = WC_Payway_Meta::get_order_promotion( $order_id, true );
		?>
			<h3><?php esc_html_e( 'Payway Payment Information', 'alanjmrt94-community-gateway-payway' ); ?></h3>
			<?php if ( $payway_transaction_id ) : ?>
			<div>
				<strong><?php esc_html_e( 'Trans. ID', 'alanjmrt94-community-gateway-payway' ); ?>:</strong>
				<span><?php echo esc_html( (string) $payway_transaction_id ); ?></span>
			</div>
			<?php endif; ?>
			<?php if ( $payway_site_transaction_id ) : ?>
			<div>
				<strong><?php esc_html_e( 'Site Trans. ID', 'alanjmrt94-community-gateway-payway' ); ?>:</strong>
				<span><?php echo esc_html( (string) $payway_site_transaction_id ); ?></span>
			</div>
			<?php endif; ?>
			<?php if ( ! empty( $payment_data ) && isset( $payment_data['status_details'] ) ) : ?>
			<?php $status = $payment_data['status_details']; ?>
			<div>
				<strong><?php esc_html_e( 'Ticket', 'alanjmrt94-community-gateway-payway' ); ?>:</strong>
				<span><?php echo esc_html( (string) ( $status['ticket'] ?? '' ) ); ?></span>
			</div>
			<div>
				<strong><?php esc_html_e( 'CC Auth Code', 'alanjmrt94-community-gateway-payway' ); ?>:</strong>
				<span><?php echo esc_html( (string) ( $status['card_authorization_code'] ?? '' ) ); ?></span>
			</div>
			<div>
				<strong><?php esc_html_e( 'CC Address Code', 'alanjmrt94-community-gateway-payway' ); ?>:</strong>
				<span><?php echo esc_html( (string) ( $status['address_validation_code'] ?? '' ) ); ?></span>
			</div>
			<?php endif; ?>
			<?php if ( ! empty( $payment_data ) && isset( $payment_data['cybersource'] ) ) : ?>
			<?php $cybersource = $payment_data['cybersource']; ?>
			<div>
				<strong><?php esc_html_e( 'CS Decision', 'alanjmrt94-community-gateway-payway' ); ?>:</strong>
				<span><?php echo esc_html( (string) ( $cybersource['decision'] ?? '' ) ); ?></span>
			</div>
			<?php endif; ?>
			<?php if ( ! empty( $promo ) && is_array( $promo ) ) : ?>
			<div>
				<h4><?php esc_html_e( 'Fee Plans configuration', 'alanjmrt94-community-gateway-payway' ); ?></h4>
			</div>
			<div>
				<strong><?php esc_html_e( 'Period', 'alanjmrt94-community-gateway-payway' ); ?>:</strong>
				<span><?php echo esc_html( (string) ( $promo['fee_period'] ?? '' ) ); ?></span>
			</div>
			<div>
				<strong><?php esc_html_e( 'Coeficient', 'alanjmrt94-community-gateway-payway' ); ?>:</strong>
				<span><?php echo esc_html( (string) ( $promo['coefficient'] ?? '' ) ); ?></span>
			</div>
			<div>
				<strong><?php esc_html_e( 'TEA', 'alanjmrt94-community-gateway-payway' ); ?>:</strong>
				<span><?php echo esc_html( (string) ( $promo['tea'] ?? '' ) ); ?></span>
			</div>
			<div>
				<strong><?php esc_html_e( 'CFT', 'alanjmrt94-community-gateway-payway' ); ?>:</strong>
				<span><?php echo esc_html( (string) ( $promo['cft'] ?? '' ) ); ?></span>
			</div>
			<div>
				<strong><?php esc_html_e( 'Fee to send', 'alanjmrt94-community-gateway-payway' ); ?>:</strong>
				<span><?php echo esc_html( (string) ( $promo['fee_to_send'] ?? '' ) ); ?></span>
			</div>
			<?php endif; ?>
		<?php
	}
}
