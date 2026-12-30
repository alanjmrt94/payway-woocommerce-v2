<?php
/**
 * Plugin alanjmrt94 Community Payment Gateway for Payway — gateway de pago para WooCommerce (fork independiente).
 * Copyright (C) 2026 Alan Martinez
 *
 * Based on prior work © IURCO / Prisma SA where applicable.
 *
 * @package alanjmrt94-community-gateway-payway
 * @license GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

/**
 * Normalizes checkout payment fields from classic POST or Blocks Store API payment_data.
 */
class WC_Payway_Checkout_Request {

	/**
	 * Payment field keys accepted from checkout POST / Store API.
	 *
	 * @return string[]
	 */
	private static function payment_field_keys() {
		return array(
			'payway_gateway_cc_token',
			'payway_gateway_cc_bin',
			'payway_gateway_cc_last_digits',
			'payway_gateway_cc_type',
			'payway_gateway_cc_installments',
			'payway_gateway_cc_holder_door_number',
			'payway_gateway_cc_bank',
		);
	}

	/**
	 * Raw request bag (POST keys used by the gateway form).
	 *
	 * @param array|null $source Optional override (tests / Store API).
	 * @return array<string,mixed>
	 */
	public static function get_raw_payment_fields( $source = null ) {
		$bag = is_array( $source ) ? self::sanitize_payment_bag( $source ) : self::collect_request_bag();

		$out = array();
		foreach ( self::payment_field_keys() as $key ) {
			if ( isset( $bag[ $key ] ) ) {
				$out[ $key ] = $bag[ $key ];
			}
		}

		return $out;
	}

	/**
	 * Shape expected by Integrity_Validator / Request_Builder.
	 *
	 * @param array|null $source
	 * @return array{token:string,bin:string,last_digits:string,cc_type:int,door_number:int,rule_id:int,card_id:int,installments:int}
	 */
	public static function get_validated_shape( $source = null ) {
		$raw = self::get_raw_payment_fields( $source );

		$posted = array(
			'token'        => isset( $raw['payway_gateway_cc_token'] ) ? sanitize_text_field( (string) $raw['payway_gateway_cc_token'] ) : '',
			'bin'          => isset( $raw['payway_gateway_cc_bin'] ) ? sanitize_text_field( (string) $raw['payway_gateway_cc_bin'] ) : '',
			'last_digits'  => isset( $raw['payway_gateway_cc_last_digits'] ) ? sanitize_text_field( (string) $raw['payway_gateway_cc_last_digits'] ) : '',
			'cc_type'      => isset( $raw['payway_gateway_cc_type'] ) ? absint( $raw['payway_gateway_cc_type'] ) : 0,
			'door_number'  => isset( $raw['payway_gateway_cc_holder_door_number'] ) ? absint( $raw['payway_gateway_cc_holder_door_number'] ) : 0,
			'rule_id'      => 0,
			'card_id'      => 0,
			'installments' => 0,
		);

		if ( ! empty( $raw['payway_gateway_cc_installments'] ) ) {
			$parts = explode( '-', sanitize_text_field( (string) $raw['payway_gateway_cc_installments'] ) );
			$posted['rule_id']      = isset( $parts[0] ) ? absint( $parts[0] ) : 0;
			$posted['card_id']      = isset( $parts[1] ) ? absint( $parts[1] ) : 0;
			$posted['installments'] = isset( $parts[2] ) ? absint( $parts[2] ) : 0;
		}

		return $posted;
	}

	/**
	 * Merge classic $_POST with Blocks payment_data (list of {key,value} or assoc).
	 *
	 * Extrae y sanitiza solo los campos de pago antes de exponerlos a filtros.
	 *
	 * @return array<string,mixed>
	 */
	private static function collect_request_bag() {
		$posted = isset( $_POST ) && is_array( $_POST ) ? wp_unslash( $_POST ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$bag    = self::sanitize_payment_bag( $posted );

		/**
		 * Allow Store API / tests to inject payment fields.
		 *
		 * @param array $bag Sanitized payment fields only.
		 */
		$filtered = apply_filters( 'wc_payway_checkout_request_bag', $bag );

		return self::sanitize_payment_bag( is_array( $filtered ) ? $filtered : array() );
	}

	/**
	 * Keep only known payment keys and sanitize each value.
	 *
	 * @param array<string,mixed> $source Raw or partially flattened request.
	 * @return array<string,mixed>
	 */
	private static function sanitize_payment_bag( $source ) {
		$flat = $source;

		if ( isset( $source['payment_data'] ) ) {
			$flat = array_merge( $source, self::flatten_payment_data( $source['payment_data'] ) );
		}

		$out = array();
		foreach ( self::payment_field_keys() as $key ) {
			if ( ! isset( $flat[ $key ] ) || is_array( $flat[ $key ] ) ) {
				continue;
			}
			$out[ $key ] = self::sanitize_payment_field( $key, $flat[ $key ] );
		}

		return $out;
	}

	/**
	 * @param string $key   Payment field key.
	 * @param mixed  $value Raw value.
	 * @return int|string
	 */
	private static function sanitize_payment_field( $key, $value ) {
		switch ( $key ) {
			case 'payway_gateway_cc_type':
			case 'payway_gateway_cc_holder_door_number':
			case 'payway_gateway_cc_bank':
				return absint( $value );
			default:
				return sanitize_text_field( (string) $value );
		}
	}

	/**
	 * @param mixed $payment_data
	 * @return array<string,mixed>
	 */
	private static function flatten_payment_data( $payment_data ) {
		$flat = array();

		if ( ! is_array( $payment_data ) ) {
			return $flat;
		}

		$is_list = array_keys( $payment_data ) === range( 0, count( $payment_data ) - 1 );
		if ( $is_list ) {
			foreach ( $payment_data as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$key = isset( $row['key'] ) ? sanitize_key( (string) $row['key'] ) : '';
				if ( '' === $key || ! isset( $row['value'] ) || is_array( $row['value'] ) ) {
					continue;
				}
				$flat[ $key ] = $row['value'];
			}
			return $flat;
		}

		foreach ( $payment_data as $key => $value ) {
			$key = sanitize_key( (string) $key );
			if ( '' === $key || is_array( $value ) ) {
				continue;
			}
			$flat[ $key ] = $value;
		}

		return $flat;
	}

	/**
	 * Whether Blocks payment-method API is available on this install.
	 *
	 * @return bool
	 */
	public static function blocks_integration_available() {
		return class_exists( '\Automattic\WooCommerce\Blocks\Payments\Integrations\AbstractPaymentMethodType' );
	}
}
