<?php
/**
 * Template Name: Doctors
 * Description: Doctors page template displaying all medical professionals
 */

get_header();

// Get all doctors
$doctors_query = new WP_Query(array(
    'post_type' => 'doctor',
    'posts_per_page' => -1,
    'meta_key' => '_doctor_featured',
    'orderby' => 'meta_value_num',
    'order' => 'DESC'
));
?>

<div class="doctors-page">
    <div class="container">
        <!-- Page Header -->
        <div class="page-header text-center">
            <h1>Meet Our Doctors</h1>
            <p class="lead">Experienced healthcare professionals dedicated to providing exceptional patient care</p>
        </div>

        <?php if ($doctors_query->have_posts()): ?>
            <div class="doctors-grid">
                <div class="row">
                    <?php while ($doctors_query->have_posts()): $doctors_query->the_post(); ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="doctor-card">
                                <?php if (has_post_thumbnail()): ?>
                                    <div class="doctor-image">
                                        <?php the_post_thumbnail('medium'); ?>
                                        <?php if (get_post_meta(get_the_ID(), '_doctor_featured', true)): ?>
                                            <span class="featured-badge">Featured</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="doctor-content">
                                    <h3><?php the_title(); ?></h3>

                                    <?php
                                    $specialties = get_post_meta(get_the_ID(), '_doctor_specialties', true);
                                    $experience = get_post_meta(get_the_ID(), '_doctor_experience', true);
                                    $education = get_post_meta(get_the_ID(), '_doctor_education', true);
                                    ?>

                                    <?php if ($specialties): ?>
                                        <div class="doctor-specialties">
                                            <?php
                                            if (is_array($specialties)) {
                                                echo '<span class="specialty">' . implode('</span><span class="specialty">', array_map('esc_html', $specialties)) . '</span>';
                                            } else {
                                                echo '<span class="specialty">' . esc_html($specialties) . '</span>';
                                            }
                                            ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="doctor-meta">
                                        <?php if ($experience): ?>
                                            <span class="experience">
                                                <i class="fas fa-briefcase"></i> <?php echo esc_html($experience); ?> years experience
                                            </span>
                                        <?php endif; ?>

                                        <?php if ($education): ?>
                                            <span class="education">
                                                <i class="fas fa-graduation-cap"></i> <?php echo esc_html($education); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="doctor-excerpt">
                                        <?php the_excerpt(); ?>
                                    </div>

                                    <div class="doctor-actions">
                                        <a href="<?php the_permalink(); ?>" class="btn btn-outline-primary">View Profile</a>
                                        <a href="<?php echo get_permalink(get_page_by_path('book-appointment')); ?>?doctor=<?php echo get_the_ID(); ?>" class="btn btn-primary">Book Appointment</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            </div>
        <?php else: ?>
            <div class="no-doctors text-center">
                <i class="fas fa-user-md"></i>
                <h3>No doctors found</h3>
                <p>Please check back later to meet our medical professionals.</p>
            </div>
        <?php endif; ?>

        <!-- Doctor Specialties Filter -->
        <?php
        $specialties = get_terms(array(
            'taxonomy' => 'doctor_specialty',
            'hide_empty' => true,
        ));

        if (!empty($specialties)):
        ?>
            <div class="specialties-filter">
                <h2>Find Doctors by Specialty</h2>
                <div class="specialties-grid">
                    <div class="row">
                        <?php foreach ($specialties as $specialty): ?>
                            <div class="col-md-3">
                                <div class="specialty-card">
                                    <h4><?php echo esc_html($specialty->name); ?></h4>
                                    <p><?php echo esc_html($specialty->description); ?></p>
                                    <span class="doctor-count"><?php echo $specialty->count; ?> doctors</span>
                                    <a href="<?php echo get_term_link($specialty); ?>" class="btn btn-outline-primary btn-sm">View Doctors</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Join Our Team -->
        <div class="join-team-cta">
            <div class="cta-content">
                <h2>Interested in Joining Our Team?</h2>
                <p>We're always looking for talented healthcare professionals to join our growing practice.</p>
                <div class="cta-buttons">
                    <a href="<?php echo get_permalink(get_page_by_path('contact')); ?>" class="btn btn-primary btn-lg">Contact Us</a>
                    <a href="#" class="btn btn-outline-primary btn-lg">View Openings</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>