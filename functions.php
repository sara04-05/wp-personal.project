<?php
/**
 * Medical Clinic Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Medical_Clinic_Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup
 */
function medical_clinic_setup() {
    // Add default posts and comments RSS feed links to head.
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title.
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support('post-thumbnails');

    // This theme uses wp_nav_menu() in one location.
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'medical-clinic'),
        'footer' => esc_html__('Footer Menu', 'medical-clinic'),
    ));

    // Switch default core markup for search form, comment form, and comments to output valid HTML5.
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Add theme support for selective refresh for widgets.
    add_theme_support('customize-selective-refresh-widgets');

    // Add support for custom logo.
    add_theme_support('custom-logo', array(
        'height' => 100,
        'width' => 400,
        'flex-width' => true,
        'flex-height' => true,
    ));

    // Add support for post formats.
    add_theme_support('post-formats', array(
        'aside',
        'gallery',
        'link',
        'image',
        'quote',
        'status',
        'video',
        'audio',
        'chat',
    ));

    // Add support for editor styles.
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor-style.css');

    // Add support for responsive embedded content.
    add_theme_support('responsive-embeds');

    // Add support for custom background.
    add_theme_support('custom-background');

    // Add support for custom header.
    add_theme_support('custom-header');
}
add_action('after_setup_theme', 'medical_clinic_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 */
function medical_clinic_content_width() {
    $GLOBALS['content_width'] = apply_filters('medical_clinic_content_width', 1200);
}
add_action('after_setup_theme', 'medical_clinic_content_width', 0);

/**
 * Register widget area.
 */
function medical_clinic_widgets_init() {
    register_sidebar(array(
        'name' => esc_html__('Sidebar', 'medical-clinic'),
        'id' => 'sidebar-1',
        'description' => esc_html__('Add widgets here.', 'medical-clinic'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',
    ));

    register_sidebar(array(
        'name' => esc_html__('Footer Widgets', 'medical-clinic'),
        'id' => 'footer-widgets',
        'description' => esc_html__('Add footer widgets here.', 'medical-clinic'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="footer-widget-title">',
        'after_title' => '</h3>',
    ));
}
add_action('widgets_init', 'medical_clinic_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function medical_clinic_scripts() {
    wp_enqueue_style('medical-clinic-style', get_stylesheet_uri(), array(), '1.0.0');
    wp_enqueue_style('medical-clinic-main', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0.0');

    wp_enqueue_script('medical-clinic-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), '1.0.0', true);
    wp_enqueue_script('medical-clinic-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true);

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }

    // Localize script for AJAX
    wp_localize_script('medical-clinic-main', 'medical_clinic_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('medical_clinic_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'medical_clinic_scripts');

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Custom post types and taxonomies.
 */
require get_template_directory() . '/inc/custom-post-types.php';

/**
 * Custom meta boxes.
 */
require get_template_directory() . '/inc/meta-boxes.php';

/**
 * Appointment system.
 */
require get_template_directory() . '/inc/appointments.php';

/**
 * Patient portal.
 */
require get_template_directory() . '/inc/patient-portal.php';

/**
 * Medical tools.
 */
require get_template_directory() . '/inc/medical-tools.php';

/**
 * Security functions.
 */
require get_template_directory() . '/inc/security.php';

/**
 * Admin functions.
 */
require get_template_directory() . '/inc/admin.php';

/**
 * Gutenberg blocks.
 */
require get_template_directory() . '/inc/blocks.php';

/**
 * Schema markup.
 */
require get_template_directory() . '/inc/schema.php';

/**
 * Accessibility features.
 */
require get_template_directory() . '/inc/accessibility.php';

/**
 * Performance optimizations.
 */
require get_template_directory() . '/inc/performance.php';

/**
 * SEO optimizations.
 */
require get_template_directory() . '/inc/seo.php';

/**
 * Utility functions.
 */
require get_template_directory() . '/inc/utilities.php';

/**
 * Accessibility functions.
 */
require get_template_directory() . '/inc/accessibility.php';

/**
 * Performance optimizations.
 */
require get_template_directory() . '/inc/performance.php';

/**
 * Custom user roles.
 */
function medical_clinic_add_roles() {
    add_role('patient', __('Patient', 'medical-clinic'), array(
        'read' => true,
    ));

    add_role('doctor', __('Doctor', 'medical-clinic'), array(
        'read' => true,
        'edit_posts' => true,
        'publish_posts' => true,
    ));
}
add_action('init', 'medical_clinic_add_roles');

/**
 * Add custom body classes.
 */
function medical_clinic_body_classes($classes) {
    // Adds a class of hfeed to non-singular pages.
    if (!is_singular()) {
        $classes[] = 'hfeed';
    }

    // Adds a class of no-sidebar when there is no sidebar present.
    if (!is_active_sidebar('sidebar-1')) {
        $classes[] = 'no-sidebar';
    }

    return $classes;
}
add_filter('body_class', 'medical_clinic_body_classes');

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function medical_clinic_pingback_header() {
    if (is_singular() && pings_open()) {
        printf('<link rel="pingback" href="%s">', esc_url(get_bloginfo('pingback_url')));
    }
}
add_action('wp_head', 'medical_clinic_pingback_header');

/**
 * Custom excerpt length.
 */
function medical_clinic_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'medical_clinic_excerpt_length', 999);

/**
 * Custom excerpt more.
 */
function medical_clinic_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'medical_clinic_excerpt_more');

/**
 * Custom login logo.
 */
function medical_clinic_login_logo() {
    ?>
    <style type="text/css">
        #login h1 a, .login h1 a {
            background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/assets/images/login-logo.png);
            height: 100px;
            width: 320px;
            background-size: 320px 100px;
            background-repeat: no-repeat;
            padding-bottom: 30px;
        }
    </style>
    <?php
}
add_action('login_enqueue_scripts', 'medical_clinic_login_logo');

/**
 * Custom login logo URL.
 */
function medical_clinic_login_logo_url() {
    return home_url();
}
add_filter('login_headerurl', 'medical_clinic_login_logo_url');

/**
 * Custom login logo title.
 */
function medical_clinic_login_logo_url_title() {
    return get_bloginfo('name');
}
add_filter('login_headertitle', 'medical_clinic_login_logo_url_title');

/**
 * Remove admin bar for patients.
 */
function medical_clinic_remove_admin_bar() {
    if (current_user_can('patient')) {
        show_admin_bar(false);
    }
}
add_action('after_setup_theme', 'medical_clinic_remove_admin_bar');

/**
 * Custom dashboard for doctors.
 */
function medical_clinic_doctor_dashboard() {
    if (current_user_can('doctor')) {
        wp_redirect(admin_url('edit.php?post_type=appointment'));
        exit;
    }
}
add_action('admin_init', 'medical_clinic_doctor_dashboard');

/**
 * Add custom fields to user profile.
 */
function medical_clinic_user_contact_methods($user_contact) {
    $user_contact['phone'] = __('Phone Number', 'medical-clinic');
    $user_contact['emergency_contact'] = __('Emergency Contact', 'medical-clinic');
    $user_contact['medical_history'] = __('Medical History', 'medical-clinic');
    return $user_contact;
}
add_filter('user_contactmethods', 'medical_clinic_user_contact_methods');

/**
 * Custom search form.
 */
function medical_clinic_search_form($form) {
    $form = '<form role="search" method="get" class="search-form" action="' . home_url('/') . '">
        <label>
            <span class="screen-reader-text">' . _x('Search for:', 'label', 'medical-clinic') . '</span>
            <input type="search" class="search-field" placeholder="' . esc_attr_x('Search...', 'placeholder', 'medical-clinic') . '" value="' . get_search_query() . '" name="s" />
        </label>
        <input type="submit" class="search-submit" value="' . esc_attr_x('Search', 'submit button', 'medical-clinic') . '" />
    </form>';

    return $form;
}
add_filter('get_search_form', 'medical_clinic_search_form');

/**
 * Custom pagination.
 */
function medical_clinic_pagination() {
    global $wp_query;

    $big = 999999999; // need an unlikely integer

    $pages = paginate_links(array(
        'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
        'format' => '?paged=%#%',
        'current' => max(1, get_query_var('paged')),
        'total' => $wp_query->max_num_pages,
        'type' => 'array',
        'prev_next' => true,
        'prev_text' => __('« Previous', 'medical-clinic'),
        'next_text' => __('Next »', 'medical-clinic'),
    ));

    if (is_array($pages)) {
        echo '<nav class="pagination">';
        foreach ($pages as $page) {
            echo '<span class="page-link">' . $page . '</span>';
        }
        echo '</nav>';
    }
}

/**
 * Get reading time.
 */
function medical_clinic_reading_time() {
    $content = get_post_field('post_content', get_the_ID());
    $word_count = str_word_count(strip_tags($content));
    $reading_time = ceil($word_count / 200); // Assuming 200 words per minute

    return $reading_time . ' min read';
}

/**
 * Get related posts.
 */
function medical_clinic_related_posts($post_id, $number_posts = 3) {
    $categories = get_the_category($post_id);

    if (empty($categories)) {
        return array();
    }

    $category_ids = array();
    foreach ($categories as $category) {
        $category_ids[] = $category->term_id;
    }

    $args = array(
        'category__in' => $category_ids,
        'post__not_in' => array($post_id),
        'posts_per_page' => $number_posts,
        'orderby' => 'rand',
    );

    return get_posts($args);
}

/**
 * Custom archive title.
 */
function medical_clinic_archive_title($title) {
    if (is_category()) {
        $title = single_cat_title('', false);
    } elseif (is_tag()) {
        $title = single_tag_title('', false);
    } elseif (is_author()) {
        $title = '<span class="vcard">' . get_the_author() . '</span>';
    } elseif (is_post_type_archive()) {
        $title = post_type_archive_title('', false);
    } elseif (is_tax()) {
        $title = single_term_title('', false);
    }

    return $title;
}
add_filter('get_the_archive_title', 'medical_clinic_archive_title');

/**
 * Add schema markup to posts.
 */
function medical_clinic_schema_markup() {
    if (is_single()) {
        global $post;
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => get_the_title(),
            'author' => array(
                '@type' => 'Person',
                'name' => get_the_author(),
            ),
            'datePublished' => get_the_date('c'),
            'dateModified' => get_the_modified_date('c'),
        );

        echo '<script type="application/ld+json">' . json_encode($schema) . '</script>';
    }
}
add_action('wp_head', 'medical_clinic_schema_markup');

/**
 * Lazy load images.
 */
function medical_clinic_lazy_load_images($content) {
    if (is_feed() || is_preview()) {
        return $content;
    }

    $content = preg_replace('/<img(.*?)src=/i', '<img$1data-src=', $content);
    $content = preg_replace('/<img(.*?)class=["\'](.*?)["\'](.*?)>/i', '<img$1class="$2 lazy"$3>', $content);
    $content = preg_replace('/<img(.*?)(?!class=)(.*?)>/i', '<img$1 class="lazy"$2>', $content);

    return $content;
}
add_filter('the_content', 'medical_clinic_lazy_load_images');
add_filter('post_thumbnail_html', 'medical_clinic_lazy_load_images');
add_filter('get_avatar', 'medical_clinic_lazy_load_images');

/**
 * Add lazy load script.
 */
function medical_clinic_lazy_load_script() {
    wp_enqueue_script('lazy-load', get_template_directory_uri() . '/assets/js/lazy-load.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'medical_clinic_lazy_load_script');

/**
 * Custom 404 page.
 */
function medical_clinic_404_content() {
    ?>
    <div class="error-404 not-found">
        <header class="page-header">
            <h1 class="page-title"><?php esc_html_e('Oops! That page can\'t be found.', 'medical-clinic'); ?></h1>
        </header>

        <div class="page-content">
            <p><?php esc_html_e('It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'medical-clinic'); ?></p>

            <?php get_search_form(); ?>

            <div class="widget widget_categories">
                <h2 class="widget-title"><?php esc_html_e('Most Used Categories', 'medical-clinic'); ?></h2>
                <ul>
                    <?php
                    wp_list_categories(array(
                        'orderby' => 'count',
                        'order' => 'DESC',
                        'show_count' => 1,
                        'title_li' => '',
                        'number' => 10,
                    ));
                    ?>
                </ul>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Emergency banner.
 */
function medical_clinic_emergency_banner() {
    $emergency_message = get_option('medical_clinic_emergency_message');
    $show_emergency = get_option('medical_clinic_show_emergency');

    if ($show_emergency && $emergency_message) {
        echo '<div class="emergency-banner show">' . esc_html($emergency_message) . '</div>';
    }
}
add_action('wp_body_open', 'medical_clinic_emergency_banner');

/**
 * Symptom checker logic (basic).
 */
function medical_clinic_symptom_checker() {
    // This is a basic implementation. In a real scenario, this would be more complex.
    $symptoms = isset($_POST['symptoms']) ? sanitize_text_field($_POST['symptoms']) : '';

    if ($symptoms) {
        // Simple logic - in reality, this would use a medical database
        $advice = 'Please consult a doctor for proper diagnosis.';

        if (strpos(strtolower($symptoms), 'headache') !== false) {
            $advice = 'For headaches, rest in a quiet, dark room. Stay hydrated. If severe, seek medical attention.';
        } elseif (strpos(strtolower($symptoms), 'fever') !== false) {
            $advice = 'For fever, take acetaminophen. Stay hydrated. If fever persists, see a doctor.';
        }

        return $advice;
    }

    return '';
}

/**
 * AJAX handler for symptom checker.
 */
function medical_clinic_symptom_checker_ajax() {
    check_ajax_referer('medical_clinic_nonce', 'nonce');

    $advice = medical_clinic_symptom_checker();

    wp_send_json_success($advice);
}
add_action('wp_ajax_symptom_checker', 'medical_clinic_symptom_checker_ajax');
add_action('wp_ajax_nopriv_symptom_checker', 'medical_clinic_symptom_checker_ajax');

/**
 * Smart search AJAX.
 */
function medical_clinic_smart_search_ajax() {
    check_ajax_referer('medical_clinic_nonce', 'nonce');

    $search_term = sanitize_text_field($_POST['search_term']);

    $args = array(
        'post_type' => array('post', 'medical_service', 'doctor', 'health_article'),
        's' => $search_term,
        'posts_per_page' => 5,
    );

    $query = new WP_Query($args);

    $results = array();
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $results[] = array(
                'title' => get_the_title(),
                'url' => get_permalink(),
                'type' => get_post_type(),
            );
        }
    }

    wp_reset_postdata();

    wp_send_json_success($results);
}
add_action('wp_ajax_smart_search', 'medical_clinic_smart_search_ajax');
add_action('wp_ajax_nopriv_smart_search', 'medical_clinic_smart_search_ajax');

/**
 * Dark mode toggle.
 */
function medical_clinic_dark_mode_toggle() {
    if (isset($_POST['dark_mode'])) {
        $dark_mode = sanitize_text_field($_POST['dark_mode']);
        setcookie('medical_clinic_dark_mode', $dark_mode, time() + (86400 * 30), "/"); // 30 days
        wp_send_json_success();
    }
}
add_action('wp_ajax_dark_mode_toggle', 'medical_clinic_dark_mode_toggle');
add_action('wp_ajax_nopriv_dark_mode_toggle', 'medical_clinic_dark_mode_toggle');

/**
 * Accessibility controls.
 */
function medical_clinic_accessibility_controls() {
    if (isset($_POST['action_type'])) {
        $action = sanitize_text_field($_POST['action_type']);
        setcookie('medical_clinic_accessibility_' . $action, '1', time() + (86400 * 30), "/");
        wp_send_json_success();
    }
}
add_action('wp_ajax_accessibility_controls', 'medical_clinic_accessibility_controls');
add_action('wp_ajax_nopriv_accessibility_controls', 'medical_clinic_accessibility_controls');

/**
 * Multi-language ready (basic setup).
 */
function medical_clinic_language_setup() {
    // This would integrate with a translation plugin like WPML or Polylang
    // For now, just load textdomain
    load_theme_textdomain('medical-clinic', get_template_directory() . '/languages');
}
add_action('after_setup_theme', 'medical_clinic_language_setup');

/**
 * Privacy notice.
 */
function medical_clinic_privacy_notice() {
    if (!is_user_logged_in()) {
        echo '<div class="privacy-notice">';
        echo '<p>' . __('This website collects personal information for appointment booking and medical services. By using this site, you agree to our privacy policy.', 'medical-clinic') . '</p>';
        echo '<a href="' . get_privacy_policy_url() . '">' . __('Privacy Policy', 'medical-clinic') . '</a>';
        echo '</div>';
    }
}
add_action('wp_footer', 'medical_clinic_privacy_notice');

/**
 * Custom admin settings.
 */
function medical_clinic_admin_menu() {
    add_menu_page(
        __('Medical Clinic Settings', 'medical-clinic'),
        __('Clinic Settings', 'medical-clinic'),
        'manage_options',
        'medical-clinic-settings',
        'medical_clinic_settings_page',
        'dashicons-admin-generic',
        30
    );
}
add_action('admin_menu', 'medical_clinic_admin_menu');

function medical_clinic_settings_page() {
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Medical Clinic Settings', 'medical-clinic'); ?></h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('medical_clinic_settings');
            do_settings_sections('medical_clinic_settings');
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

function medical_clinic_settings_init() {
    register_setting('medical_clinic_settings', 'medical_clinic_emergency_message');
    register_setting('medical_clinic_settings', 'medical_clinic_show_emergency');

    add_settings_section(
        'medical_clinic_emergency_section',
        __('Emergency Settings', 'medical-clinic'),
        null,
        'medical_clinic_settings'
    );

    add_settings_field(
        'medical_clinic_emergency_message',
        __('Emergency Message', 'medical-clinic'),
        'medical_clinic_emergency_message_callback',
        'medical_clinic_settings',
        'medical_clinic_emergency_section'
    );

    add_settings_field(
        'medical_clinic_show_emergency',
        __('Show Emergency Banner', 'medical-clinic'),
        'medical_clinic_show_emergency_callback',
        'medical_clinic_settings',
        'medical_clinic_emergency_section'
    );
}
add_action('admin_init', 'medical_clinic_settings_init');

function medical_clinic_emergency_message_callback() {
    $message = get_option('medical_clinic_emergency_message');
    echo '<textarea name="medical_clinic_emergency_message" rows="3" cols="50">' . esc_textarea($message) . '</textarea>';
}

function medical_clinic_show_emergency_callback() {
    $show = get_option('medical_clinic_show_emergency');
    echo '<input type="checkbox" name="medical_clinic_show_emergency" value="1"' . checked(1, $show, false) . ' />';
}

/**
 * Custom Gutenberg blocks.
 */
function medical_clinic_register_blocks() {
    wp_register_script(
        'medical-clinic-blocks',
        get_template_directory_uri() . '/assets/js/blocks.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        '1.0.0'
    );

    register_block_type('medical-clinic/doctor-cards', array(
        'editor_script' => 'medical-clinic-blocks',
        'render_callback' => 'medical_clinic_doctor_cards_block_render',
    ));

    register_block_type('medical-clinic/appointment-cta', array(
        'editor_script' => 'medical-clinic-blocks',
        'render_callback' => 'medical_clinic_appointment_cta_block_render',
    ));

    register_block_type('medical-clinic/medical-stats', array(
        'editor_script' => 'medical-clinic-blocks',
        'render_callback' => 'medical_clinic_medical_stats_block_render',
    ));
}
add_action('init', 'medical_clinic_register_blocks');

function medical_clinic_doctor_cards_block_render($attributes) {
    ob_start();
    ?>
    <div class="wp-block-doctor-cards">
        <?php
        $args = array(
            'post_type' => 'doctor',
            'posts_per_page' => isset($attributes['numberOfDoctors']) ? $attributes['numberOfDoctors'] : 3,
        );
        $doctors = new WP_Query($args);
        if ($doctors->have_posts()) {
            while ($doctors->have_posts()) {
                $doctors->the_post();
                get_template_part('template-parts/content', 'doctor-card');
            }
        }
        wp_reset_postdata();
        ?>
    </div>
    <?php
    return ob_get_clean();
}

function medical_clinic_appointment_cta_block_render($attributes) {
    ob_start();
    ?>
    <div class="wp-block-appointment-cta">
        <h2><?php echo esc_html($attributes['title'] ?? 'Book an Appointment'); ?></h2>
        <p><?php echo esc_html($attributes['description'] ?? 'Schedule your visit today.'); ?></p>
        <a href="<?php echo esc_url($attributes['buttonUrl'] ?? '#'); ?>" class="btn btn-primary">
            <?php echo esc_html($attributes['buttonText'] ?? 'Book Now'); ?>
        </a>
    </div>
    <?php
    return ob_get_clean();
}

function medical_clinic_medical_stats_block_render($attributes) {
    ob_start();
    ?>
    <div class="wp-block-medical-stats">
        <div class="stat">
            <div class="stat-number"><?php echo esc_html($attributes['patientsServed'] ?? '1000+'); ?></div>
            <div class="stat-label">Patients Served</div>
        </div>
        <div class="stat">
            <div class="stat-number"><?php echo esc_html($attributes['doctors'] ?? '50+'); ?></div>
            <div class="stat-label">Expert Doctors</div>
        </div>
        <div class="stat">
            <div class="stat-number"><?php echo esc_html($attributes['years'] ?? '20+'); ?></div>
            <div class="stat-label">Years of Experience</div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Custom page templates.
 */
function medical_clinic_page_templates($templates) {
    $templates['page-templates/appointment-booking.php'] = __('Appointment Booking', 'medical-clinic');
    $templates['page-templates/patient-portal.php'] = __('Patient Portal', 'medical-clinic');
    $templates['page-templates/online-consultation.php'] = __('Online Consultation', 'medical-clinic');
    return $templates;
}
add_filter('theme_page_templates', 'medical_clinic_page_templates');

function medical_clinic_redirect_page_template($template) {
    if (is_page_template('page-templates/appointment-booking.php')) {
        $template = get_template_directory() . '/page-templates/appointment-booking.php';
    } elseif (is_page_template('page-templates/patient-portal.php')) {
        $template = get_template_directory() . '/page-templates/patient-portal.php';
    } elseif (is_page_template('page-templates/online-consultation.php')) {
        $template = get_template_directory() . '/page-templates/online-consultation.php';
    }
    return $template;
}
add_filter('template_include', 'medical_clinic_redirect_page_template');

/**
 * Include required files.
 */
$inc_files = array(
    'inc/template-tags.php',
    'inc/template-functions.php',
    'inc/customizer.php',
    'inc/custom-post-types.php',
    'inc/meta-boxes.php',
    'inc/appointments.php',
    'inc/patient-portal.php',
    'inc/medical-tools.php',
    'inc/security.php',
    'inc/admin.php',
    'inc/blocks.php',
    'inc/schema.php',
    'inc/accessibility.php',
    'inc/performance.php',
);

foreach ($inc_files as $file) {
    $filepath = get_template_directory() . '/' . $file;
    if (file_exists($filepath)) {
        require $filepath;
    }
}