/* Author: Vsevolod Zyabkin */

// Controla la apertura y cierre del menú de navegación móvil
(function () {
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('nav');
    if (!toggle || !nav) return;

    toggle.addEventListener('click', function () {
        const open = nav.classList.toggle('nav-open');
        toggle.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', open);
    });

    nav.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            nav.classList.remove('nav-open');
            toggle.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
        });
    });
})();
