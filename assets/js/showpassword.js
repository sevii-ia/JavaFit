/* Author: Vsevolod Zyabkin */

document.addEventListener("DOMContentLoaded", () => {
    const passwordFields = [
        "password",
        "new-password",
        "confirm-password"
    ];

    // Agregar botones de mostrar/ocultar para cada campo de contraseña
    passwordFields.forEach(name => {
        const input = document.querySelector(`[name="${name}"]`);
        if (!input) return;

        const toggle = document.createElement("button");
        toggle.type = "button";
        toggle.innerText = "Mostrar contraseña";
        toggle.style.marginLeft = "8px";
        toggle.style.cursor = "pointer";

        toggle.addEventListener("click", () => {
            input.type = input.type === "password" ? "text" : "password";
            toggle.innerText = input.type === "password" ? "Mostrar contraseña" : "Ocultar contraseña";
        });

        input.after(toggle);
    });
});
