=== WC Modern Crypto Donate ===
Contributors: dippo
Donate link: https://dippo.fr
Tags: donation, crypto, bitcoin, woocommerce, stancer, stripe, qr code
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Modern donation button and modal for WordPress & WooCommerce supporting instant credit card checkout (Stancer, Stripe, PayPal) and 8 cryptocurrencies with local SVG QR codes.

== Description ==

**WC Modern Crypto Donate** adds a modern, lightweight donation trigger button and modal popup to your WordPress or WooCommerce site. Accept one-click credit card donations through your active WooCommerce payment gateway (Stancer, Stripe, PayPal, etc.) or direct cryptocurrency transfers across up to 8 major networks.

= Key Features =

* **Multilingual Golden Radial SVG Trigger Button:** Ready out of the box with a crisp vector golden-yellow button that adapts to your site's active language, or replace it with your own custom image.
* **WooCommerce Card Checkout Integration:** Automatically detects your active WooCommerce payment gateway (such as Stancer or Stripe) and processes custom donation amounts seamlessly without cluttering your shop catalog.
* **8 Official Cryptocurrencies with Vector Icons:** Display official brand SVG icons for **Bitcoin (BTC), Ethereum (ETH), Solana (SOL), Tether (USDT), USD Coin (USDC), BNB, Ripple (XRP), and Litecoin (LTC)**.
* **100% Local Scannable SVG QR Codes:** Generates crisp, instant ISO-compliant vector QR codes directly in the browser with zero external API calls, plus one-click wallet address copy.
* **Per-Product & Shortcode Placement:** Enable the donation button on individual WooCommerce products via a single checkbox (*Product Data > General > Donation Button*), or embed it anywhere using `[wc_modern_donate]`.
* **Visual Color Customizer & Modern SaaS Admin:** Customize preset donation amounts, modal titles, and popup colors with a live numbered visual guide.
* **100% Translation Ready:** Includes a complete `.pot` template compatible with Loco Translate, WPML, and Polylang.

== Installation ==

1. Upload the `wc-modern-crypto-donate` folder to the `/wp-content/plugins/` directory, or install the `.zip` archive via **Plugins > Add New > Upload Plugin**.
2. Activate the plugin through the **Plugins** menu in WordPress (requires WooCommerce to be active).
3. Go to **WooCommerce > Donations & Crypto** to configure your preset amounts, card gateway, cryptocurrency wallet addresses, and popup colors.
4. Display the button using the shortcode `[wc_modern_donate]` or by checking **Donation Button** inside any WooCommerce product's **General** tab.

== Frequently Asked Questions ==

= Which credit card payment gateways are supported? =
Any active WooCommerce payment gateway works automatically, including **Stancer**, **Stripe**, **PayPal**, and **Mollie**. You can let the plugin auto-detect your active gateway or select a specific one in the Payment tab.

= Do the cryptocurrency QR codes rely on external third-party servers? =
No. Since version 1.1.0, QR codes are generated 100% locally in JavaScript as crisp vector SVGs, ensuring instant loading, strict CSP compliance, and full privacy.

= Does the virtual donation product appear in my WooCommerce shop catalog? =
No. The plugin creates a single hidden virtual product (`catalog_visibility = hidden`) exclusively for processing card donation orders.

== Changelog ==

= 1.1.0 =
* Added default multilingual golden-yellow radial SVG trigger button when no custom image is set.
* Added official vector SVG brand icons for BTC, ETH, SOL, USDT, USDC, BNB, XRP, and LTC.
* Replaced external QR image requests with a 100% local ISO vector SVG QR code generator in JavaScript.
* Redesigned the admin interface with a modern SaaS layout, numbered visual popup color guide, and dedicated About tab.
* Added automatic fallback detection for the active WooCommerce card gateway (such as Stancer).

= 1.0.5 =
* Added per-product Donation Button checkbox in WooCommerce Product Data.
* Added customizable button label, modal title, and Loco Translate compatibility.
