<?php
/**
 * Template Name: Services
 * Description: Services page template displaying all medical services
 */

get_header();

// Get all medical services
$services_query = new WP_Query(array(
    'post_type' => 'medical_service',
    'posts_per_page' => -1,
    'orderby' => 'menu_order',
    'order' => 'ASC'
));
?>

<div class="services-page">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header text-center">
            <h1>Our Medical Services</h1>
            <p class="lead">Comprehensive healthcare services provided by our experienced medical professionals</p>
        </div>

        <?php if ($services_query->have_posts()): ?>
            <div class="services-grid">
                <div class="row">
                    <?php while ($services_query->have_posts()): $services_query->the_post(); ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="service-card">
                                <?php if (has_post_thumbnail()): ?>
                                    <div class="service-image">
                                        <?php the_post_thumbnail('medium'); ?>
                                    </div>
                                <?php endif; ?>

                                <div class="service-content">
                                    <h3><?php the_title(); ?></h3>
                                    <div class="service-excerpt">
                                        <?php the_excerpt(); ?>
                                    </div>

                                    <?php
                                    $duration = get_post_meta(get_the_ID(), '_service_duration', true);
                                    $price = get_post_meta(get_the_ID(), '_service_price', true);
                                    ?>

                                    <div class="service-meta">
                                        <?php if ($duration): ?>
                                            <span class="service-duration">
                                                <i class="fas fa-clock"></i> <?php echo esc_html($duration); ?> min
                                            </span>
                                        <?php endif; ?>

                                        <?php if ($price): ?>
                                            <span class="service-price">
                                                <i class="fas fa-dollar-sign"></i> <?php echo esc_html($price); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="service-actions">
                                        <a href="<?php the_permalink(); ?>" class="btn btn-outline-primary">Learn More</a>
                                        <a href="<?php echo get_permalink(get_page_by_path('book-appointment')); ?>" class="btn btn-primary">Book Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            </div>
        <?php else: ?>
            <div class="no-services text-center">
                <i class="fas fa-stethoscope"></i>
                <h3>No services found</h3>
                <p>Please check back later for our available medical services.</p>
            </div>
        <?php endif; ?>

        <!-- Service Categories -->
        <?php
        $service_categories = get_terms(array(
            'taxonomy' => 'service_category',
            'hide_empty' => true,
        ));

        if (!empty($service_categories)):
        ?>
            <div class="service-categories">
                <h2>Service Categories</h2>
                <div class="categories-grid">
                    <div class="row">
                        <?php foreach ($service_categories as $category): ?>
                            <div class="col-md-3">
                                <div class="category-card">
                                    <h4><?php echo esc_html($category->name); ?></h4>
                                    <p><?php echo esc_html($category->description); ?></p>
                                    <a href="<?php echo get_term_link($category); ?>" class="btn btn-outline-primary btn-sm">View Services</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Call to Action -->
        <div class="services-cta">
            <div class="cta-content">
                <h2>Ready to Schedule Your Appointment?</h2>
                <p>Our friendly staff is here to help you choose the right service for your healthcare needs.</p>
                <div class="cta-buttons">
                    <a href="<?php echo get_permalink(get_page_by_path('book-appointment')); ?>" class="btn btn-primary btn-lg">Book Appointment</a>
                    <a href="<?php echo get_permalink(get_page_by_path('contact')); ?>" class="btn btn-outline-primary btn-lg">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>