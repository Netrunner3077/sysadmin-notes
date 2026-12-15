(function () {
    "use strict";

    const form = document.querySelector(".settings-form");
    if (!form) return;

    const input = form.querySelector('input[type="file"][name="avatar"]');
    let preview = form.querySelector("[data-avatar-preview]");
    if (!input || !preview) return;

    let objectUrl = "";

    input.addEventListener("change", () => {
        const file = input.files && input.files[0];
        if (!file || !file.type.startsWith("image/")) return;

        if (objectUrl) URL.revokeObjectURL(objectUrl);
        objectUrl = URL.createObjectURL(file);

        if (preview.tagName === "IMG") {
            preview.src = objectUrl;
            return;
        }

        const image = document.createElement("img");
        image.className = "avatar-preview";
        image.src = objectUrl;
        image.alt = "Предпросмотр аватара";
        image.width = 96;
        image.height = 96;
        image.decoding = "async";
        image.setAttribute("data-avatar-preview", "");
        preview.replaceWith(image);
        preview = image;
    });

    window.addEventListener("pagehide", () => {
        if (objectUrl) URL.revokeObjectURL(objectUrl);
    });
})();
