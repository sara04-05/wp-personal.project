<?php get_header(); ?>
<main id="main" class="site-main" role="main">
    <section class="error-404 not-found">
        <header class="page-header">
            <h1 class="page-title">Page not found</h1>
        </header>
        <div class="page-content">
            <p>Sorry, the page you are looking for does not exist.</p>
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="button">Back to Home</a>
        </div>
    </section>
</main>

<style>
.error-404 not-found,
.page-header,
.page-content {
    padding: 15px;
}

.button {
    padding: 15px;
    width: 100%;
}
</style>

<?php get_footer(); ?>
