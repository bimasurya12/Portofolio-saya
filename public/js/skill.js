const track = document.querySelector(".slide-track");
const slides = document.querySelectorAll(".slide");
const prevBtn = document.querySelector(".prev");
const nextBtn = document.querySelector(".next");

let index = 0;
const visibleSlides = 4; // jumlah logo yang tampil dalam 1 tampilan

function updateSlidePosition() {
    const offset = -index * (slides[0].offsetWidth + 20); // 20 = margin
    track.style.transform = `translateX(${offset}px)`;
}

nextBtn.addEventListener("click", () => {
    if (index < slides.length - visibleSlides) index++;
    else index = 0;
    updateSlidePosition();
});

prevBtn.addEventListener("click", () => {
    if (index > 0) index--;
    else index = slides.length - visibleSlides;
    updateSlidePosition();
});

// otomatis jalan setiap 4 detik
setInterval(() => {
    if (index < slides.length - visibleSlides) index++;
    else index = 0;
    updateSlidePosition();
}, 4000);
