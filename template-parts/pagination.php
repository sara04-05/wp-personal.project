<?php
if ( get_the_posts_pagination() ) {
    the_posts_pagination(array(
        'mid_size'  => 2,
        'prev_text' => __('&laquo; Previous', 'medical-clinic'),
        'next_text' => __('Next &raquo;', 'medical-clinic'),
    ));
}
