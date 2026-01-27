<?php
/**
 * Template Name: Appointments
 */

get_header();
?>

<section class="hero-section">
    <div class="hero-content">
        <h1>Book an Appointment</h1>
        <p>Schedule your visit with one of our experienced doctors. We're here to help you and your family.</p>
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
            <button type="submit" class="submit-btn">Book Appointment</button>
        </form>
        <div id="form-message" aria-live="polite"></div>
    </div>
</section>

<style>
/* Styles moved to main.css for consistency */
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('appointment-form');
    const messageDiv = document.getElementById('form-message');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Clear previous errors
        document.querySelectorAll('.error').forEach(el => el.classList.remove('error'));
        document.querySelectorAll('.error-message').forEach(el => el.remove());
        
        let isValid = true;
        const requiredFields = ['patient-name', 'patient-email', 'patient-age', 'appointment-date', 'appointment-time', 'doctor-select'];
        
        requiredFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('error');
                const errorMsg = document.createElement('div');
                errorMsg.className = 'error-message';
                errorMsg.textContent = 'This field is required.';
                field.parentNode.appendChild(errorMsg);
            }
        });
        
        // Email validation
        const emailField = document.getElementById('patient-email');
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (emailField.value && !emailRegex.test(emailField.value)) {
            isValid = false;
            emailField.classList.add('error');
            const errorMsg = document.createElement('div');
            errorMsg.className = 'error-message';
            errorMsg.textContent = 'Please enter a valid email address.';
            emailField.parentNode.appendChild(errorMsg);
        }
        
        if (isValid) {
            // Simulate form submission
            messageDiv.innerHTML = '<p style="color: green;">Appointment request submitted successfully! We will contact you soon.</p>';
            form.reset();
        } else {
            messageDiv.innerHTML = '<p style="color: red;">Please correct the errors above.</p>';
        }
    });
});
</script>

<?php
get_footer();
?>