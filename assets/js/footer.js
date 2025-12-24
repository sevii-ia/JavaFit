// Cargar el contenido del footer desde un archivo externo
document.addEventListener("DOMContentLoaded", () => {
  fetch("footer.html")
    .then(response => response.text())
    .then(data => {
      const footer = document.querySelector("footer");
      footer.innerHTML = data;

      // Actualizar el año automáticamente
      const year = footer.querySelector(".year");
      if (year) {
        year.textContent = new Date().getFullYear();
      }
    });
});
