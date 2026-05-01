/* Author: Vsevolod Zyabkin */

const article = document.querySelector('article');
const userId = article.dataset.userId;
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

// Envía una actualización de campo al servidor mediante fetch
async function updateField(field, value, isFile = false) {
    try {
        let response;
        if (isFile) {
            const formData = new FormData();
            formData.append('user_id', userId);
            formData.append('csrf_token', csrfToken);
            formData.append(field, value);
            response = await fetch('assets/php/cambiardatos.php', {
                method: 'POST',
                body: formData
            });
        } else {
            const body = { user_id: userId };
            body[field] = value;
            response = await fetch('assets/php/cambiardatos.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken,
                },
                body: JSON.stringify(body)
            });
        }
        const data = await response.json();
        if (!data.success) throw new Error(data.error || 'Error desconocido');
        return data;
    } catch (err) {
        console.error('Error al actualizar los datos:', err);
    }
}

// Gestiona la edición en línea de los campos de texto, número, fecha y select
document.querySelectorAll('article > section').forEach(section => {
    const input  = section.querySelector('input:not([type="checkbox"]):not([type="file"])');
    const select = section.querySelector('select');
    const field  = input || select;
    const buttons = section.querySelectorAll('button');
    if (!field || buttons.length < 2) return;

    const editBtn   = buttons[0];
    const saveBtn   = buttons[1];
    const cancelBtn = buttons[2];
    let savedValue  = field.value;

    editBtn.addEventListener('click', () => {
        savedValue = field.value;
        if (field.tagName === 'SELECT') {
            field.disabled = false;
        } else {
            field.removeAttribute('readonly');
        }
        field.focus();
        saveBtn.hidden   = false;
        cancelBtn.hidden = false;
    });

    cancelBtn.addEventListener('click', () => {
        field.value = savedValue;
        if (field.tagName === 'SELECT') {
            field.disabled = true;
        } else {
            field.setAttribute('readonly', '');
        }
        saveBtn.hidden   = true;
        cancelBtn.hidden = true;
    });

    saveBtn.addEventListener('click', async () => {
        if (field.name === 'correo') {
            await handleEmailChange(section, field, savedValue, saveBtn, cancelBtn);
            return;
        }
        const data = await updateField(field.name, field.value);
        if (data) savedValue = field.value;
        if (field.tagName === 'SELECT') {
            field.disabled = true;
        } else {
            field.setAttribute('readonly', '');
        }
        saveBtn.hidden   = true;
        cancelBtn.hidden = true;
    });
});

// Gestiona el cambio de correo electrónico con verificación por código
async function handleEmailChange(section, field, savedValue, saveBtn, cancelBtn) {
    const nuevoEmail = field.value.trim();

    section.querySelector('.email-verify-row')?.remove();

    try {
        const fd = new FormData();
        fd.append('type', 'email_change');
        fd.append('nuevo_email', nuevoEmail);
        fd.append('csrf_token', csrfToken);
        const res  = await fetch('assets/php/generarcodigo.php', { method: 'POST', body: fd });
        const data = await res.json();

        if (!data.success) {
            showEmailError(section, data.error || 'Error al enviar el código');
            return;
        }
    } catch {
        showEmailError(section, 'Error de conexión. Inténtalo de nuevo.');
        return;
    }

    saveBtn.hidden   = true;
    cancelBtn.hidden = true;

    const row = document.createElement('div');
    row.className = 'email-verify-row';
    row.style.cssText = 'display:flex;flex-direction:column;gap:8px;margin-top:8px;';
    row.innerHTML = `
        <p style="margin:0;font-size:0.85rem;color:#94a3b8;">
            Código enviado a <strong style="color:#f1f5f9;">${nuevoEmail}</strong>
        </p>
        <input type="text" class="email-code-input" maxlength="6" inputmode="numeric"
               pattern="[0-9]{6}" placeholder="123456" autocomplete="one-time-code"
               style="width:160px;">
        <p class="email-code-error" style="color:#f87171;display:none;font-size:0.85rem;margin:0;"></p>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" class="email-verify-btn">Confirmar</button>
            <button type="button" class="email-cancel-btn"
                    style="background:transparent;border:1px solid #334155;color:#94a3b8;">
                Cancelar
            </button>
        </div>
    `;
    section.appendChild(row);

    const codeInput  = row.querySelector('.email-code-input');
    const codeError  = row.querySelector('.email-code-error');
    const confirmBtn = row.querySelector('.email-verify-btn');
    const cancelVBtn = row.querySelector('.email-cancel-btn');

    codeInput.focus();

    confirmBtn.addEventListener('click', async () => {
        codeError.style.display = 'none';
        confirmBtn.disabled = true;
        confirmBtn.textContent = 'Verificando…';

        try {
            const fd = new FormData();
            fd.append('type', 'email_change');
            fd.append('codigo', codeInput.value.trim());
            fd.append('csrf_token', csrfToken);
            const res  = await fetch('assets/php/verificar_codigo.php', { method: 'POST', body: fd });
            const data = await res.json();

            if (data.success) {
                field.value = data.nuevo_email;
                field.setAttribute('readonly', '');
                row.remove();
            } else {
                codeError.textContent   = data.error || 'Código incorrecto';
                codeError.style.display = 'block';
                if (data.expired) {
                    row.remove();
                    field.value = savedValue;
                    field.setAttribute('readonly', '');
                    saveBtn.hidden   = true;
                    cancelBtn.hidden = true;
                } else {
                    confirmBtn.disabled = false;
                    confirmBtn.textContent = 'Confirmar';
                }
            }
        } catch {
            codeError.textContent   = 'Error de conexión. Inténtalo de nuevo.';
            codeError.style.display = 'block';
            confirmBtn.disabled = false;
            confirmBtn.textContent = 'Confirmar';
        }
    });

    codeInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') confirmBtn.click();
    });

    cancelVBtn.addEventListener('click', () => {
        field.value = savedValue;
        field.setAttribute('readonly', '');
        row.remove();
        saveBtn.hidden   = true;
        cancelBtn.hidden = true;
    });
}

// Muestra un mensaje de error temporal al lado del campo de correo
function showEmailError(section, msg) {
    let err = section.querySelector('.email-send-error');
    if (!err) {
        err = document.createElement('p');
        err.className = 'email-send-error';
        err.style.cssText = 'color:#f87171;font-size:0.85rem;margin:8px 0 0;';
        section.appendChild(err);
    }
    err.textContent = msg;
    setTimeout(() => err.remove(), 5000);
}

// Gestiona el campo de suscripción al boletín informativo
const newsletterSection = document.querySelector('[name="quiere_newsletter"]')?.closest('section');
if (newsletterSection) {
    const output    = newsletterSection.querySelector('output');
    const checkbox  = newsletterSection.querySelector('[name="quiere_newsletter"]');
    const buttons   = newsletterSection.querySelectorAll('button');
    const editBtn   = buttons[0];
    const saveBtn   = buttons[1];
    const cancelBtn = buttons[2];

    editBtn.addEventListener('click', () => {
        output.hidden   = true;
        checkbox.hidden = false;
        saveBtn.hidden   = false;
        cancelBtn.hidden = false;
    });

    cancelBtn.addEventListener('click', () => {
        checkbox.checked = output.textContent.trim() === 'Sí';
        output.hidden    = false;
        checkbox.hidden  = true;
        saveBtn.hidden   = true;
        cancelBtn.hidden = true;
    });

    saveBtn.addEventListener('click', async () => {
        const data = await updateField('quiere_newsletter', checkbox.checked ? 1 : 0);
        if (data) output.textContent = checkbox.checked ? 'Sí' : 'No';
        output.hidden    = false;
        checkbox.hidden  = true;
        saveBtn.hidden   = true;
        cancelBtn.hidden = true;
    });
}

// Gestiona la subida y previsualización de la foto de perfil
const fotoInput     = document.querySelector('input[name="foto_path"]');
const fotoEditBtn   = document.querySelector('[data-edit="foto_path"]');
const fotoSaveBtn   = document.querySelector('[data-save="foto_path"]');
const fotoCancelBtn = document.querySelector('[data-cancel="foto_path"]');
const fotoImg       = document.querySelector('img[data-output="foto_path"]');

if (fotoInput && fotoEditBtn && fotoSaveBtn && fotoCancelBtn && fotoImg) {
    fotoEditBtn.addEventListener('click', () => {
        fotoInput.hidden   = false;
        fotoSaveBtn.hidden   = false;
        fotoCancelBtn.hidden = false;
        fotoInput.click();
    });

    fotoInput.addEventListener('change', async () => {
        if (!fotoInput.files.length) return;
        const data = await updateField('foto_path', fotoInput.files[0], true);
        if (data) {
            fotoImg.src    = data.path + '?' + Date.now();
            fotoImg.hidden = false;
            document.querySelector('.js-avatar-fallback')?.remove();
            fotoInput.value = '';
            fotoInput.hidden   = true;
            fotoSaveBtn.hidden   = true;
            fotoCancelBtn.hidden = true;
        }
    });

    fotoCancelBtn.addEventListener('click', () => {
        fotoInput.value = '';
        fotoInput.hidden   = true;
        fotoSaveBtn.hidden   = true;
        fotoCancelBtn.hidden = true;
    });
}
