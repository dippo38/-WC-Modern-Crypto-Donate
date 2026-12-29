<?php
/*!
 * WC Modern Crypto Donate v1.1.0
 * Copyright (C) 2026 DIPPO
 * License: GPL-3.0-or-later (https://gnu.org)
 */
 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wcmd_cryptos     = array_filter( (array) get_option( 'wcmd_cryptos', array() ) );
$wcmd_currency    = function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : '€';
$wcmd_modal_title = (string) get_option( 'wcmd_modal_title', '' );
if ( '' === $wcmd_modal_title ) {
	$wcmd_modal_title = __( 'Support Development', 'wc-modern-crypto-donate' );
}
?>
<div id="wcmd-modal" class="wcmd-overlay" style="display:none;">
	<div class="wcmd-box">
		<div class="wcmd-box-head">
			<h3><?php echo esc_html( $wcmd_modal_title ); ?></h3>
			<button type="button" class="wcmd-close" aria-label="<?php esc_attr_e( 'Close', 'wc-modern-crypto-donate' ); ?>">&times;</button>
		</div>
		<div class="wcmd-box-body">
			<div id="wcmd-alert"></div>
			<div class="wcmd-tabs">
				<button type="button" class="active" data-tab="card"><?php esc_html_e( 'Credit Card', 'wc-modern-crypto-donate' ); ?></button>
				<?php if ( ! empty( $wcmd_cryptos ) ) : ?>
					<button type="button" data-tab="crypto"><?php esc_html_e( 'Crypto', 'wc-modern-crypto-donate' ); ?></button>
				<?php endif; ?>
			</div>

			<div id="tab-card" class="wcmd-pane">
				<label for="wcmd-email"><?php esc_html_e( 'Email address', 'wc-modern-crypto-donate' ); ?></label>
				<input type="email" id="wcmd-email" autocomplete="email" placeholder="nom@exemple.fr" required />
				<div class="wcmd-presets">
					<?php foreach ( $wcmd_presets as $wcmd_p ) : ?>
						<button type="button" class="wcmd-preset-btn" data-val="<?php echo esc_attr( (string) $wcmd_p ); ?>" aria-pressed="false"><?php echo esc_html( $wcmd_p . ' ' . $wcmd_currency ); ?></button>
					<?php endforeach; ?>
				</div>
				<div class="wcmd-input-row">
					<input type="number" id="wcmd-amount" value="<?php echo esc_attr( (string) $wcmd_default_amount ); ?>" min="0.01" step="0.01" />
					<strong><?php echo esc_html( $wcmd_currency ); ?></strong>
				</div>
				<button type="button" id="wcmd-pay-card"><?php esc_html_e( 'Pay with Card', 'wc-modern-crypto-donate' ); ?></button>
			</div>

			<div id="tab-crypto" class="wcmd-pane" style="display:none;">
				<?php foreach ( $wcmd_cryptos as $wcmd_coin => $wcmd_addr ) : ?>
					<div class="wcmd-coin">
						<span class="wcmd-coin-badge"><?php echo WCMD_Icons::get_coin_svg( (string) $wcmd_coin ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><strong><?php echo esc_html( strtoupper( (string) $wcmd_coin ) ); ?></strong></span>
						<input type="text" readonly value="<?php echo esc_attr( (string) $wcmd_addr ); ?>" />
						<button type="button" class="wcmd-copy" data-addr="<?php echo esc_attr( (string) $wcmd_addr ); ?>"><?php esc_html_e( 'Copy', 'wc-modern-crypto-donate' ); ?></button>
						<button type="button" class="wcmd-qr-btn" data-coin="<?php echo esc_attr( strtoupper( (string) $wcmd_coin ) ); ?>" data-addr="<?php echo esc_attr( (string) $wcmd_addr ); ?>"><?php esc_html_e( 'QR', 'wc-modern-crypto-donate' ); ?></button>
					</div>
				<?php endforeach; ?>
				<div id="wcmd-qr-display" style="display:none;"></div>
			</div>
		</div>
	</div>
</div>
