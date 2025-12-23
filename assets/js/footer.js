document.addEventListener("DOMContentLoaded", () => {
  fetch("../../footer.html")
    .then(response => response.text())
    .then(data => {
      const footer = document.querySelector("footer");
      footer.innerHTML = data;

      //year update
      const year = footer.querySelector(".year");
      if (year) {
        year.textContent = new Date().getFullYear();
      }
    });
});
