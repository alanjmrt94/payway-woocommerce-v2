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

/**
 * Cards factory class
 */
class WC_Payway_Card_Factory {

	/**
	 * The single instance of the class
	 *
	 * @var WC_Payway_Card_Factory
	 */
	protected static $_instance = null;

	/**
	 * Constructor function
	 */
	public function __construct() {
		add_filter( 'wc_payway_gateway_admin_card_create', array( $this, 'create_card' ) );
	}

	/**
	 * @param array $data
	 * @return WP_Error|true
	 */
	public static function validate_card_data( $data ) {
		$errors = new WP_Error();
		if ( empty( $data['card_name'] ) ) {
			$errors->add( 'card_name', __( 'Card Name is a required field', 'alanjmrt94-community-gateway-payway' ) );
		}
		if ( ! isset( $data['id_sps'] ) || '' === (string) $data['id_sps'] ) {
			$errors->add( 'id_sps', __( 'ID SPS is a required field', 'alanjmrt94-community-gateway-payway' ) );
		}
		return $errors->has_errors() ? $errors : true;
	}

	/**
	 * Instance
	 *
	 * @static
	 * @return WC_Payway_Card_Factory
	 */
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	/**
	 * Returns Cards database table name
	 *
	 * @return string
	 */
	private static function get_table_name() {
		global $wpdb;

		return $wpdb->prefix . WC_Payway_Activator_Interface::TABLE_NAME_CARDS;
	}

	/**
	 * Retrieves card records ordered by name (optional pagination).
	 *
	 * @param int|null $per_page    Page size; null = all.
	 * @param int      $page_number 1-based page.
	 * @return array<int,stdClass>|null
	 */
	public static function get_cards( $per_page = null, $page_number = 1 ) {
		global $wpdb;

		if ( class_exists( 'WC_Payway_Activator' ) ) {
			WC_Payway_Activator::ensure_core_schema();
		}

		$table = self::get_table_name();

		if ( null !== $per_page && (int) $per_page > 0 ) {
			$offset = max( 0, ( (int) $page_number - 1 ) * (int) $per_page );
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Trusted plugin table name.
			return $wpdb->get_results(
				$wpdb->prepare(
					"SELECT * FROM {$table} ORDER BY card_name ASC LIMIT %d OFFSET %d",
					(int) $per_page,
					$offset
				)
			);
		}

		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Trusted plugin table name.
		return $wpdb->get_results( "SELECT * FROM {$table} ORDER BY card_name ASC" );
	}

	/**
	 *
	 * @param int|string $id
	 * @return stdClass|null
	 */
	public static function get_card( $card_id ) {
		global $wpdb;

		$table = self::get_table_name();
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Trusted plugin table name.
		return $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM {$table} WHERE id = %d",
				$card_id
			)
		);
	}

	/**
	 *
	 * @param array $data
	 * @return int|false id of the inserted record or false if fails
	 */
	public static function create_card( $data ) {
		global $wpdb;

		if ( class_exists( 'WC_Payway_Activator' ) ) {
			WC_Payway_Activator::ensure_core_schema();
		}

		$wpdb->insert(
			self::get_table_name(),
			array(
				'card_name'  => $data['card_name'],
				'id_sps'     => $data['id_sps'],
				'id_nps'     => $data['id_nps'],
				'created_at' => current_time( 'mysql' ),
			),
			array( '%s', '%d', '%d', '%s' )
		);

		if ( class_exists( 'WC_Payway_Promotion_Factory' ) ) {
			WC_Payway_Promotion_Factory::invalidate_applicable_promotions_cache();
		}

		return $wpdb->insert_id;
	}

	/**
	 * Updates the given record id
	 *
	 * @param array $data
	 * @return bool if successful, false otherwise
	 */
	public static function update_card( $data ) {
		global $wpdb;

		$update = $wpdb->update(
			self::get_table_name(),
			array(
				'card_name' => $data['card_name'],
				'id_sps' => $data['id_sps'],
				'id_nps' => $data['id_nps']
			),
			array( 'id' => $data['id'] ),
			array( '%s', '%d', '%d' ),
			array( '%d' )
		);

		if ( is_wp_error( $update ) ) {
			throw new Exception( esc_html( $update->get_error_message() ) );
		}

		if ( class_exists( 'WC_Payway_Promotion_Factory' ) ) {
			WC_Payway_Promotion_Factory::invalidate_applicable_promotions_cache();
		}

		// When record exists but isn't updated (cause same data has been posted)
		// $wpdb->update() returns a zero integer, we need to normalize our response
		// to avoid showing an error when everything went OK but nothing gets saved
		return is_numeric( $update )
			? true
			: false;
	}

	/**
	 * Deletes the given record from the database
	 *
	 * @param int $record_id
	 * @return bool
	 */
	public static function delete_card( $record_id ) {
		global $wpdb;

		$deleted = (bool) $wpdb->delete(
			self::get_table_name(),
			array( 'id' => $record_id ),
			array( '%d' )
		);
		if ( $deleted && class_exists( 'WC_Payway_Promotion_Factory' ) ) {
			WC_Payway_Promotion_Factory::invalidate_applicable_promotions_cache();
		}

		return $deleted;
	}

	/**
	 * Amount of banks currently in the database
	 * (usually to display then in the admin grids)
	 * returns `null` if no var is found by `get_var`
	 *
	 * @return mixed|null
	 */
	public static function record_count() {
		global $wpdb;

		if ( class_exists( 'WC_Payway_Activator' ) ) {
			WC_Payway_Activator::ensure_core_schema();
		}

		$table = self::get_table_name();
		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Trusted plugin table name.
		return $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
	}
}
