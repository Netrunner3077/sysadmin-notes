(function () {
    "use strict";

    const authSection = document.querySelector(".auth-section");
    if (!authSection) return;

    const panels = [...authSection.querySelectorAll(".auth-panel")];
    const links = [...authSection.querySelectorAll(".auth-switch-link")];

    function activeHash() {
        return window.location.hash === "#register" ? "#register" : "#login";
    }

    function updatePanels() {
        const hash = activeHash();

        for (const panel of panels) {
            panel.hidden = "#" + panel.id !== hash;
        }

        for (const link of links) {
            const active = link.hash === hash;
            link.classList.toggle("is-active", active);
            if (active) {
                link.setAttribute("aria-current", "location");
            } else {
                link.removeAttribute("aria-current");
            }
        }
    }

    window.addEventListener("hashchange", updatePanels);
    updatePanels();

    for (const button of authSection.querySelectorAll(".form-toggle-password")) {
        const input = document.getElementById(button.getAttribute("aria-controls"));
        if (!input) continue;

        button.hidden = false;
        button.addEventListener("click", () => {
            const showPassword = input.type === "password";
            input.type = showPassword ? "text" : "password";
            button.setAttribute("aria-label", showPassword ? "Скрыть пароль" : "Показать пароль");
        });
    }
})();
