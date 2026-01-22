<?php get_header(); ?>
<main id="main" class="site-main" role="main">
    <header class="page-header">
        <h1 class="page-title"><?php the_archive_title(); ?></h1>
        <?php the_archive_description('<div class="archive-description">', '</div>'); ?>
    </header>
    <?php if ( have_posts() ) :
        while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                </header>
                <div class="entry-summary">
                    <?php the_excerpt(); ?>
                </div>
            </article>
        <?php endwhile;
        get_template_part('template-parts/pagination');
    else :
        get_template_part('template-parts/content', 'none');
    endif; ?>
    <nav class="pagination">
        <?php the_posts_pagination(); ?>
    </nav>
</main>
<?php get_sidebar(); ?>
<?php get_footer(); ?>
