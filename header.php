<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Medical_Clinic_Theme
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#main"><?php esc_html_e('Skip to content', 'medical-clinic'); ?></a>

    <header id="masthead" class="site-header" role="banner">
        <div class="header-top">
            <div class="container">
                <div class="header-contact">
                    <?php
                    $clinic_phone = get_theme_mod('medical_clinic_phone');
                    $clinic_email = get_theme_mod('medical_clinic_email', get_bloginfo('admin_email'));
                    $clinic_hours = medical_clinic_get_clinic_hours();

                    if ($clinic_phone):
                    ?>
                        <div class="contact-item">
                            <i class="icon-phone" aria-hidden="true"></i>
                            <span><?php _e('Call us:', 'medical-clinic'); ?> <a href="tel:<?php echo esc_attr(medical_clinic_sanitize_phone($clinic_phone)); ?>"><?php echo esc_html(medical_clinic_format_phone($clinic_phone)); ?></a></span>
                        </div>
                    <?php endif; ?>

                    <?php if ($clinic_email): ?>
                        <div class="contact-item">
                            <i class="icon-email" aria-hidden="true"></i>
                            <span><?php _e('Email:', 'medical-clinic'); ?> <a href="mailto:<?php echo esc_attr($clinic_email); ?>"><?php echo esc_html($clinic_email); ?></a></span>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($clinic_hours)): ?>
                        <div class="contact-item">
                            <i class="icon-clock" aria-hidden="true"></i>
                            <span>
                                <?php if (medical_clinic_is_open()): ?>
                                    <span class="open-status open"><?php _e('Currently Open', 'medical-clinic'); ?></span>
                                <?php else: ?>
                                    <span class="open-status closed"><?php _e('Currently Closed', 'medical-clinic'); ?></span>
                                <?php endif; ?>
                            </span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="header-actions">
                    <?php if (is_user_logged_in()): ?>
                        <div class="user-menu">
                            <?php
                            $current_user = wp_get_current_user();
                            echo '<span class="welcome-user">' . sprintf(__('Welcome, %s', 'medical-clinic'), $current_user->display_name) . '</span>';

                            if (medical_clinic_is_patient()) {
                                echo '<a href="' . esc_url(home_url('/patient-portal')) . '" class="btn btn-sm">' . __('My Portal', 'medical-clinic') . '</a>';
                            } elseif (medical_clinic_is_doctor()) {
                                echo '<a href="' . esc_url(admin_url()) . '" class="btn btn-sm">' . __('Dashboard', 'medical-clinic') . '</a>';
                            }
                            ?>
                            <a href="<?php echo esc_url(wp_logout_url(home_url())); ?>" class="btn btn-sm btn-outline"><?php _e('Logout', 'medical-clinic'); ?></a>
                        </div>
                    <?php else: ?>
                        <div class="auth-links">
                            <a href="<?php echo esc_url(wp_login_url()); ?>" class="btn btn-sm btn-outline"><?php _e('Login', 'medical-clinic'); ?></a>
                            <a href="<?php echo esc_url(wp_registration_url()); ?>" class="btn btn-sm"><?php _e('Register', 'medical-clinic'); ?></a>
                        </div>
                    <?php endif; ?>

                    <?php echo medical_clinic_render_social_links(); ?>
                </div>
            </div>
        </div>

        <div class="header-main">
            <div class="container">
                <div class="site-branding">
                    <?php
                    the_custom_logo();
                    if (is_front_page() && is_home()):
                    ?>
                        <h1 class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a></h1>
                    <?php else: ?>
                        <p class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a></p>
                    <?php endif;

                    $medical_clinic_description = get_bloginfo('description', 'display');
                    if ($medical_clinic_description || is_customize_preview()):
                    ?>
                        <p class="site-description"><?php echo $medical_clinic_description; ?></p>
                    <?php endif; ?>
                </div>

                <nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e('Primary Menu', 'medical-clinic'); ?>">
                    <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                        <span class="screen-reader-text"><?php esc_html_e('Toggle navigation', 'medical-clinic'); ?></span>
                        <span class="hamburger-line"></span>
                        <span class="hamburger-line"></span>
                        <span class="hamburger-line"></span>
                    </button>

                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_id' => 'primary-menu',
                        'menu_class' => 'primary-menu',
                        'container' => false,
                        'depth' => 3,
                        'fallback_cb' => 'medical_clinic_default_menu',
                    ));
                    ?>
                </nav>
            </div>
        </div>

        <?php if (!is_front_page()): ?>
            <div class="header-breadcrumb">
                <div class="container">
                    <?php medical_clinic_breadcrumb(); ?>
                </div>
            </div>
        <?php endif; ?>
    </header>

    <div id="content" class="site-content">