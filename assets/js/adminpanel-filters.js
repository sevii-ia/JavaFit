/* Author: Vsevolod Zyabkin */

(function () {
    const search = document.querySelector('.js-search');
    const selRole = document.querySelector('.js-filter-role');
    const selPlan = document.querySelector('.js-filter-plan');
    const selBlocked = document.querySelector('.js-filter-blocked');
    const selNews = document.querySelector('.js-filter-newsletter');
    const count = document.querySelector('.js-count');
    const clearBtn = document.querySelector('.js-clear-filters');
    const rows = Array.from(document.querySelectorAll('.js-admin-table tbody tr'));
    const total = rows.length;

    function applyFilters() {
        const q = search.value.toLowerCase().trim();
        const role = selRole.value;
        const plan = selPlan.value;
        const blocked = selBlocked.value;
        const news = selNews.value;

        let visible = 0;

        rows.forEach(row => {
            const match =
                (!q || row.dataset.search.includes(q)) &&
                (!role || row.dataset.role === role) &&
                (!plan || row.dataset.plan === plan) &&
                (!blocked || row.dataset.blocked === blocked) &&
                (!news || row.dataset.newsletter === news);

            row.hidden = !match;
            if (match) visible++;
        });

        count.textContent = visible === total
            ? `${total} usuarios`
            : `${visible} de ${total} usuarios`;

        const hasFilter = q || role || plan || blocked || news;
        clearBtn.hidden = !hasFilter;
    }

    function clearAll() {
        search.value = '';
        selRole.value = selPlan.value = selBlocked.value = selNews.value = '';
        applyFilters();
        search.focus();
    }

    search.addEventListener('input', applyFilters);
    selRole.addEventListener('change', applyFilters);
    selPlan.addEventListener('change', applyFilters);
    selBlocked.addEventListener('change', applyFilters);
    selNews.addEventListener('change', applyFilters);
    clearBtn.addEventListener('click', clearAll);

    applyFilters();
})();
