<?php
/*!
 * WC Modern Crypto Donate v1.1.0
 * Copyright (C) 2026 DIPPO
 * License: GPL-3.0-or-later (https://gnu.org)
 */
 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sections = array(
	'apparence' => __( 'Appearance', 'wc-modern-crypto-donate' ),
	'paiement'  => __( 'Payment', 'wc-modern-crypto-donate' ),
	'a-propos'  => __( 'About', 'wc-modern-crypto-donate' ),
);
$preview_label = (string) get_option( 'wcmd_btn_label', '' );
if ( '' === $preview_label ) {
	$preview_label = __( 'Support this module', 'wc-modern-crypto-donate' );
}
?>
<div class="wrap wcmd-admin-wrap">
	<?php settings_errors(); ?>
	<div class="wcmd-admin-header">
		<div>
			<h1><?php esc_html_e( 'Modern Donation & Crypto Settings', 'wc-modern-crypto-donate' ); ?></h1>
			<p><?php esc_html_e( 'Use the shortcode [wc_modern_donate] or enable the checkbox on any WooCommerce product.', 'wc-modern-crypto-donate' ); ?></p>
		</div>
		<span class="wcmd-badge-ver">v<?php echo esc_html( WCMD_VERSION ); ?></span>
	</div>

	<nav class="wcmd-admin-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Settings sections', 'wc-modern-crypto-donate' ); ?>">
		<?php foreach ( $sections as $id => $label ) : ?>
			<button type="button" class="wcmd-tab-pill <?php echo 'apparence' === $id ? 'nav-tab-active' : ''; ?>" role="tab" id="wcmd-tab-<?php echo esc_attr( $id ); ?>" aria-controls="wcmd-panel-<?php echo esc_attr( $id ); ?>" aria-selected="<?php echo 'apparence' === $id ? 'true' : 'false'; ?>" data-wcmd-tab="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></button>
		<?php endforeach; ?>
	</nav>

	<form method="post" action="options.php">
		<?php settings_fields( 'wcmd_group' ); ?>

		<div id="wcmd-panel-apparence" class="wcmd-admin-panel" role="tabpanel" aria-labelledby="wcmd-tab-apparence">
			<div class="wcmd-saas-card">
				<h2><?php esc_html_e( 'Modal & Trigger Button', 'wc-modern-crypto-donate' ); ?></h2>
				<div class="wcmd-default-preview-box">
					<span class="wcmd-preview-caption"><?php esc_html_e( 'Default Multilingual Golden SVG Button:', 'wc-modern-crypto-donate' ); ?></span>
					<?php echo WCMD_Icons::get_default_button_svg( $preview_label ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
				<table class="form-table">
					<tr>
						<th><label for="wcmd_modal_title"><?php esc_html_e( 'Modal title', 'wc-modern-crypto-donate' ); ?></label></th>
						<td><input type="text" id="wcmd_modal_title" name="wcmd_modal_title" value="<?php echo esc_attr( (string) get_option( 'wcmd_modal_title', '' ) ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Support Development', 'wc-modern-crypto-donate' ); ?>" /></td>
					</tr>
					<tr>
						<th><label for="wcmd_btn_label"><?php esc_html_e( 'Button label', 'wc-modern-crypto-donate' ); ?></label></th>
						<td><input type="text" id="wcmd_btn_label" name="wcmd_btn_label" value="<?php echo esc_attr( (string) get_option( 'wcmd_btn_label', '' ) ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'Support this module', 'wc-modern-crypto-donate' ); ?>" /></td>
					</tr>
					<tr>
						<th><label for="wcmd_btn_img"><?php esc_html_e( 'Custom button image (optional)', 'wc-modern-crypto-donate' ); ?></label></th>
						<td>
							<input type="url" id="wcmd_btn_img" name="wcmd_btn_img" value="<?php echo esc_attr( $btn_img ); ?>" class="regular-text" placeholder="https://..." />
							<button type="button" class="button" id="wcmd_upload_btn"><?php esc_html_e( 'Choose image', 'wc-modern-crypto-donate' ); ?></button>
							<div id="wcmd_preview_wrap" <?php echo '' !== $btn_img ? '' : 'hidden'; ?>>
								<img id="wcmd_preview" src="<?php echo esc_url( $btn_img ); ?>" alt="<?php esc_attr_e( 'Button image preview', 'wc-modern-crypto-donate' ); ?>" style="max-height:64px;margin-top:10px;border-radius:8px;" />
							</div>
						</td>
					</tr>
				</table>
			</div>
			<div class="wcmd-saas-card">
				<h2><?php esc_html_e( 'Popup Visual Guide & Colors', 'wc-modern-crypto-donate' ); ?></h2>
				<div class="wcmd-color-layout">
					<div class="wcmd-mockup-card" aria-hidden="true">
						<div class="wcmd-mockup-head"><span><span class="wcmd-zone-pin">1</span> <?php esc_html_e( 'Support Development', 'wc-modern-crypto-donate' ); ?></span><span>&times;</span></div>
						<div class="wcmd-mockup-body">
							<div style="margin-bottom:8px;color:#64748b;"><span class="wcmd-zone-pin">2</span> <?php esc_html_e( 'Popup Background & Text', 'wc-modern-crypto-donate' ); ?></div>
							<div class="wcmd-mockup-tabs">
								<span class="wcmd-mockup-tab-active"><span class="wcmd-zone-pin">3</span> <?php esc_html_e( 'Card / Active', 'wc-modern-crypto-donate' ); ?></span>
								<span class="wcmd-mockup-tab-idle"><?php esc_html_e( 'Crypto', 'wc-modern-crypto-donate' ); ?></span>
							</div>
							<div class="wcmd-mockup-input">nom@exemple.fr · 10 €</div>
							<div class="wcmd-mockup-pay"><span class="wcmd-zone-pin">4</span> <?php esc_html_e( 'Pay Button', 'wc-modern-crypto-donate' ); ?></div>
						</div>
					</div>

					<table class="form-table" style="margin-top:0;">
						<?php
						$color_groups = array(
							'1|' . __( 'Popup Top Title Bar (Header)', 'wc-modern-crypto-donate' )  => array( 'wcmd_header_bg' => __( 'Background', 'wc-modern-crypto-donate' ), 'wcmd_header_text' => __( 'Text', 'wc-modern-crypto-donate' ) ),
							'2|' . __( 'Popup Main Window (Body)', 'wc-modern-crypto-donate' )     => array( 'wcmd_modal_bg' => __( 'Background', 'wc-modern-crypto-donate' ), 'wcmd_modal_text' => __( 'Text', 'wc-modern-crypto-donate' ) ),
							'3|' . __( 'Active Tab & Selected Amount', 'wc-modern-crypto-donate' ) => array( 'wcmd_button_bg' => __( 'Background', 'wc-modern-crypto-donate' ), 'wcmd_button_text' => __( 'Text', 'wc-modern-crypto-donate' ), 'wcmd_button_hover_bg' => __( 'Hover Bg', 'wc-modern-crypto-donate' ) ),
							'4|' . __( 'Final "Pay with Card" Button', 'wc-modern-crypto-donate' ) => array( 'wcmd_pay_bg' => __( 'Background', 'wc-modern-crypto-donate' ), 'wcmd_pay_text' => __( 'Text', 'wc-modern-crypto-donate' ), 'wcmd_pay_hover_bg' => __( 'Hover Bg', 'wc-modern-crypto-donate' ) ),
						);
						foreach ( $color_groups as $raw_label => $items ) :
							list( $num, $label ) = explode( '|', $raw_label, 2 );
							?>
							<tr>
								<th style="width:220px;"><span class="wcmd-zone-pin"><?php echo esc_html( $num ); ?></span> <?php echo esc_html( $label ); ?></th>
								<td>
									<?php foreach ( $items as $option => $sub ) : ?>
										<label class="wcmd-color-item">
											<?php $val = sanitize_hex_color( (string) get_option( $option, '' ) ); ?>
											<input type="text" class="wcmd-color-picker" name="<?php echo esc_attr( $option ); ?>" value="<?php echo esc_attr( $val ? $val : $colors[ $option ] ); ?>" />
											<span><?php echo esc_html( $sub ); ?></span>
										</label>
									<?php endforeach; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</table>
				</div>
			</div>
		</div>

		<div id="wcmd-panel-paiement" class="wcmd-admin-panel" role="tabpanel" aria-labelledby="wcmd-tab-paiement" hidden>
			<div class="wcmd-saas-card">
				<h2><?php esc_html_e( 'WooCommerce Card Gateway & Amounts', 'wc-modern-crypto-donate' ); ?></h2>
				<table class="form-table">
					<tr>
						<th><label for="wcmd_donation_amounts"><?php esc_html_e( 'Preset donation amounts', 'wc-modern-crypto-donate' ); ?></label></th>
						<td><input type="text" id="wcmd_donation_amounts" name="wcmd_donation_amounts" value="<?php echo esc_attr( implode( ', ', $donation_amounts ) ); ?>" class="regular-text" /></td>
					</tr>
					<tr>
						<th><label for="wcmd_gateway"><?php esc_html_e( 'WooCommerce card gateway', 'wc-modern-crypto-donate' ); ?></label></th>
						<td>
							<select id="wcmd_gateway" name="wcmd_gateway">
								<option value=""><?php esc_html_e( 'Auto-detect active gateway (e.g. Stancer, Stripe)', 'wc-modern-crypto-donate' ); ?></option>
								<?php foreach ( $gateways as $id => $gateway ) : ?>
									<option value="<?php echo esc_attr( (string) $id ); ?>" <?php selected( get_option( 'wcmd_gateway' ), $id ); ?>><?php echo esc_html( $gateway->get_title() ); ?></option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
				</table>
			</div>

			<div class="wcmd-saas-card">
				<h2><?php esc_html_e( 'Cryptocurrency Wallets (Official Icons)', 'wc-modern-crypto-donate' ); ?></h2>
				<table class="form-table">
					<?php foreach ( $coins as $key => $label ) : ?>
						<tr>
							<th><label for="wcmd_crypto_<?php echo esc_attr( $key ); ?>" class="wcmd-admin-coin-label"><?php echo WCMD_Icons::get_coin_svg( $key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <span><?php echo esc_html( $label . ' ' . __( 'wallet address', 'wc-modern-crypto-donate' ) ); ?></span></label></th>
							<td><input type="text" id="wcmd_crypto_<?php echo esc_attr( $key ); ?>" name="wcmd_cryptos[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( (string) ( $cryptos[ $key ] ?? '' ) ); ?>" class="regular-text" /></td>
						</tr>
					<?php endforeach; ?>
				</table>
				<button type="button" id="wcmd_run_test" class="button button-secondary"><?php esc_html_e( 'Test Connection', 'wc-modern-crypto-donate' ); ?></button>
				<div id="wcmd_test_result" style="margin-top:12px;"></div>
			</div>
		</div>

		<div id="wcmd-panel-a-propos" class="wcmd-admin-panel" role="tabpanel" aria-labelledby="wcmd-tab-a-propos" hidden>
			<?php include WCMD_PATH . 'templates/admin-about.php'; ?>
		</div>

		<?php submit_button( __( 'Save Settings', 'wc-modern-crypto-donate' ) ); ?>
	</form>
</div>
