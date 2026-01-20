<?php
/**
 * Template Name: Contact
 * Description: Contact page template with contact form and clinic information
 */

get_header();
?>

<div class="contact-page">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header text-center">
            <h1>Contact Us</h1>
            <p class="lead">Get in touch with our medical clinic. We're here to help with all your healthcare needs.</p>
        </div>

        <div class="row">
            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="contact-form-container">
                    <h3>Send us a Message</h3>
                    <?php echo do_shortcode('[contact-form-7 id="123" title="Contact Form"]'); ?>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="col-lg-4">
                <div class="contact-info">
                    <div class="info-section">
                        <h4><i class="fas fa-map-marker-alt"></i> Address</h4>
                        <p><?php echo esc_html(get_theme_mod('clinic_address', '123 Medical Center Drive<br>Suite 100<br>Medical City, MC 12345')); ?></p>
                    </div>

                    <div class="info-section">
                        <h4><i class="fas fa-phone"></i> Phone</h4>
                        <p>Main: <?php echo esc_html(get_theme_mod('clinic_phone', '(555) 123-4567')); ?><br>
                        Emergency: <?php echo esc_html(get_theme_mod('clinic_emergency_phone', '(555) 911-0000')); ?></p>
                    </div>

                    <div class="info-section">
                        <h4><i class="fas fa-clock"></i> Hours</h4>
                        <?php
                        $hours = medical_clinic_get_clinic_hours();
                        if (!empty($hours)) {
                            echo '<ul class="hours-list">';
                            foreach ($hours as $day => $time) {
                                echo '<li><strong>' . esc_html($day) . ':</strong> ' . esc_html($time) . '</li>';
                            }
                            echo '</ul>';
                        }
                        ?>
                    </div>

                    <div class="info-section">
                        <h4><i class="fas fa-envelope"></i> Email</h4>
                        <p><?php echo esc_html(get_theme_mod('clinic_email', 'info@medicalclinic.com')); ?></p>
                    </div>

                    <div class="info-section">
                        <h4><i class="fas fa-directions"></i> Directions</h4>
                        <p><?php echo esc_html(get_theme_mod('clinic_directions', 'Located in the heart of Medical City, easily accessible from Highway 101. Free parking available.')); ?></p>
                        <a href="#" class="btn btn-outline-primary">Get Directions</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Map Section -->
        <div class="map-section">
            <h3>Find Us</h3>
            <div class="map-container">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.1!2d-73.98!3d40.75!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDDCsDQ1JzAwLjAiTiA3M8KwNTgnNDguMCJX!5e0!3m2!1sen!2sus!4v1234567890123!5m2!1sen!2sus"
                    width="100%"
                    height="400"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy">
                </iframe>
            </div>
        </div>

        <!-- Emergency Contact -->
        <div class="emergency-contact">
            <div class="alert alert-danger">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4><i class="fas fa-exclamation-triangle"></i> Medical Emergency?</h4>
                        <p>If you are experiencing a medical emergency, please call 911 immediately or go to the nearest emergency room.</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="tel:911" class="btn btn-danger btn-lg">Call 911</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>