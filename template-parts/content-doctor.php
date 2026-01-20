<?php
/**
 * Template part for displaying doctor posts
 *
 * @package Medical_Clinic_Theme
 */

$doctor_id = get_the_ID();
$specialties = medical_clinic_get_doctor_specialties($doctor_id);
$experience = get_post_meta($doctor_id, '_medical_clinic_doctor_experience', true);
$education = get_post_meta($doctor_id, '_medical_clinic_doctor_education', true);
$languages = get_post_meta($doctor_id, '_medical_clinic_doctor_languages', true);
$availability = get_post_meta($doctor_id, '_medical_clinic_doctor_availability', true);

?>

<article id="doctor-<?php the_ID(); ?>" <?php post_class('doctor-card'); ?>>
    <div class="doctor-header">
        <?php if (has_post_thumbnail()): ?>
            <div class="doctor-photo">
                <?php the_post_thumbnail('medium', array('alt' => get_the_title())); ?>
            </div>
        <?php endif; ?>

        <div class="doctor-info">
            <header class="doctor-title">
                <?php the_title('<h2 class="doctor-name">', '</h2>'); ?>

                <?php if ($specialties): ?>
                    <div class="doctor-specialties">
                        <?php foreach ($specialties as $specialty): ?>
                            <span class="specialty-tag"><?php echo esc_html($specialty->name); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </header>

            <?php if ($experience): ?>
                <div class="doctor-experience">
                    <i class="icon-experience" aria-hidden="true"></i>
                    <span><?php printf(__('%s years of experience', 'medical-clinic'), esc_html($experience)); ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="doctor-content">
        <div class="doctor-bio">
            <?php the_content(); ?>
        </div>

        <div class="doctor-details">
            <?php if ($education): ?>
                <div class="doctor-education">
                    <h4><?php _e('Education', 'medical-clinic'); ?></h4>
                    <p><?php echo esc_html($education); ?></p>
                </div>
            <?php endif; ?>

            <?php if ($languages): ?>
                <div class="doctor-languages">
                    <h4><?php _e('Languages', 'medical-clinic'); ?></h4>
                    <p><?php echo esc_html($languages); ?></p>
                </div>
            <?php endif; ?>

            <?php if ($availability): ?>
                <div class="doctor-availability">
                    <h4><?php _e('Availability', 'medical-clinic'); ?></h4>
                    <p><?php echo esc_html($availability); ?></p>
                </div>
            <?php endif; ?>
        </div>

        <div class="doctor-actions">
            <a href="<?php echo esc_url(home_url('/book-appointment/?doctor=' . $doctor_id)); ?>" class="btn btn-primary">
                <?php _e('Book Appointment', 'medical-clinic'); ?>
            </a>

            <a href="<?php echo get_permalink(); ?>" class="btn btn-outline">
                <?php _e('View Full Profile', 'medical-clinic'); ?>
            </a>
        </div>
    </div>

    <?php
    // Related services
    $related_services = medical_clinic_get_related_services($doctor_id, 3);
    if ($related_services):
    ?>
        <div class="related-services">
            <h4><?php _e('Services Offered', 'medical-clinic'); ?></h4>
            <div class="services-list">
                <?php foreach ($related_services as $service): ?>
                    <a href="<?php echo get_permalink($service->ID); ?>" class="service-link">
                        <?php echo esc_html($service->post_title); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</article><!-- #doctor-<?php the_ID(); ?> -->