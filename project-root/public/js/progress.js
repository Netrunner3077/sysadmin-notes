(function () {
    "use strict";

    const bar = document.querySelector("[data-reading-progress]");
    if (!bar) return;

    let pending = false;

    function update() {
        pending = false;
        const root = document.documentElement;
        const total = root.scrollHeight - window.innerHeight;
        const progress = total > 0
            ? Math.min(100, Math.max(0, (window.scrollY / total) * 100))
            : 0;

        bar.value = progress;
    }

    function schedule() {
        if (pending) return;
        pending = true;
        window.requestAnimationFrame(update);
    }

    window.addEventListener("scroll", schedule, { passive: true });
    window.addEventListener("resize", schedule);
    window.addEventListener("pageshow", schedule);
    schedule();
})();
