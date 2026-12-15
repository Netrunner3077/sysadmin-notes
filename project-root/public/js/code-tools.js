(function () {
    "use strict";

    const blocks = document.querySelectorAll("pre.code-block");
    if (!blocks.length) return;

    const copyIcon = '<svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>';
    const checkIcon = '<svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>';

    function fallbackCopy(text) {
        const area = document.createElement("textarea");
        area.value = text;
        area.setAttribute("readonly", "");
        area.style.position = "fixed";
        area.style.opacity = "0";
        document.body.append(area);
        area.select();
        const copied = document.execCommand("copy");
        area.remove();
        if (!copied) throw new Error("copy failed");
    }

    async function copyText(text) {
        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text);
            return;
        }

        fallbackCopy(text);
    }

    for (const block of blocks) {
        const wrapper = document.createElement("div");
        wrapper.className = "code-wrapper";
        block.before(wrapper);
        wrapper.append(block);

        const button = document.createElement("button");
        button.type = "button";
        button.className = "code-copy";
        button.setAttribute("aria-label", "Скопировать код");
        button.innerHTML = copyIcon;
        wrapper.append(button);

        let timer = 0;

        button.addEventListener("click", async () => {
            const code = block.querySelector("code");
            const text = code ? code.innerText : block.innerText;

            try {
                await copyText(text);
                button.classList.add("is-copied");
                button.innerHTML = checkIcon;
                button.setAttribute("aria-label", "Код скопирован");
                window.clearTimeout(timer);
                timer = window.setTimeout(() => {
                    button.classList.remove("is-copied");
                    button.innerHTML = copyIcon;
                    button.setAttribute("aria-label", "Скопировать код");
                }, 2000);
            } catch {
                button.setAttribute("aria-label", "Не удалось скопировать");
            }
        });
    }
})();
