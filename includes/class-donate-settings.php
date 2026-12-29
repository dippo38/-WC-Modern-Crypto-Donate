<?php
/*!
 * WC Modern Crypto Donate v1.1.0
 * Copyright (C) 2026 DIPPO
 * License: GPL-3.0-or-later (https://gnu.org)
 */
 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WCMD_Settings {

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'admin_assets' ) );
		add_shortcode( 'wc_modern_donate', array( $this, 'render_shortcode' ) );
		add_action( 'woocommerce_product_options_general_product_data', array( $this, 'add_donate_checkbox' ) );
		add_action( 'woocommerce_process_product_meta', array( $this, 'save_donate_checkbox' ) );
		add_action( 'woocommerce_after_add_to_cart_button', array( $this, 'display_donate_button' ) );
	}

	public function add_menu(): void {
		add_submenu_page( 'woocommerce', __( 'Donations & Crypto', 'wc-modern-crypto-donate' ), __( 'Donations & Crypto', 'wc-modern-crypto-donate' ), 'manage_options', 'wcmd-settings', array( $this, 'settings_page' ) );
	}

	public function register_settings(): void {
		register_setting( 'wcmd_group', 'wcmd_btn_img', array( 'sanitize_callback' => 'esc_url_raw' ) );
		register_setting( 'wcmd_group', 'wcmd_theme_color', array( 'sanitize_callback' => 'sanitize_hex_color' ) );
		register_setting( 'wcmd_group', 'wcmd_modal_title', array( 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( 'wcmd_group', 'wcmd_btn_label', array( 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( 'wcmd_group', 'wcmd_donation_amounts', array( 'sanitize_callback' => array( $this, 'sanitize_donation_amounts' ) ) );
		foreach ( $this->appearance_colors() as $option => $default ) {
			register_setting( 'wcmd_group', $option, array( 'sanitize_callback' => 'sanitize_hex_color' ) );
		}
		register_setting( 'wcmd_group', 'wcmd_gateway', array( 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( 'wcmd_group', 'wcmd_cryptos', array( 'sanitize_callback' => array( $this, 'sanitize_cryptos' ) ) );
	}

	public function sanitize_donation_amounts( $input ): array {
		if ( is_string( $input ) ) {
			$input = explode( ',', $input );
		}
		if ( ! is_array( $input ) ) {
			return array( 5, 10, 20, 50 );
		}
		$amounts = array();
		foreach ( $input as $amount ) {
			if ( is_scalar( $amount ) && is_numeric( trim( (string) $amount ) ) ) {
				$val = round( (float) trim( (string) $amount ), 2 );
				if ( is_finite( $val ) && $val > 0 ) {
					$amounts[] = $val;
				}
			}
		}
		$amounts = array_values( array_unique( $amounts ) );
		return $amounts ? $amounts : array( 5, 10, 20, 50 );
	}
	private function appearance_colors(): array {
		return array(
			'wcmd_header_bg'         => '#ffffff',
			'wcmd_header_text'       => '#0f172a',
			'wcmd_modal_bg'          => '#ffffff',
			'wcmd_modal_text'        => '#0f172a',
			'wcmd_button_bg'         => '#2563eb',
			'wcmd_button_text'       => '#ffffff',
			'wcmd_button_hover_bg'   => '#1d4ed8',
			'wcmd_button_hover_text' => '#ffffff',
			'wcmd_button_focus_bg'   => '#1d4ed8',
			'wcmd_button_focus_text' => '#ffffff',
			'wcmd_button_focus_ring' => '#2563eb',
			'wcmd_pay_bg'            => '#2563eb',
			'wcmd_pay_text'          => '#ffffff',
			'wcmd_pay_hover_bg'      => '#1d4ed8',
			'wcmd_pay_hover_text'    => '#ffffff',
			'wcmd_pay_focus_bg'      => '#1d4ed8',
			'wcmd_pay_focus_text'    => '#ffffff',
			'wcmd_pay_focus_ring'    => '#2563eb',
		);
	}

	public function sanitize_cryptos( $input ): array {
		if ( ! is_array( $input ) ) {
			return array();
		}
		$clean = array();
		foreach ( $input as $k => $v ) {
			$clean[ sanitize_key( (string) $k ) ] = sanitize_text_field( (string) $v );
		}
		return $clean;
	}

	public function admin_assets( string $hook ): void {
		if ( 'woocommerce_page_wcmd-settings' !== $hook ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_style( 'wcmd-admin-css', WCMD_URL . 'assets/css/donate-admin.css', array(), WCMD_VERSION );
		wp_enqueue_script( 'wcmd-admin', WCMD_URL . 'assets/js/donate-admin.js', array( 'jquery', 'wp-color-picker' ), WCMD_VERSION, true );
		wp_localize_script( 'wcmd-admin', 'wcmdAjax', array( 'url' => admin_url( 'admin-ajax.php' ), 'nonce' => wp_create_nonce( 'wcmd_test' ) ) );
	}
	
	public function render_shortcode(): string {
		wp_enqueue_style( 'wcmd-style', WCMD_URL . 'assets/css/donate-style.css', array(), '1.1.3' );
		$colors      = $this->appearance_colors();
		$css_vars    = array();
		$saved_color = sanitize_hex_color( (string) get_option( 'wcmd_theme_color', '' ) );
		if ( $saved_color ) {
			$css_vars[] = '--wcmd-theme-color:' . $saved_color;
		}
		foreach ( $colors as $option => $default ) {
			$value = sanitize_hex_color( (string) get_option( $option, '' ) );
			if ( ! $value && in_array( $option, array( 'wcmd_button_bg', 'wcmd_pay_bg' ), true ) && $saved_color ) {
				$value = $saved_color;
			}
			$css_vars[] = '--' . str_replace( '_', '-', $option ) . ':' . ( $value ? $value : $default );
		}
		wp_add_inline_style( 'wcmd-style', ':root{' . implode( ';', $css_vars ) . ';}' );

		$wcmd_presets        = $this->sanitize_donation_amounts( get_option( 'wcmd_donation_amounts', array( 5, 10, 20, 50 ) ) );
		$wcmd_default_amount = in_array( 10, $wcmd_presets, true ) ? 10 : reset( $wcmd_presets );

		wp_enqueue_script( 'wcmd-front', WCMD_URL . 'assets/js/donate-front.js', array( 'jquery' ), '1.1.3', true );
		wp_localize_script( 'wcmd-front', 'wcmdFront', array( 'url' => admin_url( 'admin-ajax.php' ), 'nonce' => wp_create_nonce( 'wcmd_pay' ), 'copied' => __( 'Address copied to clipboard!', 'wc-modern-crypto-donate' ), 'requestFailed' => __( 'The payment request failed. Please try again.', 'wc-modern-crypto-donate' ) ) );

		ob_start();
		include WCMD_PATH . 'templates/donate-button.php';
		include WCMD_PATH . 'templates/donate-modal.php';
		return (string) ob_get_clean();
	}

	public function settings_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$cryptos          = (array) get_option( 'wcmd_cryptos', array() );
		$coins            = array( 'btc' => 'BTC', 'eth' => 'ETH', 'sol' => 'SOL', 'usdt' => 'USDT', 'usdc' => 'USDC', 'bnb' => 'BNB', 'xrp' => 'XRP', 'ltc' => 'LTC' );
		$gateways         = WC()->payment_gateways->get_available_payment_gateways();
		$btn_img          = (string) get_option( 'wcmd_btn_img', '' );
		$colors           = $this->appearance_colors();
		$donation_amounts = $this->sanitize_donation_amounts( get_option( 'wcmd_donation_amounts', array( 5, 10, 20, 50 ) ) );
		$svg_ns           = implode( '', array( 'http://', 'www.w3.org', '/2000/svg' ) );
		include WCMD_PATH . 'templates/admin-settings.php';
	}
	public function add_donate_checkbox(): void {
		echo '<div class="options_group">';
		wp_nonce_field( 'wcmd_save_product_meta', 'wcmd_product_meta_nonce' );
		woocommerce_wp_checkbox( array( 'id' => '_wcmd_enable_product_donate', 'label' => __( 'Donation Button', 'wc-modern-crypto-donate' ), 'description' => __( 'Display the crypto/card donation button on this product.', 'wc-modern-crypto-donate' ) ) );
		echo '</div>';
	}

	public function save_donate_checkbox( int $post_id ): void {
		if ( ! isset( $_POST['wcmd_product_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wcmd_product_meta_nonce'] ) ), 'wcmd_save_product_meta' ) ) {
			return;
		}
		if ( current_user_can( 'edit_post', $post_id ) ) {
			update_post_meta( $post_id, '_wcmd_enable_product_donate', isset( $_POST['_wcmd_enable_product_donate'] ) ? 'yes' : 'no' );
		}
	}

	public function display_donate_button(): void {
		global $product;
		if ( $product instanceof WC_Product && 'yes' === get_post_meta( $product->get_id(), '_wcmd_enable_product_donate', true ) ) {
			echo '<div class="wcmd-product-donate-wrapper">' . do_shortcode( '[wc_modern_donate]' ) . '</div>';
		}
	}
}
