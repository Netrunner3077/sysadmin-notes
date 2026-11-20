(function () {
    "use strict";

    const darkStyles = document.getElementById("dark-theme");
    if (!darkStyles) return;

    const storageKey = "sysadmin-notes-theme";
    const mediaByTheme = new Map([
        ["system", darkStyles.media],
        ["light", "not all"],
        ["dark", "all"]
    ]);

    function storedTheme() {
        try {
            return localStorage.getItem(storageKey);
        } catch {
            return null;
        }
    }

    function applyTheme(value) {
        const theme = mediaByTheme.has(value) ? value : "system";
        darkStyles.media = mediaByTheme.get(theme);
        return theme;
    }

    let select;

    function syncTheme() {
        const theme = applyTheme(storedTheme());
        if (select) select.value = theme;
    }

    // Применяем сохранённую тему до появления содержимого страницы.
    syncTheme();
    window.addEventListener("storage", (event) => {
        if (event.key === storageKey || event.key === null) syncTheme();
    });

    document.addEventListener("DOMContentLoaded", () => {
        select = document.getElementById("theme-select");
        if (!select) return;

        syncTheme();
        select.disabled = false;
        select.addEventListener("change", () => {
            const theme = applyTheme(select.value);
            try {
                localStorage.setItem(storageKey, theme);
            } catch {
                // Тема всё равно применена к открытой странице.
            }
        });
    });
})();
