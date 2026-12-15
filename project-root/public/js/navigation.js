(function () {
    "use strict";

    const header = document.querySelector(".site-header");
    const burger = header.querySelector(".burger");
    const navigation = header.querySelector("#main-nav");
    const mobileLayout = window.matchMedia("(max-width: 1024px)");
    const dropdowns = [...navigation.querySelectorAll(".nav-item-dropdown")]
        .map(item => {
            const button = item.querySelector("[aria-controls]");
            const panelId = button ? button.getAttribute("aria-controls") : "";
            const panel = panelId ? document.getElementById(panelId) : null;

            return button && panel ? { item, button, panel } : null;
        })
        .filter(Boolean);

    function updateHeaderHeight() {
        const height = Math.ceil(header.getBoundingClientRect().height);
        document.documentElement.style.setProperty("--site-header-height", height + "px");
    }

    function setExpanded(button, panel, expanded) {
        button.setAttribute("aria-expanded", String(expanded));
        panel.hidden = !expanded;
    }

    function closeDropdown(dropdown) {
        setExpanded(dropdown.button, dropdown.panel, false);
    }

    function closeDropdowns(except = null) {
        for (const dropdown of dropdowns) {
            if (dropdown !== except) closeDropdown(dropdown);
        }
    }

    function closeNavigation() {
        if (navigation.contains(document.activeElement)) burger.focus();
        closeDropdowns();
        setExpanded(burger, navigation, false);
    }

    function syncLayout() {
        if (mobileLayout.matches) {
            burger.hidden = false;
            closeNavigation();
        } else {
            setExpanded(burger, navigation, true);
            if (document.activeElement === burger) navigation.querySelector("a").focus();
            burger.hidden = true;
            closeDropdowns();
        }
    }

    burger.addEventListener("click", () => {
        if (navigation.hidden) {
            setExpanded(burger, navigation, true);
        } else {
            closeNavigation();
        }
    });

    for (const dropdown of dropdowns) {
        dropdown.button.addEventListener("click", () => {
            const willOpen = dropdown.panel.hidden;
            closeDropdowns(dropdown);
            setExpanded(dropdown.button, dropdown.panel, willOpen);
        });
    }

    header.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") return;

        const openDropdown = dropdowns.find(dropdown => !dropdown.panel.hidden);

        if (openDropdown) {
            openDropdown.button.focus();
            closeDropdown(openDropdown);
        } else if (mobileLayout.matches && !navigation.hidden) {
            burger.focus();
            closeNavigation();
        } else {
            return;
        }
        event.preventDefault();
    });

    document.addEventListener("click", (event) => {
        for (const dropdown of dropdowns) {
            if (!dropdown.item.contains(event.target)) closeDropdown(dropdown);
        }
        if (mobileLayout.matches && !header.contains(event.target)) closeNavigation();
    });

    header.addEventListener("focusout", (event) => {
        if (!event.relatedTarget) return;
        for (const dropdown of dropdowns) {
            if (!dropdown.item.contains(event.relatedTarget)) closeDropdown(dropdown);
        }
        if (mobileLayout.matches && !header.contains(event.relatedTarget)) {
            setExpanded(burger, navigation, false);
        }
    });

    mobileLayout.addEventListener("change", syncLayout);
    header.classList.add("nav-enhanced");
    for (const dropdown of dropdowns) dropdown.button.hidden = false;
    syncLayout();
    updateHeaderHeight();
    if ("ResizeObserver" in window) {
        new ResizeObserver(updateHeaderHeight).observe(header);
    }
})();
