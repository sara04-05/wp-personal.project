<?php
/**
 * Template part for displaying medical service posts
 *
 * @package Medical_Clinic_Theme
 */

$service_id = get_the_ID();
$duration = get_post_meta($service_id, '_medical_clinic_service_duration', true);
$price = get_post_meta($service_id, '_medical_clinic_service_price', true);
$preparation = get_post_meta($service_id, '_medical_clinic_service_preparation', true);
$categories = medical_clinic_get_service_categories($service_id);

?>

<article id="service-<?php the_ID(); ?>" <?php post_class('service-card'); ?>>
    <div class="service-header">
        <?php if (has_post_thumbnail()): ?>
            <div class="service-icon">
                <?php the_post_thumbnail('medium', array('alt' => get_the_title())); ?>
            </div>
        <?php endif; ?>

        <div class="service-info">
            <header class="service-title">
                <?php the_title('<h2 class="service-name">', '</h2>'); ?>

                <?php if ($categories): ?>
                    <div class="service-categories">
                        <?php foreach ($categories as $category): ?>
                            <span class="category-tag"><?php echo esc_html($category->name); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </header>

            <div class="service-meta">
                <?php if ($duration): ?>
                    <div class="service-duration">
                        <i class="icon-clock" aria-hidden="true"></i>
                        <span><?php printf(__('%s minutes', 'medical-clinic'), esc_html($duration)); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($price): ?>
                    <div class="service-price">
                        <i class="icon-dollar" aria-hidden="true"></i>
                        <span><?php echo medical_clinic_format_currency($price); ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="service-content">
        <div class="service-description">
            <?php the_content(); ?>
        </div>

        <?php if ($preparation): ?>
            <div class="service-preparation">
                <h4><?php _e('Preparation Instructions', 'medical-clinic'); ?></h4>
                <div class="preparation-content">
                    <?php echo wp_kses_post($preparation); ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="service-actions">
            <a href="<?php echo esc_url(home_url('/book-appointment/?service=' . $service_id)); ?>" class="btn btn-primary">
                <?php _e('Book This Service', 'medical-clinic'); ?>
            </a>

            <a href="<?php echo get_permalink(); ?>" class="btn btn-outline">
                <?php _e('Learn More', 'medical-clinic'); ?>
            </a>
        </div>
    </div>

    <?php
    // Related doctors
    $related_doctors = medical_clinic_get_related_doctors($service_id, 3);
    if ($related_doctors):
    ?>
        <div class="related-doctors">
            <h4><?php _e('Our Specialists', 'medical-clinic'); ?></h4>
            <div class="doctors-list">
                <?php foreach ($related_doctors as $doctor): ?>
                    <div class="doctor-item">
                        <?php if (has_post_thumbnail($doctor->ID)): ?>
                            <div class="doctor-photo">
                                <?php echo get_the_post_thumbnail($doctor->ID, 'thumbnail', array('alt' => $doctor->post_title)); ?>
                            </div>
                        <?php endif; ?>
                        <div class="doctor-details">
                            <h5><a href="<?php echo get_permalink($doctor->ID); ?>"><?php echo esc_html($doctor->post_title); ?></a></h5>
                            <?php
                            $specialties = medical_clinic_get_doctor_specialties($doctor->ID);
                            if ($specialties):
                            ?>
                                <span class="doctor-specialty"><?php echo esc_html($specialties[0]->name); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</article><!-- #service-<?php the_ID(); ?> -->