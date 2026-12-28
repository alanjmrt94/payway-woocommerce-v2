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

use Automattic\Jetpack\Constants;

/**
 *
 */
class WC_Payway_Admin_Navigation_Page_Status {

	public function render() {
		if ( ! current_user_can( WC_Payway_Admin_Sanitize::required_capability() ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'alanjmrt94-community-gateway-payway' ) );
		}

		$version = Constants::get_constant( 'WC_VERSION' );
		wp_register_style(
			'woocommerce_admin_styles',
			WC()->plugin_url() . '/assets/css/admin.css',
			array(),
			$version
		);
		wp_enqueue_style( 'woocommerce_admin_styles' );

		wp_enqueue_style(
			'wc-payway-admin',
			plugins_url( 'assets/css/style-admin.css', WC_PAYWAY_PLUGIN_FILE ),
			array( 'woocommerce_admin_styles' ),
			function_exists( 'wc_payway_asset_version' ) ? wc_payway_asset_version() : '0.0.0'
		);

		return self::output();
	}

	/**
	* Handles output of the status page
	*/
	public static function output() {
		$plugin = array(
			'version' => wc_payway_get_version(),
			'sdk_version' => wc_payway_get_sdk_version(),
			'cb_version' => wc_payway_get_version_in_codebase(),
			'cb_sdk_version' => wc_payway_get_sdk_version_in_codebase()
		);

		$setup_checks   = WC_Payway_Setup_Status::get_checks();
		$setup_failures = WC_Payway_Setup_Status::get_blocking_failures();

		include_once WC_PAYWAY_ABSPATH . 'includes/admin/html-payway-admin-page-status.php';
	}
}
