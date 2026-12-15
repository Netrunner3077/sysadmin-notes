(function () {
    "use strict";

    const gallery = document.querySelector("[data-gallery]");
    if (!gallery) return;

    const tabs = document.querySelector("[data-gallery-tabs]");
    const items = [...gallery.querySelectorAll("[data-category]")];
    const lightbox = document.getElementById("gallery-lightbox");
    const lightboxImage = lightbox ? lightbox.querySelector("[data-gallery-image]") : null;
    const lightboxTitle = lightbox ? lightbox.querySelector("[data-gallery-title]") : null;
    const lightboxText = lightbox ? lightbox.querySelector("[data-gallery-description]") : null;

    if (tabs) {
        tabs.hidden = false;

        for (const tab of tabs.querySelectorAll("[data-gallery-filter]")) {
            tab.addEventListener("click", () => {
                const filter = tab.getAttribute("data-gallery-filter") || "all";

                for (const other of tabs.querySelectorAll("[data-gallery-filter]")) {
                    const active = other === tab;
                    other.classList.toggle("is-active", active);
                    other.setAttribute("aria-pressed", String(active));
                }

                for (const item of items) {
                    item.hidden = filter !== "all" && item.getAttribute("data-category") !== filter;
                }
            });
        }
    }

    if (!lightbox || !lightboxImage || !lightboxTitle || !lightboxText) return;

    function openLightbox(trigger) {
        const source = trigger.getAttribute("data-src") || "";
        const image = trigger.querySelector("img");
        lightboxImage.src = source;
        lightboxImage.alt = image ? image.alt : "";
        lightboxTitle.textContent = trigger.getAttribute("data-title") || "";
        lightboxText.textContent = trigger.getAttribute("data-description") || "";

        if (typeof lightbox.showModal === "function") {
            lightbox.showModal();
        } else {
            lightbox.setAttribute("open", "");
        }
    }

    gallery.addEventListener("click", (event) => {
        const trigger = event.target.closest("[data-gallery-open]");
        if (!trigger) return;
        openLightbox(trigger);
    });

    const closeButton = lightbox.querySelector("[data-gallery-close]");
    if (closeButton) {
        closeButton.addEventListener("click", () => lightbox.close());
    }

    lightbox.addEventListener("click", (event) => {
        if (event.target !== lightbox) return;
        lightbox.close();
    });
})();
