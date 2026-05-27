<?php
/**
 * Plugin Name: Meu Ecommerce
 * Plugin URI:  https://github.com/Pteusz/plugin-ecommerce-
 * Description: Ecommerce minimalista com vitrine, checkout direto, área do cliente e rastreio pelos Correios.
 * Version:     1.0.0
 * Author:      Pteusz
 * Text Domain: meu-ecommerce
 * Requires Plugins: woocommerce
 */

defined( 'ABSPATH' ) || exit;

define( 'MEC_VERSION',  '1.0.0' );
define( 'MEC_PATH',     plugin_dir_path( __FILE__ ) );
define( 'MEC_URL',      plugin_dir_url( __FILE__ ) );

// Verifica dependência do WooCommerce
add_action( 'admin_notices', function () {
    if ( ! class_exists( 'WooCommerce' ) ) {
        echo '<div class="notice notice-error"><p><strong>Meu Ecommerce</strong> requer o WooCommerce ativo.</p></div>';
    }
} );

// Carrega módulos
add_action( 'plugins_loaded', function () {
    if ( ! class_exists( 'WooCommerce' ) ) return;

    require_once MEC_PATH . 'includes/class-product-manager.php';
    require_once MEC_PATH . 'includes/class-vitrine.php';
    require_once MEC_PATH . 'includes/class-dynamic-pricing.php';
    require_once MEC_PATH . 'includes/class-customer-area.php';
    require_once MEC_PATH . 'includes/class-tracking.php';
    require_once MEC_PATH . 'includes/class-admin-orders.php';

    MEC_Product_Manager::init();
    MEC_Vitrine::init();
    MEC_Dynamic_Pricing::init();
    MEC_Customer_Area::init();
    MEC_Tracking::init();
    MEC_Admin_Orders::init();
} );

// Assets globais do frontend
add_action( 'wp_enqueue_scripts', function () {
    if ( ! class_exists( 'WooCommerce' ) ) return;
    wp_enqueue_style(
        'mec-storefront',
        MEC_URL . 'assets/css/storefront.css',
        [],
        MEC_VERSION
    );
    wp_enqueue_script(
        'mec-storefront',
        MEC_URL . 'assets/js/storefront.js',
        [ 'jquery' ],
        MEC_VERSION,
        true
    );
    wp_localize_script( 'mec-storefront', 'MEC', [
        'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
        'nonce'     => wp_create_nonce( 'mec_nonce' ),
        'checkoutUrl' => wc_get_checkout_url(),
    ] );
} );
