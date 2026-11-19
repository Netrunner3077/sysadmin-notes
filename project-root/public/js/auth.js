(function () {
    "use strict";

    const authSection = document.querySelector(".auth-section");
    if (!authSection) return;

    for (const form of authSection.querySelectorAll(".form")) {
        const status = form.querySelector(".form-status");
        const submitButton = form.querySelector(".form-submit");

        form.addEventListener("submit", (event) => {
            event.preventDefault();
            status.textContent = "Форма работает в демо-режиме. Отправка на сервер появится после подключения PHP.";
            status.scrollIntoView({ block: "nearest" });
        });

        form.addEventListener("input", () => {
            if (status.textContent) status.textContent = "";
        });

        for (const field of form.querySelectorAll("input[aria-describedby]")) {
            const error = document.getElementById(field.getAttribute("aria-describedby"));
            let validateWhileEditing = false;

            function showError() {
                validateWhileEditing = true;
                const invalid = !field.validity.valid;
                if (invalid) {
                    field.setAttribute("aria-invalid", "true");
                } else {
                    field.removeAttribute("aria-invalid");
                }
                error.textContent = invalid ? error.dataset.message : "";
            }

            field.addEventListener("invalid", showError);
            field.addEventListener("change", showError);
            field.addEventListener("input", () => {
                if (validateWhileEditing) showError();
            });
        }

        submitButton.disabled = false;
    }

    for (const button of authSection.querySelectorAll(".form-toggle-password")) {
        const input = document.getElementById(button.getAttribute("aria-controls"));
        button.addEventListener("click", () => {
            const showPassword = input.type === "password";
            input.type = showPassword ? "text" : "password";
            button.setAttribute("aria-label", showPassword ? "Скрыть пароль" : "Показать пароль");
        });
        button.hidden = false;
    }

    const links = authSection.querySelectorAll(".auth-switch-link");
    function updateActiveTab() {
        const hash = window.location.hash === "#register" ? "#register" : "#login";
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

    window.addEventListener("hashchange", updateActiveTab);
    updateActiveTab();
    const scriptNote = authSection.querySelector(".auth-script-note");
    if (scriptNote) scriptNote.hidden = true;
})();
