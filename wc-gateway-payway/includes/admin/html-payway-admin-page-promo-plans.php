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

$PAGE_KEY_NAME      = isset( $PAGE_KEY_NAME ) ? $PAGE_KEY_NAME : 'payway_admin_promotions';
$ACTION_NAME_NEW    = isset( $ACTION_NAME_NEW ) ? $ACTION_NAME_NEW : 'newpromotion';
$ACTION_NAME_EDIT   = isset( $ACTION_NAME_EDIT ) ? $ACTION_NAME_EDIT : 'editpromotion';
$ACTION_NAME_DELETE = isset( $ACTION_NAME_DELETE ) ? $ACTION_NAME_DELETE : 'deletepromotion';

if ( ! isset( $params ) || ! is_array( $params ) ) {
	$params = array(
		'action' => isset( $_GET['action'] ) ? sanitize_key( wp_unslash( $_GET['action'] ) ) : '',
	);
}
?>
<?php if ( empty( $params['action'] ) ) : ?>
<?php else : ?>
	<?php if ( $ACTION_NAME_NEW === $params['action']
		|| $ACTION_NAME_EDIT === $params['action'] ) : ?>
		<?php $is_edit = $ACTION_NAME_EDIT === $params['action']; ?>

		<div class="wrap-table-fee-plans" id="wrap-table-fee-plans">
			<h2><?php echo esc_html__( 'Fee Plans configuration', 'alanjmrt94-community-gateway-payway' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Define one row per installment option (period, coefficient, TEA/CFT, and fee_to_send sent to Decidir).', 'alanjmrt94-community-gateway-payway' ); ?></p>
			<p>
				<label>
					<input type="checkbox" id="payway-mipyme-toggle" value="1" />
					<?php esc_html_e( 'MiPyME installments (3 → send 13, 6 → send 16)', 'alanjmrt94-community-gateway-payway' ); ?>
				</label>
			</p>
			<p class="description">
				<?php esc_html_e( 'Requires MiPyME to be enabled in Mi Payway and the merchant category (rubro / MCC) to be eligible. If either is missing, Decidir may reject those installment codes.', 'alanjmrt94-community-gateway-payway' ); ?>
			</p>
			<table id="payway-admin-promotions-plans">
				<thead>
					<tr>
						<th><?php echo esc_html__( 'Period', 'alanjmrt94-community-gateway-payway' ); ?></th>
						<th><?php echo esc_html__( 'Coeficient', 'alanjmrt94-community-gateway-payway' ); ?></th>
						<th><?php echo esc_html__( 'TEA', 'alanjmrt94-community-gateway-payway' ); ?></th>
						<th><?php echo esc_html__( 'CFT', 'alanjmrt94-community-gateway-payway' ); ?></th>
						<th><?php echo esc_html__( 'Fee to send', 'alanjmrt94-community-gateway-payway' ); ?></th>
						<th><?php echo esc_html__( 'Delete', 'alanjmrt94-community-gateway-payway' ); ?></th>
					</tr>
				</thead>
				<tfoot>
					<tr>
						<td colspan="6">
							<a href="#" id="fee-plans-add-new" title="<?php echo esc_attr__( 'Add new plan', 'alanjmrt94-community-gateway-payway' ); ?>">
								<?php echo esc_html__( 'Add new plan', 'alanjmrt94-community-gateway-payway' ); ?>
							</a>
						</td>
					</tr>
				</tfoot>
				<tbody><!-- gets filled out with the script at the bottom --></tbody>
			</table>
		</div>
	<?php else: ?>
		<p><?php esc_html_e( 'Invalid view.', 'alanjmrt94-community-gateway-payway' ); ?></p>
	<?php endif; ?>
<?php endif; ?>
