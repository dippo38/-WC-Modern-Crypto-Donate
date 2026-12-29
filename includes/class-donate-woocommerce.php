<?php
/*!
 * WC Modern Crypto Donate v1.1.0
 * Copyright (C) 2026 DIPPO
 * License: GPL-3.0-or-later (https://gnu.org)
 */
 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WCMD_WooCommerce {

	public function __construct() {
		add_action( 'wp_ajax_wcmd_create_donation', array( $this, 'process_donation' ) );
		add_action( 'wp_ajax_nopriv_wcmd_create_donation', array( $this, 'process_donation' ) );
	}

	public function process_donation(): void {
		check_ajax_referer( 'wcmd_pay', 'nonce' );
		$amount_input = isset( $_POST['amount'] ) && is_scalar( $_POST['amount'] ) ? wc_format_decimal( wp_unslash( $_POST['amount'] ) ) : '';
		$amount       = is_numeric( $amount_input ) ? (float) $amount_input : 0.0;
		if ( ! is_finite( $amount ) || $amount <= 0 ) {
			wp_send_json_error( esc_html__( 'Invalid donation amount.', 'wc-modern-crypto-donate' ) );
		}

		$email = isset( $_POST['email'] ) && is_scalar( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		if ( ! is_email( $email ) ) {
			wp_send_json_error( esc_html__( 'Please enter a valid email address.', 'wc-modern-crypto-donate' ) );
		}

		$gateway_id = sanitize_text_field( (string) get_option( 'wcmd_gateway', '' ) );
		$gateways   = WC()->payment_gateways->get_available_payment_gateways();
		if ( ( '' === $gateway_id || ! isset( $gateways[ $gateway_id ] ) ) && ! empty( $gateways ) ) {
			$gateway_id = (string) array_key_first( $gateways );
		}
		if ( '' === $gateway_id || ! isset( $gateways[ $gateway_id ] ) ) {
			wp_send_json_error( esc_html__( 'The selected card payment method is unavailable. Check your WooCommerce payment settings.', 'wc-modern-crypto-donate' ) );
		}
		$gateway = $gateways[ $gateway_id ];

		$prod_id = absint( get_option( 'wcmd_product_id', 0 ) );
		$product = $prod_id ? wc_get_product( $prod_id ) : false;
		if ( ! $product ) {
			$product = new WC_Product_Simple();
		}
		$product->set_name( __( 'Module Support Donation', 'wc-modern-crypto-donate' ) );
		$product->set_virtual( true );
		$product->set_catalog_visibility( 'hidden' );
		$product->set_tax_status( 'none' );
		$product->set_regular_price( '1' );
		$product->set_price( '1' );
		$prod_id = $product->save();
		if ( ! $prod_id ) {
			wp_send_json_error( esc_html__( 'The donation product could not be created.', 'wc-modern-crypto-donate' ) );
		}
		update_option( 'wcmd_product_id', $prod_id );

		$order = wc_create_order( array( 'customer_id' => get_current_user_id(), 'created_via' => 'wcmd-donation' ) );
		if ( is_wp_error( $order ) || ! $order instanceof WC_Order ) {
			wp_send_json_error( esc_html__( 'The donation order could not be created. Please try again.', 'wc-modern-crypto-donate' ) );
		}

		$item = new WC_Order_Item_Product();
		$item->set_product( $product );
		$item->set_quantity( 1 );
		$item->set_subtotal( $amount );
		$item->set_total( $amount );
		$order->add_item( $item );
		$order->set_billing_email( $email );
		if ( ! $order->get_billing_first_name() && ! $order->get_billing_last_name() ) {
			$order->set_billing_first_name( __( 'Donor', 'wc-modern-crypto-donate' ) );
		}
		$order->set_payment_method( $gateway );
		$order->set_payment_method_title( $gateway->get_title() );
		$order->calculate_totals( false );
		$order->save();

		try {
			$payment_result = $gateway->process_payment( $order->get_id() );
		} catch ( Throwable $exception ) {
			wc_get_logger()->error( $exception->getMessage(), array( 'source' => 'wc-modern-crypto-donate', 'order_id' => $order->get_id() ) );
			$order->update_status( 'failed', __( 'The payment provider could not start the payment.', 'wc-modern-crypto-donate' ) );
			wp_send_json_error( esc_html__( 'The card payment could not be started. Please try again or contact the store.', 'wc-modern-crypto-donate' ) );
		}

		if ( ! is_array( $payment_result ) || 'success' !== ( $payment_result['result'] ?? '' ) || empty( $payment_result['redirect'] ) ) {
			$order->update_status( 'failed', __( 'The payment provider could not start the payment.', 'wc-modern-crypto-donate' ) );
			wp_send_json_error( esc_html__( 'The card payment could not be started. Please try again or contact the store.', 'wc-modern-crypto-donate' ) );
		}

		wp_send_json_success( array( 'redirect' => esc_url_raw( $payment_result['redirect'] ) ) );
	}
}
