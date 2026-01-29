<?php
/**
 * Hero Section Markup (styles/scripts moved to central assets)
 */
?>
<section class="hero-section" role="banner" aria-label="Welcome to Our Children's Medical Clinic">
    <div class="hero-container">
        <div class="hero-content">
            <h1 class="hero-headline">Caring for Your Little Heroes</h1>
            <p class="hero-subheading">Expert pediatric care with love, compassion, and a touch of magic to make every visit special.</p>
            <?php
            // Dynamic appointments link by slug (falls back to Page ID or slug URL)
            $appointments_page = get_page_by_path( 'appointments' );
            if ( $appointments_page && 'publish' === get_post_status( $appointments_page ) ) {
                $appointments_url = get_permalink( $appointments_page );
            } else {
                $fallback_page_id = 42; // replace with real ID if known
                if ( $fallback_page_id && get_post_status( $fallback_page_id ) ) {
                    $appointments_url = get_permalink( $fallback_page_id );
                } else {
                    $appointments_url = home_url( '/appointments/' );
                }
            }
            ?>
            <a href="<?php echo esc_url( $appointments_url ); ?>" class="hero-cta" aria-label="Book an appointment with our clinic">Book an Appointment</a>
        </div>
        <div class="hero-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
    </div>
</section>

