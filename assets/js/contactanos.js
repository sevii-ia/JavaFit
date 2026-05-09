/* Author: Vsevolod Zyabkin */

document.querySelector('.contactForm').addEventListener('submit', function (e) {
    e.preventDefault();
    const csrfToken = this.querySelector('input[name="csrf_token"]')?.value ||
        document.querySelector('meta[name="csrf-token"]')?.content ||
        '';
    let formData = new FormData(this);
    formData.set('csrf_token', csrfToken);

    // Enviar los datos del formulario al servidor
    fetch('assets/php/contactanos.php', {
        method: 'POST',
        body: formData
    })
        .then(res => res.json())
        .then(data => {
            const responseEl = document.querySelector('.response');
            if (data.success) {
                this.reset();
            }
            if (responseEl) {
                responseEl.innerText = data.message || '';
                responseEl.className = 'response ' + (data.success ? 'success' : 'error');
            }
        })
        .catch(() => {
            const responseEl = document.querySelector('.response');
            if (responseEl) {
                responseEl.innerText = 'No se pudo enviar el mensaje.';
                responseEl.className = 'response error';
            }
        });
});
