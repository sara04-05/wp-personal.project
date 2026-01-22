<footer class="site-footer" role="contentinfo">
    <div class="container footer-flex">
        <nav class="footer-navigation" aria-label="Footer Menu">
            <?php
                wp_nav_menu( array(
                    'theme_location' => 'footer',
                    'menu_id'        => 'footer-menu',
                    'container'      => false,
                ) );
            ?>
        </nav>
        <div class="footer-social">
            <!-- Social icons placeholder -->
        </div>
        <div class="footer-copyright">
            &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.
        </div>
    </div>
    <?php wp_footer(); ?>
</footer>
</body>
</html>
