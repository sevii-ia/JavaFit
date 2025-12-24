// Escuchamos el evento 'blur' en el campo de correo
document.getElementById('correo').addEventListener('blur', function() {
    const email = this.value; // Obtenemos el valor del input

    if (email) { // Si hay algún valor
        // Enviamos el correo al backend usando fetch
        fetch('assets/php/sendmail.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({ correo: email }),
        })
        .then(response => response.text()) // Obtenemos la respuesta como texto
        .then(data => {
            console.log(data); // Para depuración
            alert('Si el correo está registrado, se enviará un código de verificación.');
        })
        .catch(error => {
            console.error('Error:', error); // Manejo de errores
        });
    }
});