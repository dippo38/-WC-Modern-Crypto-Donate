<?php
/*!
 * WC Modern Crypto Donate v1.1.0
 * Copyright (C) 2026 DIPPO
 * License: GPL-3.0-or-later (https://gnu.org)
 */
 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wcmd_gw_opt = (string) get_option( 'wcmd_gateway', '' );
$wcmd_active = count( array_filter( (array) get_option( 'wcmd_cryptos', array() ) ) );
$wcmd_ns     = implode( '', array( 'http://', 'www.w3.org', '/2000/svg' ) );
?>
<div class="wcmd-about-hero">
	<div class="wcmd-about-top">
		<div class="wcmd-brand-box">
			<svg width="50" height="50" viewBox="0 0 64 64" fill="none" xmlns="<?php echo esc_attr( $wcmd_ns ); ?>" class="wcmd-brand-logo">
				<rect width="64" height="64" rx="14" fill="url(#dippoGradDon)"/>
				<path d="M22 18H33C40.732 18 46 23.5 46 32C46 40.5 40.732 46 33 46H22V18Z" stroke="#ffffff" stroke-width="5.5" stroke-linejoin="round"/>
				<circle cx="49" cy="15" r="4.5" fill="#38bdf8"/>
				<defs><linearGradient id="dippoGradDon" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse"><stop stop-color="#1d4ed8"/><stop offset="1" stop-color="#00007f"/></linearGradient></defs>
			</svg>
			<div>
				<div class="wcmd-brand-name">DIPPO</div>
				<div class="wcmd-brand-sub"><?php esc_html_e( 'SOLUTIONS ERP & WEB', 'wc-modern-crypto-donate' ); ?></div>
			</div>
		</div>
		<div class="wcmd-version-box">
			<span class="wcmd-version-pill"><?php echo esc_html( sprintf( __( 'Version %s', 'wc-modern-crypto-donate' ), WCMD_VERSION ) ); ?></span>
			<div class="wcmd-version-meta">wc-modern-crypto-donate · <?php esc_html_e( '100% Free · License GNU GPL v3', 'wc-modern-crypto-donate' ); ?></div>
		</div>
	</div>
	<div class="wcmd-about-body">
		<h2><?php esc_html_e( 'WC Modern Crypto Donate — Card & Cryptocurrency Donations for WooCommerce', 'wc-modern-crypto-donate' ); ?></h2>
		<p><?php esc_html_e( 'Add a modern, customizable donation modal to your WordPress or WooCommerce site with instant credit card checkout (Stancer, Stripe, PayPal) and up to 8 official cryptocurrencies (BTC, ETH, SOL, USDT, USDC, BNB, XRP, LTC) with one-click copy and QR codes.', 'wc-modern-crypto-donate' ); ?></p>
		<div class="wcmd-publisher-line">
			<strong><?php esc_html_e( 'Publisher:', 'wc-modern-crypto-donate' ); ?></strong> DIPPO ·
			<a href="https://dippo.fr" target="_blank" rel="noopener noreferrer">https://dippo.fr</a> ·
			<a href="mailto:contact@dippo.fr">contact@dippo.fr</a> ·
			<strong><?php esc_html_e( 'Compatibility:', 'wc-modern-crypto-donate' ); ?></strong>
			<?php echo esc_html( 'WordPress 6.2 – 7.2 · WooCommerce 8.0+ (PHP ' . PHP_VERSION . ')' ); ?>
		</div>
	</div>
</div>

<div class="wcmd-saas-card">
	<h3><?php esc_html_e( 'Shortcodes, Status & Product Integration', 'wc-modern-crypto-donate' ); ?></h3>
	<table class="widefat striped">
		<tbody>
			<tr><td class="wcmd-about-col-label"><strong><?php esc_html_e( 'Donation Button Shortcode', 'wc-modern-crypto-donate' ); ?></strong></td><td><code>[wc_modern_donate]</code></td></tr>
			<tr><td><strong><?php esc_html_e( 'Active Card Gateway', 'wc-modern-crypto-donate' ); ?></strong></td><td><?php echo esc_html( '' !== $wcmd_gw_opt ? $wcmd_gw_opt : __( 'Auto-detect active WooCommerce gateway', 'wc-modern-crypto-donate' ) ); ?></td></tr>
			<tr><td><strong><?php esc_html_e( 'Configured Crypto Wallets', 'wc-modern-crypto-donate' ); ?></strong></td><td><?php echo esc_html( $wcmd_active . ' / 8' ); ?></td></tr>
			<tr><td><strong><?php esc_html_e( 'WooCommerce Product Option', 'wc-modern-crypto-donate' ); ?></strong></td><td><?php esc_html_e( 'Product Data > General > Donation Button checkbox', 'wc-modern-crypto-donate' ); ?></td></tr>
		</tbody>
	</table>
</div>

<div class="wcmd-saas-card">
	<h3><?php esc_html_e( 'Changelog', 'wc-modern-crypto-donate' ); ?></h3>
	<table class="widefat striped">
		<tbody>
			<tr>
				<td class="wcmd-about-col-ver"><span class="wcmd-version-pill wcmd-version-pill-sm">v1.1.0</span><small class="wcmd-about-date"><?php esc_html_e( 'December 2026', 'wc-modern-crypto-donate' ); ?></small></td>
				<td>
					<ul class="wcmd-about-list">
						<li><strong><?php esc_html_e( 'Visual & UX Modernization:', 'wc-modern-crypto-donate' ); ?></strong> <?php esc_html_e( 'Added default multilingual golden-yellow radial SVG donation button, official vector SVG icons for all 8 cryptocurrencies, modern SaaS admin & modal UI, and automatic WooCommerce card gateway fallback.', 'wc-modern-crypto-donate' ); ?></li>
					</ul>
				</td>
			</tr>
			<tr>
				<td class="wcmd-about-col-ver"><span class="wcmd-version-pill wcmd-version-pill-sm">v1.0.5</span><small class="wcmd-about-date"><?php esc_html_e( 'December 2026', 'wc-modern-crypto-donate' ); ?></small></td>
				<td>
					<ul class="wcmd-about-list">
						<li><?php esc_html_e( 'Added per-product Donation Button checkbox in WooCommerce, customizable button label and modal title, and Loco Translate compatibility.', 'wc-modern-crypto-donate' ); ?></li>
					</ul>
				</td>
			</tr>
		</tbody>
	</table>
</div>
