(function ($) {
  'use strict';

  // --- تب‌ها ---
  $('.tamasino-tab').on('click', function () {
    var tab = $(this).data('tab');
    $('.tamasino-tab').removeClass('is-active');
    $(this).addClass('is-active');
    $('.tamasino-panel-tab').removeClass('is-active');
    $('.tamasino-panel-tab[data-panel="' + tab + '"]').addClass('is-active');
    if (window.history && window.history.replaceState) {
      var url = new URL(window.location.href);
      url.searchParams.set('tab', tab);
      window.history.replaceState(null, '', url.toString());
    }
  });

  // --- ترتیب کانال‌ها: کشیدن و رها کردن ---
  var $list = $('#tamasinoChannelList');
  function syncOrder() {
    var keys = [];
    $list.children('.tamasino-channel').each(function () { keys.push($(this).data('key')); });
    $('#tamasinoChannelOrder').val(keys.join(','));
  }
  if ($list.length && $.fn.sortable) {
    $list.sortable({ handle: '.tamasino-drag', items: '> .tamasino-channel', update: function () { syncOrder(); renderPreview(); } });
    syncOrder();
  }

  // --- سوییچ کانال: روشن/خاموش ظاهری کارت ---
  function refreshCards() {
    $('.tamasino-channel').each(function () {
      var $c = $(this);
      var on = $c.find('.tamasino-ch-toggle').is(':checked') || $.trim($c.find('.tamasino-ch-value').val()) !== '';
      $c.toggleClass('is-on', !!on);
    });
  }
  $(document).on('change input', '.tamasino-ch-toggle, .tamasino-ch-value', function () { refreshCards(); renderPreview(); });

  // --- اسلایدر اندازه ---
  $('#tamasinoSize').on('input', function () {
    $('#tamasinoSizeVal').val(this.value);
    $('.tamasino-range-val[data-for="tamasinoSize"]').text(this.value);
    renderPreview();
  });

  // --- پیش‌نمایش زنده ---
  function pvIcon($c) {
    // آیکون کارت کانال را عیناً در پیش‌نمایش استفاده می‌کنیم
    return $c.find('.tamasino-ch-icon').html();
  }
  function renderPreview() {
    var $stack = $('#tamasinoPreviewStack');
    if (!$stack.length) return;
    var size = parseInt($('#tamasinoSize').val() || '56', 10);
    var gap = parseInt($('#tamasinoGap').val() || '10', 10);
    var pos = $('#tamasinoPos').val() || 'bottom-left';
    var shape = $('#tamasinoShape').val() || 'circle';
    var labelStyle = $('#tamasinoLabelStyle').val() || 'tooltip';
    var isTop = pos.indexOf('top') === 0;
    var isLeft = pos.indexOf('left') !== -1;

    $stack.css({
      gap: gap + 'px',
      top: isTop ? '52px' : 'auto',
      bottom: isTop ? 'auto' : '14px',
      left: isLeft ? '14px' : 'auto',
      right: isLeft ? 'auto' : '14px',
      alignItems: isLeft ? 'flex-start' : 'flex-end'
    });

    var html = '';
    var any = false;
    $list.children('.tamasino-channel').each(function () {
      var $c = $(this);
      var on = $c.find('.tamasino-ch-toggle').is(':checked') || $.trim($c.find('.tamasino-ch-value').val()) !== '';
      if (!on) return;
      any = true;
      var color = $c.data('color');
      var name = $.trim($c.find('.tamasino-ch-label').val()) || $c.data('name');
      var radius = shape === 'rounded' ? '26%' : '50%';
      var label = '';
      if (labelStyle === 'always') {
        label = '<span style="background:#fff;color:#333;font-size:11px;font-weight:600;padding:5px 10px;border-radius:999px;box-shadow:0 3px 10px rgba(0,0,0,.18);white-space:nowrap">' + $('<div>').text(name).html() + '</span>';
      }
      var btn = '<span class="tamasino-pv-btn" style="background:' + color + ';width:' + size + 'px;height:' + size + 'px;border-radius:' + radius + ';font-size:' + Math.round(size * 0.4) + 'px">' + pvIcon($c) + '</span>';
      html += '<span style="display:flex;align-items:center;gap:8px;flex-direction:' + (isLeft ? 'row' : 'row-reverse') + '">' + btn + label + '</span>';
    });
    $stack.html(any ? html : '<span class="tamasino-pv-empty">هنوز کانالی فعال نیست</span>');
  }
  $(document).on('change input', '#tamasinoPos, #tamasinoShape, #tamasinoLabelStyle, #tamasinoGap, .tamasino-ch-label', renderPreview);

  refreshCards();
  renderPreview();
})(jQuery);
