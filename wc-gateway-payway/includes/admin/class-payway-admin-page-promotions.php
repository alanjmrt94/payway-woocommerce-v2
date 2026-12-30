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

if ( class_exists( 'WC_Payway_Admin_Navigation_Page_Promotions', false ) ) {
	return;
}

if ( ! class_exists( 'WP_List_Table' ) ) {
	require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

/**
 *
 */
class WC_Payway_Admin_Navigation_Page_Promotions extends WP_List_Table {

	/**
	 * The single instance of the class
	 *
	 * @var WC_Payway_Admin_Page_Promotions
	 */
	protected static $_instance = null;

	/**
	 *
	 */
	public function __construct() {
		parent::__construct( [
			'singular' => __( 'Promotion', 'alanjmrt94-community-gateway-payway' ),
			'plural' => __( 'Promotions', 'alanjmrt94-community-gateway-payway' ),
			'ajax' => false,
			'screen' => 'payway_admin_page_promotions'
		] );

	}

	/**
	 * Main Payway Instance.
	 *
	 * @static
	 * @return WC_Payway_Admin_Page_Promotions
	 */
	public function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	/**
	 *
	 * @param int $per_page
	 * @param int $page_number
	 * @return
	 */
	public function get_promotions( $per_page = 10, $page_number = 1 ) {
		return WC_Payway_Promotion_Factory::get_promotions( $per_page, $page_number );
	}

	/**
	 *
	 * @param int $promotion_id
	 * @return stdClass|null
	 */
	public function get_promotion( $promotion_id ) {
		return WC_Payway_Promotion_Factory::get_promotion( $promotion_id );
	}

	/**
	 * Validates form fields
	 *
	 * @param array $post Form post data to be validated
	 * @return WP_Error|null
	 */
	public function validate_promotion_data( $post ) {
		$required_field_names = WC_Payway_Promotion_Factory::get_required_fields();
		$no_expiry            = ! empty( $post['no_expiry'] );
		$errors               = null;

		foreach ( $required_field_names as $field ) {
			$value = isset( $post[ $field['name'] ] ) ? $post[ $field['name'] ] : '';
			if ( is_array( $value ) ) {
				$empty = empty( $value );
			} else {
				$empty = ( '' === $value || null === $value );
			}
			if ( $empty ) {
				if ( ! $errors instanceof WP_Error ) {
					$errors = new WP_Error();
				}
				$errors->add(
					$field['name'],
					/* translators: %s: field label */
					sprintf( __( '%s is a required field', 'alanjmrt94-community-gateway-payway' ), $field['label'] )
				);
			}
		}

		if ( ! $no_expiry && ( ! isset( $post['to_date'] ) || $post['to_date'] === '' ) ) {
			if ( ! $errors instanceof WP_Error ) {
				$errors = new WP_Error();
			}
			$errors->add(
				'to_date',
				__( 'To Date is required when the promotion has an expiry date', 'alanjmrt94-community-gateway-payway' )
			);
		}

		return $errors;
	}

	/**
	 *
	 * @param array $data
	 * @return false|int
	 */
	public function update_promotion( $data ) {

		if ( ! isset( $data['promotion_id'] )
			|| ! isset( $data['rule_name'] )
			|| ! isset( $data['card_id'] )
			|| ! isset( $data['bank_id'] )
			|| ! isset( $data['from_date'] )
			|| ! isset( $data['is_active'] )
			|| ! isset( $data['applicable_days'] )
		) {
			return false;
		}

		$data['no_expiry'] = ! empty( $data['no_expiry'] ) ? 1 : 0;
		if ( $data['no_expiry'] ) {
			$data['to_date'] = '2099-12-31 23:59:59';
		} elseif ( empty( $data['to_date'] ) ) {
			return false;
		}

		// just so we avoid publishing in the html page the real column name
		// now replacing so update() receives the right data
		$data['id'] = $data['promotion_id'];
		unset( $data['promotion_id'] );

		return WC_Payway_Promotion_Factory::update_promotion( $data );
	}

	/**
	 * @param int|string $id
	 * @return
	 */
	public static function delete_promotion( $id ) {
		return WC_Payway_Promotion_Factory::delete_promotion( $id );
	}

	/**
	 * @param array $data
	 * @return mixed
	 */
	protected function create_promotion( $data ) {
		$data['no_expiry'] = ! empty( $data['no_expiry'] ) ? 1 : 0;
		if ( $data['no_expiry'] ) {
			$data['to_date'] = ! empty( $data['to_date'] ) ? $data['to_date'] : '2099-12-31 23:59:59';
		}

		/** @see WC_Payway_Promotion_Factory::__construct() */
		return apply_filters( 'wc_payway_gateway_admin_promotion_create', $data );
	}

	public function no_items() {
		return __( 'No Promotions available', 'alanjmrt94-community-gateway-payway' );
	}

	/**
	 * Returns list of Cards for filling out Card dropdown
	 *
	 * @return array[]
	 */
	public static function get_cards() {
		$cards = WC_Payway_Card_Factory::get_cards();

		$result = array();
		foreach ($cards as $card) {
			$result[] = array('label' => $card->card_name, 'value' => $card->id);
		}

		return $result;
	}

	/**
	 * Returns list of Banks for filling out Bank dropdown
	 *
	 * @return array[]
	 */
	public function get_banks() {
		$banks = WC_Payway_Bank_Factory::get_banks();

		$result = array();
		foreach ($banks as $bank) {
			$result[] = array('label' => $bank->name, 'value' => $bank->id);
		}

		return $result;
	}

	/**
	 * Returns an array with all the week days for the dropdown to be filled in
	 *
	 * @see WC_Payway_Promotion_Factory::get_weekdays_list()
	 * @return array[]
	 */
	public function get_weekdays_for_element() {
		return WC_Payway_Promotion_Factory::get_weekdays_list();
	}

	/**
	 * Whether the given day number exists in the given Promotion
	 *
	 * @param string $day_number
	 * @param stdClass $promotion instance of the current Promotion item
	 * @return bool
	 */
	public function is_day_in_promotion( $day_number, $promotion ) {
		$exists = false;
		$promo_days = WC_Payway_Promotion_Factory::get_promotion_days( $promotion );

		if ( is_array( $promo_days)) {
			$exists = in_array( $day_number, $promo_days );
		} else {
			$exists = $promo_days === $day_number;
		}

		return $exists;
	}

	/**
	* Associative array of columns
	*
	* @return array
	*/
	public function get_columns() {
		return array(
			'rule_name' => __( 'Name', 'alanjmrt94-community-gateway-payway' ),
			'bank_id' => __( 'Bank', 'alanjmrt94-community-gateway-payway' ),
			'card_id' => __( 'Card', 'alanjmrt94-community-gateway-payway' ),
			'from_date' => __( 'From Date', 'alanjmrt94-community-gateway-payway' ),
			'to_date' => __( 'To Date', 'alanjmrt94-community-gateway-payway' ),
			'priority' => __( 'Priority', 'alanjmrt94-community-gateway-payway' ),
			'is_active' => __( 'Enabled?', 'alanjmrt94-community-gateway-payway' ),
			'applicable_days' => __( 'Applicable Days', 'alanjmrt94-community-gateway-payway' )
		);
	}

	/**
	 * Method for Bank column so it displays the name
	 * instead of the id
	 *
	 * @param object $item stdClass representation of the record
	 * @return string
	 */
	public function column_bank_id( $item ) {
		$bank = WC_Payway_Bank_Factory::get_bank( $item->bank_id );
		return $bank ? esc_html( $bank->name ) : '';
	}

	/**
	 * Method for Bank column so it displays the name
	 * instead of the id
	 *
	 * @param object $item stdClass representation of the record
	 * @return string
	 */
	public function column_card_id( $item ) {
		$card = WC_Payway_Card_Factory::get_card( $item->card_id );
		return $card ? esc_html( $card->card_name ) : '';
	}

	/**
	 * Method for Bank column so it displays the name
	 * instead of the id
	 *
	 * @param object $item stdClass representation of the record
	 * @return string
	 */
	public function column_is_active( $item ) {
		return $item->is_active
			? __( 'Enabled', 'alanjmrt94-community-gateway-payway' )
			: __( 'Disabled', 'alanjmrt94-community-gateway-payway' );
	}

	/**
	 * Method for Bank column so it displays the name
	 * instead of the id
	 *
	 * @param object $item stdClass representation of the record
	 * @return string
	 */
	public function column_applicable_days( $item ) {
		global $wp_locale;

		if ( ! $item->applicable_days ) {
			return '';
		}

		$currents = explode( ',', $item->applicable_days );
		$labels = array();

		foreach ( $currents as $day_id ) {
			array_push( $labels, esc_html( $wp_locale->get_weekday( $day_id ) ) );
		}

		return implode( ', ', $labels );
	}

	/**
	 * Method for Rule Name column
	 *
	 * @param array $item an array of DB data
	 * @return string
	 */
	public function column_rule_name( $item ) {
		// create a nonce
		$promotion_id = absint( $item->id );
		$delete_nonce = wp_create_nonce( '_wpnonce_payway-delete-promotion-' . $promotion_id );
		$page         = 'payway_admin_promotions';

		$title = sprintf(
			'<a href="%s"><strong>%s</strong></a>',
			esc_url( '?page=' . $page . '&action=editpromotion&promotion_id=' . $promotion_id ),
			esc_html( $item->rule_name )
		);

		$actions = [
			'edit' => sprintf(
				'<a href="%s">' . __( 'Edit', 'alanjmrt94-community-gateway-payway' ) . '</a>',
				esc_url( '?page=' . $page . '&action=editpromotion&promotion_id=' . $promotion_id )
			),
			'delete' => sprintf(
				'<a href="%s">' . __('Delete', 'alanjmrt94-community-gateway-payway')  . '</a>',
				esc_url( '?page=' . $page . '&action=deletepromotion&promotion_id=' . $promotion_id . '&_wpnonce=' . $delete_nonce )
			)
		];

		return $title . $this->row_actions( $actions );
	}

	/**
	 * Render a column when no column specific method exists.
	 *
	 * @param array $item
	 * @param string $column_name
	 *
	 * @return mixed
	 */
	public function column_default( $item, $column_name ) {
		switch ( $column_name ) {
			default:
				$value = isset( $item->$column_name ) ? $item->$column_name : '';
				return esc_html( (string) $value );
		}
	}

	/**
	* Columns to make sortable.
	*
	* @return array
	*/
	// public function get_sortable_columns() {
	// 	$sortable_columns = array(
	// 		'name' => array( 'name', true )
	// 	);
	//
	// 	return $sortable_columns;
	// }

	/**
	 * Handles data query and filter, sorting, and pagination.
	 */
	public function prepare_items() {
		$this->_column_headers = $this->get_column_info();

		/** Process bulk action */
		// $this->process_bulk_action();

		// $per_page = $this->get_items_per_page( 'customers_per_page', 5 );
		$per_page = 20;
		$current_page = $this->get_pagenum();
		$total_items = WC_Payway_Promotion_Factory::record_count();

		$this->set_pagination_args( [
			'total_items' => $total_items,
			'per_page'    => $per_page,
		] );

		$this->items = self::get_promotions( $per_page, $current_page );
		return $this;
	}

	public function render() {
		$action = isset( $_GET['action'] ) ? sanitize_key( wp_unslash( $_GET['action'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( in_array( $action, array( 'newpromotion', 'editpromotion' ), true ) ) {
			$this->enqueue_form_scripts();
		}

		require_once WC_PAYWAY_ABSPATH . 'includes/admin/html-payway-admin-page-promotions.php';

		return $this;
	}

	/**
	 * Scripts del formulario de alta/edición (sin JS inline).
	 *
	 * @return void
	 */
	private function enqueue_form_scripts() {
		$asset_ver = function_exists( 'wc_payway_asset_version' ) ? wc_payway_asset_version() : '0.0.0';
		wp_enqueue_script(
			'payway-admin-promotions',
			plugins_url( 'assets/js/admin-promotions.js', WC_PAYWAY_PLUGIN_FILE ),
			array( 'jquery' ),
			$asset_ver,
			true
		);
		wp_enqueue_script(
			'payway-admin-promotions-plans',
			plugins_url( 'assets/js/admin-promotions-plans.js', WC_PAYWAY_PLUGIN_FILE ),
			array( 'jquery' ),
			$asset_ver,
			true
		);

		$promotion_id = isset( $_GET['promotion_id'] ) ? absint( $_GET['promotion_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$plans        = array();
		if ( $promotion_id && class_exists( 'WC_Payway_Promotion_Factory' ) ) {
			$promotion = WC_Payway_Promotion_Factory::get_promotion( $promotion_id );
			if ( $promotion && ! empty( $promotion->fee_plans ) ) {
				$decoded = json_decode( $promotion->fee_plans, true );
				if ( is_array( $decoded ) ) {
					$plans = $decoded;
				}
			}
		}

		wp_localize_script(
			'payway-admin-promotions-plans',
			'paywayPromoPlans',
			array(
				'plans'       => $plans,
				'mipymeMap'   => WC_Payway_Default_Catalog::MIPYME_FEE_TO_SEND,
				'deleteLabel' => __( 'Delete', 'alanjmrt94-community-gateway-payway' ),
			)
		);
	}

	/**
	 * Returns the record list as a `WP_List_Table` format
	 *
	 * @return string
	 */
	public function get_table() {
		return $this->prepare_items()->display();
	}

	/**
	 * Render the bulk edit checkbox
	 *
	 * @param array $item
	 *
	 * @return string
	 */
	// public function column_cb( $item ) {
	// 	return sprintf(
	// 		'<input type="checkbox" name="bulk-delete[]" value="%s" />',
	// 		$item->id
	// 	);
	// }
}
