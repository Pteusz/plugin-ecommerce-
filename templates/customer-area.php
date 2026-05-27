<?php defined( 'ABSPATH' ) || exit; ?>
<div class="mec-customer-area">

    <div class="mec-customer-header">
        <h2 class="mec-customer-title">Meus Pedidos</h2>
        <p class="mec-customer-sub">Olá, <?php echo esc_html( wp_get_current_user()->display_name ); ?></p>
    </div>

    <?php if ( empty( $orders ) ) : ?>
        <div class="mec-empty-orders">
            <p>Você ainda não realizou nenhum pedido.</p>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mec-btn-comprar">Ver produtos</a>
        </div>
    <?php else : ?>

        <div class="mec-orders-list">
            <?php foreach ( $orders as $order ) :
                $order_id   = $order->get_id();
                $status     = $order->get_status();
                $status_info = MEC_Customer_Area::get_status_label( $status );
                $date       = $order->get_date_created()->date_i18n( 'd/m/Y' );
                $total      = $order->get_formatted_order_total();
                $items      = $order->get_items();
                $track_code = get_post_meta( $order_id, '_mec_tracking_code', true );
            ?>
            <div class="mec-order-card">

                <div class="mec-order-header">
                    <div class="mec-order-meta">
                        <span class="mec-order-num">#<?php echo $order_id; ?></span>
                        <span class="mec-order-date"><?php echo $date; ?></span>
                    </div>
                    <span class="mec-status-badge <?php echo esc_attr( $status_info['class'] ); ?>">
                        <?php echo esc_html( $status_info['label'] ); ?>
                    </span>
                </div>

                <div class="mec-order-items">
                    <?php foreach ( $items as $item ) :
                        $product  = $item->get_product();
                        $img_id   = $product ? $product->get_image_id() : 0;
                    ?>
                        <div class="mec-order-item">
                            <?php if ( $img_id ) : ?>
                                <img src="<?php echo esc_url( wp_get_attachment_image_url( $img_id, 'thumbnail' ) ); ?>"
                                     alt="<?php echo esc_attr( $item->get_name() ); ?>"
                                     class="mec-order-item-img">
                            <?php endif; ?>
                            <div class="mec-order-item-info">
                                <span class="mec-order-item-name"><?php echo esc_html( $item->get_name() ); ?></span>
                                <span class="mec-order-item-qty">× <?php echo $item->get_quantity(); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="mec-order-footer">
                    <span class="mec-order-total"><?php echo $total; ?></span>

                    <?php if ( $track_code ) : ?>
                        <div class="mec-tracking-section">
                            <button
                                class="mec-btn-track"
                                data-order-id="<?php echo $order_id; ?>"
                                data-code="<?php echo esc_attr( $track_code ); ?>"
                            >
                                🚚 Rastrear — <?php echo esc_html( $track_code ); ?>
                            </button>
                            <div class="mec-tracking-result" id="mec-track-<?php echo $order_id; ?>" hidden></div>
                        </div>
                    <?php else : ?>
                        <span class="mec-no-track">Código de rastreio em breve</span>
                    <?php endif; ?>
                </div>

            </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>
</div>
