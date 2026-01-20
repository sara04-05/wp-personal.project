<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Medical_Clinic_Theme
 */

get_header();
?>

<main id="main" class="site-main" role="main">
    <div class="container">
        <div class="single-content">
            <?php
            while (have_posts()):
                the_post();
            ?>

                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header">
                        <?php
                        the_title('<h1 class="entry-title">', '</h1>');
                        ?>

                        <?php if ('post' === get_post_type()): ?>
                            <div class="entry-meta">
                                <?php
                                medical_clinic_posted_on();
                                medical_clinic_posted_by();
                                ?>
                            </div><!-- .entry-meta -->
                        <?php endif; ?>
                    </header><!-- .entry-header -->

                    <?php medical_clinic_post_thumbnail(); ?>

                    <div class="entry-content">
                        <?php
                        the_content(sprintf(
                            wp_kses(
                                /* translators: %s: Name of current post. Only visible to screen readers */
                                __('Continue reading<span class="screen-reader-text"> "%s"</span>', 'medical-clinic'),
                                array(
                                    'span' => array(
                                        'class' => array(),
                                    ),
                                )
                            ),
                            wp_kses_post(get_the_title())
                        ));

                        wp_link_pages(array(
                            'before' => '<div class="page-links">' . esc_html__('Pages:', 'medical-clinic'),
                            'after' => '</div>',
                        ));
                        ?>
                    </div><!-- .entry-content -->

                    <footer class="entry-footer">
                        <?php medical_clinic_entry_footer(); ?>
                    </footer><!-- .entry-footer -->
                </article><!-- #post-<?php the_ID(); ?> -->

                <?php
                // Related posts for blog posts
                if ('post' === get_post_type()):
                    $categories = get_the_category();
                    if ($categories):
                        $category_ids = array();
                        foreach ($categories as $category) {
                            $category_ids[] = $category->term_id;
                        }

                        $related_posts = get_posts(array(
                            'category__in' => $category_ids,
                            'post__not_in' => array(get_the_ID()),
                            'posts_per_page' => 3,
                            'orderby' => 'rand'
                        ));

                        if ($related_posts):
                        ?>
                            <div class="related-posts">
                                <h3><?php _e('Related Articles', 'medical-clinic'); ?></h3>
                                <div class="related-posts-grid">
                                    <?php foreach ($related_posts as $related_post): ?>
                                        <article class="related-post-item">
                                            <?php if (has_post_thumbnail($related_post->ID)): ?>
                                                <div class="related-post-thumbnail">
                                                    <a href="<?php echo get_permalink($related_post->ID); ?>">
                                                        <?php echo get_the_post_thumbnail($related_post->ID, 'medium', array('alt' => $related_post->post_title)); ?>
                                                    </a>
                                                </div>
                                            <?php endif; ?>

                                            <div class="related-post-content">
                                                <h4><a href="<?php echo get_permalink($related_post->ID); ?>"><?php echo esc_html($related_post->post_title); ?></a></h4>
                                                <div class="related-post-meta">
                                                    <span class="date"><?php echo get_the_date('', $related_post->ID); ?></span>
                                                </div>
                                            </div>
                                        </article>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php
                        endif;
                    endif;
                endif;

                // Post navigation
                the_post_navigation(array(
                    'prev_text' => '<span class="nav-subtitle">' . esc_html__('Previous:', 'medical-clinic') . '</span> <span class="nav-title">%title</span>',
                    'next_text' => '<span class="nav-subtitle">' . esc_html__('Next:', 'medical-clinic') . '</span> <span class="nav-title">%title</span>',
                ));

                // If comments are open or we have at least one comment, load up the comment template.
                if (comments_open() || get_comments_number()):
                    comments_template();
                endif;

            endwhile; // End of the loop.
            ?>
        </div>
    </div>
</main><!-- #main -->

<?php
get_sidebar();
get_footer();