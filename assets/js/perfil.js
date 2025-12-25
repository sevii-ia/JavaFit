const article = document.querySelector('article');
const userId = article.dataset.userId;

// Función genérica para actualizar datos
async function updateField(field, value, isFile = false) {
    try {
        let response;
        if (isFile) {
            const formData = new FormData();
            formData.append('user_id', userId);
            formData.append(field, value);
            response = await fetch('assets/php/cambiardatos.php', {
                method: 'POST',
                body: formData
            });
        } else {
            const body = { user_id: userId };
            body[field] = value; // Dynamically add the field as a key
            response = await fetch('assets/php/cambiardatos.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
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

// Recorrer todas las secciones
document.querySelectorAll('article > section').forEach(section => {
    const output = section.querySelector('output');
    const input = section.querySelector('input, select');
    const buttons = section.querySelectorAll('button');
    if (!input || buttons.length < 2) return;

    const editBtn = buttons[0];
    const saveBtn = buttons[1];
    const cancelBtn = buttons[2];

    editBtn.addEventListener('click', () => {
        if (output) output.hidden = true;
        input.hidden = false;
        saveBtn.hidden = false;
        cancelBtn.hidden = false;

        if (input.tagName !== 'SELECT' && input.type !== 'file' && input.type !== 'checkbox') {
            input.value = output.textContent.trim();
        }

        if (input.type !== 'file') input.focus();
    });

    cancelBtn.addEventListener('click', () => {
        if (output) output.hidden = false;
        input.hidden = true;
        saveBtn.hidden = true;
        cancelBtn.hidden = true;

        // Restaurar checkbox
        if (input.type === 'checkbox') {
            input.checked = output.textContent.trim() === 'Sí';
        }
    });

    saveBtn.addEventListener('click', async () => {
        if (input.type === 'file') return; // La foto se maneja aparte

        const value = input.type === 'checkbox' ? (input.checked ? 1 : 0) :
                      input.tagName === 'SELECT' ? input.value : input.value;

        const data = await updateField(input.name, value);

        if (data) {
            if (output) {
                if (input.type === 'checkbox') output.textContent = input.checked ? 'Sí' : 'No';
                else if (input.tagName === 'SELECT') output.textContent = input.options[input.selectedIndex].text;
                else output.textContent = input.value;
            }
        }

        if (output) output.hidden = false;
        input.hidden = true;
        saveBtn.hidden = true;
        cancelBtn.hidden = true;
    });
});

// Manejar checkbox newsletter específicamente
const newsletterCheckbox = document.querySelector('[name="quiere_newsletter"]');
if (newsletterCheckbox) {
    const saveBtn = newsletterCheckbox.closest('section').querySelector('button:nth-of-type(2)');
    const cancelBtn = newsletterCheckbox.closest('section').querySelector('button:nth-of-type(3)');

    newsletterCheckbox.addEventListener('change', () => {
        saveBtn.hidden = false;
        cancelBtn.hidden = false;
    });
}

// Manejar foto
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
        if (!fotoInput.files.length) return;
        const file = fotoInput.files[0];
        const data = await updateField('foto_path', file, true);
        if (data) {
            fotoImg.src = data.path + '?' + new Date().getTime();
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
