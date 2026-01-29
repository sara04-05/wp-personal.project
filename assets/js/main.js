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

// Hero shapes entrance animation (applies to all hero sections)
document.addEventListener('DOMContentLoaded', function() {
    const shapes = document.querySelectorAll('.hero-section .shape');
    shapes.forEach((shape, index) => {
        shape.style.opacity = '0';
        shape.style.transform = 'translateY(50px)';
        setTimeout(() => {
            shape.style.transition = 'all 1s ease-out';
            shape.style.opacity = '1';
            shape.style.transform = 'translateY(0)';
        }, 500 + index * 200);
    });
});

// Doctor card expand/collapse interactions (moved from template)
document.addEventListener('DOMContentLoaded', function() {
    const doctorCards = document.querySelectorAll('.doctor-card');
    doctorCards.forEach(card => {
        card.addEventListener('click', function() {
            this.classList.toggle('expanded');
            const expanded = this.classList.contains('expanded');
            this.setAttribute('aria-expanded', expanded);
        });

        card.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.classList.toggle('expanded');
                const expanded = this.classList.contains('expanded');
                this.setAttribute('aria-expanded', expanded);
            }
        });
    });
});

// Services cards highlight interactions (moved from page template)
document.addEventListener('DOMContentLoaded', function() {
    const serviceCards = document.querySelectorAll('.service-card');
    serviceCards.forEach(card => {
        card.addEventListener('mouseenter', function() { this.classList.add('highlighted'); });
        card.addEventListener('mouseleave', function() { this.classList.remove('highlighted'); });
        card.addEventListener('focus', function() { this.classList.add('highlighted'); });
        card.addEventListener('blur', function() { this.classList.remove('highlighted'); });
    });
});
