document.addEventListener("DOMContentLoaded", () => {
    const passwordFields = [
        "password",
        "new-password",
        "confirm-password"
    ];

    // Agregar botones de mostrar/ocultar contraseña
    passwordFields.forEach(id => {
        const input = document.getElementById(id);
        if (!input) return;

        // Crear botón de toggle
        const toggle = document.createElement("button");
        toggle.type = "button";
        toggle.innerText = "Mostrar contraseña";
        toggle.style.marginLeft = "8px";
        toggle.style.cursor = "pointer";

        // Añadir evento al botón
        toggle.addEventListener("click", () => {
            input.type = input.type === "password" ? "text" : "password";
            toggle.innerText = input.type === "password" ? "Mostrar contraseña" : "Ocultar contraseña";
        });

        input.after(toggle);
    });
});
