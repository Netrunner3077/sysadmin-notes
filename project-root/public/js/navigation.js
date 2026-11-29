(function () {
    "use strict";

    const header = document.querySelector(".site-header");
    const burger = header.querySelector(".burger");
    const navigation = header.querySelector("#main-nav");
    const moreButton = navigation.querySelector(".nav-link-dropdown");
    const moreLinks = navigation.querySelector("#more-links");
    const moreItem = moreButton.closest(".nav-item-dropdown");
    const mobileLayout = window.matchMedia("(max-width: 1024px)");

    function updateHeaderHeight() {
        const height = Math.ceil(header.getBoundingClientRect().height);
        document.documentElement.style.setProperty("--site-header-height", height + "px");
    }

    function setExpanded(button, panel, expanded) {
        button.setAttribute("aria-expanded", String(expanded));
        panel.hidden = !expanded;
    }

    function closeMore() {
        if (moreLinks.contains(document.activeElement)) moreButton.focus();
        setExpanded(moreButton, moreLinks, false);
    }

    function closeNavigation() {
        if (navigation.contains(document.activeElement)) burger.focus();
        closeMore();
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
            closeMore();
        }
    }

    burger.addEventListener("click", () => {
        if (navigation.hidden) {
            setExpanded(burger, navigation, true);
        } else {
            closeNavigation();
        }
    });

    moreButton.addEventListener("click", () => {
        setExpanded(moreButton, moreLinks, moreLinks.hidden);
    });

    header.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") return;

        if (!moreLinks.hidden) {
            moreButton.focus();
            closeMore();
        } else if (mobileLayout.matches && !navigation.hidden) {
            burger.focus();
            closeNavigation();
        } else {
            return;
        }
        event.preventDefault();
    });

    document.addEventListener("click", (event) => {
        if (!moreItem.contains(event.target)) closeMore();
        if (mobileLayout.matches && !header.contains(event.target)) closeNavigation();
    });

    header.addEventListener("focusout", (event) => {
        if (!event.relatedTarget) return;
        if (!moreItem.contains(event.relatedTarget)) {
            setExpanded(moreButton, moreLinks, false);
        }
        if (mobileLayout.matches && !header.contains(event.relatedTarget)) {
            setExpanded(burger, navigation, false);
        }
    });

    mobileLayout.addEventListener("change", syncLayout);
    header.classList.add("nav-enhanced");
    moreButton.hidden = false;
    syncLayout();
    updateHeaderHeight();
    if ("ResizeObserver" in window) {
        new ResizeObserver(updateHeaderHeight).observe(header);
    }
})();
