<?php
/**
 * The front page template file
 *
 * @package Medical_Clinic_Theme
 */

get_header();
?>

<main id="main" class="site-main" role="main">
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <?php
                $hero_title = get_theme_mod('medical_clinic_hero_title', __('Your Health, Our Priority', 'medical-clinic'));
                $hero_subtitle = get_theme_mod('medical_clinic_hero_subtitle', __('Comprehensive medical care with compassion and expertise.', 'medical-clinic'));
                $hero_button_text = get_theme_mod('medical_clinic_hero_button_text', __('Book Appointment', 'medical-clinic'));
                $hero_button_url = get_theme_mod('medical_clinic_hero_button_url', home_url('/book-appointment'));
                ?>

                <h1 class="hero-title"><?php echo esc_html($hero_title); ?></h1>
                <p class="hero-subtitle"><?php echo esc_html($hero_subtitle); ?></p>

                <div class="hero-actions">
                    <a href="<?php echo esc_url($hero_button_url); ?>" class="btn btn-primary btn-large">
                        <?php echo esc_html($hero_button_text); ?>
                    </a>
                    <a href="<?php echo esc_url(home_url('/services')); ?>" class="btn btn-outline btn-large">
                        <?php _e('Our Services', 'medical-clinic'); ?>
                    </a>
                </div>
            </div>

            <?php
            $hero_image = get_theme_mod('medical_clinic_hero_image');
            if ($hero_image):
            ?>
                <div class="hero-image">
                    <img src="<?php echo esc_url($hero_image); ?>" alt="<?php echo esc_attr($hero_title); ?>">
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php _e('Our Services', 'medical-clinic'); ?></h2>
                <p class="section-description"><?php _e('Comprehensive healthcare services tailored to your needs.', 'medical-clinic'); ?></p>
            </div>

            <?php
            $services = get_posts(array(
                'post_type' => 'medical_service',
                'posts_per_page' => 6,
                'orderby' => 'menu_order',
                'order' => 'ASC'
            ));

            if ($services):
            ?>
                <div class="services-grid">
                    <?php foreach ($services as $service): ?>
                        <div class="service-item">
                            <?php if (has_post_thumbnail($service->ID)): ?>
                                <div class="service-icon">
                                    <?php echo get_the_post_thumbnail($service->ID, 'medium', array('alt' => $service->post_title)); ?>
                                </div>
                            <?php endif; ?>

                            <div class="service-content">
                                <h3><a href="<?php echo get_permalink($service->ID); ?>"><?php echo esc_html($service->post_title); ?></a></h3>
                                <p><?php echo esc_html(get_the_excerpt($service->ID)); ?></p>
                                <a href="<?php echo get_permalink($service->ID); ?>" class="btn btn-sm"><?php _e('Learn More', 'medical-clinic'); ?></a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="section-actions">
                    <a href="<?php echo esc_url(home_url('/services')); ?>" class="btn btn-primary">
                        <?php _e('View All Services', 'medical-clinic'); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Doctors Section -->
    <section class="doctors-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php _e('Meet Our Doctors', 'medical-clinic'); ?></h2>
                <p class="section-description"><?php _e('Experienced healthcare professionals dedicated to your well-being.', 'medical-clinic'); ?></p>
            </div>

            <?php
            $doctors = get_posts(array(
                'post_type' => 'doctor',
                'posts_per_page' => 4,
                'meta_key' => '_medical_clinic_doctor_featured',
                'meta_value' => '1',
                'orderby' => 'menu_order',
                'order' => 'ASC'
            ));

            if ($doctors):
            ?>
                <div class="doctors-grid">
                    <?php foreach ($doctors as $doctor): ?>
                        <div class="doctor-item">
                            <?php if (has_post_thumbnail($doctor->ID)): ?>
                                <div class="doctor-photo">
                                    <?php echo get_the_post_thumbnail($doctor->ID, 'medium', array('alt' => $doctor->post_title)); ?>
                                </div>
                            <?php endif; ?>

                            <div class="doctor-info">
                                <h3><a href="<?php echo get_permalink($doctor->ID); ?>"><?php echo esc_html($doctor->post_title); ?></a></h3>

                                <?php
                                $specialties = medical_clinic_get_doctor_specialties($doctor->ID);
                                if ($specialties):
                                ?>
                                    <div class="doctor-specialties">
                                        <?php foreach ($specialties as $specialty): ?>
                                            <span class="specialty-tag"><?php echo esc_html($specialty->name); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <p><?php echo esc_html(get_the_excerpt($doctor->ID)); ?></p>

                                <div class="doctor-actions">
                                    <a href="<?php echo esc_url(home_url('/book-appointment/?doctor=' . $doctor->ID)); ?>" class="btn btn-sm">
                                        <?php _e('Book Appointment', 'medical-clinic'); ?>
                                    </a>
                                    <a href="<?php echo get_permalink($doctor->ID); ?>" class="btn btn-outline btn-sm">
                                        <?php _e('View Profile', 'medical-clinic'); ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="section-actions">
                    <a href="<?php echo esc_url(home_url('/doctors')); ?>" class="btn btn-primary">
                        <?php _e('View All Doctors', 'medical-clinic'); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Health Articles Section -->
    <section class="articles-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php _e('Health Articles', 'medical-clinic'); ?></h2>
                <p class="section-description"><?php _e('Stay informed with our latest health tips and medical insights.', 'medical-clinic'); ?></p>
            </div>

            <?php
            $articles = get_posts(array(
                'post_type' => 'health_article',
                'posts_per_page' => 3,
                'orderby' => 'date',
                'order' => 'DESC'
            ));

            if ($articles):
            ?>
                <div class="articles-grid">
                    <?php foreach ($articles as $article): ?>
                        <article class="article-item">
                            <?php if (has_post_thumbnail($article->ID)): ?>
                                <div class="article-thumbnail">
                                    <a href="<?php echo get_permalink($article->ID); ?>">
                                        <?php echo get_the_post_thumbnail($article->ID, 'medium_large', array('alt' => $article->post_title)); ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <div class="article-content">
                                <?php
                                $categories = get_the_terms($article->ID, 'health_category');
                                if ($categories):
                                ?>
                                    <div class="article-categories">
                                        <?php foreach ($categories as $category): ?>
                                            <a href="<?php echo get_term_link($category); ?>" class="category-link">
                                                <?php echo esc_html($category->name); ?>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <h3><a href="<?php echo get_permalink($article->ID); ?>"><?php echo esc_html($article->post_title); ?></a></h3>
                                <p><?php echo esc_html(get_the_excerpt($article->ID)); ?></p>

                                <div class="article-meta">
                                    <span class="date"><?php echo get_the_date('', $article->ID); ?></span>
                                    <?php
                                    $read_time = get_post_meta($article->ID, '_medical_clinic_article_read_time', true);
                                    if ($read_time):
                                    ?>
                                        <span class="read-time"><?php printf(__('%s min read', 'medical-clinic'), esc_html($read_time)); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="section-actions">
                    <a href="<?php echo esc_url(home_url('/health-articles')); ?>" class="btn btn-primary">
                        <?php _e('Read More Articles', 'medical-clinic'); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title"><?php _e('What Our Patients Say', 'medical-clinic'); ?></h2>
                <p class="section-description"><?php _e('Real experiences from our valued patients.', 'medical-clinic'); ?></p>
            </div>

            <?php
            $testimonials = medical_clinic_get_testimonials(3);
            if ($testimonials):
            ?>
                <div class="testimonials-slider">
                    <?php foreach ($testimonials as $testimonial): ?>
                        <div class="testimonial-item">
                            <div class="testimonial-content">
                                <blockquote><?php echo esc_html(get_post_meta($testimonial->ID, '_medical_clinic_testimonial_content', true)); ?></blockquote>
                            </div>

                            <div class="testimonial-author">
                                <?php if (has_post_thumbnail($testimonial->ID)): ?>
                                    <div class="author-photo">
                                        <?php echo get_the_post_thumbnail($testimonial->ID, 'thumbnail', array('alt' => $testimonial->post_title)); ?>
                                    </div>
                                <?php endif; ?>

                                <div class="author-info">
                                    <h4><?php echo esc_html($testimonial->post_title); ?></h4>
                                    <span class="author-role"><?php echo esc_html(get_post_meta($testimonial->ID, '_medical_clinic_testimonial_role', true)); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2><?php _e('Ready to Take Control of Your Health?', 'medical-clinic'); ?></h2>
                <p><?php _e('Schedule an appointment today and experience healthcare that puts you first.', 'medical-clinic'); ?></p>

                <div class="cta-actions">
                    <a href="<?php echo esc_url(home_url('/book-appointment')); ?>" class="btn btn-primary btn-large">
                        <?php _e('Book Appointment', 'medical-clinic'); ?>
                    </a>
                    <a href="tel:<?php echo esc_attr(medical_clinic_sanitize_phone(get_theme_mod('medical_clinic_phone'))); ?>" class="btn btn-outline btn-large">
                        <?php _e('Call Now', 'medical-clinic'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Emergency Contact Section -->
    <section class="emergency-section">
        <div class="container">
            <div class="emergency-content">
                <div class="emergency-icon">
                    <i class="icon-emergency" aria-hidden="true"></i>
                </div>
                <div class="emergency-info">
                    <h3><?php _e('Medical Emergency?', 'medical-clinic'); ?></h3>
                    <p><?php echo esc_html(get_theme_mod('medical_clinic_emergency_message', __('For medical emergencies, call 911 immediately.', 'medical-clinic'))); ?></p>
                    <a href="tel:<?php echo esc_attr(medical_clinic_sanitize_phone(get_theme_mod('medical_clinic_emergency_phone', '911'))); ?>" class="btn btn-emergency">
                        <?php _e('Call Emergency', 'medical-clinic'); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();