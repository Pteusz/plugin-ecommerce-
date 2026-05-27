(function ($) {
  'use strict';

  // ---- Galeria de produto na vitrine ----
  function initGalleries() {
    $('.mec-product-card').each(function () {
      var $card = $(this);
      var $imgs = $card.find('.mec-gallery-img');
      var $dots = $card.find('.mec-dot');

      $dots.on('click', function () {
        var idx = $(this).data('index');
        $imgs.removeClass('active').eq(idx).addClass('active');
        $dots.removeClass('active').eq(idx).addClass('active');
      });
    });
  }

  // ---- Controle de quantidade + preço dinâmico ----
  function initQuantityControls() {
    $(document).on('click', '.mec-qty-btn', function () {
      var $btn   = $(this);
      var $input = $btn.closest('.mec-qty-control').find('.mec-qty-input');
      var val    = parseInt($input.val()) || 1;

      if ($btn.hasClass('mec-qty-minus')) val = Math.max(1, val - 1);
      if ($btn.hasClass('mec-qty-plus'))  val = val + 1;

      $input.val(val).trigger('change');
    });

    $(document).on('change input', '.mec-qty-input', function () {
      var $input    = $(this);
      var productId = $input.data('product-id');
      var qty       = parseInt($input.val()) || 1;
      var $card     = $input.closest('.mec-product-card');

      updatePrice($card, productId, qty);
    });
  }

  function updatePrice($card, productId, qty) {
    $.post(MEC.ajaxUrl, {
      action:     'mec_get_price',
      nonce:      MEC.nonce,
      product_id: productId,
      quantity:   qty,
    }, function (res) {
      if (!res.success) return;
      var d = res.data;

      $card.find('.mec-price-value').html(d.price_html);
      $card.find('.mec-total-value').html(d.total_html);

      // Atualiza badge ativo
      $card.find('.mec-tier-badge').each(function () {
        var min = parseInt($(this).data('min'));
        var max = parseInt($(this).data('max'));
        var active = qty >= min && (max === 0 || qty <= max);
        $(this).toggleClass('active', active);
      });

      // Atualiza href do botão comprar
      var url = MEC.checkoutUrl + '?add-to-cart=' + productId + '&quantity=' + qty;
      $card.find('.mec-btn-comprar').attr('href', url);
    });
  }

  // ---- Botão rastrear ----
  function initTracking() {
    $(document).on('click', '.mec-btn-track', function () {
      var $btn     = $(this);
      var orderId  = $btn.data('order-id');
      var $result  = $('#mec-track-' + orderId);

      if ($result.is(':visible')) {
        $result.hide();
        return;
      }

      $btn.text('Consultando...').prop('disabled', true);

      $.post(MEC.ajaxUrl, {
        action:   'mec_track_order',
        nonce:    MEC.nonce,
        order_id: orderId,
      }, function (res) {
        $btn.prop('disabled', false);

        if (!res.success) {
          $result.html('<p class="mec-track-error" style="padding:12px 16px;color:#E24B4A">' + res.data + '</p>').show();
          $btn.text('🚚 Rastrear');
          return;
        }

        var data   = res.data;
        var events = [];

        if (data.historico && data.historico.length) {
          events = data.historico;
        } else if (data.eventoMaisRecente) {
          events = [data.eventoMaisRecente];
        }

        if (!events.length) {
          $result.html('<p style="padding:12px 16px;color:#888">Nenhum evento de rastreio encontrado.</p>').show();
          $btn.text('🚚 Rastrear');
          return;
        }

        var html = events.map(function (e, i) {
          return '<div class="mec-track-event">' +
            '<div class="mec-track-dot"></div>' +
            '<div>' +
              '<div class="mec-track-status">' + (e.status || '') + '</div>' +
              '<div class="mec-track-local">' + (e.local || '') + ' — ' + (e.data || '') + (e.hora ? ' ' + e.hora : '') + '</div>' +
            '</div>' +
          '</div>';
        }).join('');

        $result.html(html).show();
        $btn.text('🚚 ' + $btn.data('code') + ' ↑ fechar');
      }).fail(function () {
        $btn.text('🚚 Rastrear').prop('disabled', false);
        $result.html('<p style="padding:12px 16px;color:#E24B4A">Erro de conexão. Tente novamente.</p>').show();
      });
    });
  }

  $(function () {
    initGalleries();
    initQuantityControls();
    initTracking();
  });

})(jQuery);
