<?php get_header(); ?>
<main id="main" class="site-main" role="main">
    <header class="page-header">
        <h1 class="page-title">Search Results for: <?php echo get_search_query(); ?></h1>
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
    else : ?>
        <p>No results found. Try a different search.</p>
        <?php get_search_form(); ?>
    <?php endif; ?>
</main>
<?php get_sidebar(); ?>
<?php get_footer(); ?>
