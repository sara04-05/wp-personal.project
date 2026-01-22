<?php get_header(); ?>
<main id="main" class="site-main" role="main">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="entry-header">
                <h1 class="entry-title"><?php the_title(); ?></h1>
                <div class="entry-meta">
                    <span class="author">By <?php the_author_posts_link(); ?></span>
                    <span class="date"><?php the_time( get_option('date_format') ); ?></span>
                    <span class="categories"><?php the_category(', '); ?></span>
                    <span class="tags"><?php the_tags('', ', '); ?></span>
                </div>
            </header>
            <div class="entry-content">
                <?php the_content(); ?>
            </div>
            <footer class="entry-footer">
                <?php
                    $related = get_posts(array('numberposts' => 3, 'post__not_in' => array(get_the_ID())));
                    if($related) :
                        echo '<h3>Related Posts</h3><ul class="related-posts">';
                        foreach($related as $post) : setup_postdata($post);
                            echo '<li><a href="'.get_permalink().'">'.get_the_title().'</a></li>';
                        endforeach;
                        wp_reset_postdata();
                        echo '</ul>';
                    endif;
                ?>
            </footer>
        </article>
        <?php comments_template(); ?>
    <?php endwhile; endif; ?>
</main>
<?php get_sidebar(); ?>
<?php get_footer(); ?>
