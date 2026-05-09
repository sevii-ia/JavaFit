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
    const row = section.querySelector('.email-verify-row');
    const verifyAddress = row?.querySelector('.email-verify-address');
    const codeInput = row?.querySelector('.email-code-input');
    const codeError = row?.querySelector('.email-code-error');
    const confirmBtn = row?.querySelector('.email-verify-btn');
    const cancelVBtn = row?.querySelector('.email-cancel-btn');
    const sendError = section.querySelector('.email-send-error');

    if (!row || !verifyAddress || !codeInput || !codeError || !confirmBtn || !cancelVBtn || !sendError) {
        return;
    }

    row.hidden = true;
    codeInput.value = '';
    codeError.textContent = '';
    codeError.hidden = true;
    sendError.textContent = '';
    sendError.hidden = true;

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
    verifyAddress.textContent = nuevoEmail;
    row.hidden = false;
    codeInput.focus();

    confirmBtn.onclick = async () => {
        codeError.hidden = true;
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
                row.hidden = true;
                codeInput.value = '';
            } else {
                codeError.textContent = data.error || 'Codigo incorrecto';
                codeError.hidden = false;

                if (data.expired) {
                    row.hidden = true;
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
            codeError.hidden = false;
            confirmBtn.disabled = false;
            confirmBtn.textContent = 'Confirmar';
        }
    };

    codeInput.onkeydown = (e) => {
        if (e.key === 'Enter') {
            confirmBtn.click();
        }
    };

    cancelVBtn.onclick = () => {
        field.value = savedValue;
        field.setAttribute('readonly', '');
        emailChangeFlowToken = '';
        row.hidden = true;
        codeInput.value = '';
        saveBtn.hidden = true;
        cancelBtn.hidden = true;
    };
}

function showEmailError(section, msg) {
    const err = section.querySelector('.email-send-error');
    if (!err) return;
    err.textContent = msg;
    err.hidden = false;
    setTimeout(() => {
        err.hidden = true;
        err.textContent = '';
    }, 5000);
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
