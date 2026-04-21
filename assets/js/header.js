/* Author: Vsevolod Zyabkin */

// Preserve scroll position across lang/param reloads
(function () {
    var key = 'javafit-scroll-restore';

    var saved = sessionStorage.getItem(key);
    if (saved !== null) {
        sessionStorage.removeItem(key);
        window.addEventListener('load', function () {
            var fraction = parseFloat(saved);
            var maxScroll = document.documentElement.scrollHeight - window.innerHeight;
            window.scrollTo(0, Math.round(fraction * maxScroll));
        });
    }

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.lang-btn');
        if (!btn) return;
        var maxScroll = document.documentElement.scrollHeight - window.innerHeight;
        var fraction = maxScroll > 0 ? window.scrollY / maxScroll : 0;
        sessionStorage.setItem(key, fraction.toString());
    });
})();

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

// Controla el cambio de tema claro/oscuro
(function () {
    var STORAGE_KEY = 'javafit-theme';
    var html = document.documentElement;
    var btn = document.querySelector('.theme-toggle');
    if (!btn) return;

    function isLight() {
        return html.getAttribute('data-theme') === 'light';
    }

    function updateButton(light) {
        btn.setAttribute('aria-label', light ? 'Cambiar a tema oscuro' : 'Cambiar a tema claro');
        btn.setAttribute('data-label', light ? 'Tema oscuro' : 'Tema claro');
    }

    // Sincronizar estado del botón con el tema actual (definido por el script anti-FOUC)
    updateButton(isLight());

    btn.addEventListener('click', function () {
        var light = !isLight();
        if (light) {
            html.setAttribute('data-theme', 'light');
        } else {
            html.removeAttribute('data-theme');
        }
        localStorage.setItem(STORAGE_KEY, light ? 'light' : 'dark');
        updateButton(light);
    });
})();
