/* Author: Vsevolod Zyabkin */

document.addEventListener('DOMContentLoaded', () => {
    const fechaNacimientoInput = document.querySelector('[name="fecha-nacimiento"]');
    const alturaInput = document.querySelector('[name="altura"]');
    const pesoInput = document.querySelector('[name="peso"]');

    fechaNacimientoInput.addEventListener('input', () => {
        const currentDate = new Date();
        const minDate = new Date();
        minDate.setFullYear(currentDate.getFullYear() - 120);
        const inputDate = new Date(fechaNacimientoInput.value);

        if (inputDate > currentDate || inputDate < minDate) {
            fechaNacimientoInput.setCustomValidity(`La fecha debe estar entre ${minDate.toISOString().split('T')[0]} y ${currentDate.toISOString().split('T')[0]}`);
        } else {
            fechaNacimientoInput.setCustomValidity('');
        }
    });

    alturaInput.addEventListener('input', () => {
        const altura = parseFloat(alturaInput.value);
        if (altura <= 0 || altura > 300) {
            alturaInput.setCustomValidity('La altura debe estar entre 0 y 300 metros.');
        } else {
            alturaInput.setCustomValidity('');
        }
    });

    pesoInput.addEventListener('input', () => {
        const peso = parseFloat(pesoInput.value);
        if (peso <= 0 || peso > 200) {
            pesoInput.setCustomValidity('El peso debe estar entre 0 y 200 kilogramos.');
        } else {
            pesoInput.setCustomValidity('');
        }
    });
});