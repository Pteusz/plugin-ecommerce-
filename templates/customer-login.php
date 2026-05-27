<?php defined( 'ABSPATH' ) || exit; ?>
<div class="mec-customer-area mec-login-required">
    <div class="mec-login-box">
        <h2>Acesse sua conta</h2>
        <p>Faça login para ver seus pedidos e rastrear suas encomendas.</p>
        <a href="<?php echo esc_url( wp_login_url( get_permalink() ) ); ?>" class="mec-btn-comprar">
            Entrar
        </a>
        <a href="<?php echo esc_url( wp_registration_url() ); ?>" class="mec-btn-secondary">
            Criar conta
        </a>
    </div>
</div>
