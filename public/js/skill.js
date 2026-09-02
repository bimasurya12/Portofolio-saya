const track = document.querySelector(".slide-track");
const slides = document.querySelectorAll(".slide");
const prevBtn = document.querySelector(".prev");
const nextBtn = document.querySelector(".next");

let index = 0;

if (!track || !slides.length || !prevBtn || !nextBtn) {
    // Halaman lain tetap dapat memuat layout tanpa slider Skill.
} else {
    function getVisibleSlides() {
        if (window.innerWidth <= 480) return 1;
        if (window.innerWidth <= 768) return 2;
        return 4;
    }

    function getMaxIndex() {
        return Math.max(0, slides.length - getVisibleSlides());
    }

    function updateSlidePosition() {
        const gap = 18;
        const offset = -index * (slides[0].offsetWidth + gap);
        track.style.transform = `translateX(${offset}px)`;
    }

    nextBtn.addEventListener("click", () => {
        index = index < getMaxIndex() ? index + 1 : 0;
        updateSlidePosition();
    });

    prevBtn.addEventListener("click", () => {
        index = index > 0 ? index - 1 : getMaxIndex();
        updateSlidePosition();
    });

    window.addEventListener("resize", () => {
        index = Math.min(index, getMaxIndex());
        updateSlidePosition();
    });

    setInterval(() => {
        index = index < getMaxIndex() ? index + 1 : 0;
        updateSlidePosition();
    }, 4000);
}
