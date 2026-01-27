<?php
/**
 * Template Name: Our Doctors
 */

get_header();
?>

<section class="hero-section">
    <div class="hero-content">
        <h1>Our Doctors</h1>
        <p>Meet our dedicated team of healthcare professionals committed to your family's well-being.</p>
    </div>
</section>

<section class="doctors-grid">
    <div class="container">
        <div class="doctors-wrapper">
            <div class="doctor-card" tabindex="0" aria-expanded="false">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/doctor1.jpg" alt="Dr. Emily Johnson" class="doctor-photo">
                <h3 class="doctor-name">Dr. Emily Johnson</h3>
                <p class="doctor-specialty">Pediatrician</p>
                <p class="doctor-bio-short">Dr. Johnson specializes in pediatric care with over 10 years of experience.</p>
                <div class="doctor-details" style="display: none;">
                    <p>Full bio: Dr. Emily Johnson is a board-certified pediatrician with a passion for child health. She graduated from Harvard Medical School and has been serving families in our community for over a decade. Her approach focuses on preventive care and building strong relationships with her young patients.</p>
                </div>
            </div>
            <div class="doctor-card" tabindex="0" aria-expanded="false">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/doctor2.jpg" alt="Dr. Michael Chen" class="doctor-photo">
                <h3 class="doctor-name">Dr. Michael Chen</h3>
                <p class="doctor-specialty">Family Medicine</p>
                <p class="doctor-bio-short">Dr. Chen provides comprehensive family healthcare services.</p>
                <div class="doctor-details" style="display: none;">
                    <p>Full bio: Dr. Michael Chen is dedicated to family medicine, offering care for patients of all ages. With a background in internal medicine and pediatrics, he ensures holistic treatment plans tailored to each family's needs.</p>
                </div>
            </div>
            <div class="doctor-card" tabindex="0" aria-expanded="false">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/doctor3.jpg" alt="Dr. Sarah Patel" class="doctor-photo">
                <h3 class="doctor-name">Dr. Sarah Patel</h3>
                <p class="doctor-specialty">Dermatologist</p>
                <p class="doctor-bio-short">Dr. Patel focuses on skin health and dermatological treatments.</p>
                <div class="doctor-details" style="display: none;">
                    <p>Full bio: Dr. Sarah Patel is an expert in dermatology, specializing in both medical and cosmetic skin care. She helps patients achieve healthy, glowing skin through personalized treatment regimens.</p>
                </div>
            </div>
            <div class="doctor-card" tabindex="0" aria-expanded="false">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/doctor4.jpg" alt="Dr. James Rodriguez" class="doctor-photo">
                <h3 class="doctor-name">Dr. James Rodriguez</h3>
                <p class="doctor-specialty">Orthopedic Surgeon</p>
                <p class="doctor-bio-short">Dr. Rodriguez specializes in orthopedic surgery and sports medicine.</p>
                <div class="doctor-details" style="display: none;">
                    <p>Full bio: Dr. James Rodriguez is a skilled orthopedic surgeon with expertise in joint replacements and sports injuries. He is committed to helping patients regain mobility and live active lives.</p>
                </div>
            </div>
            <div class="doctor-card" tabindex="0" aria-expanded="false">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/doctor5.jpg" alt="Dr. Lisa Thompson" class="doctor-photo">
                <h3 class="doctor-name">Dr. Lisa Thompson</h3>
                <p class="doctor-specialty">Cardiologist</p>
                <p class="doctor-bio-short">Dr. Thompson is an expert in heart health and cardiovascular diseases.</p>
                <div class="doctor-details" style="display: none;">
                    <p>Full bio: Dr. Lisa Thompson specializes in cardiology, providing comprehensive care for heart conditions. With advanced training in interventional cardiology, she offers both preventive and treatment services to ensure optimal heart health for her patients.</p>
                </div>
            </div>
            <div class="doctor-card" tabindex="0" aria-expanded="false">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/doctor6.jpg" alt="Dr. Robert Kim" class="doctor-photo">
                <h3 class="doctor-name">Dr. Robert Kim</h3>
                <p class="doctor-specialty">Neurologist</p>
                <p class="doctor-bio-short">Dr. Kim focuses on neurological disorders and brain health.</p>
                <div class="doctor-details" style="display: none;">
                    <p>Full bio: Dr. Robert Kim is a neurologist dedicated to diagnosing and treating disorders of the nervous system. His expertise includes epilepsy, stroke management, and neurodegenerative diseases, always prioritizing patient-centered care.</p>
                </div>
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
}

.doctors-grid {
    padding: 40px 0;
    background-color: #f0f8ff;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.doctors-wrapper {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

.doctor-card {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    padding: 20px;
    text-align: center;
    cursor: pointer;
    transition: transform 0.3s ease;
}

.doctor-card:hover, .doctor-card:focus {
    transform: translateY(-5px);
}

.doctor-photo {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 15px;
}

.doctor-name {
    color: #ff6b9d;
    font-size: 1.5em;
    margin-bottom: 5px;
}

.doctor-specialty {
    color: #666;
    font-style: italic;
    margin-bottom: 15px;
}

.doctor-bio-short {
    color: #333;
    margin-bottom: 15px;
}

.doctor-details {
    color: #000;
    text-align: left;
}

.doctor-card.expanded .doctor-details {
    display: block;
}

@media (max-width: 768px) {
    .doctors-wrapper {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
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
</script>

<?php
get_footer();
?>