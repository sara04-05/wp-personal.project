<?php
/**
 * Template Name: Contact
 */

get_header();
?>

<section class="hero-section">
    <div class="hero-content">
        <h1>Contact Us</h1>
        <p>Get in touch with our team. We're here to answer your questions and provide the care you need.</p>
    </div>
</section>

<section class="contact-form-section">
    <div class="container">
        <h2>Send us a Message</h2>
        <form id="contact-form" action="#" method="post" novalidate>
            <div class="form-group">
                <label for="contact-name">Name *</label>
                <input type="text" id="contact-name" name="contact-name" required aria-required="true">
            </div>
            <div class="form-group">
                <label for="contact-email">Email *</label>
                <input type="email" id="contact-email" name="contact-email" required aria-required="true">
            </div>
            <div class="form-group">
                <label for="contact-subject">Subject *</label>
                <input type="text" id="contact-subject" name="contact-subject" required aria-required="true">
            </div>
            <div class="form-group">
                <label for="contact-message">Message *</label>
                <textarea id="contact-message" name="contact-message" rows="5" required aria-required="true"></textarea>
            </div>
            <button type="submit" class="submit-btn">Send Message</button>
        </form>
        <div id="form-message" aria-live="polite"></div>
    </div>
</section>

<section class="contact-details-section">
    <div class="container">
        <h2>Contact Details</h2>
        <div class="contact-info">
            <div class="info-item">
                <h3>Address</h3>
                <p>123 Healthcare Avenue<br>Medical City, MC 12345</p>
            </div>
            <div class="info-item">
                <h3>Phone</h3>
                <p>(555) 123-4567</p>
            </div>
            <div class="info-item">
                <h3>Email</h3>
                <p>info@familyhealthclinic.com</p>
            </div>
        </div>
    </div>
</section>

<style>
/* Styles moved to main.css for consistency */
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contact-form');
    const messageDiv = document.getElementById('form-message');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Clear previous errors
        document.querySelectorAll('.error').forEach(el => el.classList.remove('error'));
        document.querySelectorAll('.error-message').forEach(el => el.remove());
        
        let isValid = true;
        const requiredFields = ['contact-name', 'contact-email', 'contact-subject', 'contact-message'];
        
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
        const emailField = document.getElementById('contact-email');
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
            messageDiv.innerHTML = '<p style="color: green;">Message sent successfully! We will get back to you soon.</p>';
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