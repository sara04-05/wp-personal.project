<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Medical_Clinic_Theme
 */

get_header();
?>

<main id="main" class="site-main" role="main">
    <div class="container">
        <?php if (is_front_page() && !is_home()): ?>
            <!-- Front page content -->
            <?php get_template_part('template-parts/content', 'front-page'); ?>
        <?php elseif (is_home()): ?>
            <!-- Blog page content -->
            <div class="blog-header">
                <h1 class="page-title"><?php echo get_the_title(get_option('page_for_posts', true)); ?></h1>
                <?php
                $blog_description = get_the_excerpt(get_option('page_for_posts', true));
                if ($blog_description) {
                    echo '<p class="blog-description">' . $blog_description . '</p>';
                }
                ?>
            </div>

            <div class="blog-content">
                <?php if (have_posts()): ?>
                    <div class="posts-grid">
                        <?php
                        while (have_posts()):
                            the_post();
                            get_template_part('template-parts/content', get_post_type());
                        endwhile;
                        ?>
                    </div>

                    <?php
                    the_posts_pagination(array(
                        'mid_size' => 2,
                        'prev_text' => __('Previous', 'medical-clinic'),
                        'next_text' => __('Next', 'medical-clinic'),
                    ));
                    ?>
                <?php else: ?>
                    <div class="no-posts">
                        <h2><?php _e('No posts found', 'medical-clinic'); ?></h2>
                        <p><?php _e('It looks like nothing was found at this location. Maybe try a search?', 'medical-clinic'); ?></p>
                        <?php get_search_form(); ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- Archive/search content -->
            <header class="page-header">
                <?php
                the_archive_title('<h1 class="page-title">', '</h1>');
                the_archive_description('<div class="archive-description">', '</div>');
                ?>
            </header>

            <?php if (have_posts()): ?>
                <div class="posts-grid">
                    <?php
                    while (have_posts()):
                        the_post();
                        get_template_part('template-parts/content', get_post_type());
                    endwhile;
                    ?>
                </div>

                <?php
                the_posts_pagination(array(
                    'mid_size' => 2,
                    'prev_text' => __('Previous', 'medical-clinic'),
                    'next_text' => __('Next', 'medical-clinic'),
                ));
                ?>
            <?php else: ?>
                <div class="no-posts">
                    <h2><?php _e('Nothing found', 'medical-clinic'); ?></h2>
                    <p><?php _e('It looks like nothing was found at this location. Maybe try a search?', 'medical-clinic'); ?></p>
                    <?php get_search_form(); ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</main>

<?php
get_sidebar();
get_footer();