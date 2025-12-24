//Cargar el contenido del header desde un archivo externo
document.addEventListener("DOMContentLoaded", () => {
  fetch("header.php")
    .then(response => response.text())
    .then(data => {
      document.querySelector("header").innerHTML = data;
    });
});