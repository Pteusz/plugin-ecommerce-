<?php defined( 'ABSPATH' ) || exit; ?>
<div class="mec-vitrine mec-cols-<?php echo esc_attr( $atts['columns'] ); ?>">
    <?php foreach ( $products as $product ) :
        $id          = $product->get_id();
        $name        = $product->get_name();
        $img_id      = $product->get_image_id();
        $gallery_ids = $product->get_gallery_image_ids();
        $all_imgs    = $img_id ? array_merge( [ $img_id ], $gallery_ids ) : $gallery_ids;
        $price       = floatval( $product->get_regular_price() );
        $description = $product->get_short_description() ?: wp_trim_words( $product->get_description(), 20 );
        $table_json  = get_post_meta( $id, '_mec_pricing_table', true );
        $has_tiers   = ! empty( $table_json );
    ?>
    <div class="mec-product-card" data-product-id="<?php echo $id; ?>">

        <!-- Galeria -->
        <div class="mec-product-gallery">
            <?php if ( ! empty( $all_imgs ) ) : ?>
                <?php foreach ( $all_imgs as $i => $img_id ) : ?>
                    <img
                        src="<?php echo esc_url( wp_get_attachment_image_url( $img_id, 'medium' ) ); ?>"
                        alt="<?php echo esc_attr( $name ); ?>"
                        class="mec-gallery-img<?php echo $i === 0 ? ' active' : ''; ?>"
                        loading="lazy"
                    >
                <?php endforeach; ?>
                <?php if ( count( $all_imgs ) > 1 ) : ?>
                    <div class="mec-gallery-dots">
                        <?php foreach ( $all_imgs as $i => $_ ) : ?>
                            <span class="mec-dot<?php echo $i === 0 ? ' active' : ''; ?>" data-index="<?php echo $i; ?>"></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php else : ?>
                <div class="mec-no-image">
                    <span><?php echo esc_html( substr( $name, 0, 1 ) ); ?></span>
                </div>
            <?php endif; ?>
        </div>

        <!-- Info -->
        <div class="mec-product-info">
            <h3 class="mec-product-name"><?php echo esc_html( $name ); ?></h3>

            <?php if ( $description ) : ?>
                <p class="mec-product-desc"><?php echo esc_html( $description ); ?></p>
            <?php endif; ?>

            <!-- Seletor de quantidade -->
            <div class="mec-quantity-row">
                <label class="mec-qty-label">Quantidade</label>
                <div class="mec-qty-control">
                    <button type="button" class="mec-qty-btn mec-qty-minus" aria-label="Diminuir">−</button>
                    <input
                        type="number"
                        class="mec-qty-input"
                        value="1" min="1" max="999"
                        data-product-id="<?php echo $id; ?>"
                    >
                    <button type="button" class="mec-qty-btn mec-qty-plus" aria-label="Aumentar">+</button>
                </div>
            </div>

            <!-- Preço -->
            <div class="mec-price-row">
                <span class="mec-price-unit">
                    <span class="mec-price-label">Preço unit.</span>
                    <span class="mec-price-value" data-base="<?php echo esc_attr( $price ); ?>">
                        <?php echo wc_price( $price ); ?>
                    </span>
                </span>
                <span class="mec-price-total">
                    <span class="mec-price-label">Total</span>
                    <span class="mec-total-value"><?php echo wc_price( $price ); ?></span>
                </span>
            </div>

            <?php if ( $has_tiers ) : ?>
                <div class="mec-tiers">
                    <?php
                    $tiers = json_decode( $table_json, true );
                    foreach ( $tiers as $tier ) :
                        $min = $tier['min'];
                        $max = $tier['max'] ?? 0;
                        $tp  = $tier['price'];
                        $range = $max ? "{$min}–{$max} unid." : "{$min}+ unid.";
                    ?>
                        <span class="mec-tier-badge" data-min="<?php echo $min; ?>" data-max="<?php echo $max; ?>">
                            <?php echo esc_html( $range ); ?> → <?php echo wc_price( $tp ); ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <a
                href="<?php echo esc_url( add_query_arg( [ 'add-to-cart' => $id, 'quantity' => 1 ], wc_get_checkout_url() ) ); ?>"
                class="mec-btn-comprar"
                data-product-id="<?php echo $id; ?>"
            >
                Comprar agora
            </a>
        </div>

    </div>
    <?php endforeach; ?>
</div>
