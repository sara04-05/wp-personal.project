<?php
// Theme setup
function medical_clinic_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));

    add_theme_support('custom-logo', array('height' => 60, 'width' => 200, 'flex-width' => true));
    add_theme_support('post-formats', array('aside', 'gallery', 'link', 'image', 'quote', 'status', 'video', 'audio', 'chat'));

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'medical-clinic'),
        'footer'  => __('Footer Menu', 'medical-clinic'),
    ));
}
add_action('after_setup_theme', 'medical_clinic_theme_setup');

// Enqueue scripts and styles
function medical_clinic_enqueue_scripts() {
    wp_enqueue_style('medical-clinic-main', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0');
    wp_enqueue_script('medical-clinic-main', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'medical_clinic_enqueue_scripts');
function fix_search_query_everywhere( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {

        // Make sure search includes posts
        $query->set( 'post_type', 'any' );

        // Optional: ensure published content only
        $query->set( 'post_status', 'publish' );
    }
}
add_action( 'pre_get_posts', 'fix_search_query_everywhere' );

// Register widget areas
function medical_clinic_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'medical-clinic'),
        'id'            => 'sidebar-1',
        'description'   => __('Main Sidebar', 'medical-clinic'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
}
add_action('widgets_init', 'medical_clinic_widgets_init');
