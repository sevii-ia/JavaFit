/* Author: Vsevolod Zyabkin */

const article = document.querySelector('article');
const userId = article?.dataset.userId ?? '';
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
let emailChangeFlowToken = '';

function isTruthyNewsletterLabel(value) {
    const normalized = value.trim().toLowerCase();
    return normalized === 'si' || normalized === 'sí' || normalized === 'yes';
}

function newsletterLabels(output) {
    const current = output.textContent.trim();
    if (isTruthyNewsletterLabel(current)) {
        return { yes: current, no: 'No' };
    }

    if (current.toLowerCase() === 'no') {
        return { yes: 'Sí', no: current };
    }

    return { yes: 'Sí', no: 'No' };
}

function validateProfileField(field) {
    const value = field.value.trim();

    if (field.name === 'fecha_nacimiento') {
        const inputDate = new Date(value);
        const today = new Date();
        const minDate = new Date();
        minDate.setFullYear(today.getFullYear() - 120);
        const maxDate = new Date();
        maxDate.setFullYear(today.getFullYear() - 14);

        if (!value) {
            field.setCustomValidity('La fecha de nacimiento es obligatoria.');
        } else if (inputDate > today) {
            field.setCustomValidity('La fecha no puede ser en el futuro.');
        } else if (inputDate > maxDate) {
            field.setCustomValidity('Debes tener al menos 14 anos.');
        } else if (inputDate < minDate) {
            field.setCustomValidity('La edad maxima permitida es 120 anos.');
        } else {
            field.setCustomValidity('');
        }
    } else if (field.name === 'altura') {
        const altura = parseFloat(value);
        field.setCustomValidity(
            altura < 50 || altura > 300 ? 'La altura debe estar entre 50 y 300 centimetros.' : ''
        );
    } else if (field.name === 'peso') {
        const peso = parseFloat(value);
        field.setCustomValidity(
            peso < 30 || peso > 500 ? 'El peso debe estar entre 30 y 500 kilogramos.' : ''
        );
    } else if (!value) {
        field.setCustomValidity('Este campo es obligatorio.');
    } else {
        field.setCustomValidity('');
    }

    return field.reportValidity();
}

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
        if (!data.success) {
            throw new Error(data.error || 'Error desconocido');
        }

        return data;
    } catch (err) {
        console.error('Error al actualizar los datos:', err);
        return null;
    }
}

document.querySelectorAll('article > section').forEach((section) => {
    const input = section.querySelector('input:not([type="checkbox"]):not([type="file"])');
    const select = section.querySelector('select');
    const field = input || select;
    const buttons = section.querySelectorAll('button');

    if (!field || buttons.length < 2) {
        return;
    }

    const editBtn = buttons[0];
    const saveBtn = buttons[1];
    const cancelBtn = buttons[2];
    let savedValue = field.value;

    editBtn.addEventListener('click', () => {
        savedValue = field.value;
        if (field.tagName === 'SELECT') {
            field.disabled = false;
        } else {
            field.removeAttribute('readonly');
        }
        field.focus();
        saveBtn.hidden = false;
        cancelBtn.hidden = false;
    });

    cancelBtn.addEventListener('click', () => {
        field.value = savedValue;
        field.setCustomValidity('');
        if (field.tagName === 'SELECT') {
            field.disabled = true;
        } else {
            field.setAttribute('readonly', '');
        }
        saveBtn.hidden = true;
        cancelBtn.hidden = true;
    });

    saveBtn.addEventListener('click', async () => {
        if (field.name === 'correo') {
            await handleEmailChange(section, field, savedValue, saveBtn, cancelBtn);
            return;
        }

        if (!validateProfileField(field)) {
            return;
        }

        const data = await updateField(field.name, field.value);
        if (data) {
            savedValue = field.value;
        }

        if (field.tagName === 'SELECT') {
            field.disabled = true;
        } else {
            field.setAttribute('readonly', '');
        }
        saveBtn.hidden = true;
        cancelBtn.hidden = true;
    });
});

async function handleEmailChange(section, field, savedValue, saveBtn, cancelBtn) {
    const nuevoEmail = field.value.trim();
    emailChangeFlowToken = '';
    section.querySelector('.email-verify-row')?.remove();

    try {
        const fd = new FormData();
        fd.append('type', 'email_change');
        fd.append('nuevo_email', nuevoEmail);
        fd.append('csrf_token', csrfToken);

        const res = await fetch('assets/php/generarcodigo.php', {
            method: 'POST',
            body: fd
        });
        const data = await res.json();

        if (!data.success) {
            showEmailError(section, data.error || 'Error al enviar el codigo');
            return;
        }

        emailChangeFlowToken = data.flow_token || '';
    } catch {
        showEmailError(section, 'Error de conexion. Intentalo de nuevo.');
        return;
    }

    saveBtn.hidden = true;
    cancelBtn.hidden = true;

    const row = document.createElement('div');
    row.className = 'email-verify-row';
    row.style.cssText = 'display:flex;flex-direction:column;gap:8px;margin-top:8px;';
    row.innerHTML = `
        <p style="margin:0;font-size:0.85rem;color:#94a3b8;">
            Codigo enviado a <strong style="color:#f1f5f9;">${nuevoEmail}</strong>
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

    const codeInput = row.querySelector('.email-code-input');
    const codeError = row.querySelector('.email-code-error');
    const confirmBtn = row.querySelector('.email-verify-btn');
    const cancelVBtn = row.querySelector('.email-cancel-btn');

    codeInput.focus();

    confirmBtn.addEventListener('click', async () => {
        codeError.style.display = 'none';
        confirmBtn.disabled = true;
        confirmBtn.textContent = 'Verificando...';

        try {
            const fd = new FormData();
            fd.append('type', 'email_change');
            fd.append('codigo', codeInput.value.trim());
            fd.append('flow_token', emailChangeFlowToken);
            fd.append('csrf_token', csrfToken);

            const res = await fetch('assets/php/verificar_codigo.php', {
                method: 'POST',
                body: fd
            });
            const data = await res.json();

            if (data.success) {
                field.value = data.nuevo_email;
                field.setAttribute('readonly', '');
                emailChangeFlowToken = '';
                row.remove();
            } else {
                codeError.textContent = data.error || 'Codigo incorrecto';
                codeError.style.display = 'block';

                if (data.expired) {
                    row.remove();
                    field.value = savedValue;
                    field.setAttribute('readonly', '');
                    emailChangeFlowToken = '';
                    saveBtn.hidden = true;
                    cancelBtn.hidden = true;
                } else {
                    confirmBtn.disabled = false;
                    confirmBtn.textContent = 'Confirmar';
                }
            }
        } catch {
            codeError.textContent = 'Error de conexion. Intentalo de nuevo.';
            codeError.style.display = 'block';
            confirmBtn.disabled = false;
            confirmBtn.textContent = 'Confirmar';
        }
    });

    codeInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            confirmBtn.click();
        }
    });

    cancelVBtn.addEventListener('click', () => {
        field.value = savedValue;
        field.setAttribute('readonly', '');
        emailChangeFlowToken = '';
        row.remove();
        saveBtn.hidden = true;
        cancelBtn.hidden = true;
    });
}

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

const newsletterSection = document.querySelector('[name="quiere_newsletter"]')?.closest('section');
if (newsletterSection) {
    const output = newsletterSection.querySelector('output');
    const checkbox = newsletterSection.querySelector('[name="quiere_newsletter"]');
    const buttons = newsletterSection.querySelectorAll('button');
    const editBtn = buttons[0];
    const saveBtn = buttons[1];
    const cancelBtn = buttons[2];
    const labels = newsletterLabels(output);

    editBtn.addEventListener('click', () => {
        output.hidden = true;
        checkbox.hidden = false;
        saveBtn.hidden = false;
        cancelBtn.hidden = false;
    });

    cancelBtn.addEventListener('click', () => {
        checkbox.checked = isTruthyNewsletterLabel(output.textContent);
        output.hidden = false;
        checkbox.hidden = true;
        saveBtn.hidden = true;
        cancelBtn.hidden = true;
    });

    saveBtn.addEventListener('click', async () => {
        const data = await updateField('quiere_newsletter', checkbox.checked ? 1 : 0);
        if (data) {
            output.textContent = checkbox.checked ? labels.yes : labels.no;
        }
        output.hidden = false;
        checkbox.hidden = true;
        saveBtn.hidden = true;
        cancelBtn.hidden = true;
    });
}

const fotoInput = document.querySelector('input[name="foto_path"]');
const fotoEditBtn = document.querySelector('[data-edit="foto_path"]');
const fotoSaveBtn = document.querySelector('[data-save="foto_path"]');
const fotoCancelBtn = document.querySelector('[data-cancel="foto_path"]');
const fotoImg = document.querySelector('img[data-output="foto_path"]');

if (fotoInput && fotoEditBtn && fotoSaveBtn && fotoCancelBtn && fotoImg) {
    fotoEditBtn.addEventListener('click', () => {
        fotoInput.hidden = false;
        fotoSaveBtn.hidden = false;
        fotoCancelBtn.hidden = false;
        fotoInput.click();
    });

    fotoInput.addEventListener('change', async () => {
        if (!fotoInput.files.length) {
            return;
        }

        const data = await updateField('foto_path', fotoInput.files[0], true);
        if (data) {
            fotoImg.src = data.path + '?' + Date.now();
            fotoImg.hidden = false;
            document.querySelector('.js-avatar-fallback')?.remove();
            fotoInput.value = '';
            fotoInput.hidden = true;
            fotoSaveBtn.hidden = true;
            fotoCancelBtn.hidden = true;
        }
    });

    fotoCancelBtn.addEventListener('click', () => {
        fotoInput.value = '';
        fotoInput.hidden = true;
        fotoSaveBtn.hidden = true;
        fotoCancelBtn.hidden = true;
    });
}
