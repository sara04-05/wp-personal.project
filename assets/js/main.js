// Main JS for Medical Clinic Theme
// Accessible menu toggle
const menuToggle = document.querySelector('.menu-toggle');
const primaryMenu = document.getElementById('primary-menu');
if (menuToggle && primaryMenu) {
    menuToggle.addEventListener('click', function() {
        const expanded = this.getAttribute('aria-expanded') === 'true';
        this.setAttribute('aria-expanded', !expanded);
        primaryMenu.classList.toggle('open');
    });

    // Close menu on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && primaryMenu.classList.contains('open')) {
            menuToggle.setAttribute('aria-expanded', 'false');
            primaryMenu.classList.remove('open');
        }
    });
}

// Testimonials slider (vanilla JS)
(function() {
    const slides = document.querySelectorAll('.testimonial-slide');
    const prevBtn = document.getElementById('prev-testimonial');
    const nextBtn = document.getElementById('next-testimonial');
    let current = 0;
    if (!slides.length) return;
    function showSlide(idx) {
        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === idx);
        });
    }
    if (prevBtn && nextBtn) {
        prevBtn.addEventListener('click', function() {
            current = (current - 1 + slides.length) % slides.length;
            showSlide(current);
        });
        nextBtn.addEventListener('click', function() {
            current = (current + 1) % slides.length;
            showSlide(current);
        });
    }
    showSlide(current);
})();
