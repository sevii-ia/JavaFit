/* Author: Vsevolod Zyabkin */

(function () {
  var STORAGE_KEY = 'javafit-cookies';
  var banner = document.getElementById('cookie-banner');

  if (!banner) return;
  if (localStorage.getItem(STORAGE_KEY)) {
    banner.classList.add('cookie-hidden');
    return;
  }

  banner.querySelector('.cookie-accept').addEventListener('click', function () {
    localStorage.setItem(STORAGE_KEY, 'accepted');
    banner.classList.add('cookie-hidden');
  });

  banner.querySelector('.cookie-decline').addEventListener('click', function () {
    localStorage.setItem(STORAGE_KEY, 'declined');
    banner.classList.add('cookie-hidden');
  });
}());
