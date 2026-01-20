<?php
/**
 * SEO optimizations for Medical Clinic Theme
 *
 * @package Medical_Clinic_Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * SEO setup and optimizations
 */
function medical_clinic_seo_setup() {
    // Add meta description and keywords
    add_action('wp_head', 'medical_clinic_meta_tags', 1);

    // Add canonical URLs
    add_action('wp_head', 'medical_clinic_canonical_url');

    // Add Open Graph meta tags
    add_action('wp_head', 'medical_clinic_open_graph_tags');

    // Add Twitter Card meta tags
    add_action('wp_head', 'medical_clinic_twitter_card_tags');

    // Add structured data for local business
    add_action('wp_head', 'medical_clinic_local_business_schema');

    // Optimize title tags
    add_filter('wp_title', 'medical_clinic_optimize_title', 10, 3);
    add_filter('document_title_parts', 'medical_clinic_document_title_parts');

    // Add breadcrumbs
    add_action('wp_head', 'medical_clinic_breadcrumbs_schema');

    // Optimize robots meta
    add_action('wp_head', 'medical_clinic_robots_meta');

    // Add sitemap links
    add_action('wp_head', 'medical_clinic_sitemap_links');

    // Optimize image alt texts
    add_filter('wp_get_attachment_image_attributes', 'medical_clinic_image_seo_attributes', 10, 3);

    // Add focus keywords to posts
    add_action('add_meta_boxes', 'medical_clinic_focus_keyword_meta_box');

    // Save focus keyword
    add_action('save_post', 'medical_clinic_save_focus_keyword');

    // Add SEO analysis to admin
    add_action('admin_menu', 'medical_clinic_seo_analysis_menu');
}
add_action('after_setup_theme', 'medical_clinic_seo_setup');

/**
 * Add meta description and keywords
 */
function medical_clinic_meta_tags() {
    global $post;

    // Default meta description
    $meta_description = get_bloginfo('description');
    $meta_keywords = 'medical clinic, healthcare, doctor, medical services';

    if (is_singular() && !empty($post)) {
        // Get excerpt for meta description
        $excerpt = get_the_excerpt($post);
        if (!empty($excerpt)) {
            $meta_description = wp_trim_words($excerpt, 25, '...');
        }

        // Get focus keyword for meta keywords
        $focus_keyword = get_post_meta($post->ID, '_medical_clinic_focus_keyword', true);
        if (!empty($focus_keyword)) {
            $meta_keywords = $focus_keyword;
        }

        // Add additional keywords based on post type
        if ($post->post_type === 'medical_service') {
            $meta_keywords .= ', medical services, healthcare services';
        } elseif ($post->post_type === 'doctor') {
            $meta_keywords .= ', physicians, medical professionals';
        } elseif ($post->post_type === 'health_article') {
            $meta_keywords .= ', health tips, medical advice, wellness';
        }
    } elseif (is_tax() || is_category() || is_tag()) {
        $term = get_queried_object();
        $meta_description = $term->description ?: sprintf(__('Browse %s at %s', 'medical-clinic'), $term->name, get_bloginfo('name'));
        $meta_keywords = $term->name;
    } elseif (is_author()) {
        $author = get_queried_object();
        $meta_description = sprintf(__('Articles by %s at %s', 'medical-clinic'), $author->display_name, get_bloginfo('name'));
        $meta_keywords = $author->display_name . ', medical articles, healthcare';
    }

    // Output meta tags
    echo '<meta name="description" content="' . esc_attr($meta_description) . '">' . "\n";
    echo '<meta name="keywords" content="' . esc_attr($meta_keywords) . '">' . "\n";

    // Add viewport meta tag for mobile SEO
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">' . "\n";

    // Add theme color for mobile browsers
    echo '<meta name="theme-color" content="#007cba">' . "\n";
}

/**
 * Add canonical URL
 */
function medical_clinic_canonical_url() {
    if (!is_singular()) {
        return;
    }

    global $post;
    $canonical_url = get_permalink($post->ID);

    // Handle pagination
    if (is_paged()) {
        $canonical_url = get_pagenum_link(get_query_var('paged'));
    }

    echo '<link rel="canonical" href="' . esc_url($canonical_url) . '">' . "\n";
}

/**
 * Add Open Graph meta tags
 */
function medical_clinic_open_graph_tags() {
    global $post;

    $og_title = get_bloginfo('name');
    $og_description = get_bloginfo('description');
    $og_url = get_bloginfo('url');
    $og_image = get_theme_mod('medical_clinic_og_default_image');
    $og_type = 'website';

    if (is_singular() && !empty($post)) {
        $og_title = get_the_title($post->ID);
        $og_description = get_the_excerpt($post->ID) ?: wp_trim_words(get_the_content($post->ID), 25);
        $og_url = get_permalink($post->ID);
        $og_type = 'article';

        // Get featured image for Open Graph
        if (has_post_thumbnail($post->ID)) {
            $og_image = get_the_post_thumbnail_url($post->ID, 'large');
        }
    } elseif (is_tax() || is_category() || is_tag()) {
        $term = get_queried_object();
        $og_title = $term->name . ' - ' . get_bloginfo('name');
        $og_description = $term->description ?: sprintf(__('Browse %s at %s', 'medical-clinic'), $term->name, get_bloginfo('name'));
        $og_url = get_term_link($term);
    }

    // Output Open Graph tags
    echo '<meta property="og:title" content="' . esc_attr($og_title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($og_description) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($og_url) . '">' . "\n";
    echo '<meta property="og:type" content="' . esc_attr($og_type) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";

    if ($og_image) {
        echo '<meta property="og:image" content="' . esc_url($og_image) . '">' . "\n";
        echo '<meta property="og:image:width" content="1200">' . "\n";
        echo '<meta property="og:image:height" content="630">' . "\n";
    }

    // Add Facebook app ID if set
    $fb_app_id = get_theme_mod('medical_clinic_facebook_app_id');
    if ($fb_app_id) {
        echo '<meta property="fb:app_id" content="' . esc_attr($fb_app_id) . '">' . "\n";
    }
}

/**
 * Add Twitter Card meta tags
 */
function medical_clinic_twitter_card_tags() {
    global $post;

    $twitter_card = 'summary_large_image';
    $twitter_title = get_bloginfo('name');
    $twitter_description = get_bloginfo('description');
    $twitter_image = get_theme_mod('medical_clinic_twitter_default_image');

    if (is_singular() && !empty($post)) {
        $twitter_title = get_the_title($post->ID);
        $twitter_description = get_the_excerpt($post->ID) ?: wp_trim_words(get_the_content($post->ID), 25);

        if (has_post_thumbnail($post->ID)) {
            $twitter_image = get_the_post_thumbnail_url($post->ID, 'large');
        }
    }

    // Output Twitter Card tags
    echo '<meta name="twitter:card" content="' . esc_attr($twitter_card) . '">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($twitter_title) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($twitter_description) . '">' . "\n";

    if ($twitter_image) {
        echo '<meta name="twitter:image" content="' . esc_url($twitter_image) . '">' . "\n";
    }

    // Add Twitter site handle if set
    $twitter_handle = get_theme_mod('medical_clinic_twitter_handle');
    if ($twitter_handle) {
        echo '<meta name="twitter:site" content="' . esc_attr($twitter_handle) . '">' . "\n";
    }
}

/**
 * Add local business structured data
 */
function medical_clinic_local_business_schema() {
    $clinic_name = get_theme_mod('medical_clinic_name', get_bloginfo('name'));
    $clinic_description = get_theme_mod('medical_clinic_description', get_bloginfo('description'));
    $clinic_address = get_theme_mod('medical_clinic_address');
    $clinic_phone = get_theme_mod('medical_clinic_phone');
    $clinic_email = get_theme_mod('medical_clinic_email', get_bloginfo('admin_email'));
    $clinic_website = get_theme_mod('medical_clinic_website', get_bloginfo('url'));
    $clinic_logo = get_theme_mod('medical_clinic_logo');
    $clinic_image = get_theme_mod('medical_clinic_image');

    if (!$clinic_name || !$clinic_address) {
        return;
    }

    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'MedicalBusiness',
        'name' => $clinic_name,
        'description' => $clinic_description,
        'url' => $clinic_website,
        'telephone' => $clinic_phone,
        'email' => $clinic_email,
        'address' => array(
            '@type' => 'PostalAddress',
            'streetAddress' => $clinic_address,
        ),
        'medicalSpecialty' => 'General Practice',
        'availableService' => array(
            '@type' => 'MedicalService',
            'name' => 'Primary Care',
            'description' => 'Comprehensive primary healthcare services'
        ),
        'openingHours' => 'Mo-Fr 09:00-17:00',
        'priceRange' => '$$'
    );

    if ($clinic_logo) {
        $schema['logo'] = $clinic_logo;
    }

    if ($clinic_image) {
        $schema['image'] = $clinic_image;
    }

    echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>' . "\n";
}

/**
 * Optimize title tags
 */
function medical_clinic_optimize_title($title, $sep, $seplocation) {
    if (is_front_page()) {
        return get_bloginfo('name') . ' ' . $sep . ' ' . get_bloginfo('description');
    }

    if (is_singular()) {
        global $post;
        $custom_title = get_post_meta($post->ID, '_medical_clinic_seo_title', true);
        if ($custom_title) {
            return $custom_title;
        }
    }

    return $title;
}

/**
 * Optimize document title parts
 */
function medical_clinic_document_title_parts($title_parts) {
    if (is_singular()) {
        global $post;
        $custom_title = get_post_meta($post->ID, '_medical_clinic_seo_title', true);
        if ($custom_title) {
            $title_parts['title'] = $custom_title;
        }
    }

    return $title_parts;
}

/**
 * Add breadcrumbs structured data
 */
function medical_clinic_breadcrumbs_schema() {
    if (is_front_page()) {
        return;
    }

    $breadcrumbs = array(
        array(
            '@type' => 'ListItem',
            'position' => 1,
            'name' => __('Home', 'medical-clinic'),
            'item' => get_bloginfo('url')
        )
    );

    $position = 2;

    if (is_singular()) {
        global $post;
        $breadcrumbs[] = array(
            '@type' => 'ListItem',
            'position' => $position,
            'name' => get_the_title($post->ID),
            'item' => get_permalink($post->ID)
        );
    } elseif (is_tax() || is_category() || is_tag()) {
        $term = get_queried_object();
        $breadcrumbs[] = array(
            '@type' => 'ListItem',
            'position' => $position,
            'name' => $term->name,
            'item' => get_term_link($term)
        );
    } elseif (is_author()) {
        $author = get_queried_object();
        $breadcrumbs[] = array(
            '@type' => 'ListItem',
            'position' => $position,
            'name' => $author->display_name,
            'item' => get_author_posts_url($author->ID)
        );
    }

    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $breadcrumbs
    );

    echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>' . "\n";
}

/**
 * Display breadcrumbs navigation
 */
function medical_clinic_breadcrumb() {
    if (is_front_page()) {
        return;
    }

    $breadcrumbs = array();
    $breadcrumbs[] = array(
        'title' => __('Home', 'medical-clinic'),
        'url' => home_url('/'),
        'current' => false
    );

    if (is_category() || is_single()) {
        $categories = get_the_category();
        if (!empty($categories)) {
            $breadcrumbs[] = array(
                'title' => $categories[0]->name,
                'url' => get_category_link($categories[0]->term_id),
                'current' => is_category()
            );
        }

        if (is_single()) {
            $breadcrumbs[] = array(
                'title' => get_the_title(),
                'url' => '',
                'current' => true
            );
        }
    } elseif (is_page()) {
        $ancestors = get_post_ancestors(get_the_ID());
        $ancestors = array_reverse($ancestors);

        foreach ($ancestors as $ancestor) {
            $breadcrumbs[] = array(
                'title' => get_the_title($ancestor),
                'url' => get_permalink($ancestor),
                'current' => false
            );
        }

        $breadcrumbs[] = array(
            'title' => get_the_title(),
            'url' => '',
            'current' => true
        );
    } elseif (is_search()) {
        $breadcrumbs[] = array(
            'title' => sprintf(__('Search Results for: %s', 'medical-clinic'), get_search_query()),
            'url' => '',
            'current' => true
        );
    } elseif (is_404()) {
        $breadcrumbs[] = array(
            'title' => __('Page Not Found', 'medical-clinic'),
            'url' => '',
            'current' => true
        );
    }

    if (!empty($breadcrumbs)) {
        echo '<nav class="breadcrumb" aria-label="' . esc_attr__('Breadcrumb', 'medical-clinic') . '">';
        echo '<div class="container">';
        echo '<ol class="breadcrumb-list">';

        foreach ($breadcrumbs as $crumb) {
            if ($crumb['current']) {
                echo '<li class="breadcrumb-item current">' . esc_html($crumb['title']) . '</li>';
            } else {
                echo '<li class="breadcrumb-item"><a href="' . esc_url($crumb['url']) . '">' . esc_html($crumb['title']) . '</a></li>';
            }
        }

        echo '</ol>';
        echo '</div>';
        echo '</nav>';
    }
}

/**
 * Add robots meta tag
 */
function medical_clinic_robots_meta() {
    $robots = 'index, follow';

    if (is_search() || is_404()) {
        $robots = 'noindex, follow';
    }

    if (get_option('blog_public') == 0) {
        $robots = 'noindex, nofollow';
    }

    echo '<meta name="robots" content="' . esc_attr($robots) . '">' . "\n";
}

/**
 * Add sitemap links
 */
function medical_clinic_sitemap_links() {
    echo '<link rel="sitemap" type="application/xml" href="' . esc_url(home_url('/sitemap.xml')) . '">' . "\n";
    echo '<link rel="sitemap" type="application/xml" href="' . esc_url(home_url('/sitemap-index.xml')) . '">' . "\n";
}

/**
 * Optimize image SEO attributes
 */
function medical_clinic_image_seo_attributes($attr, $attachment, $size) {
    if (empty($attr['alt'])) {
        $attr['alt'] = get_post_meta($attachment->ID, '_wp_attachment_image_alt', true);
        if (empty($attr['alt'])) {
            $attr['alt'] = get_the_title($attachment->ID);
        }
    }

    // Add title attribute for SEO
    if (empty($attr['title'])) {
        $attr['title'] = get_the_title($attachment->ID);
    }

    return $attr;
}

/**
 * Add focus keyword meta box
 */
function medical_clinic_focus_keyword_meta_box() {
    $post_types = array('post', 'page', 'medical_service', 'doctor', 'health_article');
    foreach ($post_types as $post_type) {
        add_meta_box(
            'medical_clinic_focus_keyword',
            __('SEO Focus Keyword', 'medical-clinic'),
            'medical_clinic_focus_keyword_meta_box_callback',
            $post_type,
            'side',
            'default'
        );
    }
}

/**
 * Focus keyword meta box callback
 */
function medical_clinic_focus_keyword_meta_box_callback($post) {
    wp_nonce_field('medical_clinic_focus_keyword_nonce', 'medical_clinic_focus_keyword_nonce');

    $focus_keyword = get_post_meta($post->ID, '_medical_clinic_focus_keyword', true);
    $seo_title = get_post_meta($post->ID, '_medical_clinic_seo_title', true);

    echo '<p><label for="medical_clinic_focus_keyword">' . __('Focus Keyword:', 'medical-clinic') . '</label></p>';
    echo '<input type="text" id="medical_clinic_focus_keyword" name="medical_clinic_focus_keyword" value="' . esc_attr($focus_keyword) . '" style="width: 100%;">';

    echo '<p><label for="medical_clinic_seo_title">' . __('Custom SEO Title:', 'medical-clinic') . '</label></p>';
    echo '<input type="text" id="medical_clinic_seo_title" name="medical_clinic_seo_title" value="' . esc_attr($seo_title) . '" style="width: 100%;">';
    echo '<p class="description">' . __('Leave empty to use default title. Recommended length: 50-60 characters.', 'medical-clinic') . '</p>';
}

/**
 * Save focus keyword
 */
function medical_clinic_save_focus_keyword($post_id) {
    if (!isset($_POST['medical_clinic_focus_keyword_nonce']) ||
        !wp_verify_nonce($_POST['medical_clinic_focus_keyword_nonce'], 'medical_clinic_focus_keyword_nonce')) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['medical_clinic_focus_keyword'])) {
        update_post_meta($post_id, '_medical_clinic_focus_keyword', sanitize_text_field($_POST['medical_clinic_focus_keyword']));
    }

    if (isset($_POST['medical_clinic_seo_title'])) {
        update_post_meta($post_id, '_medical_clinic_seo_title', sanitize_text_field($_POST['medical_clinic_seo_title']));
    }
}

/**
 * Add SEO analysis menu
 */
function medical_clinic_seo_analysis_menu() {
    add_submenu_page(
        'tools.php',
        __('SEO Analysis', 'medical-clinic'),
        __('SEO Analysis', 'medical-clinic'),
        'manage_options',
        'medical-clinic-seo-analysis',
        'medical_clinic_seo_analysis_page'
    );
}

/**
 * SEO analysis page
 */
function medical_clinic_seo_analysis_page() {
    ?>
    <div class="wrap">
        <h1><?php _e('SEO Analysis', 'medical-clinic'); ?></h1>

        <div class="seo-analysis-container">
            <div class="seo-checks">
                <h2><?php _e('SEO Health Checks', 'medical-clinic'); ?></h2>

                <div class="seo-check-item">
                    <h3><?php _e('Meta Descriptions', 'medical-clinic'); ?></h3>
                    <p><?php _e('Check if pages have proper meta descriptions.', 'medical-clinic'); ?></p>
                    <button class="button" id="check-meta-descriptions"><?php _e('Run Check', 'medical-clinic'); ?></button>
                    <div id="meta-description-results"></div>
                </div>

                <div class="seo-check-item">
                    <h3><?php _e('Image Alt Texts', 'medical-clinic'); ?></h3>
                    <p><?php _e('Check if images have alt text for accessibility and SEO.', 'medical-clinic'); ?></p>
                    <button class="button" id="check-image-alt"><?php _e('Run Check', 'medical-clinic'); ?></button>
                    <div id="image-alt-results"></div>
                </div>

                <div class="seo-check-item">
                    <h3><?php _e('Focus Keywords', 'medical-clinic'); ?></h3>
                    <p><?php _e('Check posts with focus keywords set.', 'medical-clinic'); ?></p>
                    <button class="button" id="check-focus-keywords"><?php _e('Run Check', 'medical-clinic'); ?></button>
                    <div id="focus-keyword-results"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
    jQuery(document).ready(function($) {
        $('#check-meta-descriptions').click(function() {
            $(this).prop('disabled', true).text('<?php _e('Checking...', 'medical-clinic'); ?>');

            $.ajax({
                url: ajaxurl,
                data: { action: 'medical_clinic_seo_check_meta_descriptions' },
                success: function(response) {
                    $('#meta-description-results').html(response);
                    $('#check-meta-descriptions').prop('disabled', false).text('<?php _e('Run Check', 'medical-clinic'); ?>');
                }
            });
        });

        $('#check-image-alt').click(function() {
            $(this).prop('disabled', true).text('<?php _e('Checking...', 'medical-clinic'); ?>');

            $.ajax({
                url: ajaxurl,
                data: { action: 'medical_clinic_seo_check_image_alt' },
                success: function(response) {
                    $('#image-alt-results').html(response);
                    $('#check-image-alt').prop('disabled', false).text('<?php _e('Run Check', 'medical-clinic'); ?>');
                }
            });
        });

        $('#check-focus-keywords').click(function() {
            $(this).prop('disabled', true).text('<?php _e('Checking...', 'medical-clinic'); ?>');

            $.ajax({
                url: ajaxurl,
                data: { action: 'medical_clinic_seo_check_focus_keywords' },
                success: function(response) {
                    $('#focus-keyword-results').html(response);
                    $('#check-focus-keywords').prop('disabled', false).text('<?php _e('Run Check', 'medical-clinic'); ?>');
                }
            });
        });
    });
    </script>

    <style>
    .seo-analysis-container { margin-top: 20px; }
    .seo-checks { max-width: 800px; }
    .seo-check-item { background: #fff; border: 1px solid #ddd; padding: 20px; margin-bottom: 20px; border-radius: 4px; }
    .seo-check-item h3 { margin-top: 0; color: #007cba; }
    .seo-check-item button { margin-top: 10px; }
    </style>
    <?php
}

/**
 * AJAX handler for meta description check
 */
function medical_clinic_seo_check_meta_descriptions() {
    $posts_without_meta = get_posts(array(
        'post_type' => array('post', 'page', 'medical_service', 'doctor', 'health_article'),
        'meta_query' => array(
            array(
                'key' => '_yoast_wpseo_metadesc',
                'compare' => 'NOT EXISTS'
            )
        ),
        'posts_per_page' => 10
    ));

    if (empty($posts_without_meta)) {
        echo '<p style="color: green;">' . __('All posts have meta descriptions!', 'medical-clinic') . '</p>';
    } else {
        echo '<p style="color: orange;">' . sprintf(__('Found %d posts without meta descriptions:', 'medical-clinic'), count($posts_without_meta)) . '</p>';
        echo '<ul>';
        foreach ($posts_without_meta as $post) {
            echo '<li><a href="' . get_edit_post_link($post->ID) . '">' . esc_html($post->post_title) . '</a></li>';
        }
        echo '</ul>';
    }

    wp_die();
}
add_action('wp_ajax_medical_clinic_seo_check_meta_descriptions', 'medical_clinic_seo_check_meta_descriptions');

/**
 * AJAX handler for image alt check
 */
function medical_clinic_seo_check_image_alt() {
    global $wpdb;

    $images_without_alt = $wpdb->get_results("
        SELECT p.ID, p.post_title
        FROM {$wpdb->posts} p
        INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
        WHERE p.post_type = 'attachment'
        AND pm.meta_key = '_wp_attachment_metadata'
        AND NOT EXISTS (
            SELECT 1 FROM {$wpdb->postmeta} pm2
            WHERE pm2.post_id = p.ID
            AND pm2.meta_key = '_wp_attachment_image_alt'
            AND pm2.meta_value != ''
        )
        LIMIT 10
    ");

    if (empty($images_without_alt)) {
        echo '<p style="color: green;">' . __('All images have alt text!', 'medical-clinic') . '</p>';
    } else {
        echo '<p style="color: orange;">' . sprintf(__('Found %d images without alt text:', 'medical-clinic'), count($images_without_alt)) . '</p>';
        echo '<ul>';
        foreach ($images_without_alt as $image) {
            echo '<li><a href="' . get_edit_post_link($image->ID) . '">' . esc_html($image->post_title) . '</a></li>';
        }
        echo '</ul>';
    }

    wp_die();
}
add_action('wp_ajax_medical_clinic_seo_check_image_alt', 'medical_clinic_seo_check_image_alt');

/**
 * AJAX handler for focus keywords check
 */
function medical_clinic_seo_check_focus_keywords() {
    $posts_with_keywords = get_posts(array(
        'post_type' => array('post', 'page', 'medical_service', 'doctor', 'health_article'),
        'meta_query' => array(
            array(
                'key' => '_medical_clinic_focus_keyword',
                'compare' => 'EXISTS'
            )
        ),
        'posts_per_page' => -1
    ));

    $total_posts = wp_count_posts('post')->publish + wp_count_posts('page')->publish +
                   wp_count_posts('medical_service')->publish + wp_count_posts('doctor')->publish +
                   wp_count_posts('health_article')->publish;

    $percentage = round((count($posts_with_keywords) / $total_posts) * 100, 1);

    echo '<p>' . sprintf(__('Posts with focus keywords: %d/%d (%s%%)', 'medical-clinic'), count($posts_with_keywords), $total_posts, $percentage) . '</p>';

    if ($percentage < 50) {
        echo '<p style="color: orange;">' . __('Consider adding focus keywords to more posts for better SEO.', 'medical-clinic') . '</p>';
    } else {
        echo '<p style="color: green;">' . __('Good job! Most posts have focus keywords.', 'medical-clinic') . '</p>';
    }

    wp_die();
}
add_action('wp_ajax_medical_clinic_seo_check_focus_keywords', 'medical_clinic_seo_check_focus_keywords');

/**
 * Add SEO score to posts list
 */
function medical_clinic_seo_score_column($columns) {
    $columns['seo_score'] = __('SEO Score', 'medical-clinic');
    return $columns;
}
add_filter('manage_post_posts_columns', 'medical_clinic_seo_score_column');
add_filter('manage_page_posts_columns', 'medical_clinic_seo_score_column');
add_filter('manage_medical_service_posts_columns', 'medical_clinic_seo_score_column');
add_filter('manage_doctor_posts_columns', 'medical_clinic_seo_score_column');
add_filter('manage_health_article_posts_columns', 'medical_clinic_seo_score_column');

/**
 * Display SEO score in posts list
 */
function medical_clinic_seo_score_column_content($column, $post_id) {
    if ($column === 'seo_score') {
        $score = 0;
        $max_score = 100;

        // Check title length (optimal: 30-60 characters)
        $title = get_the_title($post_id);
        if (strlen($title) >= 30 && strlen($title) <= 60) {
            $score += 20;
        } elseif (strlen($title) > 0) {
            $score += 10;
        }

        // Check if has focus keyword
        $focus_keyword = get_post_meta($post_id, '_medical_clinic_focus_keyword', true);
        if (!empty($focus_keyword)) {
            $score += 20;
        }

        // Check if has featured image
        if (has_post_thumbnail($post_id)) {
            $score += 20;
        }

        // Check content length (optimal: >300 words)
        $content = get_post_field('post_content', $post_id);
        $word_count = str_word_count(strip_tags($content));
        if ($word_count > 300) {
            $score += 20;
        } elseif ($word_count > 100) {
            $score += 10;
        }

        // Check if has excerpt
        $excerpt = get_the_excerpt($post_id);
        if (!empty($excerpt) && strlen($excerpt) > 10) {
            $score += 20;
        }

        $color = $score >= 80 ? 'green' : ($score >= 60 ? 'orange' : 'red');
        echo '<span style="color: ' . $color . '; font-weight: bold;">' . $score . '/100</span>';
    }
}
add_action('manage_post_posts_custom_column', 'medical_clinic_seo_score_column_content', 10, 2);
add_action('manage_page_posts_custom_column', 'medical_clinic_seo_score_column_content', 10, 2);
add_action('manage_medical_service_posts_custom_column', 'medical_clinic_seo_score_column_content', 10, 2);
add_action('manage_doctor_posts_custom_column', 'medical_clinic_seo_score_column_content', 10, 2);
add_action('manage_health_article_posts_custom_column', 'medical_clinic_seo_score_column_content', 10, 2);