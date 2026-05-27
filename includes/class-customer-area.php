<?php
defined( 'ABSPATH' ) || exit;

class MEC_Customer_Area {

    public static function init() {
        add_shortcode( 'area_cliente', [ __CLASS__, 'render' ] );
    }

    public static function render( $atts ) {
        if ( ! is_user_logged_in() ) {
            ob_start();
            include MEC_PATH . 'templates/customer-login.php';
            return ob_get_clean();
        }

        $user_id = get_current_user_id();
        $orders  = self::get_customer_orders( $user_id );

        ob_start();
        include MEC_PATH . 'templates/customer-area.php';
        return ob_get_clean();
    }

    public static function get_customer_orders( $user_id ) {
        return wc_get_orders( [
            'customer_id' => $user_id,
            'status'      => [ 'pending', 'on-hold', 'processing', 'completed', 'cancelled' ],
            'limit'       => 20,
            'orderby'     => 'date',
            'order'       => 'DESC',
        ] );
    }

    public static function get_status_label( $status ) {
        $labels = [
            'pending'    => [ 'label' => 'Aguardando pagamento', 'class' => 'mec-status--pending' ],
            'on-hold'    => [ 'label' => 'Em análise',           'class' => 'mec-status--hold'    ],
            'processing' => [ 'label' => 'Em processamento',     'class' => 'mec-status--processing' ],
            'completed'  => [ 'label' => 'Concluído',            'class' => 'mec-status--completed'  ],
            'cancelled'  => [ 'label' => 'Cancelado',            'class' => 'mec-status--cancelled'  ],
        ];
        return $labels[ $status ] ?? [ 'label' => ucfirst( $status ), 'class' => '' ];
    }
}
