<?php defined( 'ABSPATH' ) || exit;
$is_edit = isset( $product ) && $product;
$edit_id = $is_edit ? $product->get_id() : 0;
$edit_name  = $is_edit ? $product->get_name() : '';
$edit_price = $is_edit ? $product->get_regular_price() : '';
$edit_desc  = $is_edit ? $product->get_description() : '';
$edit_imgs  = $is_edit ? array_merge(
    $product->get_image_id() ? [ $product->get_image_id() ] : [],
    $product->get_gallery_image_ids()
) : [];
$edit_pricing = $is_edit ? get_post_meta( $edit_id, '_mec_pricing_table', true ) : '';
?>
<div class="wrap mec-admin-wrap">
    <h1>Meu Ecommerce — <?php echo $is_edit ? 'Editar Produto' : 'Novo Produto'; ?></h1>

    <?php if ( isset( $_GET['saved'] ) ) : ?>
        <div class="notice notice-success is-dismissible"><p>Produto salvo com sucesso.</p></div>
    <?php endif; ?>
    <?php if ( isset( $_GET['deleted'] ) ) : ?>
        <div class="notice notice-success is-dismissible"><p>Produto removido.</p></div>
    <?php endif; ?>

    <div class="mec-admin-layout">
        <!-- Formulário -->
        <div class="mec-admin-main">
            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <?php wp_nonce_field( 'mec_save_product' ); ?>
                <input type="hidden" name="action" value="mec_save_product">
                <input type="hidden" name="product_id" value="<?php echo $edit_id; ?>">

                <div class="mec-field">
                    <label for="mec_name">Nome do produto *</label>
                    <input type="text" id="mec_name" name="name"
                           value="<?php echo esc_attr( $edit_name ); ?>" required>
                </div>

                <div class="mec-field">
                    <label for="mec_price">Preço base (R$)</label>
                    <input type="number" id="mec_price" name="price" step="0.01" min="0"
                           value="<?php echo esc_attr( $edit_price ); ?>"
                           placeholder="Ex: 50.00">
                    <p class="mec-field-hint">Se usar precificação dinâmica por quantidade abaixo, este valor é o fallback.</p>
                </div>

                <div class="mec-field">
                    <label for="mec_description">Descrição</label>
                    <?php
                    wp_editor( $edit_desc, 'mec_description', [
                        'textarea_name' => 'description',
                        'media_buttons' => false,
                        'textarea_rows' => 6,
                        'teeny'         => true,
                    ] );
                    ?>
                </div>

                <!-- Galeria de fotos -->
                <div class="mec-field">
                    <label>Fotos do produto</label>
                    <input type="hidden" name="gallery" id="mec_gallery_ids"
                           value="<?php echo esc_attr( implode( ',', $edit_imgs ) ); ?>">
                    <div class="mec-gallery-preview" id="mec_gallery_preview">
                        <?php foreach ( $edit_imgs as $img_id ) : ?>
                            <div class="mec-gallery-thumb" data-id="<?php echo $img_id; ?>">
                                <?php echo wp_get_attachment_image( $img_id, 'thumbnail' ); ?>
                                <button type="button" class="mec-remove-img" data-id="<?php echo $img_id; ?>">×</button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" id="mec_add_images" class="button">
                        + Adicionar fotos
                    </button>
                </div>

                <!-- Tabela de preços por quantidade -->
                <div class="mec-field">
                    <label>Precificação por quantidade (opcional)</label>
                    <p class="mec-field-hint">Defina faixas de preço. Ex: 1–5 unid = R$50, 6+ unid = R$45</p>
                    <div id="mec_pricing_rows">
                        <?php
                        $tiers = $edit_pricing ? json_decode( $edit_pricing, true ) : [];
                        foreach ( $tiers as $i => $tier ) :
                        ?>
                            <div class="mec-pricing-row">
                                <input type="number" placeholder="De" class="mec-tier-min" value="<?php echo $tier['min']; ?>" min="1">
                                <span>até</span>
                                <input type="number" placeholder="Até (0=sem limite)" class="mec-tier-max" value="<?php echo $tier['max']; ?>" min="0">
                                <span>unid. →</span>
                                <input type="number" placeholder="Preço" class="mec-tier-price" value="<?php echo $tier['price']; ?>" step="0.01" min="0">
                                <button type="button" class="mec-remove-tier button-link">✕</button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" id="mec_add_tier" class="button">+ Adicionar faixa</button>
                    <input type="hidden" name="pricing_table" id="mec_pricing_table" value="<?php echo esc_attr( $edit_pricing ); ?>">
                </div>

                <div class="mec-actions">
                    <button type="submit" class="button button-primary button-large">
                        <?php echo $is_edit ? 'Salvar alterações' : 'Publicar produto'; ?>
                    </button>
                    <a href="<?php echo admin_url( 'admin.php?page=mec-produtos' ); ?>" class="button">Cancelar</a>
                </div>
            </form>
        </div>

        <!-- Lista lateral de produtos -->
        <div class="mec-admin-sidebar">
            <h3>Produtos publicados</h3>
            <?php
            $products = wc_get_products( [ 'status' => 'publish', 'limit' => -1 ] );
            if ( empty( $products ) ) :
            ?>
                <p style="color:#888">Nenhum produto ainda.</p>
            <?php else : ?>
                <ul class="mec-product-list-admin">
                    <?php foreach ( $products as $p ) : ?>
                        <li>
                            <span><?php echo esc_html( $p->get_name() ); ?></span>
                            <div>
                                <a href="<?php echo admin_url( 'admin.php?page=mec-produtos&action=edit&id=' . $p->get_id() ); ?>">
                                    Editar
                                </a>
                                <form method="post" action="<?php echo admin_url( 'admin-post.php' ); ?>" style="display:inline">
                                    <?php wp_nonce_field( 'mec_delete_product' ); ?>
                                    <input type="hidden" name="action" value="mec_delete_product">
                                    <input type="hidden" name="product_id" value="<?php echo $p->get_id(); ?>">
                                    <button type="submit" class="button-link" style="color:#c00"
                                            onclick="return confirm('Remover este produto?')">
                                        Excluir
                                    </button>
                                </form>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>
