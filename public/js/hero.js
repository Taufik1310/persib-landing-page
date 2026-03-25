document.addEventListener('DOMContentLoaded', function() {
    
    const heroCarousel = document.getElementById('heroCarousel');
    
    if (!heroCarousel) {
        return;
    }

    // Initialize Bootstrap Carousel with custom options
    const carousel = new bootstrap.Carousel(heroCarousel, {
        interval: 2000,      // Auto slide setiap 5 detik
        pause: 'hover',      // Pause saat hover
        wrap: true,          // Loop infinite
        touch: true          // Enable swipe di mobile
    });

    // Pause video saat slide berubah (jika ada video)
    heroCarousel.addEventListener('slide.bs.carousel', function(e) {
        const videos = heroCarousel.querySelectorAll('video');
        videos.forEach(video => {
            video.pause();
        });
    });

    // Reset animation saat slide baru muncul
    heroCarousel.addEventListener('slid.bs.carousel', function(e) {
        const activeSlide = e.relatedTarget;
        const animatedElements = activeSlide.querySelectorAll('.hero-title, .hero-description, .hero-meta');
        
        animatedElements.forEach(element => {
            element.style.animation = 'none';
            setTimeout(() => {
                element.style.animation = '';
            }, 10);
        });
    });

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') {
            carousel.prev();
        } else if (e.key === 'ArrowRight') {
            carousel.next();
        }
    });

    console.log('✅ Hero Carousel initialized');
});