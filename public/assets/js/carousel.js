document.querySelectorAll('[data-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('[data-carousel-track]');
    const slides = Array.from(track.querySelectorAll('.carousel-slide'));
    const indicators = Array.from(carousel.querySelectorAll('[data-carousel-indicator]'));

    if (slides.length < 2) {
        return;
    }

    let activeIndex = 0;

    const updateIndicators = () => {
        indicators.forEach((indicator, index) => {
            indicator.setAttribute('aria-current', index === activeIndex ? 'true' : 'false');
        });
    };

    const showSlide = (index, smooth = true) => {
        activeIndex = (index + slides.length) % slides.length;
        track.scrollTo({
            left: activeIndex * track.clientWidth,
            behavior: smooth ? 'smooth' : 'auto',
        });
        updateIndicators();
    };

    carousel.querySelector('[data-carousel-previous]').addEventListener('click', () => {
        showSlide(activeIndex - 1);
    });
    carousel.querySelector('[data-carousel-next]').addEventListener('click', () => {
        showSlide(activeIndex + 1);
    });

    indicators.forEach((indicator) => {
        indicator.addEventListener('click', () => {
            showSlide(Number(indicator.dataset.carouselIndicator));
        });
    });

    track.addEventListener('scroll', () => {
        activeIndex = Math.round(track.scrollLeft / track.clientWidth);
        updateIndicators();
    }, { passive: true });

    track.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            showSlide(activeIndex - 1);
        } else if (event.key === 'ArrowRight') {
            showSlide(activeIndex + 1);
        }
    });

    window.addEventListener('resize', () => showSlide(activeIndex, false));
});
