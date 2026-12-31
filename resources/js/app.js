import { createIcons, icons } from "lucide";

// Home page hero slider: auto-rotates every 5 s, dots jump to a slide.
function initHeroSlider() {
    const slides = document.querySelectorAll(".hero-slide");
    const dots = document.querySelectorAll(".hero-dot");
    if (slides.length < 2) return;

    let current = 0;
    let timer;

    const show = (index) => {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            const active = i === current;
            slide.classList.toggle("opacity-100", active);
            slide.classList.toggle("opacity-0", !active);
            // Hidden slides sit on top of each other; keep them from catching clicks.
            slide.classList.toggle("pointer-events-none", !active);
        });
        dots.forEach((dot, i) => {
            dot.classList.toggle("bg-yellow-500", i === current);
            dot.classList.toggle("bg-white/60", i !== current);
        });
    };

    const restart = () => {
        clearInterval(timer);
        timer = setInterval(() => show(current + 1), 5000);
    };

    dots.forEach((dot) =>
        dot.addEventListener("click", () => {
            show(Number(dot.dataset.index));
            restart();
        }),
    );

    show(0);
    restart();
}

document.addEventListener("DOMContentLoaded", () => {
    createIcons({ icons });
    initHeroSlider();
});
