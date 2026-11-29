(function () {
    "use strict";

    if (typeof window.IntersectionObserver !== "function") return;

    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
    if (reducedMotion.matches) return;

    const selector = ".hero, .section";
    const pending = new Set(document.querySelectorAll(selector));
    if (!pending.size) return;

    const root = document.documentElement;
    const footer = document.querySelector(".site-footer");

    function reveal(element, animate) {
        if (!animate) element.classList.remove("is-entering");
        if (!pending.delete(element)) return;

        observer.unobserve(element);
        element.classList.add("is-visible");
        if (animate) element.classList.add("is-entering");
        if (!pending.size) observer.disconnect();
    }

    const observer = new IntersectionObserver((entries) => {
        const entering = entries.filter(entry => entry.isIntersecting);
        if (!entering.length) return;

        // A jump past a section can skip its intersection entirely.
        const passed = [...pending].filter(element => element.getBoundingClientRect().bottom <= 0);
        for (const element of passed) reveal(element, false);
        for (const entry of entering) {
            if (entry.target === footer) {
                observer.unobserve(footer);
            } else if (pending.has(entry.target)) {
                reveal(entry.target, true);
            }
        }
    });

    function revealDestination(element) {
        const section = element?.closest(selector);
        if (section) reveal(section, false);
    }

    function revealHashTarget() {
        revealDestination(document.querySelector(":target"));
    }

    for (const element of pending) observer.observe(element);
    // Observe the footer so End can reveal skipped sections on short screens.
    if (footer) observer.observe(footer);
    revealHashTarget();
    revealDestination(document.activeElement);
    root.classList.add("js-animate");

    document.addEventListener("focusin", event => revealDestination(event.target));
    document.addEventListener("animationend", (event) => {
        if (event.animationName === "section-fade-in-up") event.target.classList.remove("is-entering");
    });
    window.addEventListener("hashchange", revealHashTarget);
    reducedMotion.addEventListener("change", () => {
        if (!reducedMotion.matches) return;
        root.classList.remove("js-animate");
        observer.disconnect();
        pending.clear();
    });
})();
