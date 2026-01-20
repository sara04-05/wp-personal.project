<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Medical_Clinic_Theme
 */

?>

    </div><!-- #content -->

    <?php
    $emergency_info = medical_clinic_get_emergency_info();
    if (!empty($emergency_info)):
    ?>
    <div class="emergency-banner">
        <div class="container">
            <div class="emergency-content">
                <div class="emergency-icon">
                    <i class="icon-emergency" aria-hidden="true"></i>
                </div>
                <div class="emergency-text">
                    <strong><?php echo esc_html($emergency_info['message']); ?></strong>
                    <span><?php echo esc_html($emergency_info['hours']); ?></span>
                </div>
                <div class="emergency-contact">
                    <a href="tel:<?php echo esc_attr(medical_clinic_sanitize_phone($emergency_info['phone'])); ?>" class="btn btn-emergency">
                        <?php _e('Call Now', 'medical-clinic'); ?> <?php echo esc_html(medical_clinic_format_phone($emergency_info['phone'])); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <footer id="colophon" class="site-footer" role="contentinfo">
        <div class="footer-widgets">
            <div class="container">
                <?php if (is_active_sidebar('footer-widgets')): ?>
                    <div class="footer-widgets-grid">
                        <?php dynamic_sidebar('footer-widgets'); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="footer-main">
            <div class="container">
                <div class="footer-content">
                    <div class="footer-branding">
                        <?php
                        the_custom_logo();
                        ?>
                        <div class="footer-site-info">
                            <h3 class="footer-site-title"><?php echo esc_html(get_bloginfo('name')); ?></h3>
                            <?php
                            $clinic_description = get_theme_mod('medical_clinic_description', get_bloginfo('description'));
                            if ($clinic_description):
                            ?>
                                <p class="footer-description"><?php echo esc_html($clinic_description); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="footer-contact">
                        <h4><?php _e('Contact Information', 'medical-clinic'); ?></h4>
                        <?php
                        $contact_info = medical_clinic_get_contact_info();
                        if ($contact_info['address']):
                        ?>
                            <div class="contact-item">
                                <i class="icon-location" aria-hidden="true"></i>
                                <span><?php echo esc_html($contact_info['address']); ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if ($contact_info['phone']): ?>
                            <div class="contact-item">
                                <i class="icon-phone" aria-hidden="true"></i>
                                <span><a href="tel:<?php echo esc_attr(medical_clinic_sanitize_phone($contact_info['phone'])); ?>"><?php echo esc_html(medical_clinic_format_phone($contact_info['phone'])); ?></a></span>
                            </div>
                        <?php endif; ?>

                        <?php if ($contact_info['email']): ?>
                            <div class="contact-item">
                                <i class="icon-email" aria-hidden="true"></i>
                                <span><a href="mailto:<?php echo esc_attr($contact_info['email']); ?>"><?php echo esc_html($contact_info['email']); ?></a></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="footer-hours">
                        <h4><?php _e('Clinic Hours', 'medical-clinic'); ?></h4>
                        <?php
                        $clinic_hours = medical_clinic_get_clinic_hours();
                        if (!empty($clinic_hours)):
                        ?>
                            <ul class="hours-list">
                                <?php foreach ($clinic_hours as $day => $hours): ?>
                                    <li class="<?php echo $day; ?>">
                                        <span class="day"><?php echo esc_html($hours['day']); ?>:</span>
                                        <span class="hours"><?php echo esc_html($hours['open'] . ' - ' . $hours['close']); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                    <div class="footer-links">
                        <h4><?php _e('Quick Links', 'medical-clinic'); ?></h4>
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'footer',
                            'menu_class' => 'footer-menu',
                            'container' => false,
                            'depth' => 1,
                            'fallback_cb' => false,
                        ));
                        ?>

                        <div class="footer-services">
                            <?php
                            $services = get_posts(array(
                                'post_type' => 'medical_service',
                                'posts_per_page' => 5,
                                'orderby' => 'menu_order',
                                'order' => 'ASC'
                            ));

                            if ($services):
                            ?>
                                <h5><?php _e('Our Services', 'medical-clinic'); ?></h5>
                                <ul class="services-list">
                                    <?php foreach ($services as $service): ?>
                                        <li><a href="<?php echo get_permalink($service->ID); ?>"><?php echo esc_html($service->post_title); ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <div class="footer-bottom-content">
                    <div class="copyright">
                        <p>&copy; <?php echo date('Y'); ?> <?php echo esc_html(get_bloginfo('name')); ?>. <?php _e('All rights reserved.', 'medical-clinic'); ?></p>
                        <p><?php _e('Designed with care for your health and wellness.', 'medical-clinic'); ?></p>
                    </div>

                    <div class="footer-meta">
                        <?php echo medical_clinic_render_social_links(); ?>

                        <div class="footer-compliance">
                            <a href="<?php echo esc_url(home_url('/privacy-policy')); ?>"><?php _e('Privacy Policy', 'medical-clinic'); ?></a>
                            <span class="separator">|</span>
                            <a href="<?php echo esc_url(home_url('/terms-of-service')); ?>"><?php _e('Terms of Service', 'medical-clinic'); ?></a>
                            <span class="separator">|</span>
                            <a href="<?php echo esc_url(home_url('/accessibility-statement')); ?>"><?php _e('Accessibility', 'medical-clinic'); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

<!-- Emergency Modal -->
<div id="emergency-modal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3><?php _e('Emergency Information', 'medical-clinic'); ?></h3>
            <button class="modal-close" aria-label="<?php esc_attr_e('Close emergency modal', 'medical-clinic'); ?>">&times;</button>
        </div>
        <div class="modal-body">
            <div class="emergency-alert">
                <div class="emergency-icon-large">
                    <i class="icon-emergency" aria-hidden="true"></i>
                </div>
                <h4><?php echo esc_html($emergency_info['message']); ?></h4>
                <p><?php echo esc_html($emergency_info['hours']); ?></p>
                <div class="emergency-actions">
                    <a href="tel:<?php echo esc_attr(medical_clinic_sanitize_phone($emergency_info['phone'])); ?>" class="btn btn-emergency btn-large">
                        <?php _e('Call Emergency', 'medical-clinic'); ?> <?php echo esc_html(medical_clinic_format_phone($emergency_info['phone'])); ?>
                    </a>
                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-outline btn-large">
                        <?php _e('Contact Clinic', 'medical-clinic'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Emergency modal functionality
    const emergencyModal = document.getElementById('emergency-modal');
    const emergencyTriggers = document.querySelectorAll('.emergency-trigger');

    emergencyTriggers.forEach(trigger => {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            emergencyModal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        });
    });

    // Close modal
    const closeBtn = emergencyModal.querySelector('.modal-close');
    closeBtn.addEventListener('click', function() {
        emergencyModal.style.display = 'none';
        document.body.style.overflow = '';
    });

    // Close on outside click
    emergencyModal.addEventListener('click', function(e) {
        if (e.target === emergencyModal) {
            emergencyModal.style.display = 'none';
            document.body.style.overflow = '';
        }
    });

    // Close on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && emergencyModal.style.display === 'block') {
            emergencyModal.style.display = 'none';
            document.body.style.overflow = '';
        }
    });
});
</script>

</body>
</html>