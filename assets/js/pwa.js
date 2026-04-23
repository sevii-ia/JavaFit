/* Author: Vsevolod Zyabkin */

(function () {
  if (!('serviceWorker' in navigator)) {
    return;
  }

  var SW_VERSION = '2026-04-23-2';

  window.addEventListener('load', function () {
    var manifestLink = document.querySelector('link[rel="manifest"]');
    var basePath = '/';

    if (manifestLink) {
      try {
        basePath = new URL(manifestLink.href, window.location.href).pathname.replace(/\/site\.webmanifest$/, '/');
      } catch (e) {
        basePath = '/';
      }
    }

    var swUrl = basePath + 'sw.js?v=' + encodeURIComponent(SW_VERSION);

    navigator.serviceWorker.register(swUrl, { scope: basePath }).catch(function () {
      // Silent fail: PWA support should never break the site UI.
    });
  });
})();
