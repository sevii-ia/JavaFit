/* Author: Vsevolod Zyabkin */

(function () {
  var STORAGE_KEY = 'javafit-cookies';
  var banner = document.getElementById('cookie-banner');
  var root = document.documentElement;

  if (!banner) return;

  function updateChatOffset() {
    var hidden = banner.classList.contains('cookie-hidden') || banner.hidden;
    var offset = hidden ? 0 : (banner.getBoundingClientRect().height || 0) + 12;
    root.style.setProperty('--cookie-banner-offset', offset + 'px');
  }

  if (localStorage.getItem(STORAGE_KEY)) {
    banner.classList.add('cookie-hidden');
    updateChatOffset();
    return;
  }

  updateChatOffset();
  window.addEventListener('load', updateChatOffset);
  window.addEventListener('resize', updateChatOffset);

  banner.querySelector('.cookie-accept').addEventListener('click', function () {
    localStorage.setItem(STORAGE_KEY, 'accepted');
    banner.classList.add('cookie-hidden');
    updateChatOffset();
  });

  banner.querySelector('.cookie-decline').addEventListener('click', function () {
    localStorage.setItem(STORAGE_KEY, 'declined');
    banner.classList.add('cookie-hidden');
    updateChatOffset();
  });
}());
