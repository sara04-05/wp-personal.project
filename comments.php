<?php if ( post_password_required() ) { return; } ?>
<section id="comments" class="comments-area">
    <?php if ( have_comments() ) : ?>
        <h2 class="comments-title">
            <?php
                $comments_number = get_comments_number();
                if ( 1 === $comments_number ) {
                    printf( 'One comment' );
                } else {
                    printf( '%1$s comments', number_format_i18n( $comments_number ) );
                }
            ?>
        </h2>
        <ol class="comment-list">
            <?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true ) ); ?>
        </ol>
        <?php the_comments_navigation(); ?>
    <?php endif; ?>
    <?php if ( comments_open() ) : ?>
        <?php comment_form(); ?>
    <?php endif; ?>
</section>
