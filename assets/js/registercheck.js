/* Author: Vsevolod Zyabkin */

document.addEventListener('DOMContentLoaded', () => {
    const fechaNacimientoInput = document.querySelector('[name="fecha-nacimiento"]');
    const alturaInput = document.querySelector('[name="altura"]');
    const pesoInput = document.querySelector('[name="peso"]');

    fechaNacimientoInput.addEventListener('input', () => {
        const currentDate = new Date();

        const minDate = new Date();
        minDate.setFullYear(currentDate.getFullYear() - 120);

        const maxDate = new Date();
        maxDate.setFullYear(currentDate.getFullYear() - 14);

        const inputDate = new Date(fechaNacimientoInput.value);

        if (inputDate > currentDate) {
            fechaNacimientoInput.setCustomValidity('La fecha no puede ser en el futuro.');
        } else if (inputDate > maxDate) {
            fechaNacimientoInput.setCustomValidity('Debes tener al menos 14 años.');
        } else if (inputDate < minDate) {
            fechaNacimientoInput.setCustomValidity('La edad máxima permitida es 120 años.');
        } else {
            fechaNacimientoInput.setCustomValidity('');
        }
    });

    alturaInput.addEventListener('input', () => {
        const altura = parseFloat(alturaInput.value);
        if (altura < 50 || altura > 300) {
            alturaInput.setCustomValidity('La altura debe estar entre 50 y 300 centímetros.');
        } else {
            alturaInput.setCustomValidity('');
        }
    });

    pesoInput.addEventListener('input', () => {
        const peso = parseFloat(pesoInput.value);
        if (peso < 30 || peso > 650) {
            pesoInput.setCustomValidity('El peso debe estar entre 30 y 650 kilogramos.');
        } else {
            pesoInput.setCustomValidity('');
        }
    });
});