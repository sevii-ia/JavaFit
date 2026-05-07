/* Author: Vsevolod Zyabkin */

document.querySelector('.contactForm').addEventListener('submit', function (e) {
    e.preventDefault();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    let formData = new FormData(this);
    formData.append('csrf_token', csrfToken);

    // Enviar los datos del formulario al servidor
    fetch('assets/php/contactanos.php', {
        method: 'POST',
        body: formData
    })
        .then(res => res.text())
        .then(data => {
            const responseEl = document.querySelector('.response');
            if (responseEl) responseEl.innerText = data;
        });
});