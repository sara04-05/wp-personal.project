<?php
/**
 * Template Name: Services
 */

get_header();
?>

<section class="hero-section">
    <div class="hero-content">
        <h1>Our Services</h1>
        <p>Comprehensive healthcare services tailored for you and your family. From routine check-ups to specialized care, we're here for all your needs.</p>
    </div>
</section>

<section class="services-section">
    <div class="container">
        <div class="services-grid">
            <div class="service-card" tabindex="0" aria-label="Pediatrics service">
                <div class="service-icon" aria-hidden="true">👶</div>
                <h3 class="service-title">Pediatrics</h3>
                <p class="service-description">Comprehensive care for infants, children, and adolescents, including routine check-ups, vaccinations, and developmental screenings.</p>
            </div>
            <div class="service-card" tabindex="0" aria-label="Family Medicine service">
                <div class="service-icon" aria-hidden="true">👨‍👩‍👧‍👦</div>
                <h3 class="service-title">Family Medicine</h3>
                <p class="service-description">Primary care services for the entire family, focusing on preventive care, chronic disease management, and health education.</p>
            </div>
            <div class="service-card" tabindex="0" aria-label="Surgery service">
                <div class="service-icon" aria-hidden="true">🔪</div>
                <h3 class="service-title">Surgery</h3>
                <p class="service-description">Advanced surgical procedures performed by our skilled surgeons, including minimally invasive techniques and post-operative care.</p>
            </div>
            <div class="service-card" tabindex="0" aria-label="Emergency Care service">
                <div class="service-icon" aria-hidden="true">🚑</div>
                <h3 class="service-title">Emergency Care</h3>
                <p class="service-description">24/7 emergency medical services for urgent health issues, with rapid assessment and treatment in our emergency department.</p>
            </div>
            <div class="service-card" tabindex="0" aria-label="Dermatology service">
                <div class="service-icon" aria-hidden="true">🧴</div>
                <h3 class="service-title">Dermatology</h3>
                <p class="service-description">Specialized skin care services, including treatment for acne, eczema, skin cancer screening, and cosmetic dermatology.</p>
            </div>
            <div class="service-card" tabindex="0" aria-label="Cardiology service">
                <div class="service-icon" aria-hidden="true">❤️</div>
                <h3 class="service-title">Cardiology</h3>
                <p class="service-description">Heart health services including diagnostics, treatment of cardiovascular diseases, and preventive cardiology programs.</p>
            </div>
        </div>
    </div>
</section>

<style>
.hero-section {
    background: linear-gradient(135deg, #87ceeb, #ff6b9d);
    padding: 60px 0;
    text-align: center;
}

.hero-content h1 {
    color: #ff6b9d;
    font-size: 2.5em;
    margin-bottom: 10px;
}

.hero-content p {
    color: #333;
    font-size: 1.2em;
    max-width: 600px;
    margin: 0 auto;
}

.services-section {
    padding: 40px 0;
    background-color: #f0f8ff;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

.service-card {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    padding: 20px;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}

.service-card:hover, .service-card:focus {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.15);
}

.service-icon {
    font-size: 3em;
    margin-bottom: 15px;
}

.service-title {
    color: #ff6b9d;
    font-size: 1.5em;
    margin-bottom: 10px;
}

.service-description {
    color: #333;
    line-height: 1.6;
}

@media (max-width: 768px) {
    .services-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const serviceCards = document.querySelectorAll('.service-card');
    
    serviceCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.classList.add('highlighted');
        });
        
        card.addEventListener('mouseleave', function() {
            this.classList.remove('highlighted');
        });
        
        card.addEventListener('focus', function() {
            this.classList.add('highlighted');
        });
        
        card.addEventListener('blur', function() {
            this.classList.remove('highlighted');
        });
    });
});
</script>

<?php
get_footer();
?>