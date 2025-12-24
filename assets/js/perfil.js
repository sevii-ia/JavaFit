// Recorremos cada sección dentro del artículo
document.querySelectorAll('article > section').forEach(section => {
    const output = section.querySelector('output');         // Elemento que muestra el valor
    const input = section.querySelector('input');           // Campo de edición
    const buttons = section.querySelectorAll('button');     // Botones de acción

        // Si no hay input o hay menos de las botones requeridos, salimos
    if (!input || buttons.length < 2) return;

    const editBtn = buttons[0];   // Cambiar
    const saveBtn = buttons[1];   // Guardar
    const cancelBtn = buttons[2]; // Cancelar

    editBtn.addEventListener('click', () => {
        if (output) output.hidden = true;   // Ocultar el texto
        input.hidden = false;               // Mostrar el input
        saveBtn.hidden = false;             // Mostrar "Guardar"
        cancelBtn.hidden = false;           // Mostrar "Cancelar"

        // Si no es tipo file, copiamos el texto al input
        if (input.type !== 'file') {
            input.value = output.textContent.trim();
        }

        input.focus(); // Poner el foco en el input
    });

    // Click en "Cancelar"
    cancelBtn.addEventListener('click', () => {
        if (output) output.hidden = false; // Mostrar de nuevo el texto
        input.hidden = true;               // Ocultar input
        saveBtn.hidden = true;             // Ocultar botones
        cancelBtn.hidden = true;
    });

    // Click en "Guardar"
    saveBtn.addEventListener('click', () => {

        // Actualizamos el valor mostrado (si no es file)
        if (output && input.type !== 'file') {
            output.textContent = input.value;
        }

        // Enviar datos al backend
        fetch('assets/php/cambiardatos.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                field: input.name, // Nombre del campo
                value: input.value // Nuevo valor
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Datos actualizados correctamente');
            } else {
                console.error('Error al actualizar los datos:', data.error);
            }
        })
        .catch(error => {
            console.error('Error en la solicitud:', error);
        });

        // Restauramos la vista inicial
        if (output) output.hidden = false;
        input.hidden = true;
        saveBtn.hidden = true;
        cancelBtn.hidden = true;
    });
});