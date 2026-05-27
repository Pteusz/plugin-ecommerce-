(function ($) {
  'use strict';

  // ---- Media Library para galeria ----
  var frame;
  $('#mec_add_images').on('click', function (e) {
    e.preventDefault();

    if (frame) { frame.open(); return; }

    frame = wp.media({
      title:    'Selecionar fotos do produto',
      button:   { text: 'Usar estas fotos' },
      multiple: true,
    });

    frame.on('select', function () {
      var attachments = frame.state().get('selection').toJSON();
      var ids = $('#mec_gallery_ids').val().split(',').filter(Boolean);

      attachments.forEach(function (att) {
        if (ids.indexOf(String(att.id)) === -1) {
          ids.push(att.id);
          var thumb = att.sizes && att.sizes.thumbnail ? att.sizes.thumbnail.url : att.url;
          var html = '<div class="mec-gallery-thumb" data-id="' + att.id + '">' +
            '<img src="' + thumb + '">' +
            '<button type="button" class="mec-remove-img" data-id="' + att.id + '">×</button>' +
            '</div>';
          $('#mec_gallery_preview').append(html);
        }
      });

      $('#mec_gallery_ids').val(ids.join(','));
    });

    frame.open();
  });

  $(document).on('click', '.mec-remove-img', function () {
    var id   = $(this).data('id');
    var ids  = $('#mec_gallery_ids').val().split(',').filter(Boolean);
    ids = ids.filter(function (i) { return String(i) !== String(id); });
    $('#mec_gallery_ids').val(ids.join(','));
    $(this).closest('.mec-gallery-thumb').remove();
  });

  // ---- Tabela de preços por quantidade ----
  function addTierRow(min, max, price) {
    var html = '<div class="mec-pricing-row">' +
      '<input type="number" placeholder="De" class="mec-tier-min regular-text" value="' + (min || '') + '" min="1">' +
      '<span>até</span>' +
      '<input type="number" placeholder="Até (0=sem limite)" class="mec-tier-max regular-text" value="' + (max !== undefined ? max : '') + '" min="0">' +
      '<span>unid. →</span>' +
      '<input type="number" placeholder="Preço" class="mec-tier-price regular-text" value="' + (price || '') + '" step="0.01" min="0">' +
      '<button type="button" class="mec-remove-tier button-link">✕</button>' +
    '</div>';
    $('#mec_pricing_rows').append(html);
  }

  $('#mec_add_tier').on('click', function () {
    addTierRow('', '', '');
    serializePricing();
  });

  $(document).on('click', '.mec-remove-tier', function () {
    $(this).closest('.mec-pricing-row').remove();
    serializePricing();
  });

  $(document).on('change input', '.mec-tier-min, .mec-tier-max, .mec-tier-price', function () {
    serializePricing();
  });

  function serializePricing() {
    var tiers = [];
    $('#mec_pricing_rows .mec-pricing-row').each(function () {
      var min   = parseFloat($(this).find('.mec-tier-min').val());
      var max   = parseFloat($(this).find('.mec-tier-max').val());
      var price = parseFloat($(this).find('.mec-tier-price').val());
      if (!isNaN(min) && !isNaN(price)) {
        tiers.push({ min: min, max: isNaN(max) ? 0 : max, price: price });
      }
    });
    $('#mec_pricing_table').val(JSON.stringify(tiers));
  }

  // Serializa na submissão do form
  $('form').on('submit', function () { serializePricing(); });

})(jQuery);
