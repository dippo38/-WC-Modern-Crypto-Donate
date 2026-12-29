<?php
/*!
 * WC Modern Crypto Donate v1.1.0
 * Copyright (C) 2026 DIPPO
 * License: GPL-3.0-or-later (https://gnu.org)
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Outil de vérification de la configuration WooCommerce et Crypto
class WCMD_Tester {
    public function __construct() {
        add_action( 'wp_ajax_wcmd_test_connection', [ $this, 'run_test' ] );
    }
    public function run_test() {
        check_ajax_referer( 'wcmd_test', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( esc_html__( 'Permission denied.', 'wc-modern-crypto-donate' ) );
        }
        $errors = [];
        $gw     = get_option( 'wcmd_gateway' );
        $avail  = WC()->payment_gateways->get_available_payment_gateways();
        if ( empty( $gw ) || ! isset( $avail[ $gw ] ) ) {
            $errors[] = esc_html__( 'Card payment gateway is not configured or inactive.', 'wc-modern-crypto-donate' );
        }
        $cryptos = array_filter( (array) get_option( 'wcmd_cryptos', [] ) );
        if ( empty( $cryptos ) ) {
            $errors[] = esc_html__( 'No cryptocurrency wallet address configured.', 'wc-modern-crypto-donate' );
        }
        if ( ! empty( $errors ) ) {
            wp_send_json_error( implode( ' | ', $errors ) );
        }
        /* translators: %d: number of active cryptocurrencies */
        $msg = sprintf( esc_html__( 'Connection successful! Card gateway active and %d crypto wallet(s) ready.', 'wc-modern-crypto-donate' ), count( $cryptos ) );
        wp_send_json_success( $msg );
    }
}
