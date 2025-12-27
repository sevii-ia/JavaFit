document.addEventListener('DOMContentLoaded', () => {
    // Obtener referencias a los campos del formulario
    const fechaNacimientoInput = document.getElementById('fecha-nacimiento');
    const alturaInput = document.getElementById('altura');
    const pesoInput = document.getElementById('peso');

    // Validar fecha de nacimiento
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

    // Validar altura
    alturaInput.addEventListener('input', () => {
        const altura = parseFloat(alturaInput.value);
        if (altura <= 0 || altura > 3.00) {
            alturaInput.setCustomValidity('La altura debe estar entre 0 y 3.00 metros.');
        } else {
            alturaInput.setCustomValidity('');
        }
    });

    // Validar peso
    pesoInput.addEventListener('input', () => {
        const peso = parseFloat(pesoInput.value);
        if (peso <= 0 || peso > 500) {
            pesoInput.setCustomValidity('El peso debe estar entre 0 y 500 kilogramos.');
        } else {
            pesoInput.setCustomValidity('');
        }
    });
});