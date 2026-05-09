/* Author: Vsevolod Zyabkin */

document.querySelector('.js-edit-user-form')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    formData.set('csrf_token', document.querySelector('meta[name="csrf-token"]')?.content ?? '');
    const newsletter = this.querySelector('.js-quiere-newsletter');
    if (newsletter) {
        formData.set('quiere_newsletter', newsletter.checked ? '1' : '0');
    }

    // Determinar qué campo se está actualizando
    const fotoFile = formData.get('foto_path');
    if (fotoFile && fotoFile.name) {
        formData.append('field', 'foto_path');
    } else if (formData.get('new_password') && formData.get('new_password').trim() !== '') {
        formData.append('field', 'password');
    } else {
        formData.append('field', 'update_user');
    }

    const response = await fetch('assets/php/cambiardatos.php', {
        method: 'POST',
        body: formData
    });

    const data = await response.json();
    if (data.success) {
        location.href = 'adminpanel.php';
    } else {
        console.error(data.error || 'Error desconocido');
        window.alert(data.error || 'No se pudieron guardar los cambios.');
    }
});
