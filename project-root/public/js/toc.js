(function () {
    "use strict";

    const toc = document.querySelector(".toc");
    if (!toc) return;

    const layout = toc.closest(".chapter-layout");
    const chapter = layout.querySelector(".chapter-content");
    const header = document.querySelector(".site-header");
    const linksBySection = new Map();

    for (const link of toc.querySelectorAll(".toc-link")) {
        const href = link.getAttribute("href");
        if (!href || !href.startsWith("#")) continue;

        const section = document.getElementById(href.slice(1));
        if (section && chapter.contains(section)) linksBySection.set(section, link);
    }

    const sections = [...chapter.querySelectorAll(".section[id]")].filter(section => linksBySection.has(section));
    if (!sections.length) return;

    let activeLink;
    let updatePending = false;

    function updateActiveLink() {
        updatePending = false;

        const viewport = document.documentElement;
        const headerBottom = header ? header.getBoundingClientRect().bottom : 0;
        const readingLine = Math.min(viewport.clientHeight, Math.max(headerBottom + 24, viewport.clientHeight / 3));
        const atBottom = window.scrollY > 0 && window.scrollY + viewport.clientHeight >= viewport.scrollHeight - 1;
        let activeSection;

        if (atBottom) {
            activeSection = sections[sections.length - 1];
        } else {
            for (const section of sections) {
                if (section.getBoundingClientRect().top > readingLine) break;
                activeSection = section;
            }
        }

        const nextLink = linksBySection.get(activeSection);
        if (nextLink === activeLink) return;

        if (activeLink) {
            activeLink.classList.remove("is-active");
            activeLink.removeAttribute("aria-current");
        }
        if (nextLink) {
            nextLink.classList.add("is-active");
            nextLink.setAttribute("aria-current", "location");
        }
        activeLink = nextLink;
    }

    function scheduleUpdate() {
        if (updatePending) return;

        updatePending = true;
        window.requestAnimationFrame(updateActiveLink);
    }

    const openButton = document.querySelector(".toc-toggle-btn");
    const closeButton = toc.querySelector(".toc-close");
    const drawer = document.querySelector("#toc-drawer");
    const mobileLayout = window.matchMedia("(max-width: 1024px)");

    if (typeof drawer.showModal === "function") {
        function syncDrawer() {
            const focused = document.activeElement;
            if (mobileLayout.matches) {
                openButton.hidden = false;
                if (toc.contains(focused)) openButton.focus({ preventScroll: true });
                drawer.append(toc);
                closeButton.hidden = false;
            } else {
                if (drawer.open) drawer.close();
                closeButton.hidden = true;
                layout.prepend(toc);
                if (focused.matches(".toc-link") && toc.contains(focused)) {
                    focused.focus({ preventScroll: true });
                } else if (focused === openButton || focused === closeButton) {
                    (activeLink || linksBySection.get(sections[0])).focus({ preventScroll: true });
                }
                openButton.hidden = true;
            }
            scheduleUpdate();
        }

        openButton.addEventListener("click", () => {
            drawer.showModal();
            openButton.setAttribute("aria-expanded", "true");
            closeButton.focus({ preventScroll: true });
        });

        drawer.addEventListener("close", () => {
            openButton.setAttribute("aria-expanded", String(drawer.open));
        });

        closeButton.addEventListener("click", () => drawer.close());

        drawer.addEventListener("click", (event) => {
            if (event.target !== drawer) return;
            const bounds = drawer.getBoundingClientRect();
            if (event.clientX < bounds.left || event.clientX >= bounds.right ||
                event.clientY < bounds.top || event.clientY >= bounds.bottom) {
                drawer.close();
            }
        });

        toc.addEventListener("click", (event) => {
            if (!drawer.open || event.defaultPrevented || event.button !== 0 ||
                event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;

            const link = event.target.closest(".toc-link");
            if (!link) return;

            const section = document.getElementById(link.hash.slice(1));
            if (linksBySection.get(section) !== link) return;

            drawer.close();
            section.focus({ preventScroll: true });
        });

        mobileLayout.addEventListener("change", syncDrawer);
        syncDrawer();
    }

    window.addEventListener("scroll", scheduleUpdate, { passive: true });
    window.addEventListener("resize", scheduleUpdate);
    window.addEventListener("hashchange", scheduleUpdate);
    window.addEventListener("pageshow", scheduleUpdate);
    scheduleUpdate();
})();
