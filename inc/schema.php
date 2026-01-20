<?php
/**
 * Schema markup for Medical Clinic Theme
 *
 * @package Medical_Clinic_Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add schema markup to pages
 */
function medical_clinic_schema_markup() {
    global $post;

    $schema = array();

    // Organization schema for homepage
    if (is_front_page()) {
        $schema = medical_clinic_get_organization_schema();
    }

    // Medical business schema
    if (is_front_page() || is_page('about')) {
        $medical_business = medical_clinic_get_medical_business_schema();
        if ($medical_business) {
            $schema = array_merge($schema, $medical_business);
        }
    }

    // Doctor schema
    if (is_singular('doctor')) {
        $doctor_schema = medical_clinic_get_doctor_schema($post->ID);
        if ($doctor_schema) {
            $schema[] = $doctor_schema;
        }
    }

    // Medical service schema
    if (is_singular('medical_service')) {
        $service_schema = medical_clinic_get_service_schema($post->ID);
        if ($service_schema) {
            $schema[] = $service_schema;
        }
    }

    // Article schema for health articles
    if (is_singular('health_article')) {
        $article_schema = medical_clinic_get_article_schema($post->ID);
        if ($article_schema) {
            $schema[] = $article_schema;
        }
    }

    // FAQ schema
    if (is_page() && has_shortcode(get_post_field('post_content', get_the_ID()), 'faq_accordion')) {
        $faq_schema = medical_clinic_get_faq_schema();
        if ($faq_schema) {
            $schema[] = $faq_schema;
        }
    }

    // Breadcrumb schema
    $breadcrumb_schema = medical_clinic_get_breadcrumb_schema();
    if ($breadcrumb_schema) {
        $schema[] = $breadcrumb_schema;
    }

    // Output schema
    if (!empty($schema)) {
        echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';
    }
}
add_action('wp_head', 'medical_clinic_schema_markup');

/**
 * Get organization schema
 */
function medical_clinic_get_organization_schema() {
    $clinic_name = get_option('medical_clinic_clinic_name', get_bloginfo('name'));
    $clinic_address = get_option('medical_clinic_clinic_address');
    $clinic_phone = get_option('medical_clinic_clinic_phone');
    $clinic_email = get_option('medical_clinic_clinic_email', get_bloginfo('admin_email'));

    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $clinic_name,
        'url' => home_url(),
        'logo' => get_site_icon_url(),
    );

    if ($clinic_address) {
        $schema['address'] = array(
            '@type' => 'PostalAddress',
            'streetAddress' => $clinic_address,
        );
    }

    if ($clinic_phone) {
        $schema['telephone'] = $clinic_phone;
    }

    if ($clinic_email) {
        $schema['email'] = $clinic_email;
    }

    // Add sameAs for social media if available
    $social_links = array();
    // Add social media links from theme options if implemented
    if (!empty($social_links)) {
        $schema['sameAs'] = $social_links;
    }

    return $schema;
}

/**
 * Get medical business schema
 */
function medical_clinic_get_medical_business_schema() {
    $clinic_name = get_option('medical_clinic_clinic_name', get_bloginfo('name'));
    $clinic_address = get_option('medical_clinic_clinic_address');
    $clinic_phone = get_option('medical_clinic_clinic_phone');
    $clinic_email = get_option('medical_clinic_clinic_email', get_bloginfo('admin_email'));
    $working_hours = get_option('medical_clinic_working_hours', 'Mon-Fri: 9AM-5PM, Sat: 9AM-1PM');

    if (!$clinic_address) {
        return false;
    }

    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'MedicalBusiness',
        'name' => $clinic_name,
        'url' => home_url(),
        'telephone' => $clinic_phone,
        'email' => $clinic_email,
        'address' => array(
            '@type' => 'PostalAddress',
            'streetAddress' => $clinic_address,
        ),
        'medicalSpecialty' => 'General Practice', // Can be customized based on clinic type
    );

    // Parse working hours
    $opening_hours = medical_clinic_parse_working_hours($working_hours);
    if ($opening_hours) {
        $schema['openingHours'] = $opening_hours;
    }

    return array($schema);
}

/**
 * Get doctor schema
 */
function medical_clinic_get_doctor_schema($doctor_id) {
    $doctor_name = get_the_title($doctor_id);
    $qualifications = get_post_meta($doctor_id, '_doctor_qualifications', true);
    $experience = get_post_meta($doctor_id, '_doctor_experience', true);
    $specializations = get_the_terms($doctor_id, 'specialization');
    $phone = get_post_meta($doctor_id, '_doctor_phone', true);
    $email = get_post_meta($doctor_id, '_doctor_email', true);

    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'Physician',
        'name' => $doctor_name,
        'url' => get_permalink($doctor_id),
    );

    if (has_post_thumbnail($doctor_id)) {
        $schema['image'] = get_the_post_thumbnail_url($doctor_id, 'full');
    }

    if ($qualifications) {
        $schema['credentials'] = $qualifications;
    }

    if ($experience) {
        $schema['yearsInPractice'] = intval($experience);
    }

    if ($specializations && !is_wp_error($specializations)) {
        $medical_specialties = array();
        foreach ($specializations as $spec) {
            $medical_specialties[] = $spec->name;
        }
        $schema['medicalSpecialty'] = $medical_specialties;
    }

    if ($phone) {
        $schema['telephone'] = $phone;
    }

    if ($email) {
        $schema['email'] = $email;
    }

    // Add affiliation with the clinic
    $clinic_name = get_option('medical_clinic_clinic_name', get_bloginfo('name'));
    $schema['affiliation'] = array(
        '@type' => 'MedicalBusiness',
        'name' => $clinic_name,
    );

    return $schema;
}

/**
 * Get medical service schema
 */
function medical_clinic_get_service_schema($service_id) {
    $service_name = get_the_title($service_id);
    $description = get_the_excerpt($service_id);
    $cost = get_post_meta($service_id, '_service_cost', true);
    $duration = get_post_meta($service_id, '_service_duration', true);

    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'MedicalProcedure',
        'name' => $service_name,
        'url' => get_permalink($service_id),
    );

    if ($description) {
        $schema['description'] = $description;
    }

    if ($cost) {
        $schema['cost'] = array(
            '@type' => 'MonetaryAmount',
            'value' => $cost,
        );
    }

    if ($duration) {
        // Parse duration (e.g., "30 minutes" to ISO 8601)
        $duration_iso = medical_clinic_parse_duration($duration);
        if ($duration_iso) {
            $schema['duration'] = $duration_iso;
        }
    }

    return $schema;
}

/**
 * Get article schema for health articles
 */
function medical_clinic_get_article_schema($article_id) {
    $author_id = get_post_field('post_author', $article_id);
    $author_name = get_the_author_meta('display_name', $author_id);

    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => get_the_title($article_id),
        'description' => get_the_excerpt($article_id),
        'url' => get_permalink($article_id),
        'datePublished' => get_the_date('c', $article_id),
        'dateModified' => get_the_modified_date('c', $article_id),
        'author' => array(
            '@type' => 'Person',
            'name' => $author_name,
        ),
        'publisher' => array(
            '@type' => 'Organization',
            'name' => get_option('medical_clinic_clinic_name', get_bloginfo('name')),
            'logo' => array(
                '@type' => 'ImageObject',
                'url' => get_site_icon_url(),
            ),
        ),
    );

    if (has_post_thumbnail($article_id)) {
        $schema['image'] = get_the_post_thumbnail_url($article_id, 'full');
    }

    // Add medical specialty if it's a health article
    $topics = get_the_terms($article_id, 'health_topic');
    if ($topics && !is_wp_error($topics)) {
        $schema['about'] = array();
        foreach ($topics as $topic) {
            $schema['about'][] = array(
                '@type' => 'MedicalSpecialty',
                'name' => $topic->name,
            );
        }
    }

    return $schema;
}

/**
 * Get FAQ schema
 */
function medical_clinic_get_faq_schema() {
    // This would need to be populated with actual FAQ data
    // For now, return a basic structure
    $faqs = array(
        array(
            'question' => __('What should I bring to my appointment?', 'medical-clinic'),
            'answer' => __('Please bring your ID, insurance card, and any relevant medical records.', 'medical-clinic'),
        ),
        array(
            'question' => __('How do I cancel or reschedule an appointment?', 'medical-clinic'),
            'answer' => __('Please call us at least 24 hours in advance to cancel or reschedule.', 'medical-clinic'),
        ),
    );

    $schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array(),
    );

    foreach ($faqs as $faq) {
        $schema['mainEntity'][] = array(
            '@type' => 'Question',
            'name' => $faq['question'],
            'acceptedAnswer' => array(
                '@type' => 'Answer',
                'text' => $faq['answer'],
            ),
        );
    }

    return $schema;
}

/**
 * Get breadcrumb schema
 */
function medical_clinic_get_breadcrumb_schema() {
    if (is_front_page()) {
        return false;
    }

    $breadcrumbs = array(
        array(
            '@type' => 'ListItem',
            'position' => 1,
            'name' => __('Home', 'medical-clinic'),
            'item' => home_url(),
        ),
    );

    $position = 2;

    if (is_category() || is_tag() || is_tax()) {
        $term = get_queried_object();
        $breadcrumbs[] = array(
            '@type' => 'ListItem',
            'position' => $position,
            'name' => $term->name,
            'item' => get_term_link($term),
        );
    } elseif (is_singular()) {
        $post_type = get_post_type();
        $post_type_object = get_post_type_object($post_type);

        if ($post_type_object->has_archive) {
            $breadcrumbs[] = array(
                '@type' => 'ListItem',
                'position' => $position,
                'name' => $post_type_object->labels->name,
                'item' => get_post_type_archive_link($post_type),
            );
            $position++;
        }

        $breadcrumbs[] = array(
            '@type' => 'ListItem',
            'position' => $position,
            'name' => get_the_title(),
            'item' => get_permalink(),
        );
    } elseif (is_page()) {
        $ancestors = get_post_ancestors(get_the_ID());
        $ancestors = array_reverse($ancestors);

        foreach ($ancestors as $ancestor) {
            $breadcrumbs[] = array(
                '@type' => 'ListItem',
                'position' => $position,
                'name' => get_the_title($ancestor),
                'item' => get_permalink($ancestor),
            );
            $position++;
        }

        $breadcrumbs[] = array(
            '@type' => 'ListItem',
            'position' => $position,
            'name' => get_the_title(),
            'item' => get_permalink(),
        );
    }

    if (count($breadcrumbs) > 1) {
        return array(
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $breadcrumbs,
        );
    }

    return false;
}

/**
 * Parse working hours string
 */
function medical_clinic_parse_working_hours($hours_string) {
    // Simple parsing - in a real implementation, this would be more sophisticated
    $hours = array();

    if (strpos($hours_string, 'Mon-Fri') !== false) {
        if (preg_match('/Mon-Fri:\s*([^,]+)/', $hours_string, $matches)) {
            $time_range = trim($matches[1]);
            $hours[] = 'Mo-Fr ' . $time_range;
        }
    }

    if (strpos($hours_string, 'Sat') !== false) {
        if (preg_match('/Sat:\s*([^,]+)/', $hours_string, $matches)) {
            $time_range = trim($matches[1]);
            $hours[] = 'Sa ' . $time_range;
        }
    }

    return $hours;
}

/**
 * Parse duration string to ISO 8601
 */
function medical_clinic_parse_duration($duration) {
    if (preg_match('/(\d+)\s*minutes?/i', $duration, $matches)) {
        return 'PT' . $matches[1] . 'M';
    } elseif (preg_match('/(\d+)\s*hours?/i', $duration, $matches)) {
        return 'PT' . $matches[1] . 'H';
    }

    return false;
}

/**
 * Add review schema for testimonials
 */
function medical_clinic_add_review_schema() {
    if (!is_front_page()) {
        return;
    }

    // Aggregate rating schema
    $rating_schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'AggregateRating',
        'ratingValue' => '4.8',
        'reviewCount' => '150',
        'bestRating' => '5',
        'worstRating' => '1',
        'itemReviewed' => array(
            '@type' => 'MedicalBusiness',
            'name' => get_option('medical_clinic_clinic_name', get_bloginfo('name')),
        ),
    );

    echo '<script type="application/ld+json">' . json_encode($rating_schema, JSON_UNESCAPED_SLASHES) . '</script>';
}
add_action('wp_head', 'medical_clinic_add_review_schema', 20);