document.addEventListener("DOMContentLoaded", () => {
    const els = document.querySelectorAll(".from-left");
    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("in-view");
                    io.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.2 }
    );

    els.forEach((el) => io.observe(el));
});
