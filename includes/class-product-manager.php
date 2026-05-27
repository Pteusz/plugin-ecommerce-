<?php
defined( 'ABSPATH' ) || exit;

class MEC_Product_Manager {

    public static function init() {
        add_action( 'admin_menu', [ __CLASS__, 'register_menu' ] );
        add_action( 'admin_post_mec_save_product', [ __CLASS__, 'save_product' ] );
        add_action( 'admin_post_mec_delete_product', [ __CLASS__, 'delete_product' ] );
        add_action( 'admin_enqueue_scripts', [ __CLASS__, 'enqueue_admin_assets' ] );
    }

    public static function register_menu() {
        add_menu_page(
            'Produtos — Meu Ecommerce',
            'Meu Ecommerce',
            'manage_woocommerce',
            'mec-produtos',
            [ __CLASS__, 'render_page' ],
            'dashicons-store',
            56
        );
    }

    public static function enqueue_admin_assets( $hook ) {
        if ( $hook !== 'toplevel_page_mec-produtos' ) return;
        wp_enqueue_media();
        wp_enqueue_style( 'mec-admin', MEC_URL . 'assets/css/admin.css', [], MEC_VERSION );
        wp_enqueue_script( 'mec-admin', MEC_URL . 'assets/js/admin.js', [ 'jquery' ], MEC_VERSION, true );
    }

    public static function render_page() {
        $action  = isset( $_GET['action'] ) ? $_GET['action'] : 'list';
        $product = null;

        if ( $action === 'edit' && isset( $_GET['id'] ) ) {
            $product = wc_get_product( absint( $_GET['id'] ) );
        }

        include MEC_PATH . 'templates/admin-produtos.php';
    }

    public static function save_product() {
        check_admin_referer( 'mec_save_product' );
        if ( ! current_user_can( 'manage_woocommerce' ) ) wp_die( 'Sem permissão.' );

        $product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
        $name       = sanitize_text_field( $_POST['name'] ?? '' );
        $price      = floatval( $_POST['price'] ?? 0 );
        $description = wp_kses_post( $_POST['description'] ?? '' );
        $gallery    = array_map( 'absint', explode( ',', $_POST['gallery'] ?? '' ) );
        $gallery    = array_filter( $gallery );

        // Tabela de preços dinâmicos: json [{min:1,max:5,price:50},{min:6,max:0,price:45}]
        $pricing_table = sanitize_textarea_field( $_POST['pricing_table'] ?? '' );

        if ( $product_id ) {
            $product = wc_get_product( $product_id );
        } else {
            $product = new WC_Product_Simple();
        }

        $product->set_name( $name );
        $product->set_regular_price( $price > 0 ? $price : '0.01' );
        $product->set_description( $description );
        $product->set_catalog_visibility( 'visible' );
        $product->set_status( 'publish' );

        if ( ! empty( $gallery ) ) {
            $product->set_image_id( $gallery[0] );
            if ( count( $gallery ) > 1 ) {
                $product->set_gallery_image_ids( array_slice( $gallery, 1 ) );
            }
        }

        $product_id = $product->save();

        if ( $pricing_table ) {
            update_post_meta( $product_id, '_mec_pricing_table', $pricing_table );
        }

        wp_redirect( admin_url( 'admin.php?page=mec-produtos&saved=1' ) );
        exit;
    }

    public static function delete_product() {
        check_admin_referer( 'mec_delete_product' );
        if ( ! current_user_can( 'manage_woocommerce' ) ) wp_die( 'Sem permissão.' );

        $product_id = absint( $_POST['product_id'] ?? 0 );
        if ( $product_id ) {
            wp_trash_post( $product_id );
        }

        wp_redirect( admin_url( 'admin.php?page=mec-produtos&deleted=1' ) );
        exit;
    }

    public static function get_mec_products() {
        return wc_get_products( [
            'status' => 'publish',
            'limit'  => -1,
            'meta_key'   => '_mec_managed',
            'meta_value' => '1',
        ] );
    }
}
