<?php
defined( 'ABSPATH' ) || exit;

class MEC_Tracking {

    const TRANSIENT_PREFIX = 'mec_track_';
    const CACHE_TTL        = 600; // 10 minutos

    public static function init() {
        add_action( 'wp_ajax_mec_track_order',        [ __CLASS__, 'ajax_track' ] );
        add_action( 'wp_ajax_nopriv_mec_track_order', [ __CLASS__, 'ajax_track' ] );
    }

    public static function ajax_track() {
        check_ajax_referer( 'mec_nonce', 'nonce' );

        $order_id = absint( $_POST['order_id'] ?? 0 );
        $user_id  = get_current_user_id();

        $order = wc_get_order( $order_id );
        if ( ! $order || ( $order->get_customer_id() !== $user_id ) ) {
            wp_send_json_error( 'Pedido não encontrado.' );
        }

        $code = get_post_meta( $order_id, '_mec_tracking_code', true );
        if ( ! $code ) {
            wp_send_json_error( 'Código de rastreio ainda não disponível.' );
        }

        $result = self::fetch_tracking( $code );
        wp_send_json_success( $result );
    }

    public static function fetch_tracking( $code ) {
        $transient_key = self::TRANSIENT_PREFIX . md5( $code );
        $cached = get_transient( $transient_key );
        if ( $cached !== false ) return $cached;

        $api_key = get_option( 'mec_seurastreio_api_key', '' );

        $response = wp_remote_get(
            'https://api.seurastreio.com.br/api/public/track/' . urlencode( $code ),
            [
                'timeout' => 10,
                'headers' => [
                    'Authorization' => 'Bearer ' . $api_key,
                    'Accept'        => 'application/json',
                ],
            ]
        );

        if ( is_wp_error( $response ) ) {
            return [ 'error' => 'Não foi possível consultar o rastreio no momento.' ];
        }

        $body = json_decode( wp_remote_retrieve_body( $response ), true );
        set_transient( $transient_key, $body, self::CACHE_TTL );

        return $body;
    }
}
