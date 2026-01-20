<?php
/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Medical_Clinic_Theme
 */

if (!is_active_sidebar('sidebar-1')) {
    return;
}
?>

<aside id="secondary" class="widget-area" role="complementary" aria-label="<?php esc_attr_e('Sidebar', 'medical-clinic'); ?>">
    <div class="sidebar-content">
        <?php dynamic_sidebar('sidebar-1'); ?>

        <?php if (is_singular('health_article')): ?>
            <!-- Health Articles Sidebar -->
            <div class="sidebar-widget health-widget">
                <h3 class="widget-title"><?php _e('Health Resources', 'medical-clinic'); ?></h3>

                <div class="popular-articles">
                    <h4><?php _e('Popular Articles', 'medical-clinic'); ?></h4>
                    <?php
                    $popular_articles = medical_clinic_get_popular_articles(3);
                    if ($popular_articles):
                    ?>
                        <ul class="article-list">
                            <?php foreach ($popular_articles as $article): ?>
                                <li>
                                    <a href="<?php echo get_permalink($article->ID); ?>">
                                        <?php echo esc_html($article->post_title); ?>
                                    </a>
                                    <span class="article-date"><?php echo get_the_date('', $article->ID); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <div class="health-categories">
                    <h4><?php _e('Health Topics', 'medical-clinic'); ?></h4>
                    <?php
                    $health_categories = get_terms(array(
                        'taxonomy' => 'health_category',
                        'hide_empty' => true,
                        'number' => 6
                    ));

                    if ($health_categories):
                    ?>
                        <ul class="category-list">
                            <?php foreach ($health_categories as $category): ?>
                                <li>
                                    <a href="<?php echo get_term_link($category); ?>">
                                        <?php echo esc_html($category->name); ?>
                                        <span class="count">(<?php echo $category->count; ?>)</span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (is_singular('doctor')): ?>
            <!-- Doctor Profile Sidebar -->
            <div class="sidebar-widget doctor-widget">
                <h3 class="widget-title"><?php _e('Quick Contact', 'medical-clinic'); ?></h3>

                <div class="appointment-cta">
                    <p><?php _e('Ready to schedule an appointment?', 'medical-clinic'); ?></p>
                    <a href="<?php echo esc_url(home_url('/book-appointment')); ?>" class="btn btn-primary">
                        <?php _e('Book Appointment', 'medical-clinic'); ?>
                    </a>
                </div>

                <div class="clinic-info">
                    <h4><?php _e('Clinic Information', 'medical-clinic'); ?></h4>
                    <?php
                    $clinic_phone = get_theme_mod('medical_clinic_phone');
                    $clinic_address = get_theme_mod('medical_clinic_address');

                    if ($clinic_phone):
                    ?>
                        <p><strong><?php _e('Phone:', 'medical-clinic'); ?></strong><br>
                        <a href="tel:<?php echo esc_attr(medical_clinic_sanitize_phone($clinic_phone)); ?>">
                            <?php echo esc_html(medical_clinic_format_phone($clinic_phone)); ?>
                        </a></p>
                    <?php endif; ?>

                    <?php if ($clinic_address): ?>
                        <p><strong><?php _e('Address:', 'medical-clinic'); ?></strong><br>
                        <?php echo esc_html($clinic_address); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (is_page_template('page-templates/patient-portal.php') || is_singular('appointment')): ?>
            <!-- Patient Portal Sidebar -->
            <div class="sidebar-widget patient-widget">
                <h3 class="widget-title"><?php _e('Patient Resources', 'medical-clinic'); ?></h3>

                <div class="portal-links">
                    <ul>
                        <li><a href="<?php echo esc_url(home_url('/patient-portal')); ?>"><?php _e('My Dashboard', 'medical-clinic'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/patient-portal/appointments')); ?>"><?php _e('My Appointments', 'medical-clinic'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/patient-portal/records')); ?>"><?php _e('Medical Records', 'medical-clinic'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/patient-portal/profile')); ?>"><?php _e('Profile Settings', 'medical-clinic'); ?></a></li>
                    </ul>
                </div>

                <div class="quick-tools">
                    <h4><?php _e('Quick Tools', 'medical-clinic'); ?></h4>
                    <ul>
                        <li><a href="<?php echo esc_url(home_url('/symptom-checker')); ?>"><?php _e('Symptom Checker', 'medical-clinic'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/bmi-calculator')); ?>"><?php _e('BMI Calculator', 'medical-clinic'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/faq')); ?>"><?php _e('FAQ', 'medical-clinic'); ?></a></li>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <!-- Common Sidebar Widgets -->
        <div class="sidebar-widget clinic-hours-widget">
            <h3 class="widget-title"><?php _e('Clinic Hours', 'medical-clinic'); ?></h3>
            <?php
            $clinic_hours = medical_clinic_get_clinic_hours();
            if (!empty($clinic_hours)):
            ?>
                <div class="hours-display">
                    <?php foreach ($clinic_hours as $day => $hours): ?>
                        <div class="hours-item <?php echo $day; ?>">
                            <span class="day-name"><?php echo esc_html($hours['day']); ?></span>
                            <span class="day-hours"><?php echo esc_html($hours['open'] . ' - ' . $hours['close']); ?></span>
                        </div>
                    <?php endforeach; ?>

                    <div class="current-status">
                        <?php if (medical_clinic_is_open()): ?>
                            <span class="status-open"><?php _e('Currently Open', 'medical-clinic'); ?></span>
                        <?php else: ?>
                            <span class="status-closed"><?php _e('Currently Closed', 'medical-clinic'); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="sidebar-widget emergency-widget">
            <h3 class="widget-title"><?php _e('Emergency', 'medical-clinic'); ?></h3>
            <?php
            $emergency_info = medical_clinic_get_emergency_info();
            ?>
            <div class="emergency-content">
                <div class="emergency-icon">
                    <i class="icon-emergency" aria-hidden="true"></i>
                </div>
                <p><?php echo esc_html($emergency_info['message']); ?></p>
                <p><strong><?php echo esc_html($emergency_info['hours']); ?></strong></p>
                <a href="tel:<?php echo esc_attr(medical_clinic_sanitize_phone($emergency_info['phone'])); ?>" class="btn btn-emergency btn-sm">
                    <?php _e('Call Now', 'medical-clinic'); ?>
                </a>
            </div>
        </div>

        <!-- Newsletter Signup -->
        <div class="sidebar-widget newsletter-widget">
            <h3 class="widget-title"><?php _e('Stay Healthy', 'medical-clinic'); ?></h3>
            <p><?php _e('Subscribe to our newsletter for health tips and clinic updates.', 'medical-clinic'); ?></p>

            <form class="newsletter-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="medical_clinic_newsletter_signup">
                <?php wp_nonce_field('newsletter_signup', 'newsletter_nonce'); ?>

                <div class="form-group">
                    <label for="newsletter-email" class="screen-reader-text"><?php _e('Email Address', 'medical-clinic'); ?></label>
                    <input type="email" id="newsletter-email" name="email" placeholder="<?php esc_attr_e('Your email address', 'medical-clinic'); ?>" required>
                </div>

                <button type="submit" class="btn btn-primary btn-sm"><?php _e('Subscribe', 'medical-clinic'); ?></button>
            </form>
        </div>
    </div>
</aside><!-- #secondary -->