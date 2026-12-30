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

if ( class_exists( 'WC_Payway_Admin_Navigation_Page_Cards', false ) ) {
	return;
}

if ( ! class_exists( 'WP_List_Table' ) ) {
	require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

/**
 *
 */
class WC_Payway_Admin_Navigation_Page_Cards extends WP_List_Table {

	/**
	 * The single instance of the class
	 *
	 * @var WC_Payway_Admin_Page_Cards
	 */
	protected static $_instance = null;

	/**
	 *
	 */
	public function __construct() {
		parent::__construct( [
			'singular' => __( 'Card', 'alanjmrt94-community-gateway-payway' ),
			'plural' => __( 'Cards', 'alanjmrt94-community-gateway-payway' ),
			'ajax' => false,
			'screen' => 'payway_admin_page_cards'
		] );
	}

	/**
	 * Main Payway Instance.
	 *
	 * @static
	 * @return WC_Payway_Admin_Page_Cards
	 */
	public static function instance() {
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
	public static function get_cards( $per_page = 10, $page_number = 1 ) {
		return WC_Payway_Card_Factory::get_cards( $per_page, $page_number );
	}

	/**
	 *
	 * @param int $card_id
	 * @return stdClass|null
	 */
	public static function get_card( $card_id ) {
		return WC_Payway_Card_Factory::get_card( $card_id );
	}

	/**
	 *
	 * @param array $data
	 * @return false|int
	 */
	public static function update_card( $data ) {
		if ( ! isset( $data['card_id'] )
			|| ! isset( $data['card_name'] )
			|| ! isset( $data['id_sps'] )
			|| ! isset( $data['id_nps'] )
		) {
			return false;
		}

		// just so we avoid publishing in the html page the real column name
		// now replacing so update() receives the right data
		$data['id'] = $data['card_id'];
		unset($data['card_id']);

		return WC_Payway_Card_Factory::update_card( $data );
	}

	/**
	 *
	 * @param int|string $id
	 * @return
	 */
	public static function delete_card( $id ) {
		return WC_Payway_Card_Factory::delete_card( $id );
	}

	/**
	 * @param string $name
	 * @return
	 */
	protected function create_card( $data ) {
		/** @see WP_Payway_Card_Factory */
		return apply_filters('wc_payway_gateway_admin_card_create', $data );
	}

	public function no_items() {
		return __( 'No Cards available', 'alanjmrt94-community-gateway-payway' );
	}

	/**
	* Associative array of columns
	*
	* @return array
	*/
	public function get_columns() {
		return array(
			// 'cb' => '<input type="checkbox" />',
			'card_name' => __( 'Name', 'alanjmrt94-community-gateway-payway' ),
			'id_sps' => __( 'ID SPS', 'alanjmrt94-community-gateway-payway' ),
			'id_nps' => __( 'ID NPS', 'alanjmrt94-community-gateway-payway' ),
			// 'logo' => __( 'Logo', 'alanjmrt94-community-gateway-payway' ),
		);
	}

	/**
	 * Custom render for the Card's name column
	 *
	 * @param object $item stdClass representation of the record
	 * @return string
	 */
	public function column_card_name( $item ) {
		// create a nonce
		$card_id      = absint( $item->id );
		$delete_nonce = wp_create_nonce( '_wpnonce_payway-delete-card-' . $card_id );
		$page         = 'payway_admin_cards';

		$title = sprintf(
			'<a href="%s"><strong>%s</strong></a>',
			esc_url( '?page=' . $page . '&action=editcard&card_id=' . $card_id ),
			esc_html( $item->card_name )
		);

		$actions = [
			'edit' => sprintf(
				'<a href="%s">' . __( 'Edit', 'alanjmrt94-community-gateway-payway' ) . '</a>',
				esc_url( '?page=' . $page . '&action=editcard&card_id=' . $card_id )
			),
			'delete' => sprintf(
				'<a href="%s">' . __('Delete', 'alanjmrt94-community-gateway-payway')  . '</a>',
				esc_url( '?page=' . $page . '&action=deletecard&card_id=' . $card_id . '&_wpnonce=' . $delete_nonce )
			)
		];

		return $title . $this->row_actions( $actions );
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
	 * Render a column when no column specific method exists.
	 *
	 * @param object $item stdClass representation of the record
	 * @param string $column_name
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
	 * Handles data query and filter, sorting, and pagination.
	 */
	public function prepare_items() {
		$this->_column_headers = $this->get_column_info();

		/** Process bulk action */
		// $this->process_bulk_action();

		// $per_page = $this->get_items_per_page( 'customers_per_page', 5 );
		$per_page = 20;
		$current_page = $this->get_pagenum();
		$total_items = WC_Payway_Card_Factory::record_count();

		$this->set_pagination_args( [
			'total_items' => $total_items,
			'per_page'    => $per_page,
		] );

		$this->items = self::get_cards( $per_page, $current_page );
		return $this;
	}

	public function render() {
		require_once WC_PAYWAY_ABSPATH . 'includes/admin/html-payway-admin-page-cards.php';

		return $this;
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
	 * @param object $item stdClass representation of the record
	 * @return string
	 */
	// public function column_cb( $item ) {
	// 	return sprintf(
	// 		'<input type="checkbox" name="bulk-delete[]" value="%s" />',
	// 		$item->id
	// 	);
	// }
}
