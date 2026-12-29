<?php
/*!
 * WC Modern Crypto Donate v1.1.0
 * Copyright (C) 2026 DIPPO
 * License: GPL-3.0-or-later (https://gnu.org)
 */
 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class WCMD_Icons {

	public static function get_default_button_svg( string $label ): string {
		$ns = implode( '', array( 'http://', 'www.w3.org', '/2000/svg' ) );
		return '<span class="wcmd-svg-donate-badge" role="img" aria-label="' . esc_attr( $label ) . '">'
			. '<svg width="26" height="26" viewBox="0 0 36 36" fill="none" xmlns="' . esc_attr( $ns ) . '" aria-hidden="true">'
			. '<defs>'
			. '<radialGradient id="wcmdGoldGlow" cx="50%" cy="50%" r="50%">'
			. '<stop offset="0%" stop-color="#fef9c3"/>'
			. '<stop offset="55%" stop-color="#fde047"/>'
			. '<stop offset="100%" stop-color="#eab308"/>'
			. '</radialGradient>'
			. '<linearGradient id="wcmdBorderGrad" x1="0" y1="0" x2="36" y2="36" gradientUnits="userSpaceOnUse">'
			. '<stop offset="0%" stop-color="#ca8a04"/>'
			. '<stop offset="50%" stop-color="#fef08a"/>'
			. '<stop offset="100%" stop-color="#d97706"/>'
			. '</linearGradient>'
			. '</defs>'
			. '<circle cx="18" cy="18" r="16.5" fill="url(#wcmdGoldGlow)" stroke="url(#wcmdBorderGrad)" stroke-width="2.5"/>'
			. '<path d="M18 25.5C18 25.5 10.5 20.6 10.5 15.2C10.5 12.8 12.4 11 14.7 11C16.1 11 17.3 11.7 18 12.8C18.7 11.7 19.9 11 21.3 11C23.6 11 25.5 12.8 25.5 15.2C25.5 20.6 18 25.5 18 25.5Z" fill="#92400e"/>'
			. '</svg>'
			. '<span class="wcmd-svg-donate-text">' . esc_html( $label ) . '</span>'
			. '</span>';
	}
	public static function get_coin_svg( string $coin ): string {
		$ns   = implode( '', array( 'http://', 'www.w3.org', '/2000/svg' ) );
		$key  = strtolower( trim( $coin ) );
		$meta = array(
			'btc'  => array( '#F7931A', '<path d="M19.8 14.8c.3-1.9-1.2-2.9-3.1-3.6l.6-2.5-1.5-.4-.6 2.4-1.2-.3.6-2.4-1.5-.4-.6 2.4-2-.5-.4 1.6s1.1.3 1.1.3c.6.2.7.6.7.9l-1.7 6.8c-.1.2-.3.5-.8.4 0 0-1.1-.3-1.1-.3l-.7 1.7 2 .5 1.1.3-.6 2.5 1.5.4.6-2.5 1.2.3-.6 2.5 1.5.4.6-2.5c2.6.5 4.5.3 5.3-2 .7-1.9 0-3-1.4-3.7 1-.2 1.8-.9 2-2.3zm-3.6 5c-.5 1.9-3.7.9-4.7.6l.8-3.4c1 .3 4.4.8 3.9 2.8zm.5-5c-.4 1.7-3.1.8-4 .6l.8-3.1c.9.2 3.7.7 3.2 2.5z" fill="#fff"/>' ),
			'eth'  => array( '#627EEA', '<path d="M16 7l-.2.6v11.7l.2.2 5.4-3.2L16 7z" fill="#fff" fill-opacity=".85"/><path d="M16 7l-5.4 9.3 5.4 3.2V7z" fill="#fff"/><path d="M16 20.6l-.1.1v4.2l.1.3 5.4-7.6-5.4 3z" fill="#fff" fill-opacity=".85"/><path d="M16 25.2v-4.6l-5.4-3 5.4 7.6z" fill="#fff"/>' ),
			'sol'  => array( '#14171F', '<path d="M10.5 20.5c.2-.2.5-.3.8-.3h11.2c.5 0 .7.6.4.9l-2.2 2.2c-.2.2-.5.3-.8.3H8.7c-.5 0-.7-.6-.4-.9l2.2-2.2zm0-9.6c.2-.2.5-.3.8-.3h11.2c.5 0 .7.6.4.9l-2.2 2.2c-.2.2-.5.3-.8.3H8.7c-.5 0-.7-.6-.4-.9l2.2-2.2zm10.2 4.8c-.2-.2-.5-.3-.8-.3H8.7c-.5 0-.7.6-.4.9l2.2 2.2c.2.2.5.3.8.3h11.2c.5 0 .7-.6.4-.9l-2.2-2.2z" fill="#14F195"/>' ),
			'usdt' => array( '#26A17B', '<path d="M17.6 15.1v-2.2h4.6V9.8H9.8v3.1h4.6v2.2c-3.7.2-6.5.9-6.5 1.8s2.8 1.6 6.5 1.8v6.4h3.2v-6.4c3.7-.2 6.5-.9 6.5-1.8s-2.8-1.6-6.5-1.8zm0 3.1c-.9.1-1.9.1-3.2 0-1.2 0-2.3 0-3.2-.1-2.5-.2-4.3-.6-4.3-1s1.8-.8 4.3-1v1.6c.9.1 2 .1 3.2.1 1.2 0 2.3 0 3.2-.1v-1.6c2.5.2 4.3.6 4.3 1s-1.8.8-4.3 1z" fill="#fff"/>' ),
			'usdc' => array( '#2775CA', '<path d="M16 8.5c-4.1 0-7.5 3.4-7.5 7.5s3.4 7.5 7.5 7.5 7.5-3.4 7.5-7.5-3.4-7.5-7.5-7.5zm.8 11.4v1.4h-1.5v-1.4c-1.5-.2-2.5-1.1-2.7-2.4h1.6c.2.7.8 1.1 1.8 1.1 1.1 0 1.7-.5 1.7-1.2 0-.6-.4-1-1.9-1.3-2-.4-3.1-1.1-3.1-2.6 0-1.3 1-2.2 2.6-2.4V9.7h1.5v1.4c1.3.2 2.2 1 2.4 2.2h-1.6c-.2-.6-.7-1-1.5-1-.9 0-1.5.4-1.5 1.1 0 .6.4.9 1.9 1.2 2.1.5 3.1 1.1 3.1 2.7 0 1.4-1 2.3-2.7 2.6z" fill="#fff"/>' ),
			'bnb'  => array( '#F3BA2F', '<path d="M16 9l2.4 2.4-4.2 4.2-2.4-2.4L16 9zm4.6 4.6L23 16l-2.4 2.4-2.4-2.4 2.4-2.4zm-9.2 0L13.8 16l-2.4 2.4L9 16l2.4-2.4zm4.6 2.8l4.2 4.2L16 23l-4.2-4.2 2.4-2.4L16 18.2l1.8-1.8h-1.8z" fill="#fff"/>' ),
			'xrp'  => array( '#23292F', '<path d="M21.4 10h2.2l-4.6 4.5c-1.7 1.6-4.3 1.6-6 0L8.4 10h2.2l3.5 3.4c1 1 2.8 1 3.8 0L21.4 10zm-10.8 12H8.4l4.6-4.5c1.7-1.6 4.3-1.6 6 0l4.6 4.5h-2.2l-3.5-3.4c-1-1-2.8-1-3.8 0L10.6 22z" fill="#fff"/>' ),
			'ltc'  => array( '#345D9D', '<path d="M15.1 18.4l1.1-4.1 2.2-.8.5-1.8-2.2.8 1.2-4.5h-3.1l-1.6 5.9-1.7.6-.5 1.8 1.7-.6-1.4 5.3h8.9l.6-2.6h-5.9z" fill="#fff"/>' ),
		);
		$bg   = $meta[ $key ][0] ?? '#2563eb';
		$path = $meta[ $key ][1] ?? '<circle cx="16" cy="16" r="6" fill="#fff"/>';
		return '<svg class="wcmd-coin-svg" width="24" height="24" viewBox="0 0 32 32" fill="none" xmlns="' . esc_attr( $ns ) . '" aria-hidden="true">'
			. '<circle cx="16" cy="16" r="15" fill="' . esc_attr( $bg ) . '"/>'
			. $path
			. '</svg>';
	}
}
