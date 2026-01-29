<?php
/**
 * Template Name: Contact
 */

get_header();
?>

<section class="hero-section" role="banner" aria-label="Contact Us">
    <div class="hero-container">
        <div class="hero-content">
            <h1 class="hero-headline">Contact Us</h1>
            <p class="hero-subheading">Get in touch with our team. We're here to answer your questions and provide the care you need.</p>
        </div>
        <div class="hero-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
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
            <a href="<?php echo esc_url( home_url( '/nonexistent-page-404/' ) ); ?>" class="submit-btn" role="button" aria-label="Submit contact message">Send Message</a>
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

<!-- Styles and scripts moved to assets/css/main.css and assets/js/main.js -->

<?php
get_footer();
?>