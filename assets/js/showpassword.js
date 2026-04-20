/* Author: Vsevolod Zyabkin */

document.addEventListener("DOMContentLoaded", () => {
    const showLabel = window.UI_LABELS?.showPw ?? "Show password";
    const hideLabel = window.UI_LABELS?.hidePw ?? "Hide password";

    const passwordFields = [
        "password",
        "new-password",
        "confirm-password"
    ];

    passwordFields.forEach(name => {
        const input = document.querySelector(`[name="${name}"]`);
        if (!input) return;

        const wrapper = document.createElement("div");
        wrapper.className = "pw-field-wrapper";

        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(input);

        const toggle = document.createElement("button");
        toggle.type = "button";
        toggle.textContent = showLabel;
        toggle.className = "show-pw-btn";

        wrapper.appendChild(toggle);

        toggle.addEventListener("click", () => {
            const isHidden = input.type === "password";
            input.type = isHidden ? "text" : "password";
            toggle.textContent = isHidden ? hideLabel : showLabel;
        });
    });
});
