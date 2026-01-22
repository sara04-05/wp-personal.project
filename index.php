<?php get_header(); ?>
<main id="main" class="site-main" role="main">
    <?php if ( have_posts() ) :
        while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <h1 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
                </header>
                <div class="entry-content">
                    <?php the_excerpt(); ?>
                </div>
            </article>
        <?php endwhile;
        get_template_part('template-parts/pagination');
    else :
        get_template_part('template-parts/content', 'none');
    endif; ?>
</main>
<?php get_sidebar(); ?>
<?php get_footer(); ?>
