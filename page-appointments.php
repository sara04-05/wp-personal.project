<?php
/**
 * Template Name: Appointments
 */

get_header();
?>

<section class="hero-section" role="banner" aria-label="Book an Appointment">
    <div class="hero-container">
        <div class="hero-content">
            <h1 class="hero-headline">Book an Appointment</h1>
            <p class="hero-subheading">Schedule your visit with one of our experienced doctors. We're here to help you and your family.</p>
        </div>
        <div class="hero-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
    </div>
</section>

<section class="appointment-form-section">
    <div class="container">
        <form id="appointment-form" action="#" method="post" novalidate>
            <div class="form-group">
                <label for="patient-name">Patient Name *</label>
                <input type="text" id="patient-name" name="patient-name" required aria-required="true">
            </div>
            <div class="form-group">
                <label for="patient-email">Email *</label>
                <input type="email" id="patient-email" name="patient-email" required aria-required="true">
            </div>
            <div class="form-group">
                <label for="patient-age">Age *</label>
                <input type="number" id="patient-age" name="patient-age" min="1" max="120" required aria-required="true">
            </div>
            <div class="form-group">
                <label for="appointment-date">Preferred Date *</label>
                <input type="date" id="appointment-date" name="appointment-date" required aria-required="true">
            </div>
            <div class="form-group">
                <label for="appointment-time">Preferred Time *</label>
                <input type="time" id="appointment-time" name="appointment-time" required aria-required="true">
            </div>
            <div class="form-group">
                <label for="doctor-select">Select Doctor *</label>
                <select id="doctor-select" name="doctor-select" required aria-required="true">
                    <option value="">Choose a doctor</option>
                    <option value="emily-johnson">Dr. Emily Johnson - Pediatrician</option>
                    <option value="michael-chen">Dr. Michael Chen - Family Medicine</option>
                    <option value="sarah-patel">Dr. Sarah Patel - Dermatologist</option>
                    <option value="james-rodriguez">Dr. James Rodriguez - Orthopedic Surgeon</option>
                    <option value="lisa-thompson">Dr. Lisa Thompson - Cardiologist</option>
                    <option value="robert-kim">Dr. Robert Kim - Neurologist</option>
                </select>
            </div>
            <div class="form-group">
                <label for="appointment-message">Message</label>
                <textarea id="appointment-message" name="appointment-message" rows="4" placeholder="Any additional information or symptoms..."></textarea>
            </div>
            <a href="<?php echo esc_url( home_url( '/nonexistent-page-404/' ) ); ?>" class="submit-btn" role="button" aria-label="Book an appointment">Book Appointment</a>
        </form>
        <div id="form-message" aria-live="polite"></div>
    </div>
</section>

<!-- Styles and scripts moved to assets/css/main.css and assets/js/main.js -->

<?php
get_footer();
?>