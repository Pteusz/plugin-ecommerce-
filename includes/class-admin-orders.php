<?php
defined( 'ABSPATH' ) || exit;

class MEC_Admin_Orders {

    public static function init() {
        add_action( 'add_meta_boxes',   [ __CLASS__, 'add_meta_box' ] );
        add_action( 'save_post_shop_order', [ __CLASS__, 'save_meta' ] );
        // HPOS (WooCommerce 7+)
        add_action( 'woocommerce_process_shop_order_meta', [ __CLASS__, 'save_meta' ] );
        // Settings page para API key
        add_action( 'admin_menu', [ __CLASS__, 'add_settings_submenu' ] );
        add_action( 'admin_init', [ __CLASS__, 'register_settings' ] );
    }

    public static function add_meta_box() {
        add_meta_box(
            'mec_tracking',
            '📦 Código de Rastreio — Correios',
            [ __CLASS__, 'render_meta_box' ],
            'shop_order',
            'side',
            'high'
        );
    }

    public static function render_meta_box( $post ) {
        $order_id = $post->ID;
        $code     = get_post_meta( $order_id, '_mec_tracking_code', true );
        wp_nonce_field( 'mec_save_tracking', 'mec_tracking_nonce' );
        ?>
        <div style="padding:4px 0">
            <label for="mec_tracking_code" style="font-weight:600;display:block;margin-bottom:6px">
                Código dos Correios
            </label>
            <input
                type="text"
                id="mec_tracking_code"
                name="mec_tracking_code"
                value="<?php echo esc_attr( $code ); ?>"
                placeholder="AA123456789BR"
                style="width:100%;font-family:monospace"
            >
            <?php if ( $code ) : ?>
                <p style="margin-top:8px;font-size:12px;color:#666">
                    <a href="https://www.linketrack.com/rastrear/<?php echo esc_attr( $code ); ?>" target="_blank">
                        Ver no site dos Correios ↗
                    </a>
                </p>
            <?php endif; ?>
        </div>
        <?php
    }

    public static function save_meta( $order_id ) {
        if ( ! isset( $_POST['mec_tracking_nonce'] ) ) return;
        if ( ! wp_verify_nonce( $_POST['mec_tracking_nonce'], 'mec_save_tracking' ) ) return;
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;

        $code = sanitize_text_field( $_POST['mec_tracking_code'] ?? '' );
        update_post_meta( $order_id, '_mec_tracking_code', strtoupper( $code ) );
    }

    public static function add_settings_submenu() {
        add_submenu_page(
            'mec-produtos',
            'Configurações',
            'Configurações',
            'manage_woocommerce',
            'mec-settings',
            [ __CLASS__, 'render_settings' ]
        );
    }

    public static function register_settings() {
        register_setting( 'mec_settings', 'mec_seurastreio_api_key', 'sanitize_text_field' );
    }

    public static function render_settings() {
        ?>
        <div class="wrap">
            <h1>Meu Ecommerce — Configurações</h1>
            <form method="post" action="options.php">
                <?php settings_fields( 'mec_settings' ); ?>
                <table class="form-table">
                    <tr>
                        <th>API Key — Seu Rastreio</th>
                        <td>
                            <input
                                type="text"
                                name="mec_seurastreio_api_key"
                                value="<?php echo esc_attr( get_option( 'mec_seurastreio_api_key' ) ); ?>"
                                style="width:400px;font-family:monospace"
                                placeholder="Sua chave em seurastreio.com.br"
                            >
                            <p class="description">
                                Obtenha gratuitamente em
                                <a href="https://seurastreio.com.br" target="_blank">seurastreio.com.br</a>
                            </p>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}
