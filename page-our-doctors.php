<?php
/**
 * Template Name: Our Doctors
 */

get_header();
?>

<section class="hero-section" role="banner" aria-label="Our Doctors">
    <div class="hero-container">
        <div class="hero-content">
            <h1 class="hero-headline">Our Doctors</h1>
            <p class="hero-subheading">Meet our dedicated team of healthcare professionals committed to your family's well-being.</p>
        </div>
        <div class="hero-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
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

<!-- Styles and scripts moved to assets/css/main.css and assets/js/main.js -->

<?php
get_footer();
?>