<?php
defined( 'ABSPATH' ) || exit;

class MEC_Dynamic_Pricing {

    public static function init() {
        add_action( 'woocommerce_before_calculate_totals', [ __CLASS__, 'apply_pricing' ], 10, 1 );
    }

    public static function apply_pricing( $cart ) {
        if ( is_admin() && ! defined( 'DOING_AJAX' ) ) return;
        if ( did_action( 'woocommerce_before_calculate_totals' ) >= 2 ) return;

        foreach ( $cart->get_cart() as $item ) {
            $product_id = $item['product_id'];
            $quantity   = $item['quantity'];

            $price = MEC_Vitrine::calculate_price( $product_id, $quantity );

            if ( $price > 0 ) {
                $item['data']->set_price( $price );
            }
        }
    }
}
