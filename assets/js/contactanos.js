document.querySelector('.contactForm').addEventListener('submit', function(e){
    e.preventDefault();
    let formData = new FormData(this);

    // Enviar los datos del formulario al servidor
    fetch('assets/php/contactanos.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        document.querySelector('.response').innerText = data;
    });
});