document.addEventListener('DOMContentLoaded', () => {
    const carousel = document.getElementById('hero-carousel');
    const slides = document.querySelectorAll('.carousel-slide');
    const indicators = document.querySelectorAll('.carousel-indicator');
    const nextBtn = document.getElementById('next-slide');
    const prevBtn = document.getElementById('prev-slide');
    const pauseBtn = document.getElementById('carousel-pause');
    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let currentSlide = 0;
    let autoPlayTimer = null;
    let isPaused = prefersReducedMotion;

    function stopAutoPlay() {
        clearInterval(autoPlayTimer);
        autoPlayTimer = null;
    }

    function updatePauseButton() {
        if (!pauseBtn) return;
        pauseBtn.setAttribute('aria-pressed', String(isPaused));
        pauseBtn.setAttribute('aria-label', isPaused ? 'Putar ulang slide' : 'Jeda slide');
        const icon = pauseBtn.querySelector('i');
        if (icon) {
            icon.classList.toggle('fa-play', isPaused);
            icon.classList.toggle('fa-pause', !isPaused);
        }
    }

    function showSlide(index) {
        if (!slides.length) return;
        index = (index + slides.length) % slides.length;

        slides.forEach((s, i) => {
            if (i === index) {
                s.classList.remove('opacity-0', 'z-0', 'pointer-events-none');
                s.classList.add('opacity-100', 'z-10');
            } else {
                s.classList.remove('opacity-100', 'z-10');
                s.classList.add('opacity-0', 'z-0', 'pointer-events-none');
            }
        });

        indicators.forEach((ind, i) => {
            const dot = ind.querySelector('span') || ind;
            if (i === index) {
                dot.classList.remove('bg-white/40', 'bg-white/50', 'w-2', 'w-2.5');
                dot.classList.add('bg-blue-600', 'w-6', 'md:w-8');
            } else {
                dot.classList.remove('bg-blue-600', 'w-6', 'md:w-8');
                dot.classList.add('bg-white/50', 'w-2', 'md:w-2.5');
            }
        });

        currentSlide = index;
    }

    function startAutoPlay(delay = 7000) {
        if (slides.length <= 1 || isPaused) return;
        stopAutoPlay();
        autoPlayTimer = setInterval(() => {
            showSlide(currentSlide + 1);
        }, delay);
    }

    function resetAutoPlay() {
        startAutoPlay(10000);
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            showSlide(currentSlide + 1);
            resetAutoPlay();
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            showSlide(currentSlide - 1);
            resetAutoPlay();
        });
    }

    if (pauseBtn) {
        pauseBtn.addEventListener('click', () => {
            isPaused = !isPaused;
            updatePauseButton();
            if (isPaused) {
                stopAutoPlay();
            } else {
                startAutoPlay();
            }
        });
    }

    indicators.forEach((ind, i) => {
        ind.addEventListener('click', () => {
            showSlide(i);
            resetAutoPlay();
        });
    });

    if (carousel && slides.length > 1) {
        carousel.addEventListener('mouseenter', stopAutoPlay);
        carousel.addEventListener('mouseleave', () => startAutoPlay());
        carousel.addEventListener('focusin', stopAutoPlay);
        carousel.addEventListener('focusout', (e) => {
            if (!carousel.contains(e.relatedTarget)) {
                startAutoPlay();
            }
        });

        let touchStartX = 0;
        let touchStartY = 0;

        carousel.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
            touchStartY = e.changedTouches[0].screenY;
        }, { passive: true });

        carousel.addEventListener('touchend', (e) => {
            const touchEndX = e.changedTouches[0].screenX;
            const touchEndY = e.changedTouches[0].screenY;
            const diffX = touchEndX - touchStartX;
            const diffY = touchEndY - touchStartY;

            // Trigger horizontal swipe if horizontal movement > 40px and dominant over vertical scroll
            if (Math.abs(diffX) > 40 && Math.abs(diffX) > Math.abs(diffY)) {
                if (diffX < 0) {
                    showSlide(currentSlide + 1);
                } else {
                    showSlide(currentSlide - 1);
                }
                resetAutoPlay();
            }
        }, { passive: true });
    }

    updatePauseButton();
    startAutoPlay();
});
