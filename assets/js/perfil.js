document.querySelectorAll('article > section').forEach(section => {
    const output = section.querySelector('output');
    const input = section.querySelector('input');
    const buttons = section.querySelectorAll('button');

    if (!input || buttons.length < 2) return;

    const editBtn = buttons[0];   // Cambiar
    const saveBtn = buttons[1];   // Guardar
    const cancelBtn = buttons[2]; // Cancelar

    editBtn.addEventListener('click', () => {
        if (output) output.hidden = true;
        input.hidden = false;
        saveBtn.hidden = false;
        cancelBtn.hidden = false;

        if (input.type !== 'file') {
            input.value = output.textContent.trim();
        }

        input.focus();
    });

    cancelBtn.addEventListener('click', () => {
        if (output) output.hidden = false;
        input.hidden = true;
        saveBtn.hidden = true;
        cancelBtn.hidden = true;
    });

    saveBtn.addEventListener('click', () => {
        if (output && input.type !== 'file') {
            output.textContent = input.value;
        }

        if (output) output.hidden = false;
        input.hidden = true;
        saveBtn.hidden = true;
        cancelBtn.hidden = true;

        //fetch('/update-profile', { ... }) for backend
    });
});