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
 * Settings de WooCommerce Payments para Payway.
 *
 * @author IURCO - Prisma SA
 */

defined( 'ABSPATH' ) || exit;

return array(
	'payway_section_general'                              => array(
		'title' => __( 'General', 'alanjmrt94-community-gateway-payway' ),
		'type'  => 'title',
	),
	WC_Payway_Config_Interface::FIELD_ENABLED             => array(
		'title'       => __( 'Enabled', 'alanjmrt94-community-gateway-payway' ),
		'label'       => __( 'Enabled?', 'alanjmrt94-community-gateway-payway' ),
		'type'        => 'checkbox',
		'description' => '',
		'default'     => 'no',
	),
	WC_Payway_Config_Interface::FIELD_GATEWAY_TITLE       => array(
		'title'       => __( 'Title', 'alanjmrt94-community-gateway-payway' ),
		'type'        => 'text',
		'description' => __( 'Payment method title that will be displayed during Checkout.', 'alanjmrt94-community-gateway-payway' ),
		'desc_tip'    => true,
		'default'     => __( 'Checkout Payway', 'alanjmrt94-community-gateway-payway' ),
	),
	WC_Payway_Config_Interface::FIELD_GATEWAY_DESCRIPTION => array(
		'title'       => __( 'Description', 'alanjmrt94-community-gateway-payway' ),
		'type'        => 'textarea',
		'description' => __( 'This controls the description which the user sees during checkout.', 'alanjmrt94-community-gateway-payway' ),
		'default'     => __( 'Pay with Payway using your card right from the store.', 'alanjmrt94-community-gateway-payway' ),
	),
	WC_Payway_Config_Interface::FIELD_SANDBOX_MODE        => array(
		'title'       => __( 'Sandbox Mode', 'alanjmrt94-community-gateway-payway' ),
		'label'       => __( 'Enable test mode', 'alanjmrt94-community-gateway-payway' ),
		'type'        => 'checkbox',
		'description' => __( 'Gateway will place all the transactions against the Sandbox environment using the test credentials.', 'alanjmrt94-community-gateway-payway' ),
		'desc_tip'    => true,
		'default'     => 'yes',
	),
	WC_Payway_Config_Interface::FIELD_CYBERSOURCE_ENABLED => array(
		'title'       => __( 'Use Cybersource', 'alanjmrt94-community-gateway-payway' ),
		'label'       => __( 'Enable Cybersource', 'alanjmrt94-community-gateway-payway' ),
		'type'        => 'checkbox',
		'description' => __( 'Use Cybersource for all transactions. If the Payway site requires Fraud Detection, leaving this off can fail with code 10734.', 'alanjmrt94-community-gateway-payway' ),
		'desc_tip'    => true,
		'default'     => 'yes',
	),
	WC_Payway_Config_Interface::FIELD_DEBUG_ENABLED       => array(
		'title'       => __( 'Debug Mode', 'alanjmrt94-community-gateway-payway' ),
		'label'       => __( 'Enable debug log', 'alanjmrt94-community-gateway-payway' ),
		'type'        => 'checkbox',
		'description' => sprintf(
			/* translators: %s: URL for WooCommerce Logs tab */
			__( 'Records information for debug purposes <small><a href="%s">WooCommerce -> Status -> Logs</a></small>', 'alanjmrt94-community-gateway-payway' ),
			admin_url( 'admin.php?page=wc-status&tab=logs' )
		),
		'default'     => 'no',
	),
	'payway_section_sandbox_credentials'                  => array(
		'title'       => __( 'Sandbox credentials', 'alanjmrt94-community-gateway-payway' ),
		'type'        => 'title',
		'description' => __( 'Used when Sandbox Mode is enabled. Public key is exposed to the browser; keep the private key server-side only.', 'alanjmrt94-community-gateway-payway' ),
	),
	WC_Payway_Config_Interface::FIELD_SANDBOX_SITE_ID     => array(
		'title'       => __( 'Sandbox Site Id', 'alanjmrt94-community-gateway-payway' ),
		'type'        => 'text',
		'description' => __( 'One Site Id per environment. Parent/child merchant trees are not supported in this plugin — use the Site Id issued for this store.', 'alanjmrt94-community-gateway-payway' ),
		'desc_tip'    => true,
		'default'     => '',
	),
	WC_Payway_Config_Interface::FIELD_SANDBOX_PUBLIC_KEY  => array(
		'title'       => __( 'Sandbox Public Key', 'alanjmrt94-community-gateway-payway' ),
		'type'        => 'text',
		'description' => __( 'Public API key from Mi Payway / Decidir (sandbox). Used in the checkout form and tokenization.', 'alanjmrt94-community-gateway-payway' ),
		'desc_tip'    => true,
		'default'     => '',
	),
	WC_Payway_Config_Interface::FIELD_SANDBOX_PRIVATE_KEY => array(
		'title'       => __( 'Sandbox Private Key', 'alanjmrt94-community-gateway-payway' ),
		'type'        => 'password',
		'description' => __( 'Private API key (sandbox). Required for server-side payment execution and admin payment list.', 'alanjmrt94-community-gateway-payway' ),
		'desc_tip'    => true,
		'default'     => '',
	),
	'payway_section_production_credentials'               => array(
		'title'       => __( 'Production credentials', 'alanjmrt94-community-gateway-payway' ),
		'type'        => 'title',
		'description' => __( 'Used when Sandbox Mode is disabled. Public key is exposed to the browser; keep the private key server-side only.', 'alanjmrt94-community-gateway-payway' ),
	),
	WC_Payway_Config_Interface::FIELD_PRODUCTION_SITE_ID  => array(
		'title'       => __( 'Production Site Id', 'alanjmrt94-community-gateway-payway' ),
		'type'        => 'text',
		'description' => __( 'One Site Id per environment. Parent/child merchant trees are not supported in this plugin — use the Site Id issued for this store.', 'alanjmrt94-community-gateway-payway' ),
		'desc_tip'    => true,
		'default'     => '',
	),
	WC_Payway_Config_Interface::FIELD_PRODUCTION_PUBLIC_KEY => array(
		'title'       => __( 'Production Public Key', 'alanjmrt94-community-gateway-payway' ),
		'type'        => 'text',
		'description' => __( 'Public API key from Mi Payway / Decidir (production). Used in the checkout form and tokenization.', 'alanjmrt94-community-gateway-payway' ),
		'desc_tip'    => true,
		'default'     => '',
	),
	WC_Payway_Config_Interface::FIELD_PRODUCTION_PRIVATE_KEY => array(
		'title'       => __( 'Production Private Key', 'alanjmrt94-community-gateway-payway' ),
		'type'        => 'password',
		'description' => __( 'Private API key (production). Required for server-side payment execution and admin payment list.', 'alanjmrt94-community-gateway-payway' ),
		'desc_tip'    => true,
		'default'     => '',
	),
);
