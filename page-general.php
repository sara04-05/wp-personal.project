<?php /* Template Name: General Page */ ?>
<?php get_header(); ?>
<main id="main" class="site-main" role="main">
    <section class="general-page">
        <header class="page-header">
            <h1 class="page-title"><?php the_title(); ?></h1>
        </header>
        <div class="page-content">
            <?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
