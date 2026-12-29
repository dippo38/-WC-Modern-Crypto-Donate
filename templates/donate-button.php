<?php
/*!
 * WC Modern Crypto Donate v1.1.0
 * Copyright (C) 2026 DIPPO
 * License: GPL-3.0-or-later (https://gnu.org)
 */
 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wcmd_img       = (string) get_option( 'wcmd_btn_img', '' );
$wcmd_btn_label = trim( (string) get_option( 'wcmd_btn_label', '' ) );
if ( '' === $wcmd_btn_label ) {
	$wcmd_btn_label = __( 'Support this module', 'wc-modern-crypto-donate' );
}

?>
<button type="button" id="wcmd-open-modal" class="wcmd-trigger-btn">
	<?php if ( '' !== $wcmd_img ) : ?>
		<img src="<?php echo esc_url( $wcmd_img ); ?>" alt="<?php echo esc_attr( $wcmd_btn_label ); ?>" />
	<?php else : ?>
		<?php echo WCMD_Icons::get_default_button_svg( $wcmd_btn_label ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php endif; ?>
</button>
