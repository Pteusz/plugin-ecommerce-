<?php
defined( 'ABSPATH' ) || exit;

class MEC_Vitrine {

    public static function init() {
        add_shortcode( 'vitrine_produtos', [ __CLASS__, 'render' ] );
        add_action( 'wp_ajax_mec_get_price',        [ __CLASS__, 'ajax_get_price' ] );
        add_action( 'wp_ajax_nopriv_mec_get_price', [ __CLASS__, 'ajax_get_price' ] );
    }

    public static function render( $atts ) {
        $atts = shortcode_atts( [
            'columns' => 3,
            'limit'   => -1,
        ], $atts );

        $products = wc_get_products( [
            'status' => 'publish',
            'limit'  => intval( $atts['limit'] ),
        ] );

        if ( empty( $products ) ) {
            return '<p class="mec-empty">Nenhum produto disponível no momento.</p>';
        }

        ob_start();
        include MEC_PATH . 'templates/vitrine.php';
        return ob_get_clean();
    }

    public static function ajax_get_price() {
        check_ajax_referer( 'mec_nonce', 'nonce' );

        $product_id = absint( $_POST['product_id'] ?? 0 );
        $quantity   = absint( $_POST['quantity'] ?? 1 );

        if ( ! $product_id ) wp_send_json_error( 'ID inválido' );

        $price = self::calculate_price( $product_id, $quantity );

        wp_send_json_success( [
            'price'         => $price,
            'price_html'    => wc_price( $price ),
            'total'         => $price * $quantity,
            'total_html'    => wc_price( $price * $quantity ),
        ] );
    }

    public static function calculate_price( $product_id, $quantity ) {
        $table_json = get_post_meta( $product_id, '_mec_pricing_table', true );

        if ( $table_json ) {
            $table = json_decode( $table_json, true );
            if ( is_array( $table ) ) {
                foreach ( $table as $tier ) {
                    $min = intval( $tier['min'] ?? 1 );
                    $max = intval( $tier['max'] ?? 0 ); // 0 = sem limite
                    $tier_price = floatval( $tier['price'] ?? 0 );

                    if ( $quantity >= $min && ( $max === 0 || $quantity <= $max ) ) {
                        return $tier_price;
                    }
                }
            }
        }

        // Fallback: preço base do produto
        $product = wc_get_product( $product_id );
        return $product ? floatval( $product->get_regular_price() ) : 0;
    }
}
