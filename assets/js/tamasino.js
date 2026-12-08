(function () {
  var wrap = document.querySelector('.tamasino-wrap');
  if (!wrap) return;
  var cfg = window.TAMASINO || {};

  // حباب خوش‌آمد
  var greeting = document.getElementById('tamasinoGreeting');
  var greetingClose = document.getElementById('tamasinoGreetingClose');
  if (greeting && cfg.showGreeting) {
    var seen = false;
    try { seen = sessionStorage.getItem('tamasino_greeting_seen') === '1'; } catch (e) {}
    if (!seen) {
      setTimeout(function () { greeting.hidden = false; }, Math.max(0, cfg.greetingDelay || 3) * 1000);
    }
    if (greetingClose) {
      greetingClose.addEventListener('click', function () {
        greeting.hidden = true;
        try { sessionStorage.setItem('tamasino_greeting_seen', '1'); } catch (e) {}
      });
    }
  }

  // آمار کلیک روی هر دکمه شناور
  wrap.querySelectorAll('.tamasino-btn').forEach(function (item) {
    item.addEventListener('click', function () {
      var channel = item.getAttribute('data-channel');
      if (!channel || !window.TAMASINO || !window.TAMASINO.ajaxUrl) return;
      var body = 'action=tamasino_track_click&channel=' + encodeURIComponent(channel) + '&nonce=' + encodeURIComponent(cfg.nonce || '');
      if (navigator.sendBeacon) {
        navigator.sendBeacon(window.TAMASINO.ajaxUrl, new Blob([body], { type: 'application/x-www-form-urlencoded' }));
      } else {
        fetch(window.TAMASINO.ajaxUrl, { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: body, keepalive: true }).catch(function () {});
      }
    });
  });
})();
