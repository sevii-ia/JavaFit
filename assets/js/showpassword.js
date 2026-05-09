/* Author: Vsevolod Zyabkin */

document.addEventListener("DOMContentLoaded", () => {
    const showLabel = window.UI_LABELS?.showPw ?? "Show password";
    const hideLabel = window.UI_LABELS?.hidePw ?? "Hide password";

    document.querySelectorAll(".show-pw-btn").forEach((toggle) => {
        const inputId = toggle.getAttribute("data-target");
        const input = inputId ? document.getElementById(inputId) : null;
        if (!input) return;

        const syncToggleLabel = () => {
            const isHidden = input.type === "password";
            toggle.textContent = isHidden ? showLabel : hideLabel;
            toggle.setAttribute("aria-pressed", String(!isHidden));
        };

        syncToggleLabel();

        toggle.addEventListener("click", () => {
            input.type = input.type === "password" ? "text" : "password";
            syncToggleLabel();
        });
    });
});
